<!DOCTYPE html>
<html>
<head>
<title>Officer's Data</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    overflow:hidden;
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
    overflow:hidden; /* supaya body tidak ikut scroll */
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
    display:flex;
    flex-direction:column; /* header & table tersusun vertikal */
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
    flex:1;              /* isi sisa tinggi */
    overflow-y:auto;     /* scroll hanya di sini */
}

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

/* SUCCESS POPUP (FADE) */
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

/* DELETE POPUP */
.popup-delete{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.3);
    display:flex;
    align-items:center;
    justify-content:center;
    visibility:hidden;
}

.popup-delete-box{
    background:white;
    padding:40px 80px;
    border-radius:6px;
    text-align:center;
}

.popup-delete-box p{
    margin-bottom:20px;
}

.popup-delete-box button{
    margin:5px 15px;
    padding:8px 30px;
    border:none;
    background:#9a5c57;
    color:white;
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
    <a class="active" href="/admin/officer">Officer's Data</a>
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

<div class="content">

<div class="header">
Welcome Gwanrija Nim, We kindly ask for your assistance, Saranghae
</div>

<div class="table-area">

<div class="table-action">
    <a href="/admin/officer/create" class="add-btn">+</a>
</div>

<table>
<tr>
    <th>Name</th>
    <th>Email Address</th>
    <th>Phone Number</th>
    <th>Action</th>
</tr>

@foreach($officers as $b)
<tr>
    <td>{{ $b->name }}</td>
    <td>{{ $b->email }}</td>
    <td>{{ $b->phone }}</td>
    <td>
        <form method="POST" action="/admin/officer/{{ $b->id }}">
            @csrf
            @method('DELETE')

            <button type="button" onclick="confirmDelete(this)">
                🗑️
            </button>
        </form>
    </td>
</tr>
@endforeach

</table>

</div>
</div>
</div>

<!-- DELETE CONFIRM -->
<div id="deletePopup" class="popup-delete">
    <div class="popup-delete-box">
        <p>Delete this data?</p>
        <button onclick="submitDelete()">Yes</button>
        <button onclick="closeDelete()">No</button>
    </div>
</div>

<!-- DELETE SUCCESS -->
<div id="deleteSuccessPopup" class="popup-success">
    <div class="popup-box">
        <div class="checkmark">✔</div>
        <p>Your data has been deleted</p>
    </div>
</div>

<!-- ADD SUCCESS -->
<div id="successPopup" class="popup-success">
    <div class="popup-box">
        <div class="checkmark">✔</div>
        <p>Your data has been added</p>
    </div>
</div>

<script>
let deleteForm = null;

function confirmDelete(btn){
    deleteForm = btn.closest("form");
    document.getElementById("deletePopup").style.visibility = "visible";
}

function closeDelete(){
    document.getElementById("deletePopup").style.visibility = "hidden";
}

function submitDelete(){
    document.getElementById("deletePopup").style.visibility = "hidden";

    const popup = document.getElementById("deleteSuccessPopup");
    popup.classList.add("show");

    setTimeout(() => popup.classList.add("fade-out"), 1200);

    setTimeout(() => {
        popup.classList.remove("show","fade-out");
        popup.style.visibility = "hidden";
        if(deleteForm) deleteForm.submit();
    }, 1700);
}

document.addEventListener("DOMContentLoaded", function () {

    @if(session('success_add'))
        const popup = document.getElementById("successPopup");
        popup.classList.add("show");

        setTimeout(() => popup.classList.add("fade-out"), 1200);

        setTimeout(() => {
            popup.classList.remove("show","fade-out");
            popup.style.visibility = "hidden";
        }, 1700);
    @endif

});
</script>

</body>
</html>
