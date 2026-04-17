<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Artwork;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{

    // ======================
    // TOGGLE LIKE (AJAX)
    // ======================
    public function toggle($id)
    {
        $user = Auth::id();

        $like = Like::where('user_id', $user)
            ->where('artwork_id', $id)
            ->first();

        if($like){
            $like->delete();
            return response()->json(['liked' => false]);
        }else{
            Like::create([
                'user_id' => $user,
                'artwork_id' => $id
            ]);
            return response()->json(['liked' => true]);
        }
    }

    // ======================
    // 🔥 KOLEKSI (LIKED ARTWORK)
    // ======================
    public function collection()
    {
        $artworks = Artwork::with(['user','likes','comments'])
            ->whereHas('likes', function($q){
                $q->where('user_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('collection', compact('artworks'));
    }

}