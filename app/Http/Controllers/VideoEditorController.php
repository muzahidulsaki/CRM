<?php

namespace App\Http\Controllers;

use App\Models\VideoEditor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoEditorController extends Controller
{
    // ১. সকল এডিটরের লিস্ট দেখানো (ডিফল্ট active ফিল্টারসহ)
    public function index(Request $request)
    {
        $query = VideoEditor::latest();

        if ($request->filled('status')) {
            if ($request->status !== 'all') {
                $query->where('status', $request->status);
            }
        } else {
            $query->where('status', 'active');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%")
                    ->orWhere('nid_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('district')) {
            $query->where('district', 'like', "%{$request->district}%");
        }

        $editors = $query->paginate(10)->withQueryString();

        return view('video_editors.index', compact('editors'));
    }

    // ২. নতুন এডিটর ক্রিয়েট ফর্ম
    public function create()
    {
        return view('video_editors.create');
    }

    // ৩. নতুন এডিটর ডেটাবেজে এবং ফাইল আপলোডসহ সেভ করা
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'editable_language' => 'nullable|string|max:255',
            'response_rating' => 'nullable|string|max:50',
            'quality_rating' => 'nullable|string|max:50',
            'experience' => 'nullable|string|max:100',
            'education' => 'nullable|string|max:255',
            'usable_software' => 'nullable|string',
            'computer_configuration' => 'nullable|string',
            'ip_facility' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:100',
            'upazila' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'rate' => 'required|numeric|min:0',
            'clients_comment' => 'nullable|string',
            'official_comment' => 'nullable|string',
            'nid_number' => 'nullable|string|max:50',
            'fathers_nid' => 'nullable|string|max:50',
            'mothers_nid' => 'nullable|string|max:50',
            'status' => 'required|string|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'nid_file' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:4096',
            'bank_name' => 'nullable|string|max:100',
            'bank_branch' => 'nullable|string|max:100',
            'account_holder' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'routing_number' => 'nullable|string|max:50',
            'bkash_no' => 'nullable|string|max:50',
            'nagad_no' => 'nullable|string|max:50',
            'rocket_no' => 'nullable|string|max:50',
        ]);

        $data = $request->except(['photo', 'nid_file']);

        // Profile Photo Upload
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('video_editors/photos', 'public');
        }

        // NID Document Upload
        if ($request->hasFile('nid_file')) {
            $data['nid_path'] = $request->file('nid_file')->store('video_editors/nids', 'public');
        }

        VideoEditor::create($data);

        return redirect()->route('video-editors.index')->with('success', 'Video Editor created successfully with documents.');
    }

    // ৪. এডিটর এডিট ফর্ম
    public function edit(VideoEditor $videoEditor)
    {
        return view('video_editors.edit', compact('videoEditor'));
    }

    // ৫. এডিটর ডেটা এবং ফাইল আপডেট করা
    public function update(Request $request, VideoEditor $videoEditor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'editable_language' => 'nullable|string|max:255',
            'response_rating' => 'nullable|string|max:50',
            'quality_rating' => 'nullable|string|max:50',
            'experience' => 'nullable|string|max:100',
            'education' => 'nullable|string|max:255',
            'usable_software' => 'nullable|string',
            'computer_configuration' => 'nullable|string',
            'ip_facility' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:100',
            'upazila' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'rate' => 'required|numeric|min:0',
            'clients_comment' => 'nullable|string',
            'official_comment' => 'nullable|string',
            'nid_number' => 'nullable|string|max:50',
            'fathers_nid' => 'nullable|string|max:50',
            'mothers_nid' => 'nullable|string|max:50',
            'status' => 'required|string|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'nid_file' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:4096',
            'bank_name' => 'nullable|string|max:100',
            'bank_branch' => 'nullable|string|max:100',
            'account_holder' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'routing_number' => 'nullable|string|max:50',
            'bkash_no' => 'nullable|string|max:50',
            'nagad_no' => 'nullable|string|max:50',
            'rocket_no' => 'nullable|string|max:50',
        ]);

        $data = $request->except(['photo', 'nid_file']);

        // Update Photo (যদি নতুন ছবি দেওয়া হয়)
        if ($request->hasFile('photo')) {
            if ($videoEditor->photo_path) {
                Storage::disk('public')->delete($videoEditor->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('video_editors/photos', 'public');
        }

        // Update NID File (যদি নতুন ফাইল দেওয়া হয়)
        if ($request->hasFile('nid_file')) {
            if ($videoEditor->nid_path) {
                Storage::disk('public')->delete($videoEditor->nid_path);
            }
            $data['nid_path'] = $request->file('nid_file')->store('video_editors/nids', 'public');
        }

        $videoEditor->update($data);

        return redirect()->route('video-editors.index')->with('success', 'Video Editor updated successfully.');
    }

    // ৬. এডিটর ডিলিট করা
    public function destroy(VideoEditor $videoEditor)
    {
        if ($videoEditor->photo_path) {
            Storage::disk('public')->delete($videoEditor->photo_path);
        }
        if ($videoEditor->nid_path) {
            Storage::disk('public')->delete($videoEditor->nid_path);
        }

        $videoEditor->delete();
        return redirect()->route('video-editors.index')->with('success', 'Video Editor deleted successfully.');
    }

    // এডিটরের প্রফেশনাল সিভি/প্রোফাইল বিস্তারিত দেখার জন্য
    public function show(VideoEditor $videoEditor)
    {
        return view('video_editors.show', compact('videoEditor'));
    }
}
