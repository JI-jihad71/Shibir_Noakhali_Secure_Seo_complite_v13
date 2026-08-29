<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminBranchController extends Controller
{
    public function index(Request $request)
    {
        $query = Branch::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('contact_person_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('institution_type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $branches = $query->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        $institutionTypes = Branch::$institutionTypes;

        return view('admin.branches.index', compact('branches', 'institutionTypes'));
    }

    public function create()
    {
        $institutionTypes = Branch::$institutionTypes;
        $nextOrder = (Branch::max('display_order') ?? 0) + 1;

        return view('admin.branches.create', compact('institutionTypes', 'nextOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:branches,slug',
            'institution_type' => ['required', 'string', Rule::in(array_keys(Branch::$institutionTypes))],
            'location' => 'nullable|string|max:255',
            'location_en' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_en' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'contact_person_name' => 'nullable|string|max:255',
            'contact_person_name_en' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['name_en'] ?? '') ?: 'branch';
            $slug = $baseSlug;
            $count = 1;
            while (Branch::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-" . ($count++);
            }
            $validated['slug'] = $slug;
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('branches', 'public');
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $validated['display_order'] ?? 0;

        Branch::create($validated);

        return redirect()->route('admin.branches.index')->with('success', 'নতুন শাখা সফলভাবে যুক্ত করা হয়েছে।');
    }

    public function edit(Branch $branch)
    {
        $institutionTypes = Branch::$institutionTypes;

        return view('admin.branches.edit', compact('branch', 'institutionTypes'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('branches', 'slug')->ignore($branch->id)],
            'institution_type' => ['required', 'string', Rule::in(array_keys(Branch::$institutionTypes))],
            'location' => 'nullable|string|max:255',
            'location_en' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_en' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'contact_person_name' => 'nullable|string|max:255',
            'contact_person_name_en' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['name_en'] ?? '') ?: 'branch-' . $branch->id;
            $slug = $baseSlug;
            $count = 1;
            while (Branch::where('slug', $slug)->where('id', '!=', $branch->id)->exists()) {
                $slug = "{$baseSlug}-" . ($count++);
            }
            $validated['slug'] = $slug;
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        if ($request->hasFile('cover_image')) {
            if ($branch->cover_image) {
                Storage::disk('public')->delete($branch->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('branches', 'public');
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $validated['display_order'] ?? 0;

        $branch->update($validated);

        return redirect()->route('admin.branches.index')->with('success', 'শাখার তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy(Branch $branch)
    {
        if ($branch->cover_image) {
            Storage::disk('public')->delete($branch->cover_image);
        }

        $branch->delete();

        return redirect()->route('admin.branches.index')->with('success', 'শাখাটি সফলভাবে মুছে ফেলা হয়েছে।');
    }

    public function toggle(Branch $branch)
    {
        $branch->update(['is_active' => !$branch->is_active]);

        $statusText = $branch->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়';

        return redirect()->back()->with('success', "শাখার স্ট্যাটাস পরিবর্তন করে {$statusText} করা হয়েছে।");
    }
}
