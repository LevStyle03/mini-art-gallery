<!DOCTYPE html>
<html>
<head>
<title>Edit Karya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#CEC7B9;">

<div class="container mt-5">

<h3>Edit Karya</h3>

<form action="/artwork/update/{{ $art->id }}" method="POST" enctype="multipart/form-data">
@csrf

<!-- TITLE -->
<input type="text" name="title" value="{{ $art->title }}" class="form-control mb-2">

<!-- DESCRIPTION -->
<textarea name="description" class="form-control mb-2">{{ $art->description }}</textarea>

<!-- ✅ CATEGORY (INI YANG PENTING) -->
<select name="category_id" class="form-control mb-2" required>
    <option value="">-- Pilih Kategori --</option>

    @foreach(\App\Models\Category::all() as $cat)
        <option value="{{ $cat->id }}"
            {{ $art->category_id == $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
        </option>
    @endforeach
</select>

<!-- IMAGE LAMA -->
<img src="{{ asset('storage/'.$art->image_path) }}" width="200" class="mb-2">

<!-- UPLOAD BARU -->
<input type="file" name="image" class="form-control mb-3">

<button class="btn btn-dark">Update</button>

</form>

</div>

</body>
</html>