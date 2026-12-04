<?php
session_start();
$loggedInUser = isset($_SESSION['username']) ? $_SESSION['username'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKISEI - Beranda</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Main Top Header -->
    <header class="top-navbar">
        <div class="nav-left">
            <!-- Static decorative menu icon matching mockup -->
            <div class="hamburger-icon" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="navbar-teal-bar">
                <a href="index.php" class="brand-link">
                    <svg class="brand-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M13 3C10 6 15 9 11 13C8 16 13 19 11 21" stroke-linecap="round"/>
                    </svg>
                    <span class="brand-name">IKISEI</span>
                </a>

                <!-- Static Search Bar (UI Only) -->
                <div class="search-wrapper">
                    <span class="search-icon">&#128269;</span>
                    <input type="text" placeholder="Cari Produk atau Layanan..." readonly>
                </div>

                <div class="nav-right-actions">
                    <span class="nav-static-text">Riwayat</span>
                    <?php if ($loggedInUser): ?>
                        <span class="nav-user-badge">@<?php echo htmlspecialchars($loggedInUser); ?></span>
                        <a href="logout.php" class="nav-pill-btn">Keluar</a>
                    <?php else: ?>
                        <a href="login.php" class="nav-pill-btn">Masuk</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-container">
        <section class="hero-welcome">
            <h1>Selamat Datang di IKISEI!</h1>
            <p>Nikmati kemudahan transaksi digital, game, dan berbagai kebutuhan lainnya.</p>
            <?php if ($loggedInUser): ?>
                <div class="user-status-banner">
                    Halo, <strong>@<?php echo htmlspecialchars($loggedInUser); ?></strong>! Anda berhasil masuk.
                </div>
            <?php endif; ?>
        </section>

        <!-- Populer -->
        <section class="category-section">
            <h2 class="category-title">Populer</h2>
            <div class="product-grid">
                <div class="product-card">
                    <div class="card-label">Mobile Legends</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Pulsa</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Token</div>
                </div>
                <div class="product-card">
                    <div class="card-label">E-Wallet</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Voucher</div>
                </div>
            </div>
        </section>

        <!-- Tagihan & Pembayaran -->
        <section class="category-section">
            <h2 class="category-title">Tagihan &amp; Pembayaran</h2>
            <div class="product-grid">
                <div class="product-card">
                    <div class="card-label">Token PLN</div>
                </div>
                <div class="product-card">
                    <div class="card-label">E-Wallet</div>
                </div>
                <div class="product-card">
                    <div class="card-label">PDAM</div>
                </div>
                <div class="product-card">
                    <div class="card-label">PBB</div>
                </div>
                <div class="product-card">
                    <div class="card-graphic"><div class="logo-tv">TV<br>Prabayar</div></div>
                </div>
            </div>
        </section>

        <!-- Pulsa & Paket Data -->
        <section class="category-section">
            <h2 class="category-title">Pulsa &amp; Paket Data</h2>
            <div class="product-grid">
                <div class="product-card">
                    <div class="card-label">Telkomsel</div>
                </div>
                <div class="product-card">
                    <div class="card-label">XL</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Tri</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Indosat</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Axis</div>
                </div>
            </div>
        </section>

        <!-- Game dan Hiburan -->
        <section class="category-section">
            <h2 class="category-title">Game dan Hiburan</h2>
            <div class="product-grid">
                <div class="product-card">
                    <div class="card-label">Mobile Legends</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Free Fire</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Genshin Impact</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Valorant</div>
                </div>
                <div class="product-card">
                    <div class="card-label">Roblox</div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
