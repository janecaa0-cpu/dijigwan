<!DOCTYPE html>
<html>
<head>
<title>Book Detail</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#C3D1EB;
}

/* ❄ SNOW EFFECT */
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

/* CONTAINER */
.container{
    width:900px;
    margin:40px auto;
    background:#181B21;
    padding:40px;
    border-radius:30px;
}

/* TITLE */
h2{
    color:black;
    text-align:center;
    margin-top:30px;
}

/* LABEL */
label{
    display:block;
    margin-top:15px;
    color:#ffffff;
    font-weight:500;
}

/* INPUT & TEXTAREA */
input,
textarea,
select{
    width:100%;
    padding:10px;
    border-radius:10px;
    border:none;
    margin-top:5px;
    background:#ffffff;
    color:#000000;
    font-size:14px;
}

input[readonly],
textarea[readonly],
select:disabled{
    background:#ffffff;
    color:#000000;
}

input:focus,
textarea:focus,
select:focus{
    outline:none;
}

/* ROW */
.row{
    display:flex;
    gap:20px;
}

/* COVER */
.cover-preview{
    width:150px;
    margin-top:10px;
    object-fit:cover;
    border-radius:8px;
}

/* DESCRIPTION */
.description-box{
    margin-top:20px;
}

textarea{
    line-height:1.6;
}

/* BUTTONS */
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
    color:black;
    cursor:pointer;
    border-radius:8px;
    transition:0.2s;
}

button:hover{
    background:#b3c4e6;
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
    color:black;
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
    border-radius:6px;
}
</style>
</head>

<body>

<div class="snow"></div>

<h2 id="pageTitle">Detail</h2>

<div class="container">

<form action="{{ route('admin.book.update',$book->id) }}" method="POST">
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

<!-- ✅ CATEGORY DITAMBAHKAN DI SINI -->
<label>Category</label>
<select name="category_id" disabled>
    @foreach($categories as $category)
        <option value="{{ $category->id }}"
            {{ $book->category_id == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
    @endforeach
</select>

<label>Year Of Publication</label>
<input name="year" value="{{ $book->year }}" readonly>

<div class="row" style="margin-top:10px; gap:40px;">
<div style="flex:1;">
<label>ISBN</label>
<input name="isbn" value="{{ $book->isbn }}" readonly>
</div>

<div style="flex:1;">
<label>Stock</label>
<input name="stock" type="number" value="{{ $book->stock }}" readonly>
</div>
</div>

</div>

<div style="flex:1; margin-left:40px;">
<label>Cover</label>

@if($book->cover)
<img src="{{ asset('storage/' . $book->cover) }}" class="cover-preview">
@else
<p style="color:white;">No cover available</p>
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
      action="{{ route('admin.book.destroy',$book->id) }}"
      method="POST">
@csrf
@method('DELETE')

<button type="button" onclick="openDeletePopup()">Delete</button>
</form>

</div>
</div>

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

    document.querySelectorAll("input, textarea").forEach(el => {
        el.removeAttribute("readonly");
    });

    document.querySelectorAll("select").forEach(el => {
        el.removeAttribute("disabled");
    });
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