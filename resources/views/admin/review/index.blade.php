<!DOCTYPE html>
<html>
<head>
<title>Review Data</title>

<style>
body{margin:0;font-family:Arial;}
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

.wrapper{display:flex;height:100vh;}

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
.menu a{display:block;color:white;text-decoration:none;padding:12px 0;}
.menu a.active{font-weight:bold;}

.logout{
    margin-top:40px;
    border-top:1px solid #C3D1EB;
    padding-top:20px;
}

.content{flex:1;background:#f7f7f7;}

.header{
    background:#444A54;
    color:white;
    padding:60px;
    font-size:30px;
}

.table-area{padding:20px 40px;}
.table-action{display:flex;justify-content:flex-end;margin-bottom:10px;}

table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 8px;
    font-size:14px;
}
th, td{padding:8px 10px;}
th{background:#181B21;color:white;text-align:left;}
td{background:#e6e6e6;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
td:last-child{display:flex;gap:10px;align-items:center;}
.action{width:100px;text-align:center;}
.info-btn{background:black;color:white;border-radius:50%;width:22px;height:22px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;border:none;cursor:pointer;}

/* POPUP SUCCESS / CONFIRM DELETE */
.popup-success{
    position: fixed;
    top:0; left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.3);
    display:flex;
    align-items:center;
    justify-content:center;
    visibility:hidden;
    opacity:0;
    pointer-events:none;
    transition: opacity 0.4s ease;
    z-index: 9999;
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
    border-radius:4px;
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
    <a href="{{ route('admin.officer.index') }}">Officer's Data</a>
    <a href="{{ route('admin.book.index') }}">Book's Data</a>
    <a href="{{ route('admin.category.index') }}">Categories Data</a>
    <a href="{{ route('admin.loan.index') }}">Loan's Data</a>
    <a href="{{ route('admin.report.index') }}">Report</a>
    <a class="active" href="{{ route('admin.review.index') }}">Review Data</a>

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
<div class="header">Welcome Gwanrija Nim, We kindly ask for your assistance, Saranghae</div>

<div class="table-area">

<table>
<tr>
<th>Id</th>
<th>Title</th>
<th>User</th>
<th>Rating</th>
<th>Comment</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>

@foreach($reviews as $review)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $review->book->title ?? '-' }}</td>
<td>{{ $review->borrower->name ?? '-' }}</td>
<td>
@for($i=1;$i<=5;$i++)
{{ $i <= $review->rating ? '★' : '☆' }}
@endfor
</td>
<td>{{ $review->comment }}</td>
<td>{{ $review->created_at->format('d/m/Y') }}</td>
<td>{{ ucfirst($review->status ?? '-') }}</td>
<td class="action">
<a href="{{ route('admin.review.show',$review->id) }}" class="info-btn">i</a>
<form action="{{ route('admin.review.destroy', $review->id) }}" method="PATCH" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="button" onclick="confirmDelete(this)">🗑️</button>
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

<!-- POPUP CONFIRM DELETE -->
<div id="deletePopup" class="popup-success">
    <div class="popup-box">
        <p>Are you sure want to delete this review?</p>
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

    @if(session('success'))
        popupText.innerText = "{{ session('success') }}";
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
    popupText.innerText = "Review has been deleted";
    successPopup.classList.add("show");

    setTimeout(() => successPopup.classList.add("fade-out"), 1200);
    setTimeout(() => {
        if(deleteForm){
            deleteForm.submit();
        }
    }, 1700);
}
</script>

</body>
</html>