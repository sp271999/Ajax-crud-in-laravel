<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostFile;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use ZipArchive;



class PostsController extends Controller
{
    public function index()
    {
        return view('posts.index');
    }

    public function list(): JsonResponse
    {
        return response()->json(
            Post::with('files')->orderByDesc('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
{
    $request->validate([
        'title' => 'required|string|max:255',
        'body'  => 'nullable|string',
        'files.*' => 'nullable|file|max:51200'
    ]);

    $post = Post::create($request->only('title', 'body'));

    // Save files
    if ($request->hasFile('files')) {
        foreach ($request->file('files') as $file) {

            // original file name
            $originalName = $file->getClientOriginalName();

            // store file in storage/app/public/posts with original name
            $path = $file->storeAs('posts', $originalName, 'public');  
            // $path value = "posts/filename.png"

            // save DB record
            PostFile::create([
                'post_id'      => $post->id,
                'original_name'=> $originalName,
                'filename'      => $originalName,
                'filename'     => $path,
               
            ]);
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Post created',
        'post' => $post->load('files')
    ]);
}


    public function show(Post $post): JsonResponse
    {
        return response()->json($post->load('files'));
    }

    public function viewPost($id)
{
    $post = Post::with(['files', 'comments'])->findOrFail($id);
    return view('posts.view', compact('post'));
}



     public function update(Request $request, Post $post): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'nullable|string',
            'files.*' => 'nullable|file|max:51200'
        ]);

        $post->update($request->only('title', 'body'));

        if ($request->hasFile('files')) {
        foreach ($request->file('files') as $file) {

            // original file name
            $originalName = $file->getClientOriginalName();

            // store file in storage/app/public/posts with original name
            $path = $file->storeAs('posts', $originalName, 'public');  
            // $path value = "posts/filename.png"

            // save DB record
            PostFile::create([
                'post_id'      => $post->id,
                'original_name'=> $originalName,
                'filename'      => $originalName,
                'filename'     => $path,
               
            ]);
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Post created',
        'post' => $post->load('files')
    ]);
}


    public function destroy(Post $post): JsonResponse
    {
        foreach ($post->files as $f) {
            Storage::disk('public')->delete('posts/' . $f->filename);
        }

        $post->delete();

        return response()->json(['success' => true]);
    }

  

    


    public function downloadFile(PostFile $file)
    {
        $path = storage_path('app/public/posts/' . $file->filename);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path, $file->original_name);
    }

 

public function downloadAll($id)
{
    $post = Post::with('files')->findOrFail($id);

   if ($post->files->isEmpty()) {
    return back()->with('error', 'No files found for this post.');
}


    // Zip file name
    $zipFileName = 'post_'.$post->id.'_files.zip';

    // Temporary location (storage/app)
    $zipPath = storage_path('app/' . $zipFileName);

    $zip = new ZipArchive;
    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {

        foreach ($post->files as $file) {
            $filePath = storage_path('app/public/posts/' . $file->filename);

            if (file_exists($filePath)) {
                // Store inside ZIP using original file name
                $zip->addFile($filePath, $file->original_name);
            }
        }
        $zip->close();
    } else {
        return back()->with('error', 'Could not create zip file.');
    }

    // Download ZIP & delete after sending
    return response()->download($zipPath)->deleteFileAfterSend(true);
}







    public function deleteMultiplePosts(Request $request)
{
    $ids = $request->ids;

    if (!$ids || !is_array($ids)) {
        return response()->json(['error' => 'No posts selected'], 400);
    }

    $posts = Post::whereIn('id', $ids)->get();

    if ($posts->isEmpty()) {
        return response()->json(['error' => 'Posts not found'], 404);
    }

    // Delete files from storage and DB
    foreach ($posts as $post) {
        foreach ($post->files as $file) {

            $path = 'posts/' . $file->filename;

            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            $file->delete();
        }

        $post->delete();
    }

    return response()->json(['success' => 'Selected posts deleted successfully']);
}

public function deleteFile(PostFile $file)
{
    $path = 'posts/' . $file->filename;

    if (Storage::disk('public')->exists($path)) {
        Storage::disk('public')->delete($path);
    }

    $file->delete();

    return response()->json(['success' => true, 'message' => 'File deleted']);
}


}
