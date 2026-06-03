<?php include("config.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Westlife | Albums</title>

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
    background:#f6f6f6;
    color:#111;
    overflow-x:hidden;
}

/* ================= NAVBAR ================= */

nav{
    width:100%;
    background:white;
    border-top:4px solid #3a3a3a;
    padding:20px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
    animation:slideDown 1s ease;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.logo{
    font-size:46px;
    letter-spacing:10px;
    color:#4a4030;
    font-weight:bold;
    animation:fadeIn 1.2s ease;
}

nav ul{
    list-style:none;
    display:flex;
    align-items:center;
    gap:28px;
}

nav ul li a{
    text-decoration:none;
    color:black;
    font-size:15px;
    font-weight:bold;
    padding:12px 18px;
    transition:0.3s;
    position:relative;
}

nav ul li a::after{
    content:'';
    position:absolute;
    left:0;
    bottom:0;
    width:0;
    height:2px;
    background:#5d4d36;
    transition:0.4s;
}

nav ul li a:hover::after{
    width:100%;
}

nav ul li a:hover{
    background:#5d4d36;
    color:white;
}

.active{
    background:#5d4d36;
    color:white !important;
}

/* ================= TITLE ================= */

.title-section{
    text-align:center;
    padding:90px 20px 50px;
    animation:fadeUp 1.2s ease;
}

.title-section h1{
    font-size:70px;
    letter-spacing:5px;
    margin-bottom:20px;
    color:#222;
}

.title-section p{
    font-size:20px;
    color:#666;
}

/* ================= ALBUM GRID ================= */

.album-container{
    width:85%;
    margin:auto;
    padding-bottom:100px;
}

.album-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
}

/* ================= CARD ================= */

.album-card{
    position:relative;
    overflow:hidden;
    background:white;
    transition:0.5s;
    animation:fadeZoom 1s ease;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.album-card:hover{
    transform:translateY(-10px);
    box-shadow:0 20px 40px rgba(0,0,0,0.18);
}

.album-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    transition:0.6s;
}

.album-card:hover img{
    transform:scale(1.08);
    filter:brightness(0.35);
}

/* ================= OVERLAY ================= */

.overlay{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    opacity:0;
    transition:0.5s;
    color:white;
    text-align:center;
    padding:20px;
    background:rgba(0,0,0,0.2);
}

.album-card:hover .overlay{
    opacity:1;
}

.overlay h2{
    font-size:38px;
    margin-bottom:10px;
    letter-spacing:2px;
    transform:translateY(20px);
    transition:0.5s;
}

.overlay p{
    margin-bottom:20px;
    font-size:18px;
    transform:translateY(20px);
    transition:0.7s;
}

.album-card:hover .overlay h2,
.album-card:hover .overlay p{
    transform:translateY(0);
}

.overlay a{
    text-decoration:none;
    background:white;
    color:black;
    padding:12px 30px;
    font-size:15px;
    font-weight:bold;
    transition:0.4s;
}

.overlay a:hover{
    background:#5d4d36;
    color:white;
    transform:scale(1.08);
}

/* ================= FOOTER ================= */

footer{
    background:white;
    text-align:center;
    padding:30px;
    border-top:1px solid #ddd;
    font-size:16px;
    color:#555;
    animation:fadeIn 1.5s ease;
}

/* ================= ANIMATIONS ================= */

