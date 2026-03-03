<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#444A54;
}

h2{
    color:white;
    text-align:center;
    margin-top:30px;
}

.container{
    width:900px;
    margin:20px auto 60px;
    background:#181B21;
    padding:40px;
    border-radius:30px;
}

label{
    display:block;
    margin-top:10px;
}

input, textarea, select{
    width:100%;
    padding:10px;
    border-radius:10px;
    border:none;
    margin-top:5px;
}

textarea{
    resize:none;
}

.row{
    display:flex;
    gap:30px;
}

.cover-preview{
    width:150px;
    margin-top:15px;
}

.upload-btn{
    margin-top:5px;
}

.description-box{
    margin-top:20px;
}

.buttons{
    display:flex;
    justify-content:center;
    gap:40px;
    margin-top:25px;
}

button{
    padding:10px 40px;
    background:#e6e6e6;
    border:none;
    cursor:pointer;
}

/* ===================== */
/* MODAL STYLE */
/* ===================== */

.modal-overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    display:flex;
    justify-content:center;
    align-items:center;
    opacity:0;
    visibility:hidden;
    transition:0.3s ease;
}

.modal-overlay.active{
    opacity:1;
    visibility:visible;
}

.modal-box{
    background:white;
    padding:30px 50px;
    text-align:center;
    border-radius:5px;
    transform:scale(0.8);
    transition:0.3s ease;
}

.modal-overlay.active .modal-box{
    transform:scale(1);
}

.modal-buttons{
    margin-top:20px;
    display:flex;
    justify-content:center;
    gap:20px;
}

.modal-buttons button{
    background:#9a5c57;
    color:white;
}
</style>
</head>

<body>
<div class="snow"></div>
<h2>Edit Data</h2>

<div class="container">

<form action="{{ route('officer.book.update',$book->id) }}"
      method="POST"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row">

<div style="flex:2">

<label>Title</label>
<input type="text" name="title" value="{{ $book->title }}" required>

<label>Writer</label>
<input type="text" name="writer" value="{{ $book->writer }}" required>

<label>Publisher</label>
<input type="text" name="publisher" value="{{ $book->publisher }}" required>

<!-- CATEGORY FIX -->
<label>Category</label>
<select name="category_id" required>
    <option value="">-- Choose Category --</option>
    @foreach($categories as $category)
        <option value="{{ $category->id }}"
            {{ $book->category_id == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
    @endforeach
</select>

<label>Year Of Publication</label>
<input type="number" name="year" value="{{ $book->year }}" required>

<div class="row" style="margin-top:10px;">
<div style="flex:1;">
<label>ISBN</label>
<input type="text" name="isbn" value="{{ $book->isbn }}" required>
</div>

<div style="flex:1;">
<label>Stock</label>
<input type="number" name="stock" value="{{ $book->stock }}" required>
</div>
</div>

</div>

<div style="flex:1;">
<label>Cover</label>
<input type="file" name="cover" class="upload-btn">

@if($book->cover_url)
<img src="{{ $book->cover_url }}" class="cover-preview">
@endif

</div>

</div>

<div class="description-box">
<label>Description</label>
<textarea name="description" rows="5" required>{{ $book->description }}</textarea>
</div>

<div class="buttons">
<button type="submit">Save</button>
<button type="button" onclick="openModal()">Remove</button>
</div>

</form>

</div>

<!-- ===================== -->
<!-- MODAL -->
<!-- ===================== -->

<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <p>Are you sure you want to delete this book?</p>

        <div class="modal-buttons">
            <form action="{{ route('officer.book.destroy',$book->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Yes</button>
            </form>

            <button onclick="closeModal()">No</button>
        </div>
    </div>
</div>

<script>
function openModal(){
    document.getElementById('deleteModal').classList.add('active');
}

function closeModal(){
    document.getElementById('deleteModal').classList.remove('active');
}
</script>

</body>
</html>