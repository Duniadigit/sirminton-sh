<?php require_once '../config.php'; ?>
<?php
if(!isLoggedIn() || !isAdmin()) redirect('../login.php');

// Handle actions
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if($action === 'confirm' && $id) {
        $conn->query("UPDATE bookings SET status='confirmed' WHERE id=$id");
    } elseif($action === 'cancel' && $id) {
        $conn->query("UPDATE bookings SET status='cancelled' WHERE id=$id");
    } elseif($action === 'pending' && $id) {
        $conn->query("UPDATE bookings SET status='pending' WHERE id=$id");
    } elseif($action === 'delete' && $id) {
        $conn->query("DELETE FROM bookings WHERE id=$id");
    }
    redirect('index.php');
}

// Filter
$filter_status = $_GET['status'] ?? 'all';
$filter_date = $_GET['date'] ?? '';
$search = $_GET['q'] ?? '';

// Ambil booking seminggu ini
$startWeek = date('Y-m-d');
$endWeek = date('Y-m-d', strtotime('+6 days'));

$where = "WHERE b.booking_date BETWEEN '$startWeek' AND '$endWeek'";
if($filter_status !== 'all') $where .= " AND b.status = '$filter_status'";
if($filter_date) $where .= " AND b.booking_date = '$filter_date'";
if($search) $where .= " AND b.booking_name LIKE '%$search%'";

$bookings = [];
$result = $conn->query("SELECT b.*, c.name as court_name, u.name as user_name 
    FROM bookings b 
    LEFT JOIN courts c ON b.court_id = c.id
    LEFT JOIN users u ON b.user_id = u.id
    $where
    ORDER BY b.booking_date ASC, b.start_time ASC");
while($row = $result->fetch_assoc()) $bookings[] = $row;

// Stats
$totalBookings = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE booking_date BETWEEN '$startWeek' AND '$endWeek'")->fetch_assoc()['c'];
$confirmed = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='confirmed' AND booking_date BETWEEN '$startWeek' AND '$endWeek'")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='pending' AND booking_date BETWEEN '$startWeek' AND '$endWeek'")->fetch_assoc()['c'];
$totalDP = $conn->query("SELECT SUM(dp_amount) as s FROM bookings WHERE status!='cancelled' AND booking_date BETWEEN '$startWeek' AND '$endWeek'")->fetch_assoc()['s'] ?? 0;
$totalRevenue = $conn->query("SELECT SUM(total_price) as s FROM bookings WHERE status='confirmed' AND booking_date BETWEEN '$startWeek' AND '$endWeek'")->fetch_assoc()['s'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - SIRMINTON-SH</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --yellow: #FFD600; --navy: #0A0E1A; --navy2: #111827;
    --navy3: #1C2333; --card: #161D2E; --text: #F0F4FF;
    --muted: #8892A4; --green: #00E676; --red: #FF5252;
    --border: rgba(255,214,0,0.15); --orange: #FFB300;
    --sidebar: 240px;
}
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: 'Outfit', sans-serif; background: var(--navy); color: var(--text); min-height: 100vh; display: flex; }

