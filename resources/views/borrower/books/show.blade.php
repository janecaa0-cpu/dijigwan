@extends('layouts.app')

@section('content')

<div style="background:#cfd6df; min-height:100vh; padding:80px; display:flex; justify-content:center;">

    <div style="background:white; width:900px; display:flex; gap:50px; padding:40px; border-radius:8px; box-shadow:0 10px 25px rgba(0,0,0,0.15);">

        <img src="{{ asset('storage/'.$book->cover) }}" 
             style="width:280px; height:380px; object-fit:cover; border-radius:6px;">

        <div>
            <h2>{{ $book->title }}</h2>

            <p><strong>Writer:</strong> {{ $book->writer }}</p>
            <p><strong>Publisher:</strong> {{ $book->publisher }}</p>
            <p><strong>Year:</strong> {{ $book->year }}</p>
            <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
            <p><strong>Stock:</strong> {{ $book->stock }}</p>

            <hr>

            <p>{{ $book->description }}</p>

            <a href="{{ url()->previous() }}" 
               style="display:inline-block; margin-top:20px; background:#1f2329; color:white; padding:8px 25px; text-decoration:none;">
                Back
            </a>
        </div>

    </div>

</div>

@endsection