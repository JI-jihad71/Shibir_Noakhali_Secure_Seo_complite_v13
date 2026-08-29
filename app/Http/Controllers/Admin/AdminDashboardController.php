<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Event;
use App\Models\MembershipApplication;
use App\Models\ContactMessage;
use App\Models\Publication;
use App\Models\CommitteeMember;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'news_count' => News::where('status', 'published')->count(),
            'events_upcoming' => Event::upcoming()->count(),
            'pending_applications' => MembershipApplication::where('status', 'new')->count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
            'publications_count' => Publication::where('is_published', true)->count(),
            'committee_members_count' => CommitteeMember::where('is_visible', true)->count(),
        ];

        $recent_applications = MembershipApplication::latest()->take(5)->get();
        $recent_messages = ContactMessage::latest()->take(5)->get();
        $recent_news = News::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_applications', 'recent_messages', 'recent_news'));
    }
}
