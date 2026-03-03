<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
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

/* LAYOUT */
.wrapper{
    display:flex;
    height:100vh;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    background:#181B21;
    color:white;
    padding:30px 20px;
}

.profile{
    text-align:center;
}

.profile img{
    width:90px;
    height:90px;
    border-radius:50%;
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
}

.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px 0;
}

.menu a.active{
    font-weight:bold;
}

.logout{
    margin-top:40px;
    border-top:1px solid #C3D1EB;
    padding-top:20px;
}

/* CONTENT */
.content{
    flex:1;
    background:#ffff;
}

.header{
    background:#444A54;
    color:white;

    /* lebih tinggi ke bawah */
   padding:90px 80px;

    /* tulisan lebih besar */
   font-size:60px;

    /* biar melebar penuh */
    width:87%;
}


/* DASHBOARD AREA */
.dashboard-area{
    padding:40px 60px;
}
</style>

</head>
<body>
<!-- ❄ SNOW LAYER -->
<div class="snow"></div>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">

<div class="profile">
    <button class="profile-btn">
        {{ auth()->user()->name }}
    </button>
</div>

<div class="menu">
    <a class="active" href="/admin/dashboard">Dashboard</a>
    <a href="/admin/borrower">Borrower's Data</a>
  <a href="{{ route('admin.officer.index') }}">Officer's Data</a>

    <a href="{{ route('admin.book.index') }}">Book's Data</a>
   <a href="{{ route('admin.category.index') }}">Categories Data</a>

     <a href="{{ route('admin.loan.index') }}">Loan's Data</a>
   <a href="{{ route('admin.report.index') }}">Report</a>

  <a href="{{ route('admin.review.index') }}">
    Review Data
</a>


    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button>Log Out</button>
        </form>
    </div>
</div>

</div>

<!-- CONTENT -->
<div class="content">

<div class="header">
Welcome Gwanrija Nim, We kindly ask <br>for your assistance, Saranghae
</div>

<div class="dashboard-area">
    <!-- nanti bisa isi statistik -->
</div>

</div>

</div>

</body>
</html>

