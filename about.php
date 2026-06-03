<?php include("config.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Westlife | About</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    font-family:"Times New Roman", serif;
    background:#f5f5f5;
    color:#111;
    overflow-x:hidden;
}

/* ================= ANIMATIONS ================= */

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(60px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes fadeLeft{
    from{
        opacity:0;
        transform:translateX(-60px);
    }

    to{
        opacity:1;
        transform:translateX(0);
    }
}

@keyframes fadeRight{
    from{
        opacity:0;
        transform:translateX(60px);
    }

    to{
        opacity:1;
        transform:translateX(0);
    }
}

@keyframes zoomIn{
    from{
        opacity:0;
        transform:scale(0.8);
    }

    to{
        opacity:1;
        transform:scale(1);
    }
}

@keyframes float{
    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-10px);
    }

    100%{
        transform:translateY(0px);
    }
}

/* ================= NAVBAR ================= */

nav{
    width:100%;
    background:white;
    border-bottom:1px solid #ddd;
    padding:22px 70px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
    animation:fadeUp 1s ease;
}

.logo{
    font-size:42px;
    letter-spacing:10px;
    color:#4b3f2f;
    font-weight:bold;
}

nav ul{
    display:flex;
    list-style:none;
    gap:30px;
    align-items:center;
}

nav ul li a{
    text-decoration:none;
    color:black;
    font-size:15px;
    font-weight:bold;
    transition:0.3s;
    position:relative;
    overflow:hidden;
    display:inline-block;
    padding:14px 22px;
}

/* hover shine */

nav ul li a::after{
    content:'';
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.3);
    transition:0.5s;
}

nav ul li a:hover::after{
    left:100%;
}

nav ul li a:hover{
    color:#7a6248;
}

/* ACTIVE BUTTON FIX */

.active{
    background:#7b6a4d;
    color:white !important;
    display:inline-block;
    padding:14px 22px;
    position:relative;
    overflow:hidden;
    border-radius:2px;
}

.active::after{
    display:none;
}

/* ================= HERO ================= */

.hero{
    height:900px;
    background:
    linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.55)),
    url('https://1cms-img.imgix.net/Westlife.jpg?auto=compress');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;
}

.hero-content{
    animation:zoomIn 1.5s ease;
}

.hero-content h1{
    font-size:90px;
    letter-spacing:5px;
    margin-bottom:20px;
    animation:fadeUp 1.5s ease;
}

.hero-content p{
    font-size:26px;
    animation:fadeUp 2s ease;
}

/* ================= ABOUT ================= */

.about-section{
    width:85%;
    margin:auto;
    padding:100px 0;
}

.about-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
}

.about-text{
    animation:fadeLeft 1.5s ease;
}

.about-text h2{
    font-size:55px;
    margin-bottom:30px;
    color:#4b3f2f;
}

.about-text p{
    font-size:20px;
    line-height:2;
    margin-bottom:25px;
    color:#333;
}

.about-image{
    animation:fadeRight 1.5s ease;
}

.about-image img{
    width:100%;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    transition:0.5s;
    animation:float 5s infinite ease-in-out;
}

.about-image img:hover{
    transform:scale(1.03);
}

/* ================= QUOTE ================= */

.quote-section{
    width:85%;
    margin:0 auto 100px;
    background:white;
    padding:70px;
    text-align:center;
    border:1px solid #ddd;
    animation:fadeUp 1.5s ease;
    transition:0.4s;
}

