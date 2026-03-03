<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>DijiGwan</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>

/* ===== GLOBAL ===== */
html, body{
    margin:0;
    padding:0;
    height:100%;
    font-family:'Georgia', serif;
    background:#C3D1EB;
}

body{
    display:flex;
    flex-direction:column;
    min-height:100vh;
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

.main-wrapper{
    flex:1;
    display:flex;
    flex-direction:column;
}

/* ================= NAVBAR ================= */
.navbar{
    display:flex;
    align-items:center;
    padding:18px 60px;
    background:#1e2430;
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* LOGO */
.nav-left{
    display:flex;
    align-items:center;
    gap:12px;
}

.nav-left img{
    width:40px;
    height:40px;
    object-fit:cover;
    border-radius:50%;
}

.nav-left span{
    color:#EFF1F5;
    font-weight:600;
    font-size:18px;
}

/* NAV LINKS */
.nav-links{
    display:flex;
    align-items:center;
    gap:35px;
    margin-left:auto;   /* ✅ dorong ke kanan */
}

.nav-links a{
    text-decoration:none;
    color:#EFF1F5;
    font-size:16px;
    transition:0.3s;
}

.nav-links a:hover{
    color:white;
}

.nav-links a.active{
    font-weight:600;
    color:white;
}

/* ===== PROFILE ===== */
.profile-dropdown{
    margin-left:20px;   /* jarak kecil dari menu */
    position:relative;
}

/* Capsule button (tanpa icon) */
.profile-btn{
    background:#C3D1EB;
    color:black;
    padding:5px 18px;;
    border-radius:25px;
    font-weight:597;
    border:2px solid rgba(255,255,255,0.3);
    cursor:pointer;
    transition:0.3s;
    font-size:16px;
}

.profile-btn:hover{
    background:white;
}

/* DROPDOWN MENU */
.profile-dropdown-menu{
    position:absolute;
    right:0;
    top:55px;
    background:white;
    width:170px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    display:none;
    overflow:hidden;
    z-index:9999;
}

.profile-dropdown-menu a,
.profile-dropdown-menu button{
    display:block;
    width:100%;
    padding:12px 15px;
    text-align:left;
    border:none;
    background:none;
    text-decoration:none;
    color:#333;
    cursor:pointer;
}

.profile-dropdown-menu a:hover,
.profile-dropdown-menu button:hover{
    background:#f2f2f2;
}

/* ================= FOOTER ================= */
.footer{
    background:#EDEDED;
    padding:35px 120px;
    display:flex;
    align-items:center;
    justify-content:space-between;
}

.footer-col{
    display:flex;
    align-items:center;
    gap:15px;
    padding:0 35px;
    font-size:14px;
}

.footer-col:not(:first-child){
    border-left:1px solid #B0B0B0;
}

.footer-brand{
    display:flex;
    align-items:center;
    gap:12px;
}

.footer-brand img{
    width:40px;
    height:40px;
    border-radius:50%;
}

.footer-small{
    font-size:12px;
    color:#555;
}

.footer-menu{
    display:flex;
    gap:80px;
    font-size:18px;
    font-weight:500;
}

.social{
    display:flex;
    align-items:center;
    gap:18px;
    font-size:22px;
    color:#1E222A;
}
.social-icon{
    width:50px;   /* kecil banget */
    height:50px;
    object-fit:contain;
    transition:0.3s;
}

.social-icon:hover{
    transform:scale(1.2);
}

</style>
</head>

<body>
<div class="snow"></div>
<div class="main-wrapper">

<!-- NAVBAR -->
<div class="navbar">

    <div class="nav-left">
        <img src="{{ asset('images/logobookiy.jpg') }}">
        <span>DijiGwan</span>
    </div>

    <div class="nav-links">
        <a href="{{ route('borrower.dashboard') }}"
           class="{{ request()->routeIs('borrower.dashboard') ? 'active' : '' }}">
           Home
        </a>

        <a href="{{ route('borrower.category.index') }}"
           class="{{ request()->routeIs('borrower.category.*') ? 'active' : '' }}">
           Catalog
        </a>

        <a href="{{ route('borrower.loans.index') }}"
           class="{{ request()->routeIs('borrower.loans.*') ? 'active' : '' }}">
           My Loans
        </a>

        <a href="{{ route('borrower.collections.index') }}"
   class="{{ request()->routeIs('borrower.collections.*') ? 'active' : '' }}">
   Collections
</a>
    </div>

    <!-- PROFILE -->
    <div class="profile-dropdown">

        <button class="profile-btn" onclick="toggleMenu()">
            {{ Auth::user()->name }}
        </button>

        <div class="profile-dropdown-menu" id="profileMenu">
            <a href="{{ route('borrower.profile.edit') }}">Edit Profile</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

</div>

@yield('content')

</div>

<!-- FOOTER -->
<div class="footer">

    <div class="footer-col footer-brand">
        <img src="{{ asset('images/logobookiy.jpg') }}">
        <div>
            <b>DijiGwan</b><br>
            <div class="footer-small">
                Less Scrolling<br>
                More Reading
            </div>
        </div>
    </div>

    <div class="footer-col footer-menu">
        <span>Home</span>
        <span>Catalog</span>
        <span>My Loans</span>
        <span>Collections</span>
    </div>

    <div class="footer-col social">
    <div>Our Social Media</div>

    <a href="https://wa.me/081289578562" target="_blank">
        <img src="{{ asset('images/wa.png') }}" alt="WhatsApp" class="social-icon">
    </a>

    <a href="https://instagram.com/hi_dijichingku" target="_blank">
        <img src="{{ asset('images/ig.png') }}" alt="Instagram" class="social-icon">
    </a>
</div>

</div>

<script>
function toggleMenu(){
    const menu = document.getElementById("profileMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

window.addEventListener("click", function(e){
    if(!e.target.closest(".profile-dropdown")){
        const menu = document.getElementById("profileMenu");
        if(menu) menu.style.display = "none";
    }
});
</script>
<script>
function toggleLove(element) {
    element.classList.toggle("active");

    if (element.classList.contains("active")) {
        element.innerHTML = "♥";
    } else {
        element.innerHTML = "♡";
    }
}
</script>
<script>
const stars = document.querySelectorAll('.star-rating span');
const ratingInput = document.getElementById('ratingInput');

stars.forEach(star => {
    star.addEventListener('click', function () {

        let value = this.getAttribute('data-value');
        ratingInput.value = value;

        stars.forEach(s => s.classList.remove('active'));

        for(let i = 0; i < value; i++){
            stars[i].classList.add('active');
        }
    });
});
</script>
@if(session('success'))
<script>
    setTimeout(() => {
        const popup = document.getElementById('successPopup');
        popup.style.animation = "fadeOut 0.5s ease forwards";
        setTimeout(() => {
            popup.remove();
        }, 500);
    }, 2000);
</script>
@endif
</body>
</html>