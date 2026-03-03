@extends('layouts.app')

@section('content')

<div style="background:#EFF1F5; min-height:100vh; padding:40px 80px;">

<style>
/* ===== TOP AREA ===== */
.category-top{
    margin-bottom:30px;
     margin-top: -30px;
}
/* Parent pembungkus search */
.search-wrapper{
    display:flex;
    justify-content:flex-end; /* pindah ke kanan */
    margin-bottom:30px;
}
.search-box{
    width:350px;
    display:flex;
    margin-bottom:20px;
    margin-top:25px;
}

.search-box input{
    flex:1;
    padding:10px 15px;
    border:none;
    border-radius:20px 0 0 20px;
    background:#1e2430;
    color:white;
    outline:none;
}

.search-box input::placeholder{
    color:#eee;
}

.search-box button{
    border:none;
    padding:10px 15px;
    background:#2E384D;
    color:white;
    border-radius:0 20px 20px 0;
    cursor:pointer;
}

/* ===== CATEGORY MENU ===== */
.catalog-wrapper{
    margin-top: -99px; /* biar naik */
    padding: 20px 60px;
}

.category-menu{
    display:flex;
    gap:30px;
    font-size:14px;
    margin-bottom:10px;
}

.category-menu a{
    text-decoration:none;
    color:#333;
    padding-bottom:6px;
    transition:0.2s;
}

.category-menu a:hover{
    color:#1e2430;
}

.category-menu a.active{
    border-bottom:2px solid #2E384D;
    font-weight:600;
    color:#2E384D;
}

/* ===== TITLE ===== */
.section-title{
    font-weight:600;
    margin:20px 0;
    font-size:18px;
}

/* ===== BOOK SECTION ===== */
.book-section{
    background:#D0DCE5;
    padding:25px;
    border-radius:12px;
    
}

.book-grid{
    display:grid;
    grid-template-columns: repeat(6, 1fr);
    gap:25px;
}

/* ===== CARD ===== */
.book-card{
    background:white;
    padding:15px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    transition:0.25s;
    position:relative;
}

.book-card:hover{
    transform:translateY(-8px);
    box-shadow:0 12px 25px rgba(0,0,0,0.15);
}

.book-card img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:6px;
}

.detail-btn{
    margin-top:10px;
    background:#444A54;
    color:white;
    border:none;
    padding:6px 16px;
    font-size:12px;
    border-radius:4px;
    cursor:pointer;
    margin-left: -100px;
    transition:0.2s;
}

.detail-btn:hover{
    background:#1e2430;
    transform:scale(1.05);
}
.wishlist{
    position:absolute;
    bottom:12px;
    right:15px;
    font-size:16px;
    cursor:pointer;
}

/* ===== RESPONSIVE ===== */
@media(max-width:1200px){
    .book-grid{ grid-template-columns: repeat(4,1fr); }
}

@media(max-width:768px){
    .book-grid{ grid-template-columns: repeat(2,1fr); }
}

@media(max-width:500px){
    .book-grid{ grid-template-columns: repeat(1,1fr); }
}
.catalog-hero{
    background:linear-gradient(135deg,#1e2430,#2E384D);
    color:white;
    padding:50px 80px;
    border-radius:16px;
    margin-bottom:40px;
}

.catalog-hero h2{
    margin:0;
    font-size:28px;
}

.catalog-hero p{
    margin-top:10px;
    opacity:0.85;
    font-size:14px;
}
.section-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin:20px 0;
}

.book-count{
    font-size:13px;
    color:#555;
}
</style>
<div class="catalog-hero">
    <div>
        <h2>Explore Our Collection</h2>
        <p>Discover books from various categories and expand your knowledge.</p>
    </div>
</div>
<!-- SEARCH + CATEGORY -->
<div class="category-top">

    <div class="search-wrapper">
    <form method="GET" action="{{ route('borrower.category.index') }}" class="search-box">
        <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}">
        <button type="submit">🔍</button>
    </form>
</div>

    <div class="catalog-wrapper">
    <div class="category-menu">
        <a href="{{ route('borrower.category.index') }}"
           class="{{ request('category') ? '' : 'active' }}">
            All
        </a>

        @foreach($categories as $cat)
            <a href="{{ route('borrower.category.index', ['category' => $cat->id]) }}"
               class="{{ request('category') == $cat->id ? 'active' : '' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

</div>

<!-- TITLE -->
<div class="section-header">
    <div class="section-title">
        {{ $category->name ?? 'All Books' }}
    </div>
    <div class="book-count">
        {{ $books->count() }} Books Available
    </div>
</div>

<!-- BOOK LIST -->
<div class="book-section">
    <div class="book-grid">

        @forelse($books as $book)

           <div class="book-card" style="position: relative;">

                <img src="{{ asset('storage/'.$book->cover) }}" 
                     alt="{{ $book->title }}">


                <a href="{{ route('borrower.book.show', $book->id) }}" class="detail-btn" style="display:inline-block;text-decoration:none;">Detail</a>

                <form action="{{ route('borrower.favorite.toggle', $book->id) }}" 
      method="POST"
      style="position:absolute; bottom:10px; right:10px;">
    @csrf
    <button type="submit" 
            style="border:none;
                   background:white;
                   border-radius:50%;
                   width:35px;
                   height:35px;
                   cursor:pointer;
                   font-size:18px;
                   box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
        {{
            DB::table('favorites')
            ->where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->exists()
            ? '💖'
            : '🤍'
        }}
    </button>
</form>
            </div>

        @empty
            <p>Tidak ada buku ditemukan.</p>
        @endforelse

    </div>
</div>

</div>

@endsection