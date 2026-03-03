<!DOCTYPE html>
<html>
<head>
<title>Book Detail</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#444A54;
}
.snow {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    background-image: 
        radial-gradient(white 2px, transparent 2px),
        radial-gradient(white 3px, transparent 3px),
        radial-gradient(white 1px, transparent 1px);
    background-size: 200px 200px, 300px 300px, 150px 150px;
    animation: snowMove 25s linear infinite;
    opacity: 0.6;
    z-index: 9999;
}

@keyframes snowMove {
    from { background-position: 0 0, 0 0, 0 0; }
    to { background-position: 0 1000px, 0 800px, 0 600px; }
}
.container{
    width:900px;
    margin:40px auto;
    background:#181B21;
    padding:40px;
    border-radius:30px;
}

h2{
    color:#ffffff;
    text-align:center;
    margin-top:30px;
}

label{
    display:block;
    margin-top:10px;
    color:#fff9eb;
    font-weight:600;
}

input, textarea{
    width:100%;
    padding:10px;
    border-radius:10px;
    border:none;
    margin-top:5px;
    background:#ffffff;
}

.row{
    display:flex;
}

.cover-preview{
    width:180px;
    margin-top:10px;
    object-fit:cover;
    border-radius:10px;
}

.description-box{
    margin-top:20px;
}

.buttons{
    display:flex;
    justify-content:center;
    gap:20px;
    margin-top:30px;
}

button{
    padding:10px 30px;
    background:#C3D1EB;
    border:none;
    color:black;
    cursor:pointer;
    border-radius:8px;
}

button:hover{
    opacity:0.9;
}

/* DELETE POPUP */
.popup-delete{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    display:none;
    align-items:center;
    justify-content:center;
}

.popup-box{
    background:#e6e6e6;
    padding:40px 80px;
    text-align:center;
    border-radius:10px;
}

.popup-buttons{
    margin-top:20px;
    display:flex;
    justify-content:center;
    gap:20px;
}

.popup-buttons button{
    padding:8px 25px;
}
</style>
</head>

<body>
<div class="snow"></div>
<h2>Detail Book</h2>

<div class="container">

<div class="row">
<div style="flex:2;">

<label>Title</label>
<input value="{{ $book->title }}" readonly>

<label>Writer</label>
<input value="{{ $book->writer }}" readonly>

<label>Publisher</label>
<input value="{{ $book->publisher }}" readonly>

<label>Category</label>
<input value="{{ $book->category->name ?? '-' }}" readonly>

<label>Year Of Publication</label>
<input value="{{ $book->year }}" readonly>

<div class="row" style="margin-top:15px;">
    <div style="flex:1;">
        <label>ISBN</label>
        <input value="{{ $book->isbn }}" readonly>
    </div>

    <div style="flex:1; margin-left:40px;">
        <label>Stock</label>
        <input type="number" value="{{ $book->stock }}" readonly>
    </div>
</div>

</div>

<div style="flex:1; margin-left:60px;">
<label>Cover</label>

@php
    $coverPath = $book->cover ? asset('storage/'.$book->cover) : null;
@endphp

@if($coverPath)
    <img src="{{ $coverPath }}" class="cover-preview">
@else
    <p>No cover available</p>
@endif

</div>
</div>

<div class="description-box">
<label>Description</label>
<textarea rows="5" readonly>{{ $book->description }}</textarea>
</div>

<div class="buttons">

<a href="{{ route('officer.book.edit', $book->id) }}">
    <button type="button">Edit</button>
</a>

<form id="deleteForm"
      action="{{ route('officer.book.destroy',$book->id) }}"
      method="POST">
    @csrf
    @method('DELETE')
    <button type="button" onclick="openDeletePopup()">Delete</button>
</form>

</div>

</div>

<!-- POPUP DELETE -->
<div id="deletePopup" class="popup-delete">
    <div class="popup-box">
        <p>Are you sure want to delete the data?</p>
        <div class="popup-buttons">
            <button onclick="submitDelete()">Yes</button>
            <button onclick="closeDeletePopup()">No</button>
        </div>
    </div>
</div>

<script>
function openDeletePopup(){
    document.getElementById('deletePopup').style.display = 'flex';
}

function closeDeletePopup(){
    document.getElementById('deletePopup').style.display = 'none';
}

function submitDelete(){
    document.getElementById('deleteForm').submit();
}
</script>

</body>
</html>