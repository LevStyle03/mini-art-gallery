<!DOCTYPE html>
<html>
<head>

<title>Koleksi | Canlevart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
background:#CEC7B9;
margin:0;
font-family:sans-serif;
}

.header{
display:flex;
justify-content:space-between;
padding:20px;
}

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
aspect-ratio:3/4;
object-fit:cover;
cursor:pointer;
}

.pin-info{
padding:10px;
}

</style>

</head>

<body>

<div class="header">
<h4>Koleksi</h4>
<a href="/gallery" class="btn btn-dark">Kembali</a>
</div>

<div class="pinterest">

@foreach($artworks as $art)

<div class="pin">

<img src="{{ asset('storage/'.$art->image_path) }}">

<div class="pin-info">
<b>{{ $art->user->name }}</b><br>
{{ $art->title }}
</div>

</div>

@endforeach

</div>

</body>
</html>