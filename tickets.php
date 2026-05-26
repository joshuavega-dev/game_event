<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GameMode - Ticket Purchase</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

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
}

/* FORCE ALL TEXT TO WHITE */
h1, h2, h3, h4, h5, h6,
p, span, label, option {
    color: white !important;
}

/* NAVBAR LINKS */
.nav-link {
    color: white !important;
}

.navbar-brand {
    color: white !important;
}

/* CARDS */
.card {
    background: var(--card);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 16px;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-8px);
}

.ticket-price {
    color: #22c55e;
    font-weight: bold;
    font-size: 1.2rem;
}

/* BUTTON */
.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    border: none;
}

/* CHECKOUT */
.checkout {
    background: rgba(15, 23, 42, 0.8);
    padding: 30px;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.08);
}

.form-control {
    background: #111827;
    border: none;
    color: white;
}

.form-control:focus {
    box-shadow: none;
    border: 1px solid var(--primary);
    background: #111827;
    color: white;
}

footer {
    margin-top: 80px;
    text-align: center;
    color: #94a3b8;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">

<a class="navbar-brand text-white" href="Terminal.php">
</a>

<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="Terminal.php">Events</a></li>
<li class="nav-item"><a class="nav-link" href="Terminal.php">Tournaments</a></li>
<li class="nav-item"><a class="nav-link" href="Terminal.php">Register</a></li>

<!-- CURRENT PAGE -->
<li class="nav-item">
<a class="nav-link" href="tickets.php"> Tickets</a>
</li>

</ul>

</div>
</nav>

<!-- HERO -->
<div class="hero">
<h1>Buy Your Event Tickets</h1>
<p></p>
</div>

<!-- TICKET EVENTS -->
<div class="container">
<div class="row g-4">

<!-- CARD 1 -->
<div class="col-md-4">
<div class="card p-3">
<h4>Cyber Clash 2026</h4>
<p>FPS Tournament Event</p>
<p class="ticket-price">₱499 Standard</p>
<button class="btn btn-primary w-100">Select Ticket</button>
</div>
</div>

<!-- CARD 2 -->
<div class="col-md-4">
<div class="card p-3">
<h4>Valor Arena Cup</h4>
<p>Team Tactical Event</p>
<p class="ticket-price">₱699 Premium</p>
<button class="btn btn-primary w-100">Select Ticket</button>
</div>
</div>

<!-- CARD 3 -->
<div class="col-md-4">
<div class="card p-3">
<h4>RPG Championship</h4>
<p>Massive RPG Battle</p>
<p class="ticket-price">₱899 VIP</p>
<button class="btn btn-primary w-100">Select Ticket</button>
</div>
</div>

</div>
</div>

<!-- CHECKOUT -->
<div class="container mt-5">
<div class="checkout mx-auto" style="max-width: 600px;">
<h3 class="text-center mb-4">🧾 Checkout</h3>

<input class="form-control mb-3" placeholder="Full Name">
<input class="form-control mb-3" placeholder="Email">
<select class="form-control mb-3">
<option>Select Ticket Type</option>
<option>Standard - ₱499</option>
<option>Premium - ₱699</option>
<option>VIP - ₱899</option>
</select>
<input class="form-control mb-3" placeholder="Number of Tickets">

<button class="btn btn-primary w-100">Proceed to Payment</button>
</div>
</div>

<!-- FOOTER -->
<footer>
<p>World Gaming Events Ticket System</p>
<p>Final Project | Gaming Events Platform</p>
<p>© 2026 All Rights Reserved</p>
</footer>

</body>
</html>