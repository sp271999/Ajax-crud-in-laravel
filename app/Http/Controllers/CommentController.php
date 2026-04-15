<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'post_id' => 'required|integer|exists:posts,id',
            'comment' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'post_id' => $request->post_id,
            'comment' => $request->comment,
        ]);

       return response()->json([
    'comment' => $comment->comment,
    'created_at' => $comment->created_at->diffForHumans(),
    'name' => 'Anonymous'
]);

    
    }
}
