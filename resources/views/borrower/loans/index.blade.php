@extends('layouts.app')

@section('content')

<style>
.loans-wrapper{
    padding:60px 80px;
    background:#C3D1EB;
    min-height:80vh;
}

.loans-title{
    font-size:28px;
    font-weight:600;
    margin-bottom:30px;
}

.loan-table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.loan-table th{
    background:#0f1720;
    color:white;
    padding:15px;
    text-align:left;
    font-weight:500;
}

.loan-table td{
    padding:15px;
    border-bottom:1px solid #eee;
}

.loan-table tr:hover{
    background:#f9fafc;
}

.status-badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
    display:inline-block;
}

.pending{ background:#ffe8a3; color:#9a6b00; }
.approved{ background:#c7f7d4; color:#0b6b32; }
.rejected{ background:#ffd6d6; color:#8a0000; }
.returned{ background:#dbeafe; color:#1e3a8a; }

.empty-box{
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}
</style>

<div class="loans-wrapper">

    <div class="loans-title">
        📚 My Borrowed Books
    </div>

    @if($loans->isEmpty())

        <div class="empty-box">
            <h3>No Borrowing History Yet</h3>
            <p>You haven't borrowed any books.</p>
            <a href="{{ route('borrower.category.index') }}" 
               style="display:inline-block;margin-top:15px;
                      padding:10px 20px;
                      background:#0f1720;
                      color:white;
                      border-radius:25px;
                      text-decoration:none;">
                Browse Books
            </a>
        </div>

    @else

        <table class="loan-table">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Borrow Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

                @foreach($loans as $loan)
                <tr>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->borrow_date }}</td>
                    <td>{{ $loan->due_date }}</td>
                    <td>
                        <span class="status-badge {{ $loan->status }}">
                            {{ ucfirst($loan->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>

    @endif

</div>

@endsection