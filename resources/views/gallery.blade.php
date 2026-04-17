<!DOCTYPE html>
<html>
<head>

<title>Gallery | Canlevart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
background:#CEC7B9;
margin:0;
font-family:sans-serif;
}

.navbar{
display:flex;
justify-content:space-between;
padding:15px 40px;
}

.logout{
background:#3c4a5e;
color:white;
padding:6px 20px;
border-radius:30px;
text-decoration:none;
}

.container-main{ display:flex; }

.sidebar{
width:80px;
display:flex;
flex-direction:column;
align-items:center;
gap:25px;
padding-top:40px;
}

.upload-btn{
width:50px;
height:50px;
border-radius:50%;
background:#3c4a5e;
color:white;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
}

.content{
flex:1;
padding:20px;
height:90vh;
overflow-y:auto;
}

.search{
background:#bfb8ab;
border-radius:30px;
padding:10px 20px;
margin-bottom:20px;
}

.search input{
border:none;
background:transparent;
width:100%;
outline:none;
}

/* GRID */
.pinterest{
column-count:4;
column-gap:15px;
}

.pin{
break-inside:avoid;
margin-bottom:15px;
background:#bfb8ab;
border-radius:12px;
overflow:hidden;
}

.pin-img{
width:100%;
aspect-ratio:3/4;
object-fit:cover;
cursor:pointer;
}

.pin-info{ padding:10px; }

.pin-actions{
display:flex;
gap:10px;
margin-top:8px;
align-items:center;
}

.like-btn{
border:none;
background:white;
padding:5px 10px;
border-radius:20px;
display:flex;
align-items:center;
gap:5px;
cursor:pointer;
}

.liked{ color:#e74c3c; }

.comment-box{
display:flex;
align-items:center;
gap:6px;
background:white;
padding:5px 10px;
border-radius:20px;
cursor:pointer;
}

/* DETAIL */
.detail-modal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.7);
z-index:999;
justify-content:center;
align-items:center;
}

.detail-box{
width:800px;
background:white;
border-radius:10px;
display:flex;
overflow:hidden;
}

.detail-img{
width:50%;
object-fit:cover;
}

.detail-content{
padding:20px;
width:50%;
}

/* COMMENT */
.comment-modal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:#0e0a0287;
z-index:999;
justify-content:center;
align-items:center;
}

.comment-container{
width:500px;
height:85%;
background:#d6d0c6;
border-radius:15px;
display:flex;
flex-direction:column;
overflow:hidden;
}

.comment-header{
padding:15px;
border-bottom:1px solid #999;
}

.comment-list-full{
flex:1;
overflow-y:auto;
padding:15px;
}

.comment-item{
display:flex;
gap:10px;
margin-bottom:15px;
}

.avatar{
width:35px;
height:35px;
border-radius:50%;
object-fit:cover;
}

.comment-input-full{
display:flex;
padding:10px;
border-top:1px solid #999;
}

.comment-input-full input{
flex:1;
border:none;
background:transparent;
}

</style>

</head>

<body>

<!-- CSRF -->
<form>@csrf</form>

<div class="navbar">
<img src="images/logo.png" width="76">
<a href="/logout" class="logout">Logout</a>
</div>

<div class="container-main">

<!-- SIDEBAR -->
<div class="sidebar">

<a href="/profile/{{ auth()->id() }}">
<img src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.auth()->user()->name }}" 
style="width:40px;height:40px;border-radius:50%;">
</a>

<a href="/upload" class="upload-btn">
<i class="fa-solid fa-plus"></i>
</a>

<a href="/collection" class="upload-btn" style="background:#e74c3c;">
<i class="fa-solid fa-heart"></i>
</a>

</div>

<div class="content">

<div class="search">
<input placeholder="Cari...">
</div>

<div class="pinterest">

@foreach($artworks as $art)

<div class="pin">

<img src="{{ asset('storage/'.$art->image_path) }}" 
class="pin-img"
onclick="openDetail(
'{{ asset('storage/'.$art->image_path) }}',
`{{ $art->title }}`,
`{{ $art->description }}`,
`{{ $art->user->name }}`
)">

<div class="pin-info">

<a href="/profile/{{ $art->user->id }}" style="color:black;text-decoration:none;">
<b>{{ $art->user->name }}</b>
</a><br>

