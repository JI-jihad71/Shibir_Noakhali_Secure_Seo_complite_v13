<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Event;
use App\Models\CommitteeMember;
use App\Models\GalleryAlbum;
use App\Models\Publication;
use App\Models\MembershipApplication;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Models\DeveloperInfo;
use App\Models\Slider;
use App\Models\Notice;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PublicPageController extends Controller
{
    public function home()
    {
        $latestNews = News::published()
            ->select(['id', 'title', 'title_en', 'slug', 'category', 'featured_image', 'excerpt', 'excerpt_en', 'body', 'body_en', 'published_at'])
            ->take(4)
            ->get();

        $upcomingEvents = Event::upcoming()
            ->select(['id', 'title', 'title_en', 'slug', 'event_date', 'event_time', 'venue', 'venue_en', 'description', 'description_en'])
            ->take(3)
            ->get();

        $leaders = CommitteeMember::visible()
            ->where('committee_level', 'district')
            ->select(['id', 'name', 'name_en', 'position', 'position_en', 'unit_name', 'unit_name_en', 'photo', 'bio', 'display_order'])
            ->orderBy('display_order', 'asc')
            ->take(4)
            ->get();

        $branches = Branch::active()
            ->select(['id', 'name', 'name_en', 'slug', 'institution_type', 'location', 'location_en', 'description', 'description_en', 'cover_image', 'contact_person_name', 'contact_person_name_en', 'contact_phone', 'display_order'])
            ->take(3)
            ->get();

        $albums = GalleryAlbum::withCount('photos')
            ->select(['id', 'title', 'title_en', 'slug', 'cover_image', 'description', 'event_date'])
            ->latest('event_date')
            ->take(3)
            ->get();

        $publications = Publication::published()
            ->select(['id', 'title', 'title_en', 'slug', 'cover_image', 'file_size', 'description', 'description_en', 'created_at'])
            ->take(3)
            ->get();

        $sliders = Slider::active()->get();
        $notices = Notice::active()->get();

        // Contact info from SiteSettings
        $contactAddress = SiteSetting::get('office_address_bn', 'জেলা কার্যালয়, মাইজদী কোর্ট, নোয়াখালী — ৩৮০০, বাংলাদেশ');
        $contactPhone = SiteSetting::get('office_phone', '+৮৮০ ১৮০০-০০০০০০');
        $contactEmail = SiteSetting::get('office_email', 'noakhali@shibir.org.bd');

        return view('pages.home', compact(
            'latestNews',
            'upcomingEvents',
            'leaders',
            'branches',
            'albums',
            'publications',
            'sliders',
            'notices',
            'contactAddress',
            'contactPhone',
            'contactEmail'
        ));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function leadership(Request $request)
    {
        $districtLeaders = CommitteeMember::visible()
            ->where('committee_level', 'district')
            ->orderBy('display_order', 'asc')
            ->get();

        $thanaLeaders = CommitteeMember::visible()
            ->where('committee_level', 'thana')
            ->orderBy('display_order', 'asc')
            ->get();

        $campusLeaders = CommitteeMember::visible()
            ->where('committee_level', 'ward_campus')
            ->orderBy('display_order', 'asc')
            ->get();

        return view('pages.leadership', compact('districtLeaders', 'thanaLeaders', 'campusLeaders'));
    }

    public function branches(Request $request)
    {
        $query = Branch::active();

        if ($request->filled('type')) {
            $query->where('institution_type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('location_en', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $branches = $query->paginate(12)->withQueryString();
        $institutionTypes = Branch::$institutionTypes;
        $totalActiveCount = Branch::where('is_active', true)->count();

        return view('pages.branches.index', compact('branches', 'institutionTypes', 'totalActiveCount'));
    }

    public function branchDetail(string $slug)
    {
        $branch = Branch::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $otherBranches = Branch::where('is_active', true)
            ->where('id', '!=', $branch->id)
            ->orderBy('display_order', 'asc')
            ->take(5)
            ->get();

        return view('pages.branches.show', compact('branch', 'otherBranches'));
    }

    public function news(Request $request)
    {
        $query = News::published();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('title_en', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $news = $query->paginate(9)->withQueryString();
        $categories = ['প্রেস বিজ্ঞপ্তি', 'সাংগঠনিক সংবাদ', 'সমাজসেবা', 'শিক্ষা ও সাহিত্য', 'সাধারণ'];

        return view('pages.news.index', compact('news', 'categories'));
    }

    public function newsDetail(string $slug)
    {
        $article = News::where('slug', $slug)->firstOrFail();
        $recentNews = News::published()->where('id', '!=', $article->id)->take(4)->get();

        return view('pages.news.show', compact('article', 'recentNews'));
    }

    public function events(Request $request)
    {
        $upcomingEvents = Event::upcoming()->paginate(6, ['*'], 'upcoming_page');
        $pastEvents = Event::past()->paginate(6, ['*'], 'past_page');

        return view('pages.events.index', compact('upcomingEvents', 'pastEvents'));
    }

    public function eventsDetail(string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $otherEvents = Event::where('id', '!=', $event->id)->orderBy('event_date', 'desc')->take(3)->get();

        return view('pages.events.show', compact('event', 'otherEvents'));
    }

    public function gallery()
    {
        $albums = GalleryAlbum::withCount('photos')->latest()->paginate(9);
        return view('pages.gallery.index', compact('albums'));
    }

    public function galleryDetail(string $slug)
    {
        $album = GalleryAlbum::where('slug', $slug)->with('photos')->firstOrFail();
        return view('pages.gallery.show', compact('album'));
    }

    public function publications()
    {
        $publications = Publication::published()->paginate(9);
        return view('pages.publications.index', compact('publications'));
    }

    public function downloadPublication(string $slug)
    {
        $publication = Publication::where('slug', $slug)->firstOrFail();
        $publication->increment('download_count');

        if (Storage::disk('public')->exists($publication->file_path)) {
            return Storage::disk('public')->download($publication->file_path, $publication->slug . '.pdf');
        }

        return redirect()->back()->with('error', 'ফাইলটি সার্ভারে খুঁজে পাওয়া যায়নি।');
    }

    public function membership()
    {
        return view('pages.membership');
    }

    public function submitMembership(Request $request)
    {
        // Honeypot spam check
        if ($request->filled('website_url_hp')) {
            return redirect()->route('membership')->with('success', 'আপনার আবেদনটি সফলভাবে জমা নেওয়া হয়েছে। (Submission received)');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'class_or_year' => 'nullable|string|max:100',
            'thana' => 'required|string|max:100',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string|max:500',
            'message' => 'nullable|string|max:1000',
        ]);

        $application = MembershipApplication::create($validated);

        // Auto-send confirmation email if applicant provided an email address
        if (!empty($application->email)) {
            \Illuminate\Support\Facades\Mail::to($application->email)->queue(
                new \App\Mail\MembershipConfirmationMailable($application)
            );

            \App\Models\MailLog::log(
                $application->email,
                'সদস্যপদ আবেদন প্রাপ্তি স্বীকার — বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা',
                'membership-confirmation',
                'queued'
            );
        }

        return redirect()->route('membership')->with('success', 'আলহামদুলিল্লাহ! আপনার সদস্যপদ আবেদন সফলভাবে জমা হয়েছে। জেলা শাখার দায়িত্বশীল শীঘ্রই আপনার সাথে যোগাযোগ করবেন।');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request)
    {
        // Honeypot spam check
        if ($request->filled('website_url_hp')) {
            return redirect()->route('contact')->with('success', 'আপনার বার্তা সফলভাবে গৃহীত হয়েছে। (Message received)');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('contact')->with('success', 'ধন্যবাদ! আপনার বার্তাটি জেলা কার্যালয়ে পৌঁছেছে। আমরা দ্রুত আপনার সাথে যোগাযোগ করব।');
    }

    public function sitemap()
    {
        $news = News::published()->select('slug', 'updated_at')->get();
        $events = Event::select('slug', 'updated_at')->get();
        $albums = GalleryAlbum::select('slug', 'updated_at')->get();
        $publications = Publication::published()->select('slug', 'updated_at')->get();
        $branches = Branch::where('is_active', true)->select('slug', 'updated_at')->get();

        return response()->view('pages.sitemap', compact('news', 'events', 'albums', 'publications', 'branches'))
            ->header('Content-Type', 'text/xml');
    }

    public function robots()
    {
        $robotsSetting = \App\Models\SiteSetting::get('seo_robots', 'index, follow');
        $sitemapUrl = route('sitemap');

        $content = "User-agent: *\n";
        if (str_contains($robotsSetting, 'noindex')) {
            $content .= "Disallow: /\n";
        } else {
            $content .= "Allow: /\n";
            $content .= "Disallow: /admin/\n";
            $content .= "Disallow: /install/\n";
            $content .= "Disallow: /dashboard\n";
            $content .= "Disallow: /storage/tmp/\n";
        }
        $content .= "\nSitemap: {$sitemapUrl}\n";

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }

    public function devInfo()
    {
        $developer = DeveloperInfo::first();
        return view('pages.dev-info', compact('developer'));
    }
}
