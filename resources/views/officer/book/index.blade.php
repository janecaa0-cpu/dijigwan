<!DOCTYPE html>
<html>
<head>
<title>Book's Data</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    overflow:hidden; /* supaya body tidak ikut scroll */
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
/* LAYOUT */
.wrapper{
    display:flex;
    height:100vh;
    overflow:hidden;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    background:#181B21;
    color:white;
    padding:30px 20px;
    display:flex;
    flex-direction:column;
}

.profile{
    text-align:center;
}

.profile img{
    width:90px;
    height:90px;
    border-radius:50%;
    object-fit:cover;
}

.profile p{
    margin-top:10px;
}
.profile-btn{
    width:100%;
    padding:12px 0;
    border:none;
    border-radius:50px;
    background:#C3D1EB;
    color:#181B21;
    font-weight:bold;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.profile-btn:hover{
    background:#ffffff;
    transform:scale(1.05);
}

.menu{
    margin-top:40px;
    flex:1;
}

.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:23px 0;
}

.menu a.active{
    font-weight:bold;
}

.logout{
    border-top:1px solid #C3D1EB;
    padding-top:40px;
    margin-top:60px;
    margin-bottom:70px;
}

/* CONTENT (SAMA SEPERTI ADMIN) */
.content{
    flex:1;
    display:flex;
    flex-direction:column;
    background:##f7f7f7;
    overflow:hidden;
}

/* HEADER TETAP */
.header{
    background:#444A54;
    color:#ffffff;
    padding:60px;
    font-size:30px;
    flex-shrink:0;
}

/* AREA YANG SCROLL */
.table-area{
    padding:20px 40px;
    flex:1;
    overflow-y:auto;
    overflow-x:auto;
}

/* TABLE ACTION */
.table-action{
    display:flex;
    justify-content:flex-end;
    margin-bottom:10px;
}

.add-btn{
    color:#181B21;
    font-size:26px;
    font-weight:bold;
    text-decoration:none;
}

/* TABLE */
table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 8px;
    font-size:14px;
    min-width:900px;
}

th, td{padding:8px 10px;}

th{
    background:#181B21;
    color:white;
    text-align:left;
}

td{
    background:#e6e6e6;
    max-width:180px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.cover-img{
    width:30px;
    height:42px;
    object-fit:cover;
    background:#ccc;
}

.action{text-align:center;width:50px;}

.info-btn{
    background:black;
    color:white;
    border-radius:50%;
    width:22px;
    height:22px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
    border:none;
    cursor:pointer;
    text-decoration:none;
}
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
    opacity:1;
    transition: opacity 0.6s ease;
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

.popup-check{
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
</style>
</head>

<body>
<div class="snow"></div>
<div class="wrapper">

<div class="sidebar">
<div class="profile">
    <button class="profile-btn">
        {{ auth()->user()->name }}
    </button>
</div>

<div class="menu">
    <a href="{{ route('officer.dashboard') }}">Dashboard</a>
    <a href="{{ route('officer.category.index') }}">Categoris Data</a>
    <a class="active" href="{{ route('officer.book.index') }}">Book's Data</a>
    <a href="{{ route('officer.loan.index') }}">Loan's Data

    <a href="{{ route('officer.loan.report') }}">Report</a>


    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    </div>
</div>
</div>

<div class="content">

<div class="header">
Welcome Jigwon Nim, We respectfully ask you to fulfill your responsibilities
as an Jigwon, Saranghae
</div>

<div class="table-area">

<div class="table-action">
    <a href="{{ route('officer.book.create') }}" class="add-btn">+</a>
</div>

<table>
<tr>
<th>Id</th>
<th>Cover</th>
<th>Title</th>
<th>Writer</th>
<th>Publisher</th>
<th>Year</th>
<th>ISBN</th>
<th>Stock</th>
<th>Action</th>
</tr>

@foreach($books as $book)
<tr>
<td>{{ $loop->iteration }}.</td>

<td>
@php
$coverPath = null;

if ($book->cover) {

    // cover dari storage (officer upload)
    if (str_starts_with($book->cover, 'covers/')) {
        $coverPath = asset('storage/'.$book->cover);
    }

    // cover lama dari public/covers
    else {
        $coverPath = asset('covers/'.$book->cover);
    }
}
@endphp

@if($coverPath)
<img src="{{ $coverPath }}" class="cover-img">
@else
<img src="{{ asset('images/no-cover.png') }}" class="cover-img">
@endif
</td>

<td>{{ $book->title }}</td>
<td>{{ $book->writer }}</td>
<td>{{ $book->publisher }}</td>
<td>{{ $book->year }}</td>
<td>{{ $book->isbn }}</td>
<td>{{ $book->stock }}</td>

<td class="action">
<a href="{{ route('officer.book.show',$book->id) }}" class="info-btn">i</a>
</td>
</tr>
@endforeach

</table>

</div>
</div>
</div>

@if(session('success') || session('created') || session('updated') || session('deleted'))
<div class="popup-success" id="successPopup">
<div class="popup-box">
<div class="popup-check">✓</div>

@if(session('success') == 'create-success' || session('created'))
<p>Book successfully added</p>
@elseif(session('success') == 'edit-success' || session('updated'))
<p>Book successfully updated</p>
@elseif(session('success') == 'delete-success' || session('deleted'))
<p>Book successfully deleted</p>
@endif

</div>
</div>

<script>
setTimeout(() => {
    const popup = document.getElementById('successPopup');
    if (popup) {
        popup.classList.add('fade-out');
        setTimeout(() => popup.remove(), 600);
    }
}, 1500);
</script>
@endif

</body>
</html>
