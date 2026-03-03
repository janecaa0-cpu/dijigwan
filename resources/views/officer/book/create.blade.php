<!DOCTYPE html>
<html>
<head>
<title>Add Book</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#444A54;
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
    z-index: 0;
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
    color:white;
    position:relative;
    z-index:1;
    background:rgba(24, 27, 33, 0.85); /* transparan */
    backdrop-filter: blur(8px); /* efek glass */
    -webkit-backdrop-filter: blur(8px);
}

h2{
    text-align:center;
    margin-top:30px;
    color:white;
}

label{
    display:block;
    margin-top:15px;
    font-weight:500;
}

/* ============================= */
/* INPUT STYLE */
/* ============================= */

input,
textarea,
select{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #ffffff;
    margin-top:5px;
    background:#dcdcdc;
    font-size:14px;
    box-sizing:border-box;
}

/* Placeholder */
input::placeholder,
textarea::placeholder{
    color:#888;
}

/* SELECT DEFAULT ABU-ABU */
select{
    color:#888;
}

/* Kalau sudah dipilih jadi hitam */
select:valid{
    color:#000;
}

input,
textarea{
    color:#000;
}

input[type="file"]{
    background:#293243;
    color:#ffffff;
    border:1px solid #BDC1C8;
    padding:8px;
    border-radius:10px;
}

input:focus,
textarea:focus,
select:focus{
    outline:none;
    border:1px solid #6C8EBF;
    box-shadow:0 0 8px rgba(108,142,191,0.6);
}

.row{
    display:flex;
    gap:40px;
    align-items:flex-start;
}

.cover-section{
    flex:1;
}

.cover-preview{
    width:150px;
    margin-top:15px;
    display:none;
}

.description-box{
    margin-top:20px;
}

.buttons{
    text-align:center;
    margin-top:25px;
}

button{
    padding:10px 30px;
    margin:5px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

button[type="submit"]{
    background:#C3D1EB;
    color:black;
}

button[type="submit"]:hover{
    background:#B6C9D9;
}

button[type="reset"]{
    background:#C3D1EB;
    color:black;
}

button[type="reset"]:hover{
    background:#B6C9D9;
}

.error{
    color:#ff6b6b;
    font-size:13px;
    margin-top:5px;
}
</style>
</head>

<body>
    
<div class="snow"></div>

<div class="snow"></div>

<h2>Add Data</h2>

<div class="container">

<form action="{{ route('officer.book.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="row">

<div style="flex:2">

<label>Title</label>
<input name="title" 
       value="{{ old('title') }}" 
       placeholder="Enter book title" required>
@error('title')
<div class="error">{{ $message }}</div>
@enderror

<label>Writer</label>
<input name="writer" 
       value="{{ old('writer') }}" 
       placeholder="Enter writer name" required>
@error('writer')
<div class="error">{{ $message }}</div>
@enderror

<label>Publisher</label>
<input name="publisher" 
       value="{{ old('publisher') }}" 
       placeholder="Enter publisher name" required>
@error('publisher')
<div class="error">{{ $message }}</div>
@enderror

<label>Category</label>
<select name="category_id" required>
    <option value="" disabled selected>-- Select Category --</option>
    @foreach($categories as $category)
        <option value="{{ $category->id }}"
            {{ old('category_id') == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
    @endforeach
</select>
@error('category_id')
<div class="error">{{ $message }}</div>
@enderror

<label>Year Of Publication</label>
<input name="year" type="number" 
       value="{{ old('year') }}" 
       placeholder="Enter publication year" required>
@error('year')
<div class="error">{{ $message }}</div>
@enderror

<div class="row" style="margin-top:10px; gap:30px;">

<div style="flex:1;">
<label>ISBN</label>
<input name="isbn" 
       value="{{ old('isbn') }}" 
       placeholder="Enter ISBN number" required>
@error('isbn')
<div class="error">{{ $message }}</div>
@enderror
</div>

<div style="flex:1;">
<label>Stock</label>
<input name="stock" type="number" 
       value="{{ old('stock') }}" 
       placeholder="Enter stock amount" required>
@error('stock')
<div class="error">{{ $message }}</div>
@enderror
</div>

</div>

</div>

<div class="cover-section">

<label>Upload Cover</label>

<input type="file"
       name="cover"
       accept="image/*"
       onchange="previewCover(event)">

@error('cover')
<div class="error">{{ $message }}</div>
@enderror

<img id="coverPreview" class="cover-preview">

</div>

</div>

<div class="description-box">
<label>Description</label>
<textarea rows="5" 
          name="description"
          placeholder="Enter book description">{{ old('description') }}</textarea>
@error('description')
<div class="error">{{ $message }}</div>
@enderror
</div>

<div class="buttons">
<button type="submit">Save</button>
<button type="reset">Remove</button>
</div>

</form>

</div>

<script>
function previewCover(event){
    const reader = new FileReader();
    reader.onload = function(){
        const img = document.getElementById("coverPreview");
        img.src = reader.result;
        img.style.display = "block";
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>