<!DOCTYPE html>
<html>
<head>
<title>Add Category Data</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#444A54;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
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
/* WRAPPER */
.wrapper{
    text-align:center;
    color:#ffffff;
}

/* TITLE */
.title{
    font-size:26px;
    font-weight:bold;
    margin-bottom:20px;
}

/* CARD */
.form-card{
    background:#181B21;
    padding:35px 50px;
    border-radius:30px;
    width:380px;
    text-align:left;
    margin:auto;
}

/* FIELD AREA (geser dikit ke kiri) */
.field{
    margin-left:-15px;
    width:calc(100% + 15px);
}

/* LABEL */
label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    color:#ffffff;
    font-weight:600;
}

/* INPUT */
input{
    width:100%;
    padding:10px 15px;
    border:none;
    border-radius:15px;
    background:#e9e9e9;
    outline:none;
    margin-bottom:8px;
    transition:0.2s;
}

input:focus{
    background:#ffffff;
}

/* ERROR */
.error{
    color:red;
    font-size:12px;
    margin-bottom:15px;
}

/* BUTTON AREA */
.button-area{
    display:flex;
    gap:20px;
    margin-top:20px;
}

button,
.btn-remove{
    flex:1;
    padding:10px 0;
    border:none;
    background:#BDC1C8;
    cursor:pointer;
    text-align:center;
    text-decoration:none;
    color:black;
    font-size:16px;
    font-weight:500;
    font-family:Arial, sans-serif;
    line-height:1.2;
    border-radius:6px;
}

button:hover,
.btn-remove:hover{
    opacity:0.85;
}
</style>
</head>

<body>

<!-- ❄ SNOW LAYER -->
<div class="snow"></div>

<div class="wrapper">

<div class="title">Add Categories Data</div>

<div class="form-card">

<form action="{{ route('admin.category.store') }}" method="POST">
@csrf

<div class="field">
<label>Name</label>
<input type="text"
       name="name"
       placeholder="Input category"
       value="{{ old('name') }}"
       required>
</div>

@error('name')
<div class="error">{{ $message }}</div>
@enderror

<div class="button-area">
    <button type="submit">Save</button>

    <a href="{{ route('admin.category.index') }}" class="btn-remove">
        Remove
    </a>
</div>

</form>

</div>
</div>

</body>
</html>
