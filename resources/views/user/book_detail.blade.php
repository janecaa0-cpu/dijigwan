@extends('layouts.app')

@section('content')

<style>
.book-detail-container{
    background:#f4efe6;
    min-height:100vh;
    padding:60px 40px;
    display:flex;
    justify-content:center;
}

.book-card{
    width:100%;
    max-width:1100px;
    background:#fff;
    border-radius:18px;
    padding:50px;
    box-shadow:0 20px 60px rgba(0,0,0,.05);
    position:relative;
}

.close-btn{
    position:absolute;
    top:25px;
    right:30px;
    font-size:26px;
    border:none;
    background:none;
    cursor:pointer;
    color:#999;
}

.book-content{
    display:grid;
    grid-template-columns:280px 1fr;
    gap:60px;
}

.book-cover{
    width:100%;
    height:380px;
    object-fit:cover;
    border-radius:14px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.book-info{
    margin-top:30px;
    background:#fafafa;
    padding:25px;
    border-radius:14px;
    border:1px solid #eee;
}

.stock-badge{
    margin-top:12px;
    display:inline-block;
    padding:6px 14px;
    border-radius:20px;
    font-size:.85rem;
    background:#111;
    color:#fff;
}

.book-title{
    font-size:2rem;
    font-weight:700;
    margin-bottom:15px;
}

.book-desc{
    color:#555;
    line-height:1.7;
    margin-bottom:30px;
}

.borrow-btn{
    padding:10px 28px;
    border-radius:8px;
    border:none;
    background:#222;
    color:#fff;
    cursor:pointer;
    transition:.3s;
}

.borrow-btn:hover{ background:#000; }

.borrow-btn.disabled{
    background:#aaa;
    cursor:not-allowed;
}

.status-box{
    margin-bottom:20px;
    padding:15px;
    border-radius:10px;
    border:1px solid #eee;
    background:#fafafa;
}

.review-section{ margin-top:30px; }

.review-card{
    background:#fafafa;
    padding:18px;
    border-radius:12px;
    border:1px solid #eee;
    margin-bottom:15px;
}

/* MODAL */
.borrow-modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.5);
    display:flex;
    justify-content:center;
    align-items:center;
    opacity:0;
    visibility:hidden;
    transition:.3s;
    z-index:9999;
}

.borrow-modal.active{
    opacity:1;
    visibility:visible;
}

.borrow-box{
    background:#fff;
    padding:40px;
    width:520px;
    border-radius:18px;
    box-shadow:0 25px 60px rgba(0,0,0,.15);
    display:flex;
    flex-direction:column;
    gap:18px;
}

.borrow-box h3{
    margin:0;
    font-size:22px;
    font-weight:700;
}

.borrow-box label{
    font-size:.9rem;
    font-weight:600;
    color:#444;
}

.borrow-box input{
    width:100%;
    padding:10px 12px;
    border-radius:8px;
    border:1px solid #ddd;
    background:#f9f9f9;
}

.borrow-actions{
    display:flex;
    gap:10px;
    margin-top:10px;
}

.borrow-actions button{
    flex:1;
}
/* ========================= */
/* ✨ REVIEW SECTION MODERN */
/* ========================= */

.review-section{
    margin-top:50px;
    padding:40px;
}

.review-section h3{
    font-size:26px;
    margin-bottom:25px;
}

/* CARD */
.review-card{
    background:#ffffff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.06);
    max-width:750px;
    margin-bottom:25px;
}

/* FORM GROUP */
.review-group{
    margin-bottom:20px;
}

.review-group label{
    display:block;
    font-weight:600;
    margin-bottom:8px;
}

/* TEXTAREA */
.review-group textarea{
    width:100%;
    padding:12px 16px;
    border-radius:12px;
    border:1px solid #d1d5db;
    resize:none;
    font-size:14px;
    outline:none;
    box-sizing:border-box; /* PENTING biar ga nempel */
    transition:0.2s;
}

/* efek focus biar lebih cakep */
.review-group textarea:focus{
    border-color:#6366f1;
    box-shadow:0 0 0 3px rgba(99,102,241,0.15);
 3px rgba(68,74,84,0.1);
}
.review-btn{
    margin-top:20px;
    padding:12px 28px;
    border:none;
    border-radius:30px;
    background:#111827;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.review-btn:hover{
    background:#1f2937;
    transform:translateY(-2px);
}

/* STAR RATING */
/* Rating layout */
.star-rating{
    display:flex;
    flex-direction:row-reverse;
    justify-content:flex-start; /* jangan ke kanan */
    gap:8px;
    margin-top:8px;
}

/* Hide radio */
.star-rating input{
    display:none;
}

/* Star style */
.star-rating label{
    font-size:34px; /* <<< BINTANG DIBESARKAN */
    color:#d1d5db;
    cursor:pointer;
    transition:0.2s;
}

/* Hover & checked */
.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label{
    color:#facc15;
    transform:scale(1.15);
}

