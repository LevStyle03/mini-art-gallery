<!DOCTYPE html>
<html>
<head>

<title>Upload Karya | Canlevart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#CEC7B9;
font-family:sans-serif;
}

/* BOX */
.upload-box{
width:500px;
margin:50px auto;
background:#d6d0c6;
padding:25px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* PREVIEW */
.preview{
width:100%;
height:250px;
background:#bfb8ab;
border-radius:10px;
display:flex;
align-items:center;
justify-content:center;
overflow:hidden;
margin-bottom:15px;
}

.preview img{
width:100%;
height:100%;
object-fit:cover;
}

</style>

</head>

<body>

<div class="upload-box">

<h4 class="mb-3">Upload Karya</h4>

<form action="/upload" method="POST" enctype="multipart/form-data">
@csrf

<!-- PREVIEW -->
<div class="preview">
    <img id="previewImage" style="display:none;">
    <span id="textPreview">Preview Gambar</span>
</div>

<!-- FILE -->
<input type="file" name="image" id="imageInput" class="form-control mb-3" required>

<!-- TITLE -->
<input type="text" name="title" class="form-control mb-2" placeholder="Judul karya" required>

<!-- DESCRIPTION -->
<textarea name="description" class="form-control mb-2" placeholder="Deskripsi karya"></textarea>

<!-- CATEGORY -->
<select name="category_id" class="form-control mb-3" required>
    <option value="">-- Pilih Kategori --</option>

    @foreach($categories as $cat)
        <option value="{{ $cat->id }}">
            {{ $cat->name }}
        </option>
    @endforeach

</select>

<!-- BUTTON -->
<div class="d-flex gap-2">
    <button class="btn btn-dark w-100">Upload</button>
    <a href="/gallery" class="btn btn-secondary w-100">Batal</a>
</div>

</form>

</div>

<!-- JS PREVIEW FIX -->
<script>

document.getElementById("imageInput").addEventListener("change", function(e){

    let file = e.target.files[0];
    if(!file) return;

    let reader = new FileReader();

    reader.onload = function(event){

        let img = document.getElementById("previewImage");
        let text = document.getElementById("textPreview");

        img.src = event.target.result;
        img.style.display = "block";
        text.style.display = "none";
    }

    reader.readAsDataURL(file);

});

</script>

</body>
</html>