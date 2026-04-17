<!DOCTYPE html>
<html>
<head>

<title>Data User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#CEC7B9;">

<div class="container mt-4">

<h3>Daftar User</h3>
<a href="/admin" class="btn btn-dark mb-3">Kembali</a>

<table class="table table-bordered bg-white">
<tr>
<th>Nama</th>
<th>Email</th>
<th>Aksi</th>
</tr>

@foreach($users as $user)
<tr>

<td>
<a href="/profile/{{ $user->id }}?from=admin">
{{ $user->name }}
</a>
</td>

<td>{{ $user->email }}</td>

<td>

<form action="/admin/user/delete/{{ $user->id }}" method="POST">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">Hapus</button>
</form>

</td>

</tr>
@endforeach

</table>

</div>

</body>
</html>