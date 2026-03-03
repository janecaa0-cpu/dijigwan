<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>DijiGwan</title>

<style>
body{
    margin:0;
    font-family: serif;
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
    z-index: 9999;
}

@keyframes snowMove {
    from { background-position: 0 0, 0 0, 0 0; }
    to { background-position: 0 1000px, 0 800px, 0 600px; }
}

/* ================= NAVBAR ================= */
.navbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:18px 70px;
    background:#1E222A;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:bold;
    font-size:18px;
    color:#EFF1F5;
}

.logo img{
    width:36px;
    height:36px;
    border-radius:50%;
    object-fit:cover;

}
.nav-links{
    display:flex;
    align-items:center;
    gap:30px;
}

.nav-links a{
    text-decoration:none;
    color:#EFF1F5;
    font-size:16px;
}


/* ================= HERO ================= */
.hero{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:120px 80px 95px;
}

.hero-left{
    max-width:750px;
    margin-left:60px;
}

.hero-left h1{
    color:#1E222A;
    font-size:62px;
    line-height:1.05;
    margin:0;
}

.hero-left span{
    font-size:36px;
    font-weight:400;  
    margin-left:15px;
}

.hero-left h1 div{
    position:relative;
    display:inline-block;
    padding-bottom:8px;
    margin-bottom:10px;
}

.hero-left h1 div::after{
    content:"";
    position:absolute;
    left:0;
    bottom:0;
    width:100%;
    height:2px;
    background:#1E222A;
}

/* Panjangkan garis LESS SCROLLING saja */
.hero-left h1 div:first-child::after{
    width:130%;
}

.hero-img{
    width:420px;
}

/* ================= MIDDLE ================= */
.middle{
    background:#111722;
    color:#F2F2F2;
    padding:65px 80px;
    font-size:24px;
    line-height:1.6;
}

.middle small{
    display:block;
    margin-top:30px;
    font-size:16px;
    color:#CFCFCF;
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
/* ================= HERO IMPROVEMENT ================= */

.hero{
    position:relative;
}

.hero::before{
    content:"";
    position:absolute;
    width:500px;
    height:500px;
    background:radial-gradient(circle, rgba(30,34,42,0.08) 0%, transparent 70%);
    top:-100px;
    left:-100px;
    z-index:0;
}

.hero-left{
    position:relative;
    z-index:1;
}

.hero-text{
    margin-top:30px;
    font-size:18px;
    line-height:1.8;
    color:#444;
    max-width:600px;
}

/* ================= FEATURE SECTION ================= */



/* ================= CATEGORY PREVIEW ================= */

.book-types{
    background:#111722;
    color:white;
    text-align:center;
    padding:50px 20px 80px;
}

.book-types h2{
    margin:0;
    font-size:30px;
}

.book-types p{
    color:#EFF1F5;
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

/* ================= CTA ================= */

.cta{
    background:#111722;
    color:white;
    padding:90px 80px;
    text-align:center;
}

.cta h2{
    font-size:38px;
    margin-bottom:20px;
}

.cta p{
    font-size:18px;
    margin-bottom:30px;
    color:#ccc;
}

.cta a{
    display:inline-block;
    padding:12px 35px;
    background:#EFF1F5;
    color:black;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
    transition:0.3s;
}

.cta a:hover{
    background:#d9dde3;
}
</style>

</head>
<body>
 <!-- ❄ SNOW LAYER -->
<div class="snow"></div>

<div class="navbar">
    
    <div class="logo">
    <img src="{{ asset('images/logobookiy.jpg') }}" alt="logo">
    <span>DijiGwan</span>
</div>

    <div class="nav-links">
    </div>
</div>

<div class="hero">
    <div class="hero-left">
        <h1>
            <div>LESS <span>SCROLLING</span></div>
            <div>MORE <span>READING</span></div>
        </h1>

        <p class="hero-text">
        
“Instead of spending hours endlessly scrolling through your phone, choose to invest your time in reading a digital book. Social media may entertain you for a few moments, but books can educate and inspire you for a lifetime. Every page you read helps you gain new knowledge, sharpen your thinking, and see the world from a wider perspective.
<br>
<br>
Your phone is not just a tool for distraction — it can also be a powerful source of growth. The same screen that shows endless posts can also open the door to new ideas, meaningful stories, and valuable lessons. Open a digital book today, and let your time online become time well spent, bringing you closer to a smarter, wiser, and more confident version of yourself.”
        </p>
    </div>

    <img class="hero-img" src="{{ asset('images/bookiy.jpeg') }}">
</div>

<!-- CATEGORY PREVIEW -->

<!-- CTA -->
<div class="cta">
    <h2>Start Your Reading Journey Today</h2>
    <p>Discover knowledge, imagination, and inspiration in every page.</p>
    <a href="{{ route('login') }}">Login Now</a>
</div>
<div class="middle">
    This website makes it easier for you to borrow books from digital libraries.

    <small>
        Want to see more? Please login first
    </small>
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

</body>
</html>

