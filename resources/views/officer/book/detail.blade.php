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
    color:white;
    text-align:center;
    margin-top:30px;
}

label{
    display:block;
    margin-top:10px;
}

input, textarea{
    width:100%;
    padding:10px;
    border-radius:10px;
    border:none;
    margin-top:5px;
}

input[readonly],
textarea[readonly]{
    background:#ffffff;
}

.row{
    display:flex;
    gap:20px;
}

.cover-preview{
    width:150px;
    margin-top:10px;
    object-fit:cover;
    border-radius:8px;
}

.description-box{
    margin-top:20px;
}

.buttons{
    display:flex;
    justify-content:center;
    gap:15px;
    margin-top:25px;
}

button{
    padding:10px 30px;
    background:#C3D1EB;
    border:none;
    color:white;
    cursor:pointer;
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
    z-index:9999; /* TAMBAHAN */
}

.container{
    width:900px;
    margin:40px auto;
    background:#181B21;
    padding:40px;
    border-radius:30px;
    position:relative; /* TAMBAHAN */
    z-index:1; /* TAMBAHAN */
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
    background:#9a5c57;
    color:white;
    border:none;
    cursor:pointer;
}
</style>
</head>

<body>
<div class="snow"></div>
<h2 id="pageTitle">Detail</h2>

<div class="container">

<form id="updateForm"
      action="{{ route('officer.book.update',$book->id) }}"
      method="POST">
@csrf
@method('PUT')

<div class="row">
<div style="flex:2">

<label>Title</label>
<input name="title" value="{{ $book->title }}" readonly>

<label>Writer</label>
<input name="writer" value="{{ $book->writer }}" readonly>

<label>Publisher</label>
<input name="publisher" value="{{ $book->publisher }}" readonly>

<label>Category</label>
<input value="{{ $book->category->name ?? '-' }}" readonly>

<label>Year Of Publication</label>
<input name="year" value="{{ $book->year }}" readonly>

<div class="row" style="margin-top:10px;">
<div style="flex:1;">
<label>ISBN</label>
<input name="isbn" value="{{ $book->isbn }}" readonly>
</div>

<div style="flex:1; margin-left:20px;">
<label>Stock</label>
<input name="stock" type="number" value="{{ $book->stock }}" readonly>
</div>
</div>

</div>

<div style="flex:1; margin-left:60px;">
<label>Cover</label>

@php
    $coverPath = null;

    if ($book->cover) {
        if (str_starts_with($book->cover, 'covers/')) {
            $coverPath = asset('storage/'.$book->cover);
        } else {
            $coverPath = asset('storage/covers/'.$book->cover);
        }
    }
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
<textarea name="description" rows="5" readonly>{{ $book->description }}</textarea>
</div>

<div class="buttons">
    <button type="button" onclick="enableEdit()">Edit</button>
    <button type="submit">Save</button>
</form>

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
function enableEdit(){
    document.getElementById("pageTitle").innerText = "Edit Data";
    document.querySelectorAll("#updateForm input, #updateForm textarea")
        .forEach(el => el.removeAttribute("readonly"));
}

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