<?php require_once 'config.php'; ?>
<?php
$error = '';
$success = '';
$booking_data = null;

$cr = $conn->query("SELECT * FROM courts WHERE status='active' ORDER BY id");
$courts = [];
while($c = $cr->fetch_assoc()) $courts[] = $c;

// Pre-select court from URL
$preCourtId = isset($_GET['court']) ? (int)$_GET['court'] : 1;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_name = sanitize($_POST['booking_name'] ?? '');
    $phone        = sanitize($_POST['phone'] ?? '');
    $court_id     = (int)($_POST['court_id'] ?? 1);
    $booking_date = $_POST['booking_date'] ?? '';
    $start_time   = $_POST['start_time'] ?? '';
    $duration     = (int)($_POST['duration'] ?? 1);
    $dp_amount    = (float)str_replace(['.', ','], ['', '.'], $_POST['dp_amount'] ?? 0);
    $notes        = sanitize($_POST['notes'] ?? '');
    $user_id      = isLoggedIn() ? $_SESSION['user_id'] : null;

    if(empty($booking_name) || empty($booking_date) || empty($start_time)) {
        $error = 'Nama, tanggal, dan jam mulai wajib diisi!';
    } elseif(empty($phone)) {
        $error = 'Nomor HP wajib diisi!';
    } elseif($duration < 1 || $duration > 8) {
        $error = 'Durasi minimal 1 jam dan maksimal 8 jam!';
    } else {
        $end_time  = date('H:i:s', strtotime($start_time) + ($duration * 3600));
        $day_name  = $days_id[date('w', strtotime($booking_date))];
        $startHour = (int)date('H', strtotime($start_time));
        $endHour   = $startHour + $duration;

        // Ambil harga lapangan
        $cRow = $conn->query("SELECT * FROM courts WHERE id=$court_id")->fetch_assoc();
        $priceDay   = $cRow ? (float)$cRow['price_day'] : 50000;
        $priceNight = $cRow ? (float)$cRow['price_night'] : 75000;
        $nightStart = $cRow ? (int)$cRow['night_start_hour'] : 17;

        // Hitung total harga (per jam, campuran pagi-sore/malam)
        $total_price = 0;
        $price_type  = 'pagi_sore';
        $hasDay      = false;
        $hasNight    = false;
        for($h = $startHour; $h < $endHour; $h++) {
            if($h >= $nightStart) { $total_price += $priceNight; $hasNight = true; }
            else                  { $total_price += $priceDay;   $hasDay   = true; }
        }
        if($hasDay && $hasNight) $price_type = 'campuran';
        elseif($hasNight)        $price_type = 'malam';
        else                     $price_type = 'pagi_sore';

        // Cek konflik jadwal
        $conflict = $conn->query("SELECT id FROM bookings
            WHERE court_id=$court_id AND booking_date='$booking_date'
            AND status!='cancelled'
            AND start_time < '$end_time' AND end_time > '$start_time'")->num_rows > 0;

        if($conflict) {
            $error = 'Lapangan sudah dibooking pada jam tersebut! Silakan pilih jam atau lapangan lain.';
        } elseif($dp_amount > $total_price) {
            $error = 'Jumlah DP tidak boleh melebihi total harga!';
        } else {
            $q = "INSERT INTO bookings (user_id,court_id,booking_name,phone,day_name,booking_date,start_time,end_time,duration_hours,price_type,total_price,dp_amount,notes,status) VALUES (
                ".($user_id ? $user_id : 'NULL').",$court_id,
                '".$conn->real_escape_string($booking_name)."',
                '".$conn->real_escape_string($phone)."',
                '".$conn->real_escape_string($day_name)."',
                '$booking_date','$start_time','$end_time',
                $duration,'$price_type',$total_price,$dp_amount,
                '".$conn->real_escape_string($notes)."','pending')";
            if($conn->query($q)) {
                $booking_id = $conn->insert_id;
                $courtName = '';
                foreach($courts as $cc) if($cc['id']==$court_id) $courtName=$cc['name'];
                $booking_data = [
                    'id'=>$booking_id,'name'=>$booking_name,'phone'=>$phone,
                    'court'=>$courtName,'date'=>$booking_date,'day'=>$day_name,
                    'start'=>$start_time,'end'=>$end_time,'duration'=>$duration,
                    'price_type'=>$price_type,'total'=>$total_price,
                    'dp'=>$dp_amount,'sisa'=>$total_price-$dp_amount,
                ];
                $success = 'ok';
            } else {
                $error = 'Gagal menyimpan booking. Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Lapangan - SIRMINTON-SH</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --green:#14AE5C;--green-d:#0A7A3E;--green-l:#E6F9EE;--green-xl:#F0FDF5;
  --yellow:#FFBE00;--yellow-l:#FFF8E1;
  --navy:#0C1A35;--white:#fff;
  --text:#111D2E;--muted:#6B7A8D;--border:#DDE8F0;
  --shadow:0 2px 20px rgba(20,174,92,.10);
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Nunito',sans-serif;background:#F4FBF6;color:var(--text);min-height:100vh;}

nav{background:rgba(255,255,255,.97);border-bottom:2px solid var(--border);padding:0 28px;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:99;box-shadow:0 2px 12px rgba(20,174,92,.07);}
.nbrand{display:flex;align-items:center;gap:8px;text-decoration:none;}
.nlogo{width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,var(--green),var(--green-d));display:flex;align-items:center;justify-content:center;font-size:1.1rem;}
.nname{font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;font-weight:800;color:var(--navy);}
.nname span{color:var(--green);}
.nav-r a{color:var(--muted);text-decoration:none;font-size:.85rem;font-weight:700;margin-left:16px;}
.nav-r a:hover{color:var(--green);}

.wrap{max-width:1080px;margin:0 auto;padding:36px 20px;}
.page-h{margin-bottom:32px;}
.plbl{font-size:.72rem;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:var(--green);margin-bottom:8px;}
.ptitle{font-family:'Barlow Condensed',sans-serif;font-size:2.4rem;font-weight:900;color:var(--navy);}

.grid{display:grid;grid-template-columns:1.4fr 1fr;gap:24px;align-items:start;}

.card{background:#fff;border-radius:18px;border:2px solid var(--border);padding:28px;box-shadow:var(--shadow);}
.card-title{font-family:'Barlow Condensed',sans-serif;font-size:1.3rem;font-weight:900;color:var(--navy);margin-bottom:22px;display:flex;align-items:center;gap:8px;}

/* Court Selector */
.court-sel{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:24px;}
.court-opt input[type=radio]{display:none;}
.court-lbl{
  padding:14px;border-radius:12px;border:2px solid var(--border);
  cursor:pointer;transition:all .2s;background:#fff;
  display:block;
}
.court-opt input:checked+.court-lbl{border-color:var(--green);background:var(--green-xl);}
.court-lbl:hover{border-color:rgba(20,174,92,.4);}
.cl-name{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.1rem;color:var(--navy);}
.cl-prices{display:flex;gap:8px;margin-top:6px;flex-wrap:wrap;}
.cl-tag{font-size:.68rem;font-weight:800;padding:3px 8px;border-radius:6px;}
.cl-day{background:var(--yellow-l);color:#B8860B;}
.cl-night{background:var(--green-l);color:var(--green-d);}

.frow{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.fg{margin-bottom:18px;}
label.lbl{display:block;font-size:.76rem;font-weight:800;color:var(--muted);margin-bottom:7px;text-transform:uppercase;letter-spacing:.5px;}
input,select,textarea{
  width:100%;padding:12px 14px;
  background:#F8FAFB;border:1.5px solid var(--border);
  border-radius:10px;color:var(--text);
  font-family:'Nunito',sans-serif;font-size:.93rem;
  transition:border-color .2s;outline:none;
}
input:focus,select:focus,textarea:focus{border-color:var(--green);background:#fff;}
input::placeholder,textarea::placeholder{color:#b0bec5;}
select option{background:#fff;}
textarea{resize:vertical;min-height:76px;}
.hint{font-size:.72rem;color:var(--muted);margin-top:5px;}

/* Tarif info */
.tarif-box{
  background:linear-gradient(135deg,var(--green-xl),var(--yellow-l));
  border:2px solid rgba(20,174,92,.2);border-radius:12px;
  padding:14px 16px;margin-bottom:18px;
  display:flex;gap:12px;flex-wrap:wrap;
}
.tarif-item{display:flex;align-items:center;gap:8px;font-size:.82rem;}
.tarif-dot{width:10px;height:10px;border-radius:50%;}
.tarif-dot.d{background:var(--yellow);}
.tarif-dot.n{background:var(--green);}

.btn-book{
  width:100%;padding:15px;
  background:linear-gradient(135deg,var(--green),var(--green-d));
  color:#fff;border:none;border-radius:12px;
  font-family:'Nunito',sans-serif;font-size:1rem;font-weight:800;
  cursor:pointer;transition:all .2s;margin-top:6px;
  box-shadow:0 6px 18px rgba(20,174,92,.3);
}
.btn-book:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(20,174,92,.4);}

/* Summary */
.sum-card{background:#fff;border-radius:18px;border:2px solid var(--border);padding:24px;position:sticky;top:80px;box-shadow:var(--shadow);}
.sum-title{font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;font-weight:900;color:var(--navy);margin-bottom:18px;}
.srow{display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid rgba(0,0,0,.05);font-size:.86rem;}
.srow:last-of-type{border-bottom:none;}
.sk{color:var(--muted);font-weight:600;}
.sv{font-weight:800;color:var(--navy);}

.sum-total{
  background:linear-gradient(135deg,var(--green-xl),#fff);
  border:2px solid rgba(20,174,92,.2);
  border-radius:12px;padding:16px;margin-top:14px;
}
.stl{font-size:.75rem;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;}
.stv{font-family:'Barlow Condensed',sans-serif;font-size:2rem;font-weight:900;color:var(--green);margin-top:2px;}
.sdprow{display:flex;justify-content:space-between;margin-top:10px;}
.sdprow span{font-size:.82rem;font-weight:700;}
.s-dp{color:var(--green-d);}
.s-sisa{color:#E65100;}

.info-box{
  margin-top:14px;padding:12px 14px;
  background:var(--yellow-l);border:1px dashed rgba(255,190,0,.4);
  border-radius:10px;font-size:.75rem;color:#7B5A00;line-height:1.6;
}

.alert{padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:.87rem;font-weight:700;}
.alert-error{background:#fef2f2;border:1.5px solid #fca5a5;color:#991b1b;}

/* SUCCESS */
.success-overlay{
  position:fixed;inset:0;z-index:999;
  background:rgba(12,26,53,.92);
  display:flex;align-items:center;justify-content:center;padding:20px;
}
.suc-card{
  background:#fff;border-radius:24px;
  border:2px solid rgba(20,174,92,.3);
  padding:40px;max-width:500px;width:100%;
  text-align:center;animation:popIn .4s ease;
}
@keyframes popIn{from{opacity:0;transform:scale(.9);}to{opacity:1;transform:scale(1);}}
.sico{font-size:4rem;display:block;margin-bottom:14px;}
.stitle{font-family:'Barlow Condensed',sans-serif;font-size:2.2rem;font-weight:900;color:var(--green);letter-spacing:.5px;margin-bottom:6px;}
.ssub{color:var(--muted);font-size:.88rem;margin-bottom:22px;}
.ref-box{background:#F4FBF6;border-radius:14px;padding:20px;margin-bottom:22px;text-align:left;}
.rrow{display:flex;justify-content:space-between;padding:7px 0;font-size:.86rem;border-bottom:1px solid rgba(0,0,0,.06);}
.rrow:last-child{border-bottom:none;}
.rk{color:var(--muted);font-weight:600;}
.rv{font-weight:800;color:var(--navy);}
.btn-done{display:block;width:100%;padding:14px;background:linear-gradient(135deg,var(--green),var(--green-d));color:#fff;border:none;border-radius:10px;font-family:'Nunito',sans-serif;font-size:1rem;font-weight:800;cursor:pointer;text-decoration:none;transition:all .2s;}
.btn-done:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(20,174,92,.3);}

.price-type-badge{font-size:.75rem;font-weight:800;padding:4px 10px;border-radius:6px;display:inline-block;}
.ptb-day{background:var(--yellow-l);color:#B8860B;}
.ptb-night{background:var(--green-l);color:var(--green-d);}
.ptb-mix{background:#EEF2FF;color:#3730A3;}

@media(max-width:768px){.grid{grid-template-columns:1fr;}.sum-card{position:static;}.frow{grid-template-columns:1fr;}.court-sel{grid-template-columns:1fr 1fr;}}
@media(max-width:480px){.court-sel{grid-template-columns:1fr;}}
</style>
</head>
<body>
<nav>
  <a href="index.php" class="nbrand">
    <div class="nlogo">🏸</div>
    <div class="nname">SIRMINTON<span>-SH</span></div>
  </a>
  <div class="nav-r">
    <a href="index.php">← Beranda</a>
    <?php if(isLoggedIn()): ?>
      <?php if(isAdmin()): ?><a href="admin/index.php">Admin</a><?php endif; ?>
      <a href="logout.php">Keluar (<?=htmlspecialchars($_SESSION['name'])?>)</a>
    <?php else: ?><a href="login.php">Login</a><?php endif; ?>
  </div>
</nav>

<div class="wrap">
  <div class="page-h">
    <div class="plbl">📋 Form Booking</div>
    <h1 class="ptitle">Booking Lapangan Badminton</h1>
  </div>
  <div class="grid">

    <!-- FORM -->
    <div class="card">
      <div class="card-title">🏸 Isi Data Booking</div>

      <?php if($error): ?>
      <div class="alert alert-error">⚠ <?=$error?></div>
      <?php endif; ?>

      <!-- Info Tarif -->
      <div class="tarif-box">
        <div class="tarif-item"><div class="tarif-dot d"></div><span style="font-weight:800;color:#B8860B">Pagi–Sore (07:00–17:00)</span><span style="color:var(--muted)">Rp 50.000/jam</span></div>
        <div class="tarif-item"><div class="tarif-dot n"></div><span style="font-weight:800;color:var(--green-d)">Malam (17:00–22:00)</span><span style="color:var(--muted)">Rp 75.000/jam</span></div>
      </div>

      <form method="POST">
        <!-- Pilih Lapangan -->
        <div class="fg">
          <label class="lbl">Pilih Lapangan</label>
          <div class="court-sel">
            <?php $lbls=['A','B','C','D']; foreach($courts as $i=>$c): ?>
            <div class="court-opt">
              <input type="radio" name="court_id" id="c<?=$c['id']?>" value="<?=$c['id']?>"
                data-day="<?=$c['price_day']?>" data-night="<?=$c['price_night']?>" data-night-start="<?=$c['night_start_hour']?>"
                <?=$c['id']==$preCourtId?'checked':''?>>
              <label class="court-lbl" for="c<?=$c['id']?>">
                <div class="cl-name">🏸 Lapangan <?=$lbls[$i]?></div>
                <div class="cl-prices">
                  <span class="cl-tag cl-day">☀ Rp <?=number_format($c['price_day'],0,',','.')?></span>
                  <span class="cl-tag cl-night">🌙 Rp <?=number_format($c['price_night'],0,',','.')?></span>
                </div>
              </label>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Nama & HP -->
        <div class="frow">
          <div class="fg">
            <label class="lbl">Nama Pemesan *</label>
            <input type="text" name="booking_name" placeholder="Nama lengkap" required oninput="updateSum()">
          </div>
          <div class="fg">
            <label class="lbl">Nomor HP *</label>
            <input type="tel" name="phone" placeholder="08xxxxxxxxxx" required>
          </div>
        </div>

        <!-- Tanggal & Jam -->
        <div class="frow">
          <div class="fg">
            <label class="lbl">Tanggal Booking *</label>
            <input type="date" name="booking_date" id="bdate" min="<?=date('Y-m-d')?>" required onchange="updateSum()">
          </div>
          <div class="fg">
            <label class="lbl">Jam Mulai *</label>
            <select name="start_time" id="startTime" onchange="updateSum()">
              <?php for($h=7;$h<=21;$h++): ?>
              <option value="<?=sprintf('%02d:00:00',$h)?>"><?=sprintf('%02d:00',$h)?><?=$h>=17?' 🌙 Malam':' ☀ Pagi/Sore'?></option>
              <?php endfor; ?>
            </select>
          </div>
        </div>

        <!-- Durasi & DP -->
        <div class="frow">
          <div class="fg">
            <label class="lbl">Durasi *</label>
            <select name="duration" id="dur" onchange="updateSum()">
              <?php for($d=1;$d<=5;$d++): ?>
              <option value="<?=$d?>"><?=$d?> Jam</option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="fg">
            <label class="lbl">Jumlah DP (Rp)</label>
            <input type="number" name="dp_amount" id="dpAmount" placeholder="0" min="0" oninput="updateSum()">
            <div class="hint">Minimal 50% dari total harga</div>
          </div>
        </div>

        <!-- Catatan -->
        <div class="fg">
          <label class="lbl">Catatan (Opsional)</label>
          <textarea name="notes" placeholder="Contoh: bawa sendiri raket, dll..."></textarea>
        </div>

        <button type="submit" class="btn-book">✓ Konfirmasi Booking Sekarang</button>
      </form>
    </div>

    <!-- SUMMARY -->
    <div class="sum-card">
      <div class="sum-title">📄 Ringkasan Booking</div>
      <div class="srow"><span class="sk">Nama</span><span class="sv" id="sName">—</span></div>
      <div class="srow"><span class="sk">Lapangan</span><span class="sv" id="sCourt">Lapangan A</span></div>
      <div class="srow"><span class="sk">Hari</span><span class="sv" id="sDay">—</span></div>
      <div class="srow"><span class="sk">Tanggal</span><span class="sv" id="sDate">—</span></div>
      <div class="srow"><span class="sk">Jam Mulai</span><span class="sv" id="sStart">07:00</span></div>
      <div class="srow"><span class="sk">Jam Selesai</span><span class="sv" id="sEnd">08:00</span></div>
      <div class="srow"><span class="sk">Durasi</span><span class="sv" id="sDur">1 Jam</span></div>
      <div class="srow"><span class="sk">Tarif</span><span class="sv" id="sTipe">—</span></div>

      <div class="sum-total">
        <div class="stl">Total Pembayaran</div>
        <div class="stv" id="sTotal">Rp 50.000</div>
      </div>
      <div class="sdprow">
        <span class="s-dp">DP: <strong id="sDP">Rp 0</strong></span>
        <span class="s-sisa">Sisa: <strong id="sSisa">Rp 50.000</strong></span>
      </div>
      <div class="info-box">
        💡 Booking berstatus <strong>Pending</strong> sampai dikonfirmasi admin. Lakukan pembayaran DP sesuai nomor rekening yang diberikan admin.
      </div>
    </div>

  </div>
</div>

<!-- SUCCESS OVERLAY -->
<?php if($success==='ok' && $booking_data): ?>
<div class="success-overlay">
  <div class="suc-card">
    <span class="sico">🎉</span>
    <div class="stitle">Booking Berhasil!</div>
    <p class="ssub">Booking Anda sudah masuk dan menunggu konfirmasi admin.</p>
    <div class="ref-box">
      <div class="rrow"><span class="rk">No. Booking</span><span class="rv">#<?=str_pad($booking_data['id'],5,'0',STR_PAD_LEFT)?></span></div>
      <div class="rrow"><span class="rk">Nama</span><span class="rv"><?=htmlspecialchars($booking_data['name'])?></span></div>
      <div class="rrow"><span class="rk">No. HP</span><span class="rv"><?=htmlspecialchars($booking_data['phone'])?></span></div>
      <div class="rrow"><span class="rk">Lapangan</span><span class="rv"><?=htmlspecialchars($booking_data['court'])?></span></div>
      <div class="rrow"><span class="rk">Hari & Tanggal</span><span class="rv"><?=$booking_data['day']?>, <?=date('d/m/Y',strtotime($booking_data['date']))?></span></div>
      <div class="rrow"><span class="rk">Jam</span><span class="rv"><?=date('H:i',strtotime($booking_data['start']))?> – <?=date('H:i',strtotime($booking_data['end']))?></span></div>
      <div class="rrow"><span class="rk">Durasi</span><span class="rv"><?=$booking_data['duration']?> Jam</span></div>
      <div class="rrow"><span class="rk">Jenis Tarif</span>
        <span class="rv">
          <?php if($booking_data['price_type']==='malam'): ?><span class="price-type-badge ptb-night">🌙 Malam</span>
          <?php elseif($booking_data['price_type']==='campuran'): ?><span class="price-type-badge ptb-mix">☀🌙 Campuran</span>
          <?php else: ?><span class="price-type-badge ptb-day">☀ Pagi/Sore</span><?php endif; ?>
        </span>
      </div>
      <div class="rrow"><span class="rk">Total Harga</span><span class="rv" style="color:var(--green)"><?=formatRupiah($booking_data['total'])?></span></div>
      <div class="rrow"><span class="rk">DP Dibayar</span><span class="rv" style="color:var(--green-d)"><?=formatRupiah($booking_data['dp'])?></span></div>
      <div class="rrow"><span class="rk">Sisa Bayar</span><span class="rv" style="color:#E65100"><?=formatRupiah($booking_data['sisa'])?></span></div>
      <div class="rrow"><span class="rk">Status</span><span class="rv" style="color:#E65100">⏳ Menunggu Konfirmasi</span></div>
    </div>
    <a href="index.php" class="btn-done">Kembali ke Beranda</a>
  </div>
</div>
<?php endif; ?>

<script>
const days=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
const cnames={<?php foreach($courts as $i=>$c): ?><?=$c['id']?>:'Lapangan <?=["A","B","C","D"][$i]?>',<?php endforeach; ?>};

function getCourtData(){
  const el=document.querySelector('input[name="court_id"]:checked');
  return el?{id:el.value,day:parseFloat(el.dataset.day),night:parseFloat(el.dataset.night),nightStart:parseInt(el.dataset.nightStart)}:{id:1,day:50000,night:75000,nightStart:17};
}
function fmt(n){return'Rp '+n.toLocaleString('id-ID');}
function updateSum(){
  const court=getCourtData();
  const name=document.querySelector('[name="booking_name"]').value||'—';
  const dval=document.getElementById('bdate').value;
  const startRaw=document.getElementById('startTime').value;
  const dur=parseInt(document.getElementById('dur').value)||1;
  const dp=parseFloat(document.getElementById('dpAmount').value)||0;
  const startH=parseInt(startRaw.split(':')[0]);
  const endH=startH+dur;
  const endStr=(endH<10?'0':'')+endH+':00';
  let total=0,hasDay=false,hasNight=false;
  for(let h=startH;h<endH;h++){if(h>=court.nightStart){total+=court.night;hasNight=true;}else{total+=court.day;hasDay=true;}}
  let tipe='☀ Pagi/Sore',tipeClass='ptb-day';
  if(hasDay&&hasNight){tipe='☀🌙 Campuran';tipeClass='ptb-mix';}
  else if(hasNight){tipe='🌙 Malam';tipeClass='ptb-night';}
  document.getElementById('sName').textContent=name;
  document.getElementById('sCourt').textContent=cnames[court.id]||'Lapangan A';
  if(dval){
    const d=new Date(dval+'T00:00:00');
    document.getElementById('sDay').textContent=days[d.getDay()];
    document.getElementById('sDate').textContent=d.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'});
  }
  document.getElementById('sStart').textContent=startRaw.substring(0,5);
  document.getElementById('sEnd').textContent=endStr;
  document.getElementById('sDur').textContent=dur+' Jam';
  document.getElementById('sTipe').innerHTML='<span class="price-type-badge '+tipeClass+'">'+tipe+'</span>';
  document.getElementById('sTotal').textContent=fmt(total);
  document.getElementById('sDP').textContent=fmt(Math.min(dp,total));
  document.getElementById('sSisa').textContent=fmt(Math.max(0,total-dp));
}
document.querySelectorAll('input[name="court_id"]').forEach(r=>r.addEventListener('change',updateSum));
updateSum();
</script>
</body>
</html>