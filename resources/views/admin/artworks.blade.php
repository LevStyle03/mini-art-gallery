<!DOCTYPE html>
<html>
<head>

<title>Data Karya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#CEC7B9;">

<div class="container mt-4">

<h3>Daftar Karya</h3>
<a href="/admin" class="btn btn-dark mb-3">Kembali</a>

<div class="row">

@foreach($artworks as $art)

<div class="col-md-3 mb-3">

<div class="card">

<img src="{{ asset('storage/'.$art->image_path) }}" 
     style="height:200px;object-fit:cover;" 
     class="card-img-top">

<div class="card-body">

<b>{{ $art->title }}</b><br>
<small>{{ $art->user->name }}</small>

</div>

</div>

</div>

@endforeach

</div>

</div>

</body>
</html>