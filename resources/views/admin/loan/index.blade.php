<!DOCTYPE html>
<html>
<head>
<title>Loan Data</title>

<style>
body{margin:0;font-family:Arial;}
overflow:hidden;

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
.wrapper{
    display:flex;
    height:100vh;
    overflow:hidden; /* supaya body tidak ikut scroll */
}

.sidebar{
    width:250px;
    background:#181B21;
    color:white;
    padding:30px 20px;
}

.profile{text-align:center;}
.profile img{width:90px;height:90px;border-radius:50%;}
.profile p{margin-top:10px;}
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

.menu{margin-top:40px;}
.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px 0;
}
.menu a.active{font-weight:bold;}

.logout{
    margin-top:40px;
    border-top:1px solid #C3D1EB;
    padding-top:20px;
}

.content{
    flex:1;
    background:#f7f7f7;
    display:flex;
    flex-direction:column; /* supaya header & table tersusun vertikal */
}

.header{
    background:#444A54;
    color:white;
    padding:60px;
    font-size:30px;
    flex-shrink:0;
}

.table-area{
    padding:20px 40px;
    margin-top:40px;
    flex:1;              /* isi sisa tinggi layar */
    overflow-y:auto;     /* ini bikin scroll hanya di sini */
}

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
    max-width:180px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.action{
    text-align:center;
    width:50px;
}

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
}
</style>
</head>

<body>
<!-- ❄ SNOW LAYER -->
<div class="snow"></div>

<div class="wrapper">

<div class="sidebar">
<div class="profile">
    <button class="profile-btn">
        {{ auth()->user()->name }}
    </button>
</div>

<div class="menu">
    <a href="/admin/dashboard">Dashboard</a>
    <a href="/admin/borrower">Borrower's Data</a>
    <a href="{{ route('admin.officer.index') }}">Officer's Data</a>
    <a href="{{ route('admin.book.index') }}">Book's Data</a>
    <a href="{{ route('admin.category.index') }}">Categories Data</a>
    <a class="active" href="{{ route('admin.loan.index') }}">Loan's Data</a>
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

<div class="content">

<div class="header">
Welcome Gwanrija Nim, We kindly ask for your assistance, Saranghae
</div>

<div class="table-area">

<table>
<tr>
<th width="50">Id</th>
<th>Book</th>
<th>Borrower</th>
<th>Borrow Date</th>
<th>Due Date</th>
<th>Status</th>
<th width="80">Action</th>
</tr>

@foreach($loans as $loan)
<tr>
<td>{{ $loop->iteration }}</td>

<td>{{ $loan->book->title ?? '-' }}</td>
<td>{{ $loan->borrower->name ?? '-' }}</td>

<td>{{ $loan->borrow_date }}</td>
<td>{{ $loan->due_date }}</td>
<td>{{ $loan->status ?? '-' }}</td>

<td class="action">
<a href="{{ route('admin.loan.show',$loan->id) }}" class="info-btn">i</a>
</td>
</tr>
@endforeach


</table>

</div>
</div>
</div>

</body>
</html>