{{ $art->title }}

<div class="pin-actions">

<button class="like-btn" onclick="event.stopPropagation(); toggleLike({{ $art->id }}, this)">

@if($art->likes->where('user_id', auth()->id())->count())
<i class="fa-solid fa-heart liked"></i>
@else
<i class="fa-regular fa-heart"></i>
@endif

<span>{{ $art->likes->count() }}</span>

</button>

<div class="comment-box" onclick="event.stopPropagation(); openComment({{ $art->id }})">
<i class="fa-regular fa-comment"></i>
<span>{{ $art->comments->count() }}</span>
</div>

</div>

</div>

</div>

@endforeach

</div>

</div>

</div>

<!-- DETAIL -->
<div id="detailModal" class="detail-modal">
<div class="detail-box">

<img id="detailImg" class="detail-img">

<div class="detail-content">
<span style="float:right;" class="close-btn"onclick="closeDetail()">✖</span>
<h5 id="detailUser"></h5>
<h4 id="detailTitle"></h4>
<p id="detailDesc"></p>
</div>

</div>
</div>

<!-- COMMENT -->
<div id="commentModal" class="comment-modal">

<div class="comment-container">

<div class="comment-header">
<span onclick="closeComment()" style="cursor:pointer;">←</span>
<b>Komentar</b>
</div>

<div id="commentList" class="comment-list-full"></div>

<form id="commentForm">
@csrf
<div class="comment-input-full">
<input name="comment" placeholder="Tambahkan komentar...">
<button>Kirim</button>
</div>
</form>

</div>

</div>

<script>

let currentPost = null;
let replyTo = null;

/* DETAIL */
function openDetail(img,title,desc,user){
document.getElementById("detailModal").style.display="flex";
detailImg.src=img;
detailTitle.innerText=title;
detailDesc.innerText=desc;
detailUser.innerText=user;
}
function closeDetail(){
document.getElementById("detailModal").style.display="none";
}

/* COMMENT */
function openComment(id){
currentPost=id;
document.getElementById("commentModal").style.display="flex";
loadComments();
}
function closeComment(){
document.getElementById("commentModal").style.display="none";
}

function renderComments(comments,level=0){
let html='';
comments.forEach(c=>{
let avatar=c.user.avatar?'/storage/'+c.user.avatar:'https://ui-avatars.com/api/?name='+c.user.name;
html+=`
<div class="comment-item" style="margin-left:${level*25}px">
<img src="${avatar}" class="avatar">
<div>
<b>${c.user.name}</b><br>
${c.comment}
<div onclick="setReply(${c.id},'${c.user.name}')" style="font-size:12px;cursor:pointer;">Balas</div>
</div>
</div>`;
if(c.replies) html+=renderComments(c.replies,level+1);
});
return html;
}

function loadComments(){
fetch('/api/comments/'+currentPost)
.then(res=>res.json())
.then(data=>{
commentList.innerHTML=renderComments(data);
});
}

function setReply(id,name){
replyTo=id;
document.querySelector('input[name="comment"]').placeholder="Balas ke "+name;
}

document.getElementById("commentForm").addEventListener("submit",function(e){
e.preventDefault();

let input=document.querySelector('input[name="comment"]');
let token=document.querySelector('input[name="_token"]').value;

fetch('/comment/'+currentPost,{
method:'POST',
headers:{
'Content-Type':'application/json',
'X-CSRF-TOKEN':token
},
body:JSON.stringify({
comment:input.value,
parent_id:replyTo
})
}).then(()=>{
input.value='';
replyTo=null;
loadComments();
});
});

/* LIKE */
function toggleLike(id,btn){

let icon=btn.querySelector('i');
let count=btn.querySelector('span');
let token=document.querySelector('input[name="_token"]').value;

fetch('/like/'+id,{
method:'POST',
headers:{'X-CSRF-TOKEN':token}
})
.then(res=>res.json())
.then(data=>{
if(data.liked){
icon.classList.add('fa-solid','liked');
icon.classList.remove('fa-regular');
count.innerText=parseInt(count.innerText)+1;
}else{
icon.classList.remove('fa-solid','liked');
icon.classList.add('fa-regular');
count.innerText=parseInt(count.innerText)-1;
}
});
}

</script>

</body>
</html>