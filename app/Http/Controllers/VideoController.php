<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    // Tampilkan daftar video di admin
    public function index()
    {
        $videos = Video::paginate(10);
        return view('admin.videos.index', compact('videos'));
    }

    // Form tambah video
    public function create()
    {
        return view('admin.videos.create');
    }

    // Simpan video baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string', // embed iframe
        ]);

        Video::create($request->only('title', 'url'));

        return redirect()->route('videos.index')->with('success', 'Video created successfully.');
    }

    // Form edit video
    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    // Update video
    public function update(Request $request, Video $video)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string', // embed iframe
        ]);

        $video->update($request->only('title', 'url'));

        return redirect()->route('videos.index')->with('success', 'Video updated successfully.');
    }

    // Hapus video
    public function destroy(Video $video)
    {
        $video->delete();
        return redirect()->route('videos.index')->with('success', 'Video deleted successfully.');
    }
}