/* SIDEBAR */
.sidebar {
    width: var(--sidebar); background: var(--navy2);
    border-right: 1px solid var(--border);
    display: flex; flex-direction: column;
    position: fixed; top: 0; bottom: 0; left: 0; z-index: 100;
    transition: transform 0.3s;
}
.sidebar-brand {
    padding: 24px 20px;
    border-bottom: 1px solid var(--border);
    font-family: 'Bebas Neue'; font-size: 1.5rem;
    color: var(--yellow); letter-spacing: 2px;
}
.sidebar-brand span { color: var(--text); }
.sidebar-subtitle { font-family: 'Outfit'; font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-top: 4px; }
.sidebar-nav { padding: 16px 12px; flex: 1; }
.nav-section { font-size: 0.68rem; color: var(--muted); font-weight: 700; letter-spacing: 2px; text-transform: uppercase; padding: 8px 8px 4px; }
.nav-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 8px;
    color: var(--muted); text-decoration: none;
    font-size: 0.88rem; font-weight: 500;
    transition: all 0.2s; margin-bottom: 2px;
}
.nav-item:hover { background: var(--navy3); color: var(--text); }
.nav-item.active { background: rgba(255,214,0,0.1); color: var(--yellow); }
.nav-icon { font-size: 1.1rem; width: 20px; text-align: center; }
.sidebar-footer {
    padding: 16px 20px;
    border-top: 1px solid var(--border);
    font-size: 0.8rem; color: var(--muted);
}
.sidebar-user { font-weight: 600; color: var(--text); font-size: 0.88rem; }
.sidebar-role { font-size: 0.72rem; color: var(--yellow); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; }
.btn-logout {
    display: block; padding: 8px 14px; border-radius: 8px;
    background: rgba(255,82,82,0.1); color: #ff8a80;
    text-decoration: none; font-size: 0.82rem; font-weight: 600;
    text-align: center; border: 1px solid rgba(255,82,82,0.2);
    transition: all 0.2s;
}
.btn-logout:hover { background: rgba(255,82,82,0.2); }

/* MAIN */
.main { margin-left: var(--sidebar); flex: 1; }
.topbar {
    background: var(--navy2); border-bottom: 1px solid var(--border);
    padding: 16px 28px; display: flex; align-items: center;
    justify-content: space-between;
}
.topbar-title { font-family: 'Bebas Neue'; font-size: 1.6rem; letter-spacing: 1px; }
.topbar-date { font-size: 0.82rem; color: var(--muted); }
.menu-toggle { display: none; background: none; border: none; color: var(--text); font-size: 1.5rem; cursor: pointer; }

.content { padding: 28px; }

/* STATS */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
.stat-card {
    background: var(--card); border-radius: 16px;
    border: 1px solid var(--border); padding: 20px;
    position: relative; overflow: hidden;
    transition: transform 0.2s;
}
.stat-card:hover { transform: translateY(-2px); }
.stat-card::before {
    content: ''; position: absolute; top: -20px; right: -20px;
    width: 80px; height: 80px; border-radius: 50%;
    background: radial-gradient(circle, rgba(255,214,0,0.1), transparent);
}
.stat-icon { font-size: 1.8rem; margin-bottom: 12px; display: block; }
.stat-value { font-family: 'Bebas Neue'; font-size: 2rem; line-height: 1; color: var(--yellow); }
.stat-label { font-size: 0.78rem; color: var(--muted); margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
.stat-card.green .stat-value { color: var(--green); }
.stat-card.orange .stat-value { color: var(--orange); }
.stat-card.red .stat-value { color: var(--red); }

/* TABLE SECTION */
.table-section { background: var(--card); border-radius: 20px; border: 1px solid var(--border); }
.table-header {
    padding: 20px 24px; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px;
}
.table-header-title { font-family: 'Bebas Neue'; font-size: 1.3rem; letter-spacing: 1px; }
.filter-bar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
.filter-bar input, .filter-bar select {
    padding: 8px 12px; background: var(--navy3); border: 1px solid var(--border);
    border-radius: 8px; color: var(--text); font-family: 'Outfit'; font-size: 0.82rem;
    outline: none;
}
.filter-bar input:focus, .filter-bar select:focus { border-color: var(--yellow); }
.filter-bar select option { background: var(--navy2); }
.btn-filter {
    padding: 8px 14px; background: var(--yellow); color: var(--navy);
    border: none; border-radius: 8px; font-family: 'Outfit';
    font-weight: 700; font-size: 0.82rem; cursor: pointer;
}
.week-badge {
    font-size: 0.75rem; color: var(--muted);
    background: var(--navy3); border-radius: 6px;
    padding: 4px 10px;
}

.data-table { width: 100%; border-collapse: collapse; }
.data-table th {
    padding: 12px 16px; text-align: left;
    font-size: 0.72rem; font-weight: 700; letter-spacing: 1px;
    text-transform: uppercase; color: var(--muted);
    background: var(--navy3); border-bottom: 1px solid var(--border);
}
.data-table td {
    padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,0.04);
    font-size: 0.88rem; vertical-align: middle;
}
.data-table tr:last-child td { border-bottom: none; }
.data-table tr:hover td { background: rgba(255,214,0,0.02); }
.booking-num { font-family: 'Bebas Neue'; font-size: 1rem; color: var(--muted); }
.name-cell strong { display: block; }
.name-cell small { color: var(--muted); font-size: 0.78rem; }
.time-cell { font-family: 'Bebas Neue'; font-size: 1rem; }
.price-cell { font-weight: 700; color: var(--yellow); }
.dp-cell { color: var(--green); font-weight: 600; }
.sisa-cell { color: var(--orange); }

.badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.badge-confirmed { background: rgba(0,230,118,0.15); color: var(--green); }
.badge-pending { background: rgba(255,179,0,0.15); color: var(--orange); }
.badge-cancelled { background: rgba(255,82,82,0.15); color: var(--red); }

/* Action buttons */
.action-btns { display: flex; gap: 4px; }
.btn-action {
    padding: 5px 10px; border: none; border-radius: 6px;
    font-family: 'Outfit'; font-size: 0.75rem; font-weight: 700;
    cursor: pointer; transition: all 0.2s;
}
.btn-confirm { background: rgba(0,230,118,0.15); color: var(--green); }
.btn-confirm:hover { background: rgba(0,230,118,0.3); }
.btn-cancel { background: rgba(255,82,82,0.12); color: var(--red); }
.btn-cancel:hover { background: rgba(255,82,82,0.25); }
.btn-delete { background: rgba(255,82,82,0.08); color: #ff6b6b; }
.btn-delete:hover { background: rgba(255,82,82,0.2); }
.btn-pending { background: rgba(255,179,0,0.12); color: var(--orange); }
.btn-pending:hover { background: rgba(255,179,0,0.25); }

.empty-row td { text-align: center; padding: 48px; color: var(--muted); }

@media(max-width: 1024px) {
    .stats-grid { grid-template-columns: repeat(2,1fr); }
}
@media(max-width: 768px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.open { transform: translateX(0); }
    .main { margin-left: 0; }
    .menu-toggle { display: block; }
    .stats-grid { grid-template-columns: repeat(2,1fr); }
    .data-table { display: block; overflow-x: auto; }
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        SIRMINTON<span>-SH</span>
        <div class="sidebar-subtitle">Admin Panel</div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Menu</div>
        <a href="index.php" class="nav-item active"><span class="nav-icon">📊</span> Dashboard</a>
        <a href="../index.php" class="nav-item"><span class="nav-icon">🏠</span> Lihat Website</a>
        <a href="../booking.php" class="nav-item"><span class="nav-icon">📋</span> Form Booking</a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user"><?= htmlspecialchars($_SESSION['name']) ?></div>
        <div class="sidebar-role">Administrator</div>
        <a href="../logout.php" class="btn-logout">↗ Keluar</a>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="topbar">
        <div style="display:flex; align-items:center; gap: 12px;">
            <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <div>
                <div class="topbar-title">Dashboard Admin</div>
                <div class="topbar-date">
                    <?= $days_id[date('w')] ?>, <?= date('d') ?> <?= $months_id[(int)date('n')] ?> <?= date('Y') ?>
                </div>
            </div>
        </div>
        <div class="week-badge">
            Jadwal <?= date('d M', strtotime($startWeek)) ?> - <?= date('d M Y', strtotime($endWeek)) ?>
        </div>
    </div>

    <div class="content">
        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-icon">📋</span>
                <div class="stat-value"><?= $totalBookings ?></div>
                <div class="stat-label">Total Booking Minggu Ini</div>
            </div>
            <div class="stat-card green">
                <span class="stat-icon">✅</span>
                <div class="stat-value"><?= $confirmed ?></div>
                <div class="stat-label">Booking Terkonfirmasi</div>
            </div>
            <div class="stat-card orange">
                <span class="stat-icon">⏳</span>
                <div class="stat-value"><?= $pending ?></div>
                <div class="stat-label">Menunggu Konfirmasi</div>
            </div>
            <div class="stat-card">
                <span class="stat-icon">💰</span>
                <div class="stat-value" style="font-size: 1.4rem; color: var(--green)">
                    Rp <?= number_format($totalRevenue, 0, ',', '.') ?>
                </div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-section">
            <div class="table-header">
                <div class="table-header-title">📅 Data Booking Minggu Ini</div>
                <form method="GET" class="filter-bar">
                    <input type="text" name="q" placeholder="Cari nama..." value="<?= htmlspecialchars($search) ?>">
                    <input type="date" name="date" value="<?= $filter_date ?>" min="<?= $startWeek ?>" max="<?= $endWeek ?>">
                    <select name="status">
                        <option value="all" <?= $filter_status==='all'?'selected':'' ?>>Semua Status</option>
                        <option value="pending" <?= $filter_status==='pending'?'selected':'' ?>>Pending</option>
                        <option value="confirmed" <?= $filter_status==='confirmed'?'selected':'' ?>>Terkonfirmasi</option>
                        <option value="cancelled" <?= $filter_status==='cancelled'?'selected':'' ?>>Dibatalkan</option>
                    </select>
                    <button type="submit" class="btn-filter">Filter</button>
                    <?php if($filter_status!=='all'||$filter_date||$search): ?>
                    <a href="index.php" style="color: var(--muted); font-size: 0.82rem; padding: 8px 10px;">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pemesan</th>
                        <th>Lapangan</th>
                        <th>Hari & Tanggal</th>
                        <th>Jam</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>DP</th>
                        <th>Sisa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($bookings)): ?>
                    <tr class="empty-row">
                        <td colspan="11">
                            🏸 Tidak ada data booking<br>
                            <small>Coba ubah filter atau tunggu booking masuk</small>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach($bookings as $b): 
                        $sisa = $b['total_price'] - $b['dp_amount'];
                    ?>
                    <tr>
                        <td class="booking-num">#<?= str_pad($b['id'], 4, '0', STR_PAD_LEFT) ?></td>
                        <td class="name-cell">
                            <strong><?= htmlspecialchars($b['booking_name']) ?></strong>
                            <?php if($b['user_name']): ?>
                            <small>👤 <?= htmlspecialchars($b['user_name']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($b['court_name'] ?? '-') ?></td>
                        <td>
                            <strong><?= htmlspecialchars($b['day_name']) ?></strong><br>
                            <small style="color:var(--muted)"><?= date('d/m/Y', strtotime($b['booking_date'])) ?></small>
                        </td>
                        <td class="time-cell"><?= date('H:i', strtotime($b['start_time'])) ?> - <?= date('H:i', strtotime($b['end_time'])) ?></td>
                        <td><?= $b['duration_hours'] ?> jam</td>
                        <td class="price-cell">Rp <?= number_format($b['total_price'], 0, ',', '.') ?></td>
                        <td class="dp-cell">Rp <?= number_format($b['dp_amount'], 0, ',', '.') ?></td>
                        <td class="sisa-cell">Rp <?= number_format($sisa, 0, ',', '.') ?></td>
                        <td><span class="badge badge-<?= $b['status'] ?>">
                            <?= $b['status'] === 'confirmed' ? 'Konfirmasi' : ($b['status'] === 'pending' ? 'Pending' : 'Batal') ?>
                        </span></td>
                        <td>
                            <div class="action-btns">
                                <?php if($b['status'] !== 'confirmed'): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="confirm">
                                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                    <button type="submit" class="btn-action btn-confirm" title="Konfirmasi">✓</button>
                                </form>
                                <?php endif; ?>
                                <?php if($b['status'] !== 'cancelled'): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                    <button type="submit" class="btn-action btn-cancel" title="Batalkan">✗</button>
                                </form>
                                <?php endif; ?>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Hapus booking ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                    <button type="submit" class="btn-action btn-delete" title="Hapus">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../bottom_nav.php'; ?>

<script>
// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.querySelector('.menu-toggle');
    if(window.innerWidth <= 768 && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
        sidebar.classList.remove('open');
    }
});
</script>
</body>
</html>
