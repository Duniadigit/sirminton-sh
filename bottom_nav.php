<?php
// Tentukan halaman aktif
$current = basename($_SERVER['PHP_SELF']);
$isAdmin = strpos($_SERVER['PHP_SELF'], 'admin') !== false;
?>

<!-- BOTTOM NAVIGATION BAR (Mobile Only) -->
<nav class="bottom-nav">
    <a href="<?= $isAdmin ? '../' : '' ?>index.php" class="bnav-item <?= $current === 'index.php' && !$isAdmin ? 'active' : '' ?>">
        <span class="bnav-icon">🏠</span>
        <span class="bnav-label">Beranda</span>
    </a>
    <a href="<?= $isAdmin ? '../' : '' ?>index.php#jadwal" class="bnav-item <?= isset($_GET['jadwal']) ? 'active' : '' ?>">
        <span class="bnav-icon">📅</span>
        <span class="bnav-label">Jadwal</span>
    </a>
    <a href="<?= $isAdmin ? '../' : '' ?>booking.php" class="bnav-item bnav-center <?= $current === 'booking.php' ? 'active' : '' ?>">
        <span class="bnav-icon">🏸</span>
        <span class="bnav-label">Booking</span>
    </a>
    <?php if(isAdmin()): ?>
    <a href="<?= $isAdmin ? '' : 'admin/' ?>index.php" class="bnav-item <?= $isAdmin ? 'active' : '' ?>">
        <span class="bnav-icon">⚙</span>
        <span class="bnav-label">Admin</span>
    </a>
    <?php else: ?>
    <a href="<?= $isAdmin ? '../' : '' ?>index.php#fasilitas" class="bnav-item">
        <span class="bnav-icon">🏟</span>
        <span class="bnav-label">Fasilitas</span>
    </a>
    <?php endif; ?>
    <?php if(isLoggedIn()): ?>
    <a href="<?= $isAdmin ? '../' : '' ?>logout.php" class="bnav-item">
        <span class="bnav-icon">👤</span>
        <span class="bnav-label">Keluar</span>
    </a>
    <?php else: ?>
    <a href="<?= $isAdmin ? '../' : '' ?>login.php" class="bnav-item <?= $current === 'login.php' ? 'active' : '' ?>">
        <span class="bnav-icon">👤</span>
        <span class="bnav-label">Masuk</span>
    </a>
    <?php endif; ?>
</nav>

<style>
.bottom-nav {
    display: none; /* hidden on desktop */
    position: fixed;
    bottom: 0; left: 0; right: 0;
    height: 64px;
    background: #111827;
    border-top: 1px solid rgba(255,214,0,0.2);
    z-index: 9999;
    padding: 0 8px;
    padding-bottom: env(safe-area-inset-bottom);
    box-shadow: 0 -4px 24px rgba(0,0,0,0.4);
}

.bottom-nav {
    display: none;
    align-items: stretch;
    justify-content: space-around;
}

.bnav-item {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: #8892A4;
    transition: all 0.2s;
    border-radius: 12px;
    margin: 6px 2px;
    padding: 4px;
    position: relative;
}

.bnav-item:hover,
.bnav-item.active {
    color: #FFD600;
    background: rgba(255,214,0,0.08);
}

.bnav-item.active .bnav-icon {
    transform: scale(1.15);
}

/* Tombol Booking di tengah — lebih besar & menonjol */
.bnav-center {
    background: #FFD600 !important;
    color: #0A0E1A !important;
    border-radius: 16px !important;
    margin: 4px 4px !important;
    box-shadow: 0 4px 16px rgba(255,214,0,0.4);
    transform: translateY(-6px);
}
.bnav-center:hover {
    background: #ffe033 !important;
    transform: translateY(-8px);
    box-shadow: 0 8px 24px rgba(255,214,0,0.5);
}
.bnav-center .bnav-label {
    color: #0A0E1A !important;
    font-weight: 700 !important;
}

.bnav-icon {
    font-size: 1.3rem;
    line-height: 1;
    transition: transform 0.2s;
}

.bnav-label {
    font-family: 'Outfit', sans-serif;
    font-size: 0.65rem;
    font-weight: 600;
    margin-top: 3px;
    letter-spacing: 0.3px;
}

/* Tampilkan hanya di mobile */
@media (max-width: 768px) {
    .bottom-nav {
        display: flex !important;
    }
    /* Tambah padding bawah pada konten agar tidak tertutup bottom nav */
    body {
        padding-bottom: 72px !important;
    }
}
</style>
