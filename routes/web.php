<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('auth/login');
});

// ======================
// AUTH
// ======================
Route::get('/register',[AuthController::class,'showRegister']);
Route::post('/register',[AuthController::class,'register']);

Route::get('/login',[AuthController::class,'showLogin']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/logout',[AuthController::class,'logout']);


// ======================
// USER (LOGIN WAJIB)
// ======================
Route::middleware(['auth'])->group(function(){

    // GALLERY
    Route::get('/gallery',[ArtworkController::class,'gallery']);

    // PROFILE
    Route::get('/profile/{id}', [ProfileController::class,'show']);
    Route::post('/profile/update', [ProfileController::class,'update']);

    // UPLOAD
    Route::get('/upload',[ArtworkController::class,'create']);
    Route::post('/upload',[ArtworkController::class,'store']);

    // ======================
    // EDIT DELETE ARTWORK
    // ======================
    Route::get('/artwork/edit/{id}', [ArtworkController::class,'edit']);
    Route::post('/artwork/update/{id}', [ArtworkController::class,'update']);
    Route::delete('/artwork/delete/{id}', [ArtworkController::class,'destroy']);

    // LIKE
    Route::post('/like/{id}', [LikeController::class, 'toggle']);

    // KOLEKSI (LIKED)
    Route::get('/collection', [LikeController::class,'collection']);

    // COMMENT
    Route::post('/comment/{id}', [CommentController::class,'store']);

    // ======================
    // API COMMENT (AJAX)
    // ======================
    Route::get('/api/comments/{id}', function($id){
        return \App\Models\Comment::with(['user','replies.user'])
            ->where('artwork_id',$id)
            ->whereNull('parent_id')
            ->latest()
            ->get();
    });

    // ======================
    // 🔥 SEARCH API (BARU)
    // ======================
    Route::get('/api/search', function(Request $request){

        $q = $request->q;

        return \App\Models\Artwork::with(['user','likes','comments'])
            ->where('status','approved')
            ->where(function($query) use ($q){
                $query->where('title','like','%'.$q.'%')
                      ->orWhereHas('user', function($q2) use ($q){
                          $q2->where('name','like','%'.$q.'%');
                      });
            })
            ->latest()
            ->get();

    });

});


// ======================
// ADMIN
// ======================
Route::middleware(['auth','admin'])->group(function(){

    Route::get('/admin',[ArtworkController::class,'adminDashboard']);
    Route::get('/admin/approve/{id}',[ArtworkController::class,'approve']);
    Route::get('/admin/reject/{id}',[ArtworkController::class,'reject']);
    Route::get('/admin/users', [ProfileController::class,'allUsers']);
    Route::get('/admin/artworks', [ArtworkController::class,'allArtworks']);
    Route::delete('/admin/user/delete/{id}', [ProfileController::class,'deleteUser']);
    Route::delete('/admin/artwork/delete/{id}', [ArtworkController::class,'adminDelete']);
    

});