/* BUTTON */
.review-btn{
    background:#181B21;
    color:white;
    padding:12px 25px;
    border:none;
    border-radius:50px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.review-btn:hover{
    background:#444A54;
    transform:translateY(-2px);
}

/* REVIEW LIST */
.review-item{
    margin-top:25px;
    padding:20px;
    background:#f7f7f7;
    border-radius:12px;
}
</style>

<div class="book-detail-container">
<div class="book-card">

<button onclick="window.history.back()" class="close-btn">×</button>

<div class="book-content">

{{-- LEFT --}}
<div>
<img src="{{ $book->cover_url }}" class="book-cover">

<div class="book-info">
<h4>Book Information</h4>
<p><strong>Author:</strong> {{ $book->writer }}</p>
<p><strong>Category:</strong> {{ $book->category->name ?? '-' }}</p>
<p><strong>Publisher:</strong> {{ $book->publisher ?? '-' }}</p>
<p><strong>Published Year:</strong> {{ $book->year ?? '-' }}</p>
<p><strong>ISBN:</strong> {{ $book->isbn ?? '-' }}</p>
<p><strong>Stock:</strong> {{ $book->stock }}</p>
<span class="stock-badge">
    {{ $book->stock > 0 ? 'Available' : 'Not Available' }}
</span>
</div>
</div>

{{-- RIGHT --}}
<div>
<h2 class="book-title">{{ $book->title }}</h2>
<p class="book-desc">{{ $book->description }}</p>

{{-- STATUS --}}
@if($hasBorrowed && !$hasReturned)
<div class="status-box">
<strong style="color:#d97706;">⏳ Kamu sedang meminjam buku ini</strong>
<p style="margin-top:5px;font-size:.9rem;">
Review bisa diberikan setelah buku dikembalikan.
</p>
</div>
@endif

{{-- BORROW BUTTON --}}
@if((!$hasBorrowed || $hasReturned) && $book->stock > 0)
<button class="borrow-btn" onclick="openBorrowModal()">Borrow Now</button>

@elseif($book->stock <= 0)
<button class="borrow-btn disabled" disabled>Out of Stock</button>

@elseif($hasBorrowed && !$hasReturned)
<button class="borrow-btn disabled" disabled>Sedang Dipinjam</button>
@endif


{{-- ================= REVIEW SECTION ================= --}}
<div class="review-section">
<h3>User Reviews</h3>

@if($hasBorrowed && $hasReturned)

    @php
        $alreadyReviewed = $reviews->where('borrower_id', auth()->id())->count();
    @endphp

    @if(!$alreadyReviewed)

    <div class="review-card">
        <form action="{{ route('borrower.reviews.store', ['book' => $book->id]) }}" method="POST">
            @csrf

            <div class="review-group">
                <label>Rating</label>
                <div class="star-rating">
                    @for($i=5;$i>=1;$i--)
                        <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" required>
                        <label for="star{{ $i }}">★</label>
                    @endfor
                </div>
            </div>

            <div class="review-group">
                <label>Comment</label>
                <textarea name="comment" rows="4"
                    placeholder="Write your thoughts about this book..."
                    required></textarea>
            </div>

            <button type="submit" class="review-btn">
                Submit Review
            </button>
        </form>
    </div>

    @else
    <div class="status-box">
        <strong style="color:green;">✅ Kamu sudah memberikan review</strong>
    </div>
    @endif

@endif


{{-- REVIEW PUBLIK --}}
@if($reviews && $reviews->count() > 0)

    @foreach($reviews as $rev)
    <div class="review-card">
        <strong>{{ $rev->borrower->name }}</strong>
        <span>({{ $rev->rating }} ★)</span>
        <p>{{ $rev->comment }}</p>
    </div>
    @endforeach

@else
    <p>No reviews yet.</p>
@endif

</div>
{{-- ================= END REVIEW ================= --}}

</div>
</div>
</div>
</div>
</div>



{{-- MODAL --}}
<div id="borrowModal" class="borrow-modal" onclick="closeIfOutside(event)">
<div class="borrow-box">
<h3>Confirm Borrowing</h3>

<form action="{{ route('borrower.borrow.store') }}" method="POST">
@csrf

<input type="hidden" name="book_id" value="{{ $book->id }}">

<label>Book</label>
<input type="text" value="{{ $book->title }}" readonly>

<label>Borrower</label>
<input type="text" value="{{ Auth::user()->name }}" readonly>

<label>Borrow Date</label>
<input type="text" value="{{ date('d/m/Y') }}" readonly>
<input type="hidden" name="borrow_date" value="{{ date('Y-m-d') }}">

<label>Due Date</label>
<input type="text" value="{{ date('d/m/Y',strtotime('+7 days')) }}" readonly>
<input type="hidden" name="due_date" value="{{ date('Y-m-d',strtotime('+7 days')) }}">

<div style="margin-top:20px;" class="borrow-actions">
<button type="submit" class="borrow-btn">Confirm</button>
<button type="button" onclick="closeBorrowModal()" class="borrow-btn" style="background:#aaa;">Cancel</button>
</div>

</form>
</div>
</div>


<script>
function openBorrowModal(){
    document.getElementById('borrowModal').classList.add('active');
}
function closeBorrowModal(){
    document.getElementById('borrowModal').classList.remove('active');
}
function closeIfOutside(e){
    if(e.target.id==='borrowModal'){
        closeBorrowModal();
    }
}
</script>

@endsection