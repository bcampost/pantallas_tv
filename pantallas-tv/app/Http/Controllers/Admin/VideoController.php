<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::orderBy('id', 'desc')->paginate(15);
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required','string','max:50','unique:videos,code'],
            'name' => ['required','string','max:120','unique:videos,name'],
            'file' => ['required','file','mimes:mp4','mimetypes:video/mp4','max:512000'], // ~500MB
            'is_active' => ['nullable','boolean'],
        ]);

        $file = $request->file('file');

        // nombre seguro
        $filename = Str::uuid()->toString() . '.mp4';
        $path = $file->storeAs('videos', $filename, 'public');

        Video::create([
            'code' => $data['code'],
            'name' => $data['name'],
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size_bytes' => $file->getSize() ?? 0,
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);

        return redirect()->route('admin.videos.index')->with('success', 'Video subido correctamente.');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $data = $request->validate([
            'code' => ['required','string','max:50','unique:videos,code,' . $video->id],
            'name' => ['required','string','max:120','unique:videos,name,' . $video->id],
            'file' => ['nullable','file','mimes:mp4','mimetypes:video/mp4','max:512000'],
            'is_active' => ['nullable','boolean'],
        ]);

        $update = [
            'code' => $data['code'],
            'name' => $data['name'],
            'is_active' => (bool)($data['is_active'] ?? false),
        ];

        if ($request->hasFile('file')) {
            // borrar anterior
            if ($video->path && Storage::disk('public')->exists($video->path)) {
                Storage::disk('public')->delete($video->path);
            }

            $file = $request->file('file');
            $filename = Str::uuid()->toString() . '.mp4';
            $path = $file->storeAs('videos', $filename, 'public');

            $update['path'] = $path;
            $update['original_name'] = $file->getClientOriginalName();
            $update['mime'] = $file->getClientMimeType();
            $update['size_bytes'] = $file->getSize() ?? 0;
        }

        $video->update($update);

        return redirect()->route('admin.videos.index')->with('success', 'Video actualizado correctamente.');
    }

    public function destroy(Video $video)
    {
        if ($video->path && Storage::disk('public')->exists($video->path)) {
            Storage::disk('public')->delete($video->path);
        }

        $video->delete();

        return redirect()->route('admin.videos.index')->with('success', 'Video eliminado correctamente.');
    }
}
