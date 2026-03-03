@extends('layouts.app')

@section('content')

<style>
body {
    body {
    background:#444A54;
    
}
}

.profile-wrapper {
    min-height: 80vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.profile-card {
    background: #EFF1F5;
    width: 100%;
    max-width: 500px;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.profile-card h2 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 600;
    color: #1e293b;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 500;
    margin-bottom: 8px;
    display: block;
    color: #334155;
}

.form-control {
    width: 100%;
    padding: 10px 15px;
    border-radius: 8px;
    border: 1px solid #444A54;
    transition: 0.3s;
    font-size: 14px;
}

.form-control:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}

.btn-update {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #444A54;
    color: white;
    font-weight: 500;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-update:hover {
    background: #525a66;
}

.success-message {
    background: #dcfce7;
    color: #166534;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    text-align: center;
    font-size: 14px;
}
/* POPUP OVERLAY */
.popup-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    animation: fadeIn 0.3s ease;
}

/* POPUP BOX */
.popup-box {
    background: white;
    padding: 40px 60px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    animation: scaleIn 0.3s ease;
}

/* CHECKMARK */
.checkmark-circle {
    width: 80px;
    height: 80px;
    background: #22c55e;
    color: white;
    font-size: 40px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 20px;
}

/* TEXT */
.popup-box p {
    font-size: 18px;
    color: #1e293b;
    font-weight: 500;
}

/* ANIMATIONS */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}

@keyframes scaleIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
</style>

<div class="profile-wrapper">
    <div class="profile-card">

        <h2>Edit Profile</h2>

        <form action="{{ route('borrower.profile.update') }}" method="POST">
            @csrf

            {{-- Nama --}}
            <div class="form-group">
                <label>Nama</label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-control"
                    value="{{ auth()->user()->name }}"
                >
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label>Email</label>
                <input 
                    type="email" 
                    name="email" 
                    class="form-control"
                    value="{{ auth()->user()->email }}"
                >
            </div>

            <button type="submit" class="btn-update">
                Update Profile
            </button>

        </form>

    </div>
    @if(session('success'))
<div id="successPopup" class="popup-overlay">
    <div class="popup-box">
        <div class="checkmark-circle">
            ✓
        </div>
        <p>Your data has been updated</p>
    </div>
</div>
@endif
</div>

@endsection