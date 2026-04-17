<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, $id)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'artwork_id' => $id,
            'comment' => $request->comment,
            'parent_id' => $request->parent_id // penting
        ]);

        return response()->json([
    'success' => true
    ]);
    
    }
}