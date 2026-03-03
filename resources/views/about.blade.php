<!DOCTYPE html>
<html>
<head>
<title>About - DijiGwan</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
html, body{
    margin:0;
    overflow-x:hidden;
    font-family:'Georgia', serif;
    background:#EFF1F5;
}

/* ❄ SNOW EFFECT */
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
    z-index: 1;
}

@keyframes snowMove {
    from { background-position: 0 0, 0 0, 0 0; }
    to { background-position: 0 1000px, 0 800px, 0 600px; }
}

/* ================= NAVBAR ================= */
.navbar{
    display:flex;
    align-items:center;
    padding:18px 60px;
    background:#1e2430;
    position: relative;   /* WAJIB ADA */
    z-index: 1000;        /* bikin di atas snow */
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

.nav-links{
    display:flex;
    align-items:center;
    gap:35px;
    margin-left:788px;  /* 🔥 atur jaraknya dari logo */
}

.nav-links a{
    text-decoration:none;
    color:#EFF1F5;        /* putih normal */
    font-size:16px;
    transition:0.3s;
}

.nav-links a:visited{
    color:#EFF1F5;        /* biar ga jadi ungu */
}

.nav-links a:hover{
    color:#ffffff;        /* hover tetap putih */
}
.nav-links a.active{
    color:white;
    font-weight:600;
}
/* PROFILE */
.nav-profile img{
    width:42px;
    height:42px;
    border-radius:50%;
    object-fit:cover;
}
.nav-profile{
    margin-left:auto;
}
/* DROPDOWN */
.dropdown{
    position:relative;
}

.category-toggle{
    color:#EFF1F5;
    cursor:pointer;
}

/* DROPDOWN MENU */
.dropdown-menu{
    position:absolute;
    top:100%;
    left:0;
    background: radial-gradient(
    circle at 50% 30%,
    rgba(36,49,64,0.9) 0%,
    rgba(20,28,38,0.95) 50%,
    #0f1720 100%
);
    padding:20px 25px;
    border-radius:20px;
    width:200px;
    display:none;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    z-index:9999;
}

.dropdown-menu a{
    display:block;
    margin-bottom:12px;
    text-decoration:none;
    color:#333;
}

.dropdown-menu a:visited{
    color:#333;
}

.dropdown:hover .dropdown-menu{
    display:block;
}

.profile-btn {
    background-color: #7b2b30; /* sesuaikan warna tema kamu */
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s ease;
}

.profile-btn:hover {
    background-color: #9c3a40;
    color: white;
}

/* ================= ABOUT SECTION ================= */
.about-section{
    background:#cfd8e3;
    padding:90px 70px;
}

.about-section h1{
    font-size:42px;
    margin-bottom:20px;
    color:#2d2d2d;
}

.about-section p{
    font-size:22px;
    line-height:1.8;
    max-width:1100px;
    color:#333;
}
.about-card{
    background: #2E384D;
    max-width: 900px;
    margin: auto;
    padding: 50px 60px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    text-align: left;
}

.about-card h1{
    margin-top: 0;
    font-size: 36px;
    color: #EFF1F5;
}

.about-card p{
    font-size: 18px;
    line-height: 1.8;
    color: #EFF1F5;
}
/* ================= STATS ================= */
.about-stats{
    display:flex;
    justify-content:center;
    gap:50px;
    margin:60px 0;
    background:#2E384D;
}

.stat-box{
    text-align:center;
    background:#000;
    padding:30px 40px;
    border-radius:15px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.stat-box:hover{
    transform:translateY(-6px);
}

.stat-box h2{
    color:#7b2b30;
    margin:0;
    font-size:28px;
}

.stat-box p{
    margin-top:8px;
    color:#555;
}

/* ================= VISION MISSION ================= */
.vision-mission{
    display:flex;
    justify-content:center;
    gap:40px;
    margin-bottom:60px;
}

.vm-box{
    width:350px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.vm-box:hover{
    transform:translateY(-6px);
}

.vm-box h3{
    margin-bottom:15px;
    color:#7b2b30;
}

/* ================= DIVIDER ================= */
.about-divider{
    width:100px;
    height:4px;
    background:#7b2b30;
    margin:60px auto;
    border-radius:10px;
}

/* ================= IMAGE ================= */
.about-image img{
    width:100%;
    height:350px;
    object-fit:cover;
    display:block;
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

.footer-col.rating{
    padding-right:10px;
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
    gap:80px; /* jarak antar menu lebih jauh */
    font-size:18px; /* font dibesarin */
    font-weight:500;
    letter-spacing:1px;
}
.footer-menu span{
    cursor:pointer;
    transition:0.3s;
}

.footer-menu span:hover{
    color:#000;
    transform:translateY(-2px);
}

.social{
    display:flex;
    align-items:center;
    gap:18px;
    font-size:22px;
    color:#1E222A;
}
.nav-profile a.profile-btn,
.nav-profile a.profile-btn:visited,
.nav-profile a.profile-btn:active {
    background-color: #C3D1EB;
    color: black !important;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 600;
    text-decoration: none !important;
    display: inline-block;
}

.nav-profile a.profile-btn:hover {
    background-color: #C3D1EB;
    color: black !important;
}
/* ===== PROFILE DROPDOWN ===== */

.nav-profile {
    margin-left: auto;
    position: relative;
}

.profile-btn {
    background-color: #C3D1EB;
    color: black;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    display: inline-block;
}

.profile-dropdown-menu {
    position: absolute;
    right: 0;
    top: 50px;
    background: white;
    width: 160px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    display: none;
    overflow: hidden;
    z-index: 9999;
}

.profile-dropdown-menu a,
.profile-dropdown-menu button {
    display: block;
    width: 100%;
    padding: 12px;
    text-align: left;
    border: none;
    background: none;
    text-decoration: none;
    color: #333;
    cursor: pointer;
}

.profile-dropdown-menu a:hover,
.profile-dropdown-menu button:hover {
    background: #f2f2f2;
}
</style>
</head>

<body>

<div class="snow"></div>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <img src="{{ asset('images/logobookiy.jpg') }}" alt="logo">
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

    <a href="{{ route('about') }}">About</a>
</div>

    <div class="nav-profile">
        <a href="{{ route('borrower.profile.edit') }}" class="profile-btn">
            {{ Auth::user()->name }}
        </a>
    </div>
</div>

<!-- ABOUT -->
<section class="about-section">
    <div class="about-card">
        <h1>About Us</h1>
        <p>
            Dijigwan platform is a platform specifically for searching and borrowing books digitally.
            Dijigwan platform provides many books for you to choose from as you like.
            We would be very grateful if you enjoy our platform and give a good rating.
            Thank you, Diji chingku~
        </p>
    </div>
</section>

<div class="about-stats">
    <div class="stat-box">
        <h2>1,200+</h2>
        <p>Books Available</p>
    </div>
    <div class="stat-box">
        <h2>800+</h2>
        <p>Active Users</p>
    </div>
    <div class="stat-box">
        <h2>350+</h2>
        <p>Daily Borrow</p>
    </div>
</div>

<div class="vision-mission">
    <div class="vm-box">
        <h3>Our Vision</h3>
        <p>To become a modern digital library platform that is easy, fast, and accessible for everyone.</p>
    </div>
    <div class="vm-box">
        <h3>Our Mission</h3>
        <p>Providing quality books and making reading more practical in the digital era.</p>
    </div>
</div>

<div class="about-divider"></div>

<div class="about-image">
    <img src="{{ asset('images/bukukebuka.jpeg') }}">
</div>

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
        <span>About</span>
        <span>Collections</span>
    </div>

    <!-- Rating -->
    <div class="footer-col rating rating-box">
        
    </div>

    <div class="footer-col social">
    <div>Our Social Media</div>

    <!-- WhatsApp -->
    <a href="https://wa.me/6281234567890" target="_blank">
        <span>📞</span>
    </a>
    <!-- Instagram -->
    <a href="https://instagram.com/usernamekamu" target="_blank">
        <span>📷</span>
    </a>
</div>

</div>
<script>
const stars = document.querySelectorAll("#ratingStars span");
stars.forEach(star => {
    star.addEventListener("click", () => {
        let value = star.getAttribute("data-value");
        stars.forEach(s => s.classList.remove("active"));
        for(let i = 0; i < value; i++){
            stars[i].classList.add("active");
        }
    });
});
</script>

</body>
</html>