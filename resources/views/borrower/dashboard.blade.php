<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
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
    z-index: 0;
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
    background-color: #ffffff;
    color: black;
}
/* ================= HERO ================= */
.hero{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:80px 70px;
    max-width:1200px;
    margin:0 auto;
    position:relative;
    margin-top: -1px;
    
   
}

.hero-left span{
    font-size:25px;
    font-weight:400;  
    margin-left:35px;   /* hapus jarak */
}

.hero-left h1 div{
    position:relative;
    display:inline-block;
    padding-bottom:8px;
    margin-bottom:10px;
    
}

.hero-left h1 div::after{
    display:none;

}

.hero-img{
    width:400px;
    max-width:100%;
}

/* SVG WAVE FIX */
.hero svg{
    position:absolute;
    bottom:-1px;
    left:0;
    width:100%;
    height:140px;
    pointer-events:none;
}

svg{
    display:block;
    line-height:0;
    margin-bottom:-5px;
}

/* ================= BOOK TYPES ================= */
.book-types{
    background: radial-gradient(
    circle at 50% 30%,
    rgba(36,49,64,0.9) 0%,
    rgba(20,28,38,0.95) 50%,
    #0f1720 100%
);
    color:white;
    text-align:center;
    padding:50px 20px 80px;
}

.book-types h2{
    margin:0;
    font-size:30px;
}

.book-types p{
    color:#ccc;
    margin-top:10px;
}

.categories{
    display:flex;
    justify-content:center;
    gap:45px;
    margin-top:45px;
    flex-wrap:wrap;
}

.category{
    text-align:center;
    color:#ddd;
}

.circle{
    width:75px;
    height:75px;
    background:#444A54;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:auto;
    font-size:28px;
    margin-bottom:10px;
    transition:0.3s;
}

.circle:hover{
    background:#444A54;
    color:black;
}

