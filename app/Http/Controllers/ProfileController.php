<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{

    // ======================
    // 🔥 SHOW PROFILE (USER & ORANG LAIN)
    // ======================
    public function show($id)
    {
        $user = User::findOrFail($id);

        // 🔥 BEDAKAN OWNER DAN ORANG LAIN
        if(Auth::check() && Auth::id() == $user->id){

            // OWNER: lihat approved + pending
            $artworks = $user->artworks()
                ->with(['likes','comments'])
                ->whereIn('status', ['approved','pending'])
                ->latest()
                ->get();

        }else{

            // ORANG LAIN: hanya approved
            $artworks = $user->artworks()
                ->with(['likes','comments'])
                ->where('status', 'approved')
                ->latest()
                ->get();
        }

        return view('profile', compact('user','artworks'));
    }

    // ======================
    // 🔥 UPDATE PROFILE (HANYA USER SENDIRI)
    // ======================
    public function update(Request $request)
    {
        $user = Auth::user();

        // VALIDASI
        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048'
        ]);

        // UPDATE AVATAR
        if($request->hasFile('avatar')){

            // hapus avatar lama kalau ada
            if($user->avatar){
                Storage::delete('public/'.$user->avatar);
            }

            $path = $request->file('avatar')->store('avatars','public');
            $user->avatar = $path;
        }

        // UPDATE NAMA
        $user->name = $request->name;

        $user->save();

        return back();
    }

    // ======================
    // 🔥 ADMIN: LIHAT SEMUA USER
    // ======================
    public function allUsers()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    // ======================
    // 🔥 ADMIN: HAPUS USER
    // ======================
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // ❌ cegah hapus diri sendiri
        if($user->id == Auth::id()){
            return back()->with('error','Tidak bisa hapus akun sendiri');
        }

        // 🔥 hapus semua karya user
        foreach($user->artworks as $art){

            if($art->image_path){
                Storage::delete('public/'.$art->image_path);
            }

            $art->delete();
        }

        // 🔥 hapus avatar
        if($user->avatar){
            Storage::delete('public/'.$user->avatar);
        }

        $user->delete();

        return back()->with('success','User berhasil dihapus');
    }

}