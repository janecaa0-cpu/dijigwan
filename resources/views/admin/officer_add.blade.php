<!DOCTYPE html>
<html>
<head>
<title>Add Officer</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#444A54;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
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
    z-index: 1;
}

@keyframes snowMove {
    from { background-position: 0 0, 0 0, 0 0; }
    to { background-position: 0 1000px, 0 800px, 0 600px; }
}

h2{
    position:absolute;
    top:60px;
    color:white;
}

.form-box{
    position:relative;
    z-index:2;
    background:#181B21;
    padding:40px;
    width:380px;
    border-radius:30px;
}

label{
    display:block;
    margin-top:20px;
    color:white;
}

input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:white;
    margin-top:5px;
}

.buttons{
    margin-top:30px;
    display:flex;
    justify-content:space-between;
}

button{
    padding:10px 30px;
    border:none;
    background:#C3D1EB;
    cursor:pointer;
    border-radius:10px;
    font-weight:bold;
}

button:hover{
    opacity:0.85;
}

.cancel-btn{
    text-decoration:none;
}

</style>
</head>

<body>

<div class="snow"></div>

<h2>Add Officer's Data</h2>

<div class="form-box">

<form method="POST" action="{{ route('admin.officer.store') }}">
@csrf

<label>Name</label>
<input type="text" name="name" required>

<label>Email Address</label>
<input type="email" name="email" required>

<label>Phone Number</label>
<input type="text" name="phone" required>

<label>Password</label>
<input type="password" name="password" required>

<div class="buttons">
    <button type="submit">Save</button>

    <a href="{{ route('admin.officer.index') }}" class="cancel-btn">
        <button type="button">Cancel</button>
    </a>
</div>

</form>

</div>

</body>
</html>