<!DOCTYPE html>
<html>
<head>
<title>Categories Data</title>

<style>
body{
    margin:0;
    font-family:Arial;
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

/* POPUP */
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
    transition:opacity 0.4s ease;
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

.popup-box button{
    padding:6px 20px;
    border:none;
    background:#181B21;
    color:white;
    cursor:pointer;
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
    <a class="active" href="{{ route('admin.category.index') }}">
        Categories Data
    </a>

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
    <a href="{{ route('admin.category.create') }}" class="add-btn">+</a>
</div>

<table>
<tr>
<th width="60">Id</th>
<th>Category Name</th>
<th width="150">Action</th>
</tr>

@foreach($categories as $cat)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $cat->name }}</td>
<td>

<a href="{{ route('admin.category.edit',$cat->id) }}">✏️</a>

<form action="{{ route('admin.category.destroy',$cat->id) }}"
      method="POST"
      style="display:inline;">
@csrf
@method('DELETE')

<button type="button"
        onclick="confirmDelete(this)"
        style="border:none;background:none;cursor:pointer;">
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

<!-- POPUP SUCCESS -->
<div id="successPopup" class="popup-success">
    <div class="popup-box">
        <div class="checkmark">✔</div>
        <p id="popupText"></p>
    </div>
</div>

<!-- POPUP CONFIRM -->
<div id="deletePopup" class="popup-success">
    <div class="popup-box">
        <p>Are you sure want to delete the data?</p>

        <div style="margin-top:20px;display:flex;gap:20px;justify-content:center;">
            <button type="button" onclick="submitDelete()">Yes</button>
            <button type="button" onclick="closeDelete()">No</button>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const popup = document.getElementById("successPopup");
    const popupText = document.getElementById("popupText");

    @if(session('success_add'))
        popupText.innerText = "Your data has been added";
        popup.classList.add("show");
    @elseif(session('success_update'))
        popupText.innerText = "Your data has been updated";
        popup.classList.add("show");
    @elseif(session('success_delete'))
        popupText.innerText = "Your data has been deleted";
        popup.classList.add("show");
    @endif

    if(popup.classList.contains("show")){
        setTimeout(() => popup.classList.add("fade-out"), 1200);

        setTimeout(() => {
            popup.classList.remove("show","fade-out");
            popup.style.visibility = "hidden";
        }, 1700);
    }
});
</script>

<script>
let deleteForm = null;

function confirmDelete(btn){
    deleteForm = btn.closest("form");
    document.getElementById("deletePopup").classList.add("show");
}

function closeDelete(){
    const popup = document.getElementById("deletePopup");
    popup.classList.add("fade-out");

    setTimeout(() => {
        popup.classList.remove("show","fade-out");
    }, 400);
}

function submitDelete(){
    const confirmPopup = document.getElementById("deletePopup");
    const successPopup = document.getElementById("successPopup");
    const popupText = document.getElementById("popupText");

    confirmPopup.classList.remove("show");

    popupText.innerText = "Your data has been deleted";
    successPopup.classList.add("show");

    setTimeout(() => {
        successPopup.classList.add("fade-out");
    }, 1200);

    setTimeout(() => {
        if(deleteForm){
            deleteForm.submit();
        }
    }, 1700);
}
</script>

</body>
</html>
