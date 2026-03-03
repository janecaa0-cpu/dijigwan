<!DOCTYPE html>
<html>
<head>
<title>Detail Loan</title>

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
    width:500px;
    margin:60px auto;
}

.title{
    color:white;
    font-size:24px;
    margin-bottom:20px;
}

.card{
    background:#181B21;
    color:white;
    padding:35px;
    padding-left:20px;
    border-radius:20px;
}

label{
    font-size:13px;
    display:block;
    margin-top:12px;
}

input{
    width:100%;
    padding:10px;
    border:none;
    border-radius:10px;
    background:#e6e6e6;
}

.status{
    width:120px;
}

.back{
    display:block;
    margin:25px auto;
    padding:8px 25px;
    border:none;
    border-radius:10px;
    background:#BDC1C8;
    cursor:pointer;
}
</style>
</head>

<body>
<!-- ❄ SNOW LAYER -->
<div class="snow"></div>

<div class="container">

<div class="title">Detail Data</div>

<div class="card">

<label>Title</label>
<input value="{{ $loan->book->title }}" readonly>

<label>Borrower</label>
<input value="{{ $loan->borrower->name }}" readonly>


<label>Borrow Date</label>
<input value="{{ $loan->borrow_date }}" readonly>

<label>Due Date</label>
<input value="{{ $loan->due_date }}" readonly>

<label>Status</label>
<input class="status" value="{{ $loan->status }}" readonly>

</div>

<button class="back" onclick="history.back()">Back</button>

</div>

</body>
</html>
