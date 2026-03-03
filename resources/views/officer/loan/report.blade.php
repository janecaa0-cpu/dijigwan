<!DOCTYPE html>
<html>
<head>
<title>Officer Report Data</title>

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
    background:#f7f7f7;
}

.header{
    background:#444A54;
    color:white;
    padding:60px;
    font-size:30px;
}

.table-area{
    padding:20px 40px;
}

.table-action{
    display:flex;
    justify-content:flex-end;
    margin-bottom:10px;
}

.export-btn{
    background:#181B21;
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

td:last-child{
    display:flex;
    gap:10px;
    align-items:center;
}

th:nth-child(2),
td:nth-child(2){
    padding-left:40px;
}

</style>
</head>

<body>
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
    <a href="{{ route('officer.dashboard') }}">Dashboard</a>
    <a href="{{ route('officer.category.index') }}">Category Data</a>
    <a href="{{ route('officer.book.index') }}">Book's Data</a>
    <a href="{{ route('officer.loan.index') }}">Loan's Data</a>
    <a class="active" href="{{ route('officer.loan.report') }}">Report</a>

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
Welcome Jigwon Nim, We respectfully ask you to fulfill your responsibilities
as an Jigwon, Saranghae
</div>

<div class="table-area">

<div class="table-action">
    <a href="{{ route('officer.loan.export') }}" class="export-btn">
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
    <td>{{ \Carbon\Carbon::parse($loan->borrow_date)->format('d-m-Y') }}</td>
    <td>{{ \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') }}</td>
    <td>
        {{ $loan->return_date 
            ? \Carbon\Carbon::parse($loan->return_date)->format('d-m-Y') 
            : '-' 
        }}
    </td>
    <td>{{ ucfirst($loan->status) }}</td>
</tr>
@empty
<tr>
    <td colspan="8" align="center">No data available</td>
</tr>
@endforelse

</table>

</div>
</div>

</div>

</body>
</html>
