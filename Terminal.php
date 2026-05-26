<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GameMode - Gaming Events Hub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --primary: #8b5cf6;
    --accent: #22d3ee;
    --dark: #050816;
    --card: #0f172a;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--dark);
    color: white;
    overflow-x: hidden;
}

/* NAVBAR */
.navbar {
    background: white !important;
    backdrop-filter: none;
    border-bottom: 1px solid #e5e7eb;
}

.navbar-brand {
    font-weight: 700;
    color: black !important;
}

.nav-link {
    color: #111827 !important;
}

.nav-link:hover {
    color: #8b5cf6 !important;
}

/* HERO */
.hero {
    height: 100vh;
    position: relative;
    overflow: hidden;
}

/* FIX: ensures video is visible */
.hero video {
    object-fit: cover;
    width: 100%;
    height: 100%;
    z-index: 0;
}

/* FIX: lighter overlay so video is NOT blacked out */
.hero-overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.35);
    z-index: 1;
}

/* FIX: text always on top */
.hero-content {
    position: relative;
    z-index: 2;
}

/* CARDS */
.card {
    background: var(--card);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 18px;
    overflow: hidden;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-10px);
}

.card img {
    height: 220px;
    object-fit: cover;
}

.event-date {
    color: #22c55e;
    font-weight: bold;
}

footer {
    background: #020617;
    border-top: 1px solid rgba(255,255,255,0.05);
    color: #94a3b8;
    
}
/* EVENT DETAILS TEXT ONLY */
.card p {
    color: white !important;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand" href="terminal.php"> World Gaming Events</a>

<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="#events">Events</a></li>
<li class="nav-item"><a class="nav-link" href="#tournaments">Tournaments</a></li>
<li class="nav-item"><a class="nav-link" href="#register">Register</a></li>

<!-- FIXED CONNECTION -->
<li class="nav-item">
<a class="nav-link" href="tickets.php"> Tickets</a>
</li>

</ul>
</div>
</nav>

<!-- HERO -->
<!-- HERO -->
<section class="hero">

<video autoplay muted loop playsinline
class="position-absolute top-0 start-0 w-100 h-100"
style="object-fit: cover; z-index: 0;">
<source src="video2.mp4" type="video/mp4">
</video>

<div class="hero-overlay"></div>

<div class="d-flex justify-content-center align-items-center text-center text-white position-relative h-100"
style="z-index: 2;">
<div class="hero-content">
<h1>ENTER THE ARENA</h1>
<p>Esports Events • Live Tournaments • Global Competition</p>
<a href="#events" class="btn btn-primary hero-btn">Join Events</a>
</div>
</div>

</section>

<!-- EVENTS -->
<!-- EVENTS -->
<section id="events">
<div class="container">
<h2 class="section-title">🔥 Upcoming Events</h2>

<div class="row g-4">

<!-- EVENT 1 -->
<div class="col-md-4">
<div class="card">
<img src="cyberclash.jpg">
<div class="p-3">
<h5>Cyber Clash 2026</h5>

<p class="event-date">📅 June 15, 2026</p>

<p>
⚔️ FPS Tournament • 5v5 Knockout Format<br>
🌍 Open Qualifiers + Finals Stage<br>
🏆 Prize Pool: ₱500,000<br>
🎮 Games: Valorant / CS2 Hybrid Rules
</p>

<button class="btn btn-dark w-100">View Details</button>
</div>
</div>
</div>

<!-- EVENT 2 -->
<div class="col-md-4">
<div class="card">
<img src="valor.jpg">
<div class="p-3">
<h5>Valor Arena Cup</h5>

<p class="event-date">📅 July 10, 2026</p>

<p>
🧠 Tactical Team Battle Event<br>
👥 5 Players per Team<br>
🌍 Regional + National Stage<br>
🏆 Prize Pool: ₱300,000<br>
🎮 Focus: Strategy + Communication
</p>

<button class="btn btn-dark w-100">View Details</button>
</div>
</div>
</div>

<!-- EVENT 3 -->
<div class="col-md-4">
<div class="card">
<img src="rpgworld.jpg">
<div class="p-3">
<h5>RPG World Championship</h5>

<p class="event-date">📅 August 5, 2026</p>

<p>
🐉 Massive RPG Online Battle Event<br>
🌍 Global Player Participation<br>
⚔️ Guild vs Guild Wars<br>
🏆 Prize Pool: ₱750,000<br>
🎮 Open World Survival Mode
</p>

<button class="btn btn-dark w-100">View Details</button>
</div>
</div>
</div>

</div>
</div>
</section>

<!-- TOURNAMENTS -->
<section id="tournaments">
<div class="container">
<h2 class="section-title">🏆 Live Tournaments</h2>
<div class="row g-4">

<div class="col-md-4">
<div class="card">
<img src="fps.jpeg">
<div class="p-3 text-center">
<h4>Valorant Championship</h4>
<p>Prize Pool: ₱500,000</p>
<button class="btn btn-success w-100">Watch Live</button>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card">
<img src="moba.jpeg">
<div class="p-3 text-center">
<h4>Mobile Legends World</h4>
<p>Prize Pool: ₱300,000</p>
<button class="btn btn-success w-100">Watch Live</button>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card">
<img src="royale.jpeg">
<div class="p-3 text-center">
<h4>Battle Royale Cup</h4>
<p>Prize Pool: ₱750,000</p>
<button class="btn btn-success w-100">Watch Live</button>
</div>
</div>
</div>

</div>
</div>
</section>

<!-- REGISTER -->
<section id="register">
<div class="container">
<h2 class="section-title">📝 Event Registration</h2>

<div class="row">
<div class="col-md-6 mx-auto">
<input class="form-control mb-3" placeholder="Full Name">
<input class="form-control mb-3" placeholder="Email">
<input class="form-control mb-3" placeholder="Game Username">
<select class="form-control mb-3">
<option>Select Event</option>
<option>Cyber Clash 2026</option>
<option>Valor Arena Cup</option>
<option>RPG Championship</option>
</select>
<button class="btn btn-primary w-100">Register Now</button>
</div>
</div>

</div>
</section>

<!-- FOOTER -->
<footer class="text-center py-4">
<div class="container">
<h5 class="fw-bold mb-3">World Gaming Events</h5>
<p>World Esports Event platform for tournaments and gaming competitions.</p>
<p>Final Project | A.Y. 2025–2026</p>
Developed by: <p> <strong>Jhon J. Mariñas</strong></p>
<p> <strong>Jonathan Delave Jr </strong></p>
<p> <strong>Bhea Rivera </strong></p>
<p> <strong>Alicia Omar </strong></p>

<hr>
<p class="small">© 2026 GameMode Events. All rights reserved.</p>
</div>
</footer>

</body>
</html>