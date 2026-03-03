<!DOCTYPE html>
<html>
<head>
<title>Loan Data</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
}

/* SNOW EFFECT */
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


/* CONTENT */
.content{
    flex:1;
    background:#f7f7f7;
    display:flex;
    flex-direction:column;
    height:100vh;
}

.header{
    background:#444A54;
    color:#ffffff;
    padding:60px;
    font-size:30px;
}

.table-area{
    padding:20px 40px;
    flex:1;
    overflow-y:auto;
}

/* TABLE */
table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 8px;
    font-size:14px;
}

th, td{
    padding:10px;
}

th{
    background:#181B21;
    color:white;
    text-align:left;
}

td{
    background:#e6e6e6;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

/* STATUS BADGE */
.status{
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    text-transform:capitalize;
}

.status.pending{ background:orange; color:white; }
.status.approved{ background:#3498db; color:white; }
.status.borrowing{ background:#9b59b6; color:white; }
.status.returned{ background:#2ecc71; color:white; }
.status.rejected{ background:#e74c3c; color:white; }

.action{
    text-align:center;
}

.info-btn{
    background:black;
    color:white;
    border-radius:50%;
    width:24px;
    height:24px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
    text-decoration:none;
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
    transition:opacity 0.3s ease;
}

.popup-success.show{
    visibility:visible;
    opacity:1;
}

.popup-box{
    background:white;
    padding:30px 60px;
    border-radius:8px;
    text-align:center;
}

.checkmark{
    font-size:40px;
    background:#2ecc71;
    color:white;
    width:70px;
    height:70px;
    line-height:70px;
    border-radius:50%;
    margin:auto;
    margin-bottom:15px;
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
    <a href="/officer/dashboard">Dashboard</a>
    <a href="/officer/category">Categories Data</a>
    <a href="/officer/book">Book's Data</a>
    <a class="active" href="/officer/loan">Loan's Data</a>
    <a href="{{ route('officer.loan.report') }}">Report</a>

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Log Out</button>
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

<table>
<tr>
    <th>No</th>
    <th>Book</th>
    <th>Borrower</th>
    <th>Borrow Date</th>
    <th>Due Date</th>
    <th>Status</th>
    <th class="action">Action</th>
</tr>

@forelse($loans as $loan)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $loan->book->title ?? '-' }}</td>
<td>{{ $loan->borrower->user->name ?? '-' }}</td>
<td>{{ \Carbon\Carbon::parse($loan->borrow_date)->format('d M Y') }}</td>
<td>{{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}</td>
<td>
    <span class="status {{ $loan->status }}">
        {{ $loan->status }}
    </span>
</td>
<td class="action">
<a href="{{ route('officer.loan.show',$loan->id) }}" class="info-btn">i</a>
</td>
</tr>
@empty
<tr>
<td colspan="7" style="text-align:center;background:#e6e6e6;">
No loan data available
</td>
</tr>
@endforelse

</table>

</div>
</div>
</div>

<!-- SUCCESS POPUP -->
<div class="popup-success" id="successPopup">
    <div class="popup-box">
        <div class="checkmark">✓</div>
        <p id="popupText">Success</p>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const popup = document.getElementById("successPopup");

    @if(session('success'))
        popup.classList.add("show");

        setTimeout(() => {
            popup.classList.remove("show");
        }, 1500);
    @endif

});
</script>

</body>
</html>