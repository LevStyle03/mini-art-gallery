<!DOCTYPE html>
<html>
<head>

<title>Profile | Canlevart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#CEC7B9;
font-family:sans-serif;
}

/* HEADER */
.profile-header{
display:flex;
align-items:flex-start;
gap:20px;
padding:30px;
}

/* FOTO */
.profile-avatar img{
width:100px;
height:100px;
border-radius:50%;
object-fit:cover;
}

/* INFO */
.profile-info{
display:flex;
flex-direction:column;
}

.profile-name{
font-size:22px;
font-weight:bold;
}

.profile-email{
color:gray;
font-size:14px;
}

/* FORM */
.profile-form{
margin-top:10px;
max-width:250px;
}

/* GRID */
.pinterest{
column-count:4;
column-gap:15px;
padding:20px;
}

.pin{
break-inside:avoid;
margin-bottom:15px;
background:#bfb8ab;
border-radius:12px;
overflow:hidden;
}

.pin img{
width:100%;
height:300px;
object-fit:cover;
}

.pin-info{
padding:10px;
}

/* ACTION BUTTON */
.pin-actions{
display:flex;
gap:5px;
margin-top:8px;
}

.btn-sm{
font-size:12px;
padding:4px 8px;
}

/* RESPONSIVE */
@media(max-width:1000px){
.pinterest{ column-count:3; }
}

@media(max-width:700px){
.pinterest{ column-count:2; }
}

</style>

</head>

<body>

<div class="profile-header">

<div class="profile-avatar">
<img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?name='.$user->name }}">
</div>

<div class="profile-info">

<div class="profile-name">{{ $user->name }}</div>
<div class="profile-email">{{ $user->email }}</div>

@if(auth()->id() == $user->id)
<form action="/profile/update" method="POST" enctype="multipart/form-data" class="profile-form">
@csrf

<input type="file" name="avatar" class="form-control mb-2">
<input type="text" name="name" value="{{ $user->name }}" class="form-control mb-2">

<button class="btn btn-dark btn-sm w-100">Update</button>

</form>
@endif

@if(request()->has('from') && request()->from == 'admin')
<a href="/admin/users" class="btn btn-dark btn-sm mt-2">Kembali</a>
@else
<a href="/gallery" class="btn btn-dark btn-sm mt-2">Kembali</a>
@endif

</div>

</div>

<div class="pinterest">

@foreach($artworks as $art)

<div class="pin">

<img src="{{ asset('storage/'.$art->image_path) }}">

<div class="pin-info">

<b>{{ $art->title }}</b>

{{-- ✅ TOMBOL EDIT & DELETE (HANYA MILIK SENDIRI) --}}
@if(auth()->id() == $art->user_id)
<div class="pin-actions">

<a href="/artwork/edit/{{ $art->id }}" class="btn btn-warning btn-sm">Edit</a>

<form action="/artwork/delete/{{ $art->id }}" method="POST" onsubmit="return confirm('Hapus karya ini?')">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">Hapus</button>
</form>

</div>
@endif

</div>

</div>

@endforeach

</div>

</body>
</html>