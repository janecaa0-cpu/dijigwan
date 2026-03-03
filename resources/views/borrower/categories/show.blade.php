@extends('layouts.app')

@section('content')

<div style="background:#d9e2b0; min-height:100vh; padding:40px 80px;">

    <style>
    .category-top{
        margin-bottom:30px;
    }

    .search-box{
        width:350px;
        display:flex;
        margin-bottom:15px;
    }

    .search-box input{
        flex:1;
        padding:10px 15px;
        border:none;
        border-radius:20px 0 0 20px;
        background:#7a2f2f;
        color:white;
        outline:none;
    }

    .search-box input::placeholder{
        color:#eee;
    }

    .search-box button{
        border:none;
        padding:10px 15px;
        background:#5c2020;
        color:white;
        border-radius:0 20px 20px 0;
        cursor:pointer;
    }

    .category-menu{
        display:flex;
        gap:25px;
        font-size:14px;
        flex-wrap:wrap;
    }

    .category-menu a{
        text-decoration:none;
        color:#222;
        padding-bottom:5px;
    }

    .category-menu a.active{
        border-bottom:2px solid #7a2f2f;
        font-weight:600;
    }

    .section-title{
        font-weight:600;
        margin:20px 0;
        font-size:20px;
    }

    .book-section{
        background:#e8dc86;
        padding:25px;
        border-radius:10px;
    }

    .book-grid{
        display:grid;
        grid-template-columns: repeat(6, 1fr);
        gap:25px;
    }

    .book-card{
        background:white;
        padding:15px;
        border-radius:8px;
        text-align:center;
        box-shadow:0 4px 12px rgba(0,0,0,0.08);
        transition:0.2s;
        position:relative;
    }

    .book-card:hover{
        transform:translateY(-5px);
    }

    .book-card img{
        width:100%;
        height:200px;
        object-fit:cover;
        border-radius:4px;
    }

    .detail-btn{
        margin-top:10px;
        background:#7a2f2f;
        color:white;
        border:none;
        padding:4px 14px;
        font-size:11px;
        border-radius:4px;
        cursor:pointer;
    }

   .wishlist-btn {
    background: none;
    border: none;
    cursor: pointer;
}

.love {
    font-size: 22px;
    color: #aaa;
    transition: 0.3s;
}

.love.active {
    color: hotpink;
}
    @media(max-width:1200px){
        .book-grid{ grid-template-columns: repeat(4,1fr); }
    }

    @media(max-width:768px){
        .book-grid{ grid-template-columns: repeat(2,1fr); }
    }

    @media(max-width:500px){
        .book-grid{ grid-template-columns: repeat(1,1fr); }
    }
    </style>


    <!-- SEARCH + CATEGORY MENU -->
    <div class="category-top">

        <form method="GET"
      action="{{ route('borrower.category.show', $category->id ?? request('category')) }}"
      class="search-box">

    <input type="text"
           name="search"
           placeholder="Search..."
           value="{{ request('search') }}">

    <button type="submit">🔍</button>
</form>

        <div class="category-menu">
            @foreach($allCategories as $cat)
                <a href="{{ route('borrower.category.show',$cat->id) }}"
                   class="{{ $category->id == $cat->id ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

    </div>


    <!-- CATEGORY TITLE -->
    <div class="section-title">
        {{ $category->name }}
    </div>


    <!-- BOOK SECTION -->
    <div class="book-section">

        <div class="book-grid">
    @forelse($books as $book)

        <div class="book-card">

            <img src="{{ asset('storage/'.$book->cover) }}" 
                 alt="{{ $book->title }}">

            <a href="{{ route('borrower.book.show',$book->id) }}">
                <button class="detail-btn">
                    Detail
                </button>
            </a>

            <form action="{{ route('borrower.favorite.toggle', $book->id) }}" 
      method="POST"
      style="margin-top:10px;">

    @csrf

    <button type="submit"
            style="padding:8px 20px; background:red; color:white;">
        CLICK TEST
    </button>

</form>
        </div>

    @empty
        <p>Tidak ada buku dalam kategori ini.</p>
    @endforelse
</div>
    </div>

</div>

@endsection
