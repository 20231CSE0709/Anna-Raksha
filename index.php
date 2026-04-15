<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Anna Raksha</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<header>
    <h1>Anna Raksha</h1>
    <nav>
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="#">Services</a>
        <a href="#">Contact</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <h2>Respect Every Grain</h2>
    <p>Reduce food waste & help people in need</p>
    <a href="#" class="btn">Get Started</a>
</section>

<!-- About Section -->
<section class="about">
    <h2>About Project</h2>
    <p>This platform connects surplus food with NGOs and volunteers.</p>
</section>

<!-- Services -->
<section class="services">
    <h2>Our Features</h2>
    <div class="card">
        <h3>AI Prediction</h3>
        <p>Smart food demand prediction</p>
    </div>
    <div class="card">
        <h3>Live Tracking</h3>
        <p>Real-time food pickup tracking</p>
    </div>
    <div class="card">
        <h3>Volunteer Network</h3>
        <p>Fast and safe delivery</p>
    </div>
</section>

<!-- Contact Form -->
<section class="contact">
    <h2>Contact Us</h2>
    <form action="contact.php" method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <textarea name="message" placeholder="Enter Message"></textarea>
        <button type="submit">Send</button>
    </form>
</section>

<footer>
    <p>© 2026 Anna Raksha</p>
</footer>

</body>
</html>