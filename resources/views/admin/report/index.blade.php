<!DOCTYPE html>
<html>
<head>
<title>Report Data</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    height:100vh;
    overflow:hidden; /* body tidak scroll */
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
    height:100vh;
    overflow:hidden;
}

/* PROFILE */
.profile{
    text-align:center;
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

/* MENU */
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

/* ========================= */
/* CONTENT FIXED HEADER */
/* ========================= */

.content{
    flex:1;
    background:#fff;
    height:100vh;
    display:flex;
    flex-direction:column;
    overflow:hidden; /* jangan scroll di content */
}

/* HEADER TETAP */
.header{
    background:#444A54;
    color:white;
    padding:60px;
    font-size:30px;
    flex-shrink:0; /* supaya tidak ikut scroll */
}

/* TABLE AREA YANG SCROLL */
.table-area{
    flex:1;
    overflow-y:auto;
    padding:20px 40px;
}

/* Scroll styling untuk table-area */
.table-area::-webkit-scrollbar{
    width:8px;
}

.table-area::-webkit-scrollbar-thumb{
    background:#888;
    border-radius:10px;
}

.table-area::-webkit-scrollbar-thumb:hover{
    background:#555;
}

/* ACTION */
.table-action{
    display:flex;
    justify-content:flex-end;
    margin-bottom:10px;
}

.export-btn{
    background:#444A54;
    padding:8px 18px;
    text-decoration:none;
    color:white;
    border-radius:3px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 8px;
    font-size:14px;
}

th, td{
    padding:8px 10px;
}

th{
    background:#181B21;
    color:white;
    text-align:left;
}

td{
    background:#e6e6e6;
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
    <a href="/admin/dashboard">Dashboard</a>
    <a href="/admin/borrower">Borrower's Data</a>
    <a href="/admin/officer">Officer's Data</a>
    <a href="{{ route('admin.book.index') }}">Book's Data</a>
    <a href="{{ route('admin.category.index') }}">Categories Data</a>
    <a href="{{ route('admin.loan.index') }}">Loan's Data</a>
    <a class="active" href="{{ route('admin.report.index') }}">Report</a>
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
Welcome Gwanrija Nim, We kindly ask for your assistance, Saranghae
</div>

<div class="table-area">

<div class="table-action">
    <a href="{{ route('admin.report.export') }}" class="export-btn">
        Export Excel
    </a>
</div>

<table>
<tr>
    <th>ID</th>
<th>Title</th>
<th>Name</th>
<th>Email</th>
<th>Borrow Date</th>
<th>Due Date</th>
<th>Return Date</th>
<th>Status</th>
</tr>

@forelse($loans as $loan)
<tr>
    <td>{{ $loan->id }}</td>
    <td>{{ $loan->book->title ?? '-' }}</td>
    <td>{{ $loan->borrower->name ?? '-' }}</td>
    <td>{{ $loan->borrower->email ?? '-' }}</td>
    <td>{{ $loan->borrow_date }}</td>
    <td>{{ $loan->due_date }}</td>
    <td>{{ $loan->return_date ?? '-' }}</td>
    <td>{{ $loan->status }}</td>

</tr>
@empty
<tr>
    <td colspan="7" align="center">No data available</td>
</tr>
@endforelse

</table>

</div>
</div>

</div>

</body>
</html>