.circle img{
    width:50px;
    height:50px;
    object-fit:contain;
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
.social-icon{
    width:50px;   /* kecil banget */
    height:50px;
    object-fit:contain;
    transition:0.3s;
}

.social-icon:hover{
    transform:scale(1.2);
}

/* RESPONSIVE */
@media(max-width:900px){
    .hero{
        flex-direction:column;
        text-align:center;
    }

    .hero-left, .hero-img{
        width:100%;
    }

    .hero-img{
        margin-top:40px;
    }

    .navbar{
        flex-direction:column;
        gap:15px;
    }
}

/* FIX LINE */
.hero-left h1 div:first-child::after{
    width:180%;
}
img{
    max-width:100%;
    height:auto;
    display:block;
}
.hero {
    border-top: none !important;
    margin-top: 0 !important;
}
/* ===== FIX PROFILE BUTTON SAJA ===== */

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

.profile-btn{
    background:#C3D1EB;
    font-family: 'Poppins', sans-serif;
    color:black;
    padding:5px 18px;;
    border-radius:25px;
    font-weight:597;
    border:2px solid rgba(255,255,255,0.3);
    cursor:pointer;
    transition:0.3s;
    font-size:16px;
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
/* ================= REAL DASHBOARD UI ================= */

.welcome-section{
    padding:50px 70px;
    background:#0f1720;
    color:white;
    border-radius:0;
}

.welcome-title{
    font-size:28px;
    font-weight:600;
}

.welcome-sub{
    margin-top:10px;
    color:#ccc;
}

.quick-actions{
    margin-top:25px;
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.quick-btn{
    background:white;
    color:#1e2430;
    padding:10px 20px;
    border-radius:25px;
    font-weight:600;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.quick-btn:hover{
    background:#C3D1EB;
}

/* PROGRESS SECTION */
.reading-progress{
    padding:60px 70px;
    background: radial-gradient(
    circle at 50% 30%,
    rgba(36,49,64,0.9) 0%,
    rgba(20,28,38,0.95) 50%,
    #0f1720 100%
);
}

.progress-card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    max-width:500px;
}

.progress-title{
    font-weight:600;
}

.progress-bar{
    margin-top:15px;
    background:#e0e0e0;
    height:10px;
    border-radius:10px;
    overflow:hidden;
}

.progress-fill{
    width:65%;
    height:100%;
    background:#1e2430;
}

/* TRENDING */
.trending-section{
    padding:60px 70px;
    background:white;
}

.trending-grid{
    display:flex;
    gap:25px;
    overflow-x:auto;
    padding-bottom:10px;
}

.trending-card{
    min-width:180px;
    background:#f8f9fb;
    border-radius:15px;
    padding:15px;
    transition:0.3s;
}

.trending-card:hover{
    transform:translateY(-6px);
}

.trending-card img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:10px;
}

.trending-title{
    margin-top:10px;
    font-weight:600;
    font-size:14px;
}
/* ================= ABOUT SECTION ================= */

.about-section{
    padding:80px 70px;
    background:white;
}

.about-container{
    max-width:1200px;
    margin:auto;
    display:flex;
    align-items:center;
    gap:60px;
    flex-wrap:wrap;
}

.about-image{
    flex:1;
}

.about-image img{
    width:100%;
    height:420px;
    object-fit:cover;
    border-radius:18px;
    box-shadow:none; /* 🔥 hapus bayangan */
}

.about-text{
    flex:1;
}

.about-text h2{
    font-size:42px;   /* 🔥 judul lebih besar */
    font-weight:700;
    margin-bottom:25px;
    color:#1e2430;
}

.about-text p{
    color:#555;
    line-height:1.9;
    font-size:19px;   /* 🔥 isi teks dibesarin */
}

/* responsive */
@media(max-width:900px){
    .about-container{
        flex-direction:column;
        text-align:center;
    }
}
</style>
</head>

<body>

<div class="snow"></div>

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

    <a href="{{ route('borrower.collections.index') }}"
   class="{{ request()->routeIs('borrower.collections.*') ? 'active' : '' }}">
   Collections
</a>
</div>

    <!-- PROFILE -->
    <div class="nav-profile dropdown">
    <div class="profile-btn" onclick="toggleProfile()">
        {{ Auth::user()->name }}
    </div>

    <div class="profile-dropdown-menu" id="profileDropdown">
        <a href="{{ route('borrower.profile.edit') }}">Edit Profile</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</div>
        </a>
    </div>

</div>

 

</div>

</div>

</div>

<!-- HERO -->
<div class="hero">
    <div class="hero-left">
        <h1>
            <div>LESS <span>SCROLLING</span></div><br>
            <div>MORE <span>READING</span></div>
        </h1>

        <p class="hero-text">
“Instead of spending hours endlessly scrolling through your phone, choose to invest your time <br>in reading a digital book.
Social media may entertain you for a few moments, but books can educate and <br>inspire you for a lifetime. 
Every page you read helps you gain new knowledge, sharpen your thinking,<br> and see the world from a wider perspective.
<br><br>
Your phone is not just a tool for distraction — it can also be a powerful source of growth. 
The same screen <br>that shows endless posts can also open the door to new ideas, meaningful stories, and valuable lessons.<br> 
Open a digital book today, and let your time online become time well spent, bringing you closer <br>to a smarter, wiser, and more confident version of yourself.”
        </p>
    </div>

    <img class="hero-img" src="{{ asset('images/bookiy.jpeg') }}">
</div>

<svg viewBox="0 0 1440 120" preserveAspectRatio="none">
    <path fill="#0f1720"
          d="M0,0 Q720,120 1440,0 L1440,120 L0,120 Z">
    </path>
</svg>

<div class="welcome-section">
    <div class="welcome-title">
        Welcome back, {{ Auth::user()->name }} 👋
    </div>
    <div class="welcome-sub">
        Continue your reading journey and discover something new today.
    </div>

    <div class="quick-actions">
    <a href="{{ route('borrower.category.index') }}" class="quick-btn">Browse Books</a>
    <a href="{{ route('borrower.loans.index') }}" class="quick-btn">My Borrowed Books</a>
</div>
</div>

<!-- ================= ABOUT ================= -->
<div class="about-section">

    <div class="about-container">

        <!-- IMAGE LEFT -->
        <div class="about-image">
            <img src="{{ asset('images/kubu.png') }}" alt="About DijiGwan">
        </div>

        <!-- TEXT RIGHT -->
        <div class="about-text">
            <h2>About DijiGwan</h2>

            <p>
            Dijigwan platform is a platform specifically for searching and borrowing books digitally.
            Dijigwan platform provides many books for you to choose from as you like.
            We would be very grateful if you enjoy our platform and give a good rating.
            Thank you, Diji chingku~
            </p>

        </div>

    </div>

</div>
<!-- BOOK TYPES -->
<div class="book-types">
    <h2>Book Types</h2>
    <p>want to see more? click catalog</p>

    <div class="categories">
        <div class="category">
            <div class="circle">
                <img src="{{ asset('images/educrop.jpeg') }}">
            </div>
            <p>Education</p>
        </div>

        <div class="category">
            <div class="circle">
                <img src="{{ asset('images/histocrop.jpeg') }}">
            </div>
            <p>History</p>
        </div>

        <div class="category">
            <div class="circle">
                <img src="{{ asset('images/fantacrop.jpeg') }}">
            </div>
            <p>Fictions</p>
        </div>

        <div class="category">
            <div class="circle">
                <img src="{{ asset('images/biocrop.jpeg') }}">
            </div>
            <p>Non Fictions</p>
        </div>

        <div class="category">
            <div class="circle">
                <img src="{{ asset('images/sophy.jpeg') }}">
            </div>
            <p>Philosophy</p>
        </div>
    </div>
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

    <!-- Rating -->
    <div class="footer-col rating rating-box">
        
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

<script>
function toggleProfile() {
    const menu = document.getElementById("profileDropdown");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

window.addEventListener("click", function(e) {
    if (!e.target.closest(".nav-profile")) {
        const menu = document.getElementById("profileDropdown");
        if(menu) menu.style.display = "none";
    }
});
</script>
</body>
</html>