.quote-section:hover{
    transform:translateY(-10px);
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

.quote-section h2{
    font-size:50px;
    margin-bottom:25px;
    color:#4b3f2f;
}

.quote-section p{
    font-size:28px;
    line-height:1.8;
    color:#444;
    font-style:italic;
}

/* ================= ACHIEVEMENTS ================= */

.achievement-title{
    text-align:center;
    font-size:60px;
    margin-bottom:70px;
    color:#4b3f2f;
    animation:fadeUp 1.5s ease;
}

.achievement-grid{
    width:85%;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:35px;
    padding-bottom:100px;
}

.achievement-card{
    background:white;
    padding:50px 30px;
    text-align:center;
    border:1px solid #ddd;
    transition:0.4s;
    animation:fadeUp 1.5s ease;
}

.achievement-card:hover{
    transform:translateY(-15px) scale(1.03);
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

.achievement-card h2{
    font-size:50px;
    color:#6d5a42;
    margin-bottom:20px;
}

.achievement-card p{
    font-size:18px;
    line-height:1.8;
    color:#444;
}

/* ================= FOOTER ================= */

footer{
    background:white;
    border-top:1px solid #ddd;
    text-align:center;
    padding:40px;
    font-size:18px;
    color:#555;
    animation:fadeUp 1.5s ease;
}

/* ================= MOBILE ================= */

@media(max-width:900px){

.about-grid{
    grid-template-columns:1fr;
}

.hero-content h1{
    font-size:55px;
}

.hero-content p{
    font-size:20px;
}

nav{
    padding:20px;
    flex-direction:column;
    gap:20px;
}

nav ul{
    gap:10px;
    flex-wrap:wrap;
    justify-content:center;
}

.logo{
    font-size:32px;
}

}

</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav>

<div class="logo">
WESTLIFE
</div>

<ul>
<li><a href="index.php">HOME</a></li>
<li><a href="albums.php">MUSIC</a></li>
<li><a href="members.php">MEMBERS</a></li>
<li><a href="about.php" class="active">ABOUT</a></li>
<li><a href="logout.php">LOGOUT</a></li>
</ul>

</nav>

<!-- ================= HERO ================= -->

<div class="hero">

<div class="hero-content">
<h1>ABOUT WESTLIFE</h1>

<p>
The legendary Irish pop group loved around the world
</p>
</div>

</div>

<!-- ================= ABOUT ================= -->

<div class="about-section">

<div class="about-grid">

<div class="about-text">

<h2>The Story</h2>

<p>
Westlife is one of the most successful Irish pop groups in music history.
Formed in 1998, the band became famous worldwide because of their emotional
ballads, unforgettable harmonies, and timeless performances.
</p>

<p>
The group originally consisted of Shane Filan, Mark Feehily,
Kian Egan, Nicky Byrne, and Brian McFadden.
Their music connected with millions of fans through iconic songs like
<i>Flying Without Wings</i>, <i>My Love</i>, and
<i>You Raise Me Up</i>.
</p>

<p>
Over the years, Westlife achieved incredible success,
selling millions of albums and performing sold-out tours
across the globe.
</p>

</div>

<div class="about-image">

<img src="https://img.rasset.ie/0010fd37-642.jpg">

</div>

</div>

</div>

<!-- ================= QUOTE ================= -->

<div class="quote-section">

<h2>Westlife Legacy</h2>

<p>
“Music has the power to connect generations,
and Westlife continues to inspire millions of fans
through timeless songs and unforgettable memories.”
</p>

</div>

<!-- ================= ACHIEVEMENTS ================= -->

<h1 class="achievement-title">
Achievements
</h1>

<div class="achievement-grid">

<div class="achievement-card">
<h2>55M+</h2>
<p>
Records sold worldwide across multiple albums and tours.
</p>
</div>

<div class="achievement-card">
<h2>14</h2>
<p>
UK number one singles throughout their legendary career.
</p>
</div>

<div class="achievement-card">
<h2>20+</h2>
<p>
Years of timeless music and unforgettable performances.
</p>
</div>

<div class="achievement-card">
<h2>Global</h2>
<p>
Millions of loyal fans from Europe, Asia, and all around the world.
</p>
</div>

</div>

<!-- ================= FOOTER ================= -->

<footer>
© 2026 Westlife Website
</footer>

</body>
</html>