@keyframes fadeIn{
    from{
        opacity:0;
    }
    to{
        opacity:1;
    }
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes fadeZoom{
    from{
        opacity:0;
        transform:scale(0.9);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

@keyframes slideDown{
    from{
        opacity:0;
        transform:translateY(-40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* ================= MOBILE ================= */

@media(max-width:900px){

nav{
    flex-direction:column;
    gap:20px;
}

.logo{
    font-size:36px;
}

nav ul{
    flex-wrap:wrap;
    justify-content:center;
}

.title-section h1{
    font-size:50px;
}

}

</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav>

<div class="logo">WESTLIFE</div>

<ul>
<li><a href="index.php">HOME</a></li>
<li><a href="albums.php" class="active">MUSIC</a></li>
<li><a href="members.php">MEMBERS</a></li>
<li><a href="about.php">ABOUT</a></li>
<li><a href="logout.php">LOGOUT</a></li>
</ul>

</nav>

<!-- ================= TITLE ================= -->

<div class="title-section">

<h1>MUSIC</h1>

<p>
Legendary albums and timeless songs from Westlife
</p>

</div>

<!-- ================= ALBUMS ================= -->

<div class="album-container">

<div class="album-grid">

<!-- ALBUM 1 -->

<div class="album-card">

<img src="https://linkstorage.linkfire.com/medialinks/images/667cade8-913f-4017-8a72-3ff0d86ee102/artwork-440x440.jpg">

<div class="overlay">
<h2>Ultimate Collection</h2>
<p>Greatest Hits</p>

<a href="https://music.apple.com/us/album/25-the-ultimate-collection/1847703970" target="_blank">
Listen
</a>
</div>

</div>

<!-- ALBUM 2 -->

<div class="album-card">

<img src="https://i.scdn.co/image/ab67616d0000b273383a6650550988209af42960">

<div class="overlay">
<h2>Wild Dreams</h2>
<p>2021 Album</p>

<a href="hhttps://music.apple.com/jp/album/wild-dreams/1591598593?l=en-US" target="_blank">
Listen
</a>
</div>

</div>

<!-- ALBUM 3 -->

<div class="album-card">

<img src="https://upload.wikimedia.org/wikipedia/en/4/4f/Westlife_-_Spectrum.png">

<div class="overlay">
<h2>Spectrum</h2>
<p>Hello My Love</p>

<a href="https://music.apple.com/us/album/spectrum/1458532587" target="_blank">
Listen
</a>
</div>

</div>

<!-- ALBUM 4 -->

<div class="album-card">

<img src="https://upload.wikimedia.org/wikipedia/en/4/4e/Gravity_Westlife.png">

<div class="overlay">
<h2>Gravity</h2>
<p>Safe</p>

<a href="https://music.apple.com/us/album/gravity/535058101" target="_blank">
Listen
</a>
</div>

</div>

<!-- ALBUM 5 -->

<div class="album-card">

<img src="https://upload.wikimedia.org/wikipedia/en/6/6d/Westlife_-_Where_We_Are.jpg">

<div class="overlay">
<h2>Where We Are</h2>
<p>What About Now</p>

<a href="https://music.apple.com/us/album/where-we-are/338382807" target="_blank">
Listen
</a>
</div>

</div>

<!-- ALBUM 6 -->

<div class="album-card">

<img src="https://upload.wikimedia.org/wikipedia/en/2/2f/Westlife_-_Back_Home.jpg">

<div class="overlay">
<h2>Back Home</h2>
<p>Home</p>

<a href="https://music.apple.com/gb/album/back-home/267264878" target="_blank">
Listen
</a>
</div>

</div>

<!-- ALBUM 7 -->

<div class="album-card">

<img src="https://upload.wikimedia.org/wikipedia/en/a/aa/TheLoveAlbum2.jpg">

<div class="overlay">
<h2>The Love Album</h2>
<p>Classic Love Songs</p>

<a href="https://music.apple.com/us/album/the-love-album/202603061" target="_blank">
Listen
</a>
</div>

</div>

<!-- ALBUM 8 -->

<div class="album-card">

<img src="https://upload.wikimedia.org/wikipedia/en/2/22/Westlife-facetoface.jpg">

<div class="overlay">
<h2>Face To Face</h2>
<p>You Raise Me Up</p>

<a href="https://music.apple.com/us/album/face-to-face/1232117684" target="_blank">
Listen
</a>
</div>

</div>

</div>

</div>

<!-- ================= FOOTER ================= -->

<footer>

© 2026 Westlife Website

</footer>

</body>
</html>