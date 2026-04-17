<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Artwork;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ArtworkController extends Controller
{

    // ======================
    // GALLERY
    // ======================
    public function gallery()
    {
        $artworks = Artwork::with(['user','likes','comments'])
            ->where('status','approved')
            ->latest()
            ->get();

        return view('gallery', compact('artworks'));
    }

    // ======================
    // DETAIL KARYA (NEW 🔥)
    // ======================
    public function show($id)
    {
        $art = Artwork::with(['user','likes','comments.user'])
            ->findOrFail($id);

        return view('artworks.show', compact('art'));
    }

    // ======================
    // FORM UPLOAD
    // ======================
    public function create()
    {
        $categories = Category::all();
        return view('artworks.upload', compact('categories'));
    }

    // ======================
    // SIMPAN
    // ======================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image'
        ]);

        $path = $request->file('image')->store('artworks','public');

        Artwork::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'image_path' => $path,
            'status' => 'pending'
        ]);

        return redirect('/gallery');
    }

    // ======================
    // EDIT
    // ======================
    public function edit($id)
    {
        $art = Artwork::findOrFail($id);

        if($art->user_id != Auth::id()){
            abort(403);
        }

        return view('artworks.edit', compact('art'));
    }

    // ======================
    // UPDATE
    // ======================
    public function update(Request $request, $id)
    {
        $art = Artwork::findOrFail($id);

        if($art->user_id != Auth::id()){
            abort(403);
        }

        $request->validate([
            'title' => 'required'
        ]);

        $art->title = $request->title;
        $art->description = $request->description;
        $art->category_id = $request->category_id;

        if($request->hasFile('image')){
            
            if($art->image_path){
                Storage::delete('public/'.$art->image_path);
            }

            $path = $request->file('image')->store('artworks','public');
            $art->image_path = $path;
        }

        $art->save();

        return redirect('/profile/'.$art->user_id);
    }

    // ======================
    // DELETE
    // ======================
    public function destroy($id)
    {
        $art = Artwork::findOrFail($id);

        if($art->user_id != Auth::id()){
            abort(403);
        }

        if($art->image_path){
            Storage::delete('public/'.$art->image_path);
        }

        $art->delete();

        return back();
    }

    // ======================
    // ADMIN DASHBOARD
    // ======================
    public function adminDashboard()
    {
        $artworks = Artwork::with('user')
            ->where('status','pending')
            ->latest()
            ->get();

        $totalUsers = \App\Models\User::count();
        $totalArtworks = Artwork::count();
        $pending = Artwork::where('status','pending')->count();
        $approved = Artwork::where('status','approved')->count();
        $rejected = Artwork::where('status','rejected')->count();

        return view('admin.dashboard', compact(
            'artworks',
            'totalUsers',
            'totalArtworks',
            'pending',
            'approved',
            'rejected'
        ));
    }

    // ======================
    // APPROVE
    // ======================
    public function approve($id)
    {
        $art = Artwork::findOrFail($id);
        $art->status = 'approved';
        $art->save();

        return redirect('/admin');
    }

    // ======================
    // REJECT
    // ======================
    public function reject($id)
    {
        $art = Artwork::findOrFail($id);
        $art->status = 'rejected';
        $art->save();

        return redirect('/admin');
    }

    // ======================
    // ADMIN LIHAT SEMUA
    // ======================
    public function allArtworks()
    {
        $artworks = Artwork::with('user')->latest()->get();
        return view('admin.artworks', compact('artworks'));
    }

}