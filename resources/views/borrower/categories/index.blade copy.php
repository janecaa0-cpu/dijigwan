@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h3 class="mb-4">Categories</h3>

    <div class="row g-4">
        @foreach($categories as $category)
            <div class="col-md-3">
                <a href="{{ route('borrower.category.show', $category->id) }}"
                   class="text-decoration-none">

                    <div class="card shadow-sm border-0 text-center p-4 hover-card">
                        <h5 class="mb-0 text-dark">
                            {{ $category->name }}
                        </h5>
                    </div>

                </a>
            </div>
        @endforeach
    </div>

</div>
@endsection