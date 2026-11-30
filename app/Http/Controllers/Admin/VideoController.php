<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Video embed YouTube/Vimeo, ada sakelar aktif/nonaktifnya.
class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::orderBy('order')->orderBy('id')->paginate(15);

        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        Video::create($data);

        return redirect()->route('admin.video.index')->with('success', 'Video berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $video = Video::findOrFail($id);
        $userIds = array_values(array_filter([$video->created_by, $video->updated_by]));
        $usernames = ! empty($userIds)
            ? User::whereIn('id', $userIds)->pluck('username', 'id')
            : collect();

        $kait = [
            'createdBy' => $usernames[$video->created_by] ?? ($video->created_by ?: '-'),
            'updatedBy' => $usernames[$video->updated_by] ?? ($video->updated_by ?: '-'),
        ];

        return view('admin.videos.show', compact('video') + $kait);
    }

    public function edit(int $id)
    {
        $video = Video::findOrFail($id);

        return view('admin.videos.edit', compact('video'));
    }

    public function update(Request $request, int $id)
    {
        $video = Video::findOrFail($id);

        $data = $this->validateRequest($request);
        $data['updated_at'] = now();
        $data['updated_by'] = Auth::id();

        $video->update($data);

        return redirect()->route('admin.video.index')->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        Video::findOrFail($id)->delete();

        return redirect()->route('admin.video.index')->with('success', 'Video berhasil dihapus.');
    }

    public function toggle(int $id)
    {
        $video = Video::findOrFail($id);

        $video->is_active = ((string) $video->is_active === '1') ? 0 : 1;
        $video->updated_at = now();
        $video->updated_by = Auth::id();
        $video->save();

        return back()->with('success', (string) $video->is_active === '1'
            ? 'Video diaktifkan.'
            : 'Video dinonaktifkan.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:256'],
            'description' => ['nullable', 'string'],
            'url' => ['nullable', 'string', 'max:256'],
            'is_active' => ['nullable', 'integer'],
            'order' => ['nullable', 'integer'],
        ]);
    }
}
