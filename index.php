<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Cafetaria Kribbe</title>
    <link rel="stylesheet" href="assets\css">
</head>
<body>

    <!-- HEADER -->
    <header class="top-header">
        <div class="logo">
            <span class="logo-icon">🍟</span>
            <span>CAFETARIA KRIBBE</span>
        </div>

        <h1 class="slogan">Krib d'r niet genoeg van!</h1>

        <div class="header-buttons">
            <button class="btn orange">Home</button>
            <button class="btn orange">Login</button>
        </div>
    </header>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a class="nav-item active">Friet</a>
        <a class="nav-item">Kapsalon</a>
        <a class="nav-item">Pizza</a>
        <a class="nav-item">etc</a>
        <a class="nav-item">etc</a>

        <div class="nav-right">
            <span class="filter">Value ✕</span>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container">

        <!-- LEFT CONTENT -->
        <div class="menu-section">
            <h2>Friet</h2>

            <!-- Product Card -->
            <div class="menu-card">
                <div class="menu-info">
                    <h3>Friet speciaal</h3>
                    <p>Friet met mayonaise, curry en uitjes</p>
                    <button class="price-btn">$3.50 <span>+</span></button>
                </div>
                <img src="https://via.placeholder.com/120" alt="Friet">
            </div>

            <div class="menu-card">
                <div class="menu-info">
                    <h3>Friet speciaal</h3>
                    <p>Friet met mayonaise, curry en uitjes</p>
                    <button class="price-btn">$3.50 <span>+</span></button>
                </div>
                <img src="https://via.placeholder.com/120" alt="Friet">
            </div>

            <div class="menu-card">
                <div class="menu-info">
                    <h3>Friet speciaal</h3>
                    <p>Friet met mayonaise, curry en uitjes</p>
                    <button class="price-btn">$3.50 <span>+</span></button>
                </div>
                <img src="https://via.placeholder.com/120" alt="Friet">
            </div>

        </div>

        <!-- RIGHT SIDEBAR -->
        <aside class="cart">
            <div class="cart-items">
                <div class="cart-item">
                    <span>Item.................</span>
                    <span>$2.50 ✕</span>
                </div>
                <div class="cart-item">
                    <span>Item.................</span>
                    <span>$2.50 ✕</span>
                </div>
                <div class="cart-item">
                    <span>Item.................</span>
                    <span>$2.50 ✕</span>
                </div>
                <div class="cart-item">
                    <span>Item.................</span>
                    <span>$2.50 ✕</span>
                </div>
            </div>

            <div class="cart-bottom">
                <h3>Totaal: $25,00</h3>
                <div class="cart-buttons">
                    <button class="btn orange small">Leeg 🗑</button>
                    <button class="btn orange small">Bestel ➜</button>
                </div>
            </div>
        </aside>

    </div>

</body>
</html>