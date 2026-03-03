@extends('layouts.app')

@section('content')

<div style="padding:40px 60px; min-height:70vh;">
    
    <h2 style="margin-bottom:30px;">My Collections</h2>

    @if(session('success'))
        <div style="background:#d4edda; padding:10px 15px; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fill, minmax(220px, 1fr));
        gap:25px;
    ">
    
    @forelse($books as $book)

        <div style="
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 6px 15px rgba(0,0,0,0.07);
            transition:0.3s;
        "
        onmouseover="this.style.transform='translateY(-5px)'"
        onmouseout="this.style.transform='translateY(0)'"
        >

            {{-- COVER --}}
            <div style="height:280px; overflow:hidden;">
                @if($book->cover)
                    <img src="{{ asset('storage/'.$book->cover) }}" 
                         style="width:100%; height:100%; object-fit:cover;">
                @else
                    <div style="
                        width:100%;
                        height:100%;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        background:#e9ecef;
                        color:gray;
                    ">
                        No Cover
                    </div>
                @endif
            </div>

            {{-- CONTENT --}}
            <div style="padding:18px;">
                
                <h4 style="
                    margin:0 0 5px 0;
                    font-size:16px;
                    font-weight:600;
                ">
                    {{ $book->title }}
                </h4>

                <p style="
                    margin:0 0 10px 0;
                    color:gray;
                    font-size:14px;
                ">
                    {{ $book->writer }}
                </p>

                <a href="{{ route('borrower.book.show', $book->id) }}"
                   style="
                        display:inline-block;
                        margin-top:5px;
                        font-size:14px;
                        color:#3A6CF4;
                        text-decoration:none;
                        font-weight:500;
                   ">
                    View Detail →
                </a>

            </div>

        </div>

    @empty
        <div style="
            grid-column:1/-1;
            padding:40px;
            background:#f8f9fa;
            border-radius:10px;
            text-align:center;
            color:gray;
        ">
            No books in your collections yet.
        </div>
    @endforelse

    </div>

</div>

@endsection