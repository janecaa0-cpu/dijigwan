<!DOCTYPE html>
<html>
<head>
<title>Officer Dashboard</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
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
}

/* SIDEBAR (SAMA DENGAN ADMIN) */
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


/* CONTENT */
.content{
    flex:1;
    background:#ffffff;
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

.dashboard-body{
    padding:40px;
    font-size:18px;
}
</style>
</head>

<body>
<div class="snow"></div>
<div class="wrapper">

<!-- Sidebar -->
<div class="sidebar">

<div class="profile">
    <button class="profile-btn">
        {{ auth()->user()->name }}
    </button>
</div>

<div class="menu">
    <a class="active" href="/officer/dashboard">Dashboard</a>
    <a href="{{ route('officer.category.index') }}">Categories Data</a>
    <a href="{{ route('officer.book.index') }}">Book's Data</a>
    <a href="{{ route('officer.loan.index') }}">Loan's Data

    <a href="{{ route('officer.loan.report') }}">Report</a>

    <div class="logout">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button>Log Out</button>
    </form>
</div>
</div>


</div>

<!-- Content -->
<div class="content">

<div class="header">
Welcome Jigwon Nim, We respectfully<br> ask you to fulfill your responsibilities
as <br>an Jigwon, Saranghae
</div>



</div>

</div>

</body>
</html>
