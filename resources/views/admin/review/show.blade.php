<!DOCTYPE html>
<html>
<head>
    <title>Review Detail</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body { margin:0;font-family:Arial,sans-serif; background:#f4f6f9; }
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

        .container { max-width:750px; margin:60px auto; padding:0 20px; }
        .card { background:white; padding:40px; border-radius:20px; box-shadow:0 15px 35px rgba(0,0,0,0.06); }
        .label { font-weight:600; margin-bottom:6px; }
        .box { padding:12px 15px; background:#f9fafb; border-radius:10px; margin-bottom:25px; }
        .rating { font-size:20px; color:#f59e0b; }
        .btn { padding:10px 25px; border-radius:12px; border:none; cursor:pointer; color:white; text-decoration:none; margin-right:10px; margin-bottom:10px; }
        .btn-green { background:#16a34a; }
        .btn-red { background:#dc2626; }
        .btn-black { background:black; }

        /* POPUP */
        .popup-success { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center; visibility:hidden; opacity:0; pointer-events:none; transition:opacity 0.4s ease; z-index:9999; }
        .popup-success.show { visibility:visible; opacity:1; pointer-events:auto; }
        .popup-success.fade-out { opacity:0; }
        .popup-box { background:white; padding:30px 60px; border-radius:8px; text-align:center; }
        .checkmark { font-size:50px; color:white; background:#18c018; width:80px; height:80px; line-height:80px; border-radius:50%; margin:auto; margin-bottom:15px; }
    </style>
</head>
<body>
<div class="snow"></div>
<div class="container">
    <div class="card">
        <h2 style="margin-bottom:35px;">Review Detail</h2>

        <div class="label">Book Title</div>
        <div class="box">{{ $review->book->title ?? '-' }}</div>

        <div class="label">Borrower</div>
        <div class="box">{{ $review->borrower->name ?? '-' }}</div>

        <div class="label">Rating</div>
        <div class="box rating">
            @for($i=1;$i<=5;$i++)
                {{ $i <= $review->rating ? '★' : '☆' }}
            @endfor
        </div>

        <div class="label">Comment</div>
        <div class="box">{{ $review->comment }}</div>

        <hr style="margin:30px 0;">

        <!-- SHOW / HIDE BUTTONS SELALU ADA -->
        <div style="text-align:center; margin-bottom:20px;">
            <form action="{{ route('admin.review.toggle', $review->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="show">
                <button type="submit" class="btn btn-green">Show</button>
            </form>

            <form action="{{ route('admin.review.toggle', $review->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="hidden">
                <button type="submit" class="btn btn-red">Hide</button>
            </form>
        </div>

        <!-- REMOVE REVIEW -->
        <form action="{{ route('admin.review.destroy', $review->id) }}" method="POST" style="text-align:center;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-black">Remove Review</button>
        </form>
    </div>
</div>

<!-- POPUP -->
<div id="successPopup" class="popup-success">
    <div class="popup-box">
        <div class="checkmark">✔</div>
        <p id="popupText"></p>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const popup = document.getElementById("successPopup");
    const popupText = document.getElementById("popupText");

    @if(session('success'))
        popupText.innerText = "{{ session('success') }}";
        popup.classList.add("show");
        setTimeout(()=> popup.classList.add("fade-out"), 1200);
        setTimeout(()=> popup.classList.remove("show","fade-out"), 1700);
    @endif
});
</script>

</body>
</html>