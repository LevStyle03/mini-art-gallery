<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard | Canlevart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
background:#CEC7B9;
font-family:sans-serif;
}

/* HEADER */
.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 40px;
}

.title{
font-size:22px;
font-weight:bold;
}

.logout{
background:#3c4a5e;
color:white;
padding:6px 20px;
border-radius:20px;
text-decoration:none;
}

/* GRID */
.grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
gap:20px;
padding:20px;
}

/* CARD */
.card-custom{
background:#bfb8ab;
border-radius:12px;
overflow:hidden;
transition:0.3s;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.card-custom:hover{
transform:translateY(-5px);
}

/* IMAGE */
.card-img{
width:100%;
height:200px;
object-fit:cover;
}

/* CONTENT */
.card-body{
padding:15px;
}

.card-title{
font-weight:bold;
font-size:16px;
}

.card-desc{
font-size:13px;
color:#333;
height:40px;
overflow:hidden;
}

/* USER */
.user{
font-size:12px;
color:#555;
margin-bottom:5px;
}

/* ACTION */
.actions{
display:flex;
justify-content:space-between;
margin-top:10px;
}

.btn-approve{
background:#27ae60;
color:white;
border:none;
padding:5px 12px;
border-radius:20px;
font-size:13px;
}

.btn-reject{
background:#e74c3c;
color:white;
border:none;
padding:5px 12px;
border-radius:20px;
font-size:13px;
}

/* EMPTY */
.empty{
text-align:center;
margin-top:100px;
color:#555;
}

/* STAT */
.stat-box{
background:#bfb8ab;
padding:15px;
border-radius:10px;
text-align:center;
box-shadow:0 4px 8px rgba(0,0,0,0.1);
}

.stat-box h4{
margin:5px 0 0;
font-weight:bold;
}

.pending{ background:#f1c40f; }
.approved{ background:#2ecc71; }
.rejected{ background:#e74c3c; }

</style>

</head>

<body>

<!-- HEADER -->
<div class="header">

<div class="title">
<i class="fa-solid fa-shield-halved"></i> Admin Dashboard
</div>

<a href="/logout" class="logout">Logout</a>

</div>

<!-- STATISTIK -->
<div style="padding:0 40px; margin-bottom:20px;">

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:15px;">

<a href="/admin/users" style="text-decoration:none;color:black;">
<div class="stat-box">
<div>Total User</div>
<h4>{{ $totalUsers }}</h4>
</div>
</a>

<a href="/admin/artworks" style="text-decoration:none;color:black;">
<div class="stat-box">
<div>Total Karya</div>
<h4>{{ $totalArtworks }}</h4>
</div>
</a>

<div class="stat-box pending">
<div>Pending</div>
<h4>{{ $pending }}</h4>
</div>

<div class="stat-box approved">
<div>Approved</div>
<h4>{{ $approved }}</h4>
</div>

<div class="stat-box rejected">
<div>Rejected</div>
<h4>{{ $rejected }}</h4>
</div>

</div>

</div>

<!-- CONTENT -->
<div class="grid">

@if($artworks->count() > 0)

@foreach($artworks as $art)

<div class="card-custom">

<img src="{{ asset('storage/'.$art->image_path) }}" class="card-img">

<div class="card-body">

<div class="user">
<i class="fa-regular fa-user"></i> {{ $art->user->name ?? 'User' }}
</div>

<div class="card-title">{{ $art->title }}</div>

<div class="card-desc">
{{ $art->description }}
</div>

<div class="actions">

<a href="/admin/approve/{{ $art->id }}" class="btn-approve">
<i class="fa-solid fa-check"></i> Approve
</a>

<a href="/admin/reject/{{ $art->id }}" class="btn-reject">
<i class="fa-solid fa-xmark"></i> Reject
</a>

</div>

</div>

</div>

@endforeach

@else

<div class="empty">
<i class="fa-regular fa-face-smile"></i><br><br>
Tidak ada karya yang menungu
</div>

@endif

</div>

</body>
</html>