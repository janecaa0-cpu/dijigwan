<!DOCTYPE html>
<html>
<head>
<title>Edit Category Data</title>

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
}

/* FIELD */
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
}

input:focus{
    background:white;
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
    border-radius:6px;
}

/* SUCCESS POPUP */
.popup-success{
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.3);
    display:flex;
    align-items:center;
    justify-content:center;
    visibility:hidden;
    opacity:0;
    pointer-events:none;
    transition:opacity 0.5s ease;
}

.popup-success.show{
    visibility:visible;
    opacity:1;
    pointer-events:auto;
}

.popup-success.fade-out{
    opacity:0;
}

.popup-box{
    background:white;
    padding:30px 60px;
    border-radius:8px;
    text-align:center;
}

.checkmark{
    font-size:50px;
    color:white;
    background:#18c018;
    width:80px;
    height:80px;
    line-height:80px;
    border-radius:50%;
    margin:auto;
    margin-bottom:15px;
}
</style>
</head>

<body>
<!-- ❄ SNOW LAYER -->
<div class="snow"></div>

<div class="wrapper">

<div class="title">Edit Categories Data</div>

<div class="form-card">

<form action="{{ route('admin.category.update', $category->id) }}" method="POST">
@csrf
@method('PUT')

<div class="field">
<label>Name</label>
<input type="text"
       name="name"
       value="{{ old('name', $category->name) }}"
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

<!-- POPUP SUCCESS -->
<div id="successPopup" class="popup-success">
    <div class="popup-box">
        <div class="checkmark">✔</div>
        <p>Your data has been edited</p>
    </div>
</div>

</body>
</html>
