<!DOCTYPE html>
<html>
<head>
<title>Loan Detail</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#444A54;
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
/* wrapper dinaikkan sedikit */
.wrapper{
    padding:20px 40px 40px;
    color:white;
    text-align:center;
}

.title{
    font-size:26px;
    margin-bottom:20px;
    font-weight:bold;
}

.detail-box{
    background:#181B21;
    width:520px;
    margin:0 auto;
    padding:35px;
    border-radius:35px;
    color:white;
    text-align:left;
}

.field{
    margin-bottom:18px;
}

.field label{
    display:block;
    margin-bottom:6px;
    font-weight:500;
}

.input-box{
    background:#ddd;
    padding:13px;
    border-radius:15px;
    color:#000000;
}

.btn-area{
    margin-top:25px;
    display:flex;
    justify-content:center;
    gap:50px;
}

.btn{
    border:none;
    padding:10px 35px;
    cursor:pointer;
    font-weight:bold;
}

.btn-approve{ background:#BDC1C8; color:black; }
.btn-reject{ background:#BDC1C8; color:black; }
.btn-borrow{ background:#BDC1C8; color:black; }
.btn-return{ background:#BDC1C8; color:black; }

/* ===== BACK BUTTON AREA ===== */
.back-area{
    width:520px;
    margin:15px auto 0;
    display:flex;
    justify-content:flex-end;
}

.btn-back{
    background:#BDC1C8;
    color:black;
    padding:8px 30px;
    border-radius:20px;
    text-decoration:none;
    font-weight:bold;
}

.btn-back:hover{
    opacity:.85;
}

/* ================= POPUP ================= */
.popup{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    display:none;
    align-items:center;
    justify-content:center;
}

.popup-content{
    background:#C3D1EB;
    width:420px;
    padding:25px;
    text-align:center;
    border-radius:12px;
}

.popup input{
    width:90%;
    padding:10px;
    border:none;
    margin:15px 0;
    background:#ffffff;
}

.popup-buttons{
    display:flex;
    justify-content:center;
    gap:40px;
}

/* ===== SUCCESS POPUP ===== */
.success-popup{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    display:flex;
    align-items:center;
    justify-content:center;
    opacity:1;
    transition:opacity .3s ease;
}

.success-popup.fade-out{
    opacity:0;
}

.success-box{
    background:#ddd;
    width:420px;
    padding:30px;
    border-radius:12px;
    text-align:center;
}

.success-icon{
    width:70px;
    height:70px;
    border-radius:50%;
    background:#1dbf3a;
    color:white;
    font-size:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 15px;
}

.success-text{
    font-size:16px;
    margin-bottom:5px;
}

.success-sub{
    font-size:12px;
    opacity:0.7;
}
</style>
</head>

<body>
<div class="snow"></div>
<div class="wrapper">

{{-- SUCCESS --}}
@if(session('success'))
<div class="success-popup" id="successPopup" onclick="closeSuccess()">
    <div class="success-box">
        <div class="success-icon">✓</div>
        <div class="success-text">
            Your data has been edited
        </div>
        <div class="success-sub">
            Tap anywhere to close
        </div>
    </div>
</div>
@endif

{{-- ERROR --}}
@if(session('error'))
<div class="popup" style="display:flex;">
    <div class="popup-content">
        <p>{{ session('error') }}</p>
        <button onclick="this.closest('.popup').style.display='none'">
            OK
        </button>
    </div>
</div>
@endif

<div class="title">Detail</div>

<div class="detail-box">

<div class="field">
<label>Title</label>
<div class="input-box">{{ $loan->book->title ?? '-' }}</div>
</div>

<div class="field">
<label>Borrower</label>
<div class="input-box">{{ $loan->borrower->name ?? '-' }}</div>
</div>

<div class="field">
<label>Borrow Date</label>
<div class="input-box">{{ $loan->borrow_date }}</div>
</div>

<div class="field">
<label>Due Date</label>
<div class="input-box">{{ $loan->due_date }}</div>
</div>

<div class="field">
<label>Status</label>
<div class="input-box">{{ ucfirst($loan->status) }}</div>
</div>

{{-- pending --}}
@if($loan->status === 'pending')
<div class="btn-area">

<form method="POST" action="{{ route('officer.loan.approve',$loan->id) }}">
@csrf
<button type="submit" class="btn btn-approve">Approve</button>
</form>

<button type="button" class="btn btn-reject" onclick="openPopup()">
Reject
</button>

</div>
@endif

{{-- approved --}}
@if($loan->status === 'approved')
<div class="btn-area">
<form method="POST" action="{{ route('officer.loan.borrowing',$loan->id) }}">
@csrf
<button type="submit" class="btn btn-borrow">Borrowing</button>
</form>
</div>
@endif

{{-- borrowing --}}
@if($loan->status === 'borrowing')
<div class="btn-area">
<form method="POST" action="{{ route('officer.loan.returned',$loan->id) }}">
@csrf
<button type="submit" class="btn btn-return">Returned</button>
</form>
</div>
@endif

</div>

<!-- BACK BUTTON -->
<div class="back-area">
<a href="{{ route('officer.loan.index') }}" class="btn-back">
Back
</a>
</div>

</div>

<!-- REJECT POPUP -->
<div class="popup" id="rejectPopup">
<div class="popup-content">

<p>Refuse the loan?</p>

<form method="POST" action="{{ route('officer.loan.reject',$loan->id) }}">
@csrf

<input type="text" name="reject_reason"
       placeholder="Type your reason" required>

<div class="popup-buttons">
<button type="submit">Yes</button>
<button type="button" onclick="closePopup()">No</button>
</div>

</form>

</div>
</div>

<script>
function openPopup(){
    document.getElementById("rejectPopup").style.display="flex";
}

function closePopup(){
    document.getElementById("rejectPopup").style.display="none";
}

function closeSuccess(){
    let popup=document.getElementById("successPopup");
    popup.classList.add("fade-out");

    setTimeout(()=>{
        popup.style.display="none";
    },300);
}
</script>

</body>
</html>
