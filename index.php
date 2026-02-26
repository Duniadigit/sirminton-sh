<?php require_once 'config.php'; ?>
<?php
$startWeek = date('Y-m-d');
$endWeek   = date('Y-m-d', strtotime('+6 days'));

$sq = "SELECT b.*, c.name as court_name FROM bookings b
       LEFT JOIN courts c ON b.court_id=c.id
       WHERE b.booking_date BETWEEN '$startWeek' AND '$endWeek'
       AND b.status!='cancelled'
       ORDER BY b.booking_date ASC, b.start_time ASC";
$sr = $conn->query($sq);
$schedule = [];
while($r = $sr->fetch_assoc()) $schedule[$r['booking_date']][] = $r;

$cr = $conn->query("SELECT * FROM courts WHERE status='active' ORDER BY id");
$courts = [];
while($c = $cr->fetch_assoc()) $courts[] = $c;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIRMINTON-SH | GOR Badminton Premium</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --green:#14AE5C; --green-d:#0A7A3E; --green-l:#E6F9EE; --green-xl:#F0FDF5;
  --yellow:#FFBE00; --yellow-l:#FFF8E1;
  --navy:#0C1A35; --navy2:#162040;
  --sky:#E8F4FF; --white:#fff;
  --text:#111D2E; --muted:#6B7A8D; --border:#DDE8F0;
  --shadow:0 2px 20px rgba(20,174,92,.10);
  --shadow2:0 8px 40px rgba(0,0,0,.13);
  --r:18px;
}
*{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:'Nunito',sans-serif;background:var(--white);color:var(--text);}
img{display:block;}

/* ====== NAV ====== */
nav{
  position:fixed;top:0;left:0;right:0;z-index:999;
  background:rgba(255,255,255,.97);backdrop-filter:blur(14px);
  border-bottom:2px solid var(--border);
  height:68px;padding:0 36px;
  display:flex;align-items:center;justify-content:space-between;
  box-shadow:0 2px 16px rgba(20,174,92,.07);
}
.nbrand{display:flex;align-items:center;gap:10px;text-decoration:none;}
.nlogo{
  width:42px;height:42px;border-radius:11px;
  background:linear-gradient(135deg,var(--green),var(--green-d));
  display:flex;align-items:center;justify-content:center;
  font-size:1.4rem;box-shadow:0 4px 12px rgba(20,174,92,.3);
}
.nname{font-family:'Barlow Condensed',sans-serif;font-size:1.45rem;font-weight:800;color:var(--navy);letter-spacing:.5px;}
.nname span{color:var(--green);}
.nlinks{display:flex;align-items:center;gap:2px;}
.nlinks a{color:var(--muted);text-decoration:none;padding:8px 14px;border-radius:8px;font-size:.88rem;font-weight:700;transition:all .2s;}
.nlinks a:hover{color:var(--green);background:var(--green-xl);}
.nbtn{background:linear-gradient(135deg,var(--green),var(--green-d))!important;color:#fff!important;padding:10px 22px!important;border-radius:10px!important;box-shadow:0 4px 14px rgba(20,174,92,.3)!important;}
.nbtn:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(20,174,92,.4)!important;}
.hbg{display:none;flex-direction:column;gap:5px;cursor:pointer;background:none;border:none;padding:4px;}
.hbg span{display:block;width:24px;height:2.5px;background:var(--navy);border-radius:2px;}
.mmenu{
  display:none;position:fixed;top:68px;left:0;right:0;
  background:#fff;border-bottom:2px solid var(--border);
  padding:16px;z-index:998;flex-direction:column;gap:6px;
  box-shadow:0 8px 24px rgba(0,0,0,.1);
}
.mmenu a{color:var(--text);text-decoration:none;padding:12px 16px;border-radius:10px;font-weight:700;display:block;font-size:.9rem;transition:background .2s;}
.mmenu a:hover{background:var(--green-xl);color:var(--green);}
.mmbtn{background:linear-gradient(135deg,var(--green),var(--green-d));color:#fff!important;text-align:center;border-radius:10px;}

/* ====== HERO ====== */
.hero{
  min-height:100vh;display:flex;align-items:center;
  padding:68px 0 0;position:relative;overflow:hidden;
  background:linear-gradient(160deg,#E6F9EE 0%,#F0FDF5 40%,#FFF8E1 100%);
}
.h-shapes{position:absolute;inset:0;pointer-events:none;}
.hs1{position:absolute;top:-100px;right:-100px;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(20,174,92,.11),transparent 70%);}
.hs2{position:absolute;bottom:-80px;left:-60px;width:350px;height:350px;border-radius:50%;background:radial-gradient(circle,rgba(255,190,0,.09),transparent 70%);}
.hs3{
  position:absolute;top:20%;right:6%;
  width:160px;height:160px;
  background-image:radial-gradient(circle,rgba(20,174,92,.18) 2px,transparent 2px);
  background-size:18px 18px;
}
.h-inner{
  max-width:1200px;margin:0 auto;width:100%;
  display:grid;grid-template-columns:1fr 1fr;gap:52px;
  align-items:center;padding:64px 36px;position:relative;z-index:1;
}
.h-left{animation:fadeUp .7s ease both;}
.h-right{animation:fadeUp .7s .15s ease both;}
@keyframes fadeUp{from{opacity:0;transform:translateY(28px);}to{opacity:1;transform:translateY(0);}}

.h-tag{
  display:inline-flex;align-items:center;gap:8px;
  background:#fff;border:2px solid var(--green);
  color:var(--green-d);padding:6px 16px;border-radius:999px;
  font-size:.76rem;font-weight:800;letter-spacing:1.5px;
  text-transform:uppercase;margin-bottom:20px;
  box-shadow:0 2px 12px rgba(20,174,92,.15);
}
.h-title{
  font-family:'Barlow Condensed',sans-serif;
  font-size:clamp(3rem,5.5vw,5rem);font-weight:900;
  line-height:1;margin-bottom:20px;color:var(--navy);
}
.h-title .hl{
  color:var(--green);display:inline-block;position:relative;
}
.h-title .hl::after{
  content:'';position:absolute;bottom:-3px;left:0;right:0;height:5px;
  background:linear-gradient(90deg,var(--green),var(--yellow));
  border-radius:3px;
}
.h-title .sh{
  font-size:.45em;color:var(--muted);display:block;
  font-weight:700;letter-spacing:3px;margin-bottom:4px;
}
.h-desc{color:var(--muted);font-size:1rem;line-height:1.8;margin-bottom:32px;max-width:460px;}
.h-btns{display:flex;gap:12px;flex-wrap:wrap;}
.btn-p{
  background:linear-gradient(135deg,var(--green),var(--green-d));
  color:#fff;padding:14px 32px;border-radius:12px;font-weight:800;
  font-size:.95rem;text-decoration:none;
  display:inline-flex;align-items:center;gap:8px;
  transition:all .25s;border:none;cursor:pointer;
  box-shadow:0 6px 20px rgba(20,174,92,.35);
}
.btn-p:hover{transform:translateY(-3px);box-shadow:0 10px 28px rgba(20,174,92,.45);}
.btn-o{
  background:#fff;color:var(--green);
  padding:14px 32px;border-radius:12px;font-weight:800;
  font-size:.95rem;text-decoration:none;border:2px solid var(--green);
  transition:all .2s;display:inline-flex;align-items:center;gap:8px;
}
.btn-o:hover{background:var(--green-l);transform:translateY(-2px);}

.h-stats{display:flex;gap:28px;margin-top:36px;padding-top:28px;border-top:2px solid var(--border);}
.hs-num{font-family:'Barlow Condensed',sans-serif;font-size:2.2rem;font-weight:900;color:var(--green);line-height:1;}
.hs-lbl{font-size:.72rem;color:var(--muted);font-weight:700;margin-top:2px;text-transform:uppercase;letter-spacing:.5px;}

/* Hero Visual */
.h-right{position:relative;}
.h-main-img{
  width:100%;border-radius:24px;overflow:hidden;
  box-shadow:var(--shadow2);aspect-ratio:4/3;
  background:linear-gradient(135deg,#1a3a2a,#0d2018);
  display:flex;align-items:center;justify-content:center;
  position:relative;
}
.h-main-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s;}
.h-main-img:hover img{transform:scale(1.03);}
.open-badge{
  position:absolute;top:16px;left:16px;
  background:var(--green);color:#fff;
  padding:7px 16px;border-radius:999px;
  font-size:.75rem;font-weight:800;
  display:flex;align-items:center;gap:6px;
  box-shadow:0 4px 12px rgba(20,174,92,.5);
  animation:gpulse 2s infinite;
}
@keyframes gpulse{0%,100%{box-shadow:0 4px 12px rgba(20,174,92,.4);}50%{box-shadow:0 4px 24px rgba(20,174,92,.7);}}
.odot{width:8px;height:8px;border-radius:50%;background:#fff;animation:blink 1s infinite;}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

.price-float{
  position:absolute;bottom:-20px;left:-20px;
  background:#fff;border-radius:16px;padding:16px 20px;
  box-shadow:var(--shadow2);border:2px solid var(--border);
}
.pf-row{display:flex;flex-direction:column;gap:6px;}
.pf-item{display:flex;align-items:center;gap:10px;font-size:.78rem;}
.pf-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
.pf-dot.day{background:var(--yellow);}
.pf-dot.night{background:var(--green);}
.pf-lbl{color:var(--muted);font-weight:600;}
.pf-price{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1rem;color:var(--navy);margin-left:auto;}

.courts-badge{
  position:absolute;top:-18px;right:-18px;
  background:var(--yellow);border-radius:14px;padding:12px 18px;
  box-shadow:var(--shadow2);border:2px solid rgba(255,190,0,.3);
  text-align:center;
}
.cb-num{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.8rem;color:var(--navy);line-height:1;}
.cb-lbl{font-size:.68rem;color:var(--navy);font-weight:800;text-transform:uppercase;letter-spacing:.5px;}

/* ====== SECTION ====== */
section{padding:80px 36px;}
.container{max-width:1200px;margin:0 auto;}
.s-lbl{
  display:inline-block;background:var(--green-l);
  color:var(--green-d);padding:5px 16px;border-radius:999px;
  font-size:.72rem;font-weight:800;letter-spacing:2px;
  text-transform:uppercase;margin-bottom:12px;border:1px solid rgba(20,174,92,.2);
}
.s-title{
  font-family:'Barlow Condensed',sans-serif;
  font-size:clamp(2rem,4vw,3.2rem);font-weight:900;
  color:var(--navy);line-height:1.1;margin-bottom:12px;
}
.s-title span{color:var(--green);}
.s-desc{color:var(--muted);max-width:540px;line-height:1.7;font-size:.95rem;}

/* ====== HARGA INFO BAR ====== */
.price-bar{
  background:linear-gradient(135deg,var(--navy),var(--navy2));
  padding:28px 36px;
  display:flex;align-items:center;justify-content:center;
  gap:48px;flex-wrap:wrap;
}
.pb-item{display:flex;align-items:center;gap:14px;}
.pb-ico{
  width:48px;height:48px;border-radius:12px;
  display:flex;align-items:center;justify-content:center;
  font-size:1.4rem;
}
.pb-ico.day{background:rgba(255,190,0,.15);}
.pb-ico.night{background:rgba(20,174,92,.15);}
.pb-label{font-size:.75rem;color:rgba(255,255,255,.5);font-weight:700;text-transform:uppercase;letter-spacing:.5px;}
.pb-val{font-family:'Barlow Condensed',sans-serif;font-size:1.6rem;font-weight:900;line-height:1;}
.pb-val.day{color:var(--yellow);}
.pb-val.night{color:var(--green);}
.pb-note{font-size:.72rem;color:rgba(255,255,255,.4);margin-top:1px;}
.pb-div{width:1px;height:48px;background:rgba(255,255,255,.1);}

/* ====== LAPANGAN ====== */
#lapangan{background:var(--sky);}
.courts-grid{
  display:grid;grid-template-columns:repeat(4,1fr);
  gap:20px;margin-top:44px;
}
.court-card{
  background:#fff;border-radius:var(--r);overflow:hidden;
  box-shadow:var(--shadow);border:2px solid var(--border);
  transition:all .3s;
}
.court-card:hover{transform:translateY(-6px);box-shadow:0 16px 48px rgba(20,174,92,.15);border-color:var(--green);}
.court-img{
  width:100%;aspect-ratio:4/3;overflow:hidden;
  position:relative;background:var(--navy);
}
.court-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s;}
.court-card:hover .court-img img{transform:scale(1.06);}
.court-label{
  position:absolute;bottom:10px;left:10px;
  background:rgba(12,26,53,.75);backdrop-filter:blur(6px);
  color:#fff;padding:5px 12px;border-radius:8px;
  font-size:.72rem;font-weight:800;letter-spacing:.5px;
}
.c-body{padding:18px;}
.c-name{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.3rem;color:var(--navy);margin-bottom:4px;}
.c-desc{font-size:.78rem;color:var(--muted);line-height:1.5;margin-bottom:14px;}
.c-prices{display:flex;flex-direction:column;gap:6px;margin-bottom:14px;}
.cp-row{display:flex;justify-content:space-between;align-items:center;padding:6px 10px;border-radius:8px;}
.cp-row.day{background:var(--yellow-l);}
.cp-row.night{background:var(--green-l);}
.cp-type{font-size:.72rem;font-weight:800;color:var(--muted);}
.cp-time{font-size:.68rem;color:var(--muted);}
.cp-price{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.1rem;}
.cp-price.day{color:#B8860B;}
.cp-price.night{color:var(--green-d);}
.btn-bk{
  display:block;width:100%;padding:10px;text-align:center;
  background:linear-gradient(135deg,var(--green),var(--green-d));
  color:#fff;border-radius:10px;font-weight:800;font-size:.85rem;
  text-decoration:none;transition:all .2s;
  box-shadow:0 4px 12px rgba(20,174,92,.25);
}
.btn-bk:hover{box-shadow:0 6px 18px rgba(20,174,92,.4);transform:translateY(-1px);}

/* ====== JADWAL ====== */
#jadwal{background:#fff;}
.day-tabs{display:flex;gap:8px;flex-wrap:wrap;margin:36px 0 24px;}
.dtab{
  padding:10px 18px;border-radius:10px;border:2px solid var(--border);
  background:#fff;color:var(--muted);font-family:'Nunito';
  font-weight:800;font-size:.82rem;cursor:pointer;transition:all .2s;text-align:center;
}
.dtab:hover{border-color:var(--green);color:var(--green);}
.dtab.active{background:var(--green);color:#fff;border-color:var(--green);box-shadow:0 4px 14px rgba(20,174,92,.3);}
.dtab-d{font-weight:900;font-size:.88rem;}
.dtab-dt{font-size:.7rem;opacity:.8;}
.sched-panel{display:none;}
.sched-panel.active{display:block;}
.sched-table{width:100%;border-collapse:collapse;border-radius:16px;overflow:hidden;border:2px solid var(--border);box-shadow:var(--shadow);}
.sched-table th{background:var(--navy);color:#fff;padding:14px 18px;text-align:left;font-family:'Barlow Condensed',sans-serif;font-size:.82rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;}
.sched-table td{padding:13px 18px;border-bottom:1px solid var(--border);font-size:.87rem;background:#fff;}
.sched-table tr:last-child td{border-bottom:none;}
.sched-table tr:hover td{background:var(--green-xl);}
.sname{font-weight:800;color:var(--navy);}
.badge{display:inline-block;padding:4px 12px;border-radius:999px;font-size:.7rem;font-weight:800;text-transform:uppercase;}
.badge-confirmed{background:#dcfce7;color:#166534;}
.badge-pending{background:#fef9c3;color:#854d0e;}
.badge-cancelled{background:#fee2e2;color:#991b1b;}
.empty-s{text-align:center;padding:52px 20px;background:var(--green-xl);border-radius:16px;border:2px dashed rgba(20,174,92,.2);}
.empty-s .eico{font-size:3rem;display:block;margin-bottom:12px;}
.empty-s p{color:var(--muted);font-size:.9rem;}

/* ====== GALERI ATLIT ====== */
#galeri{background:var(--sky);}
.galeri-head{display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;margin-bottom:40px;}
.galeri-grid{
  display:grid;
  grid-template-columns:1.6fr 1fr 1fr;
  grid-template-rows:260px 220px;
  gap:16px;
}
.gi{border-radius:16px;overflow:hidden;position:relative;cursor:pointer;box-shadow:var(--shadow);}
.gi:first-child{grid-row:span 2;}
.gi img{width:100%;height:100%;object-fit:cover;transition:transform .4s;display:block;}
.gi:hover img{transform:scale(1.06);}
.gi-overlay{
  position:absolute;inset:0;
  background:linear-gradient(180deg,transparent 40%,rgba(12,26,53,.75) 100%);
  opacity:0;transition:opacity .3s;
  display:flex;align-items:flex-end;padding:16px;
}
.gi:hover .gi-overlay{opacity:1;}
.gi-overlay span{color:#fff;font-weight:800;font-size:.88rem;}

/* ====== FASILITAS ====== */
#fasilitas{background:#fff;}
.fac-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;margin-top:44px;}
.fac-card{
  background:var(--green-xl);border-radius:var(--r);
  padding:32px 20px;text-align:center;
  border:2px solid rgba(20,174,92,.12);transition:all .3s;
  position:relative;overflow:hidden;
}
.fac-card::before{
  content:'';position:absolute;top:-30px;right:-30px;
  width:80px;height:80px;border-radius:50%;
  background:radial-gradient(circle,rgba(20,174,92,.12),transparent);
}
.fac-card:hover{border-color:var(--green);transform:translateY(-4px);box-shadow:0 12px 32px rgba(20,174,92,.15);}
.fac-ico-wrap{
  width:72px;height:72px;margin:0 auto 18px;border-radius:18px;
  background:linear-gradient(135deg,var(--green),var(--green-d));
  display:flex;align-items:center;justify-content:center;
  font-size:2rem;box-shadow:0 6px 18px rgba(20,174,92,.3);
}
.fac-name{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.3rem;color:var(--navy);margin-bottom:8px;}
.fac-desc{font-size:.8rem;color:var(--muted);line-height:1.6;}

/* ====== JAM OPERASIONAL ====== */
#jam-ops{background:linear-gradient(135deg,var(--navy) 0%,var(--navy2) 100%);padding:80px 36px;}
.ops-inner{display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-top:44px;}
.ops-card,.price-card-2{
  background:rgba(255,255,255,.06);border-radius:20px;
  overflow:hidden;border:1px solid rgba(255,255,255,.1);
}
.ops-head,.price-head2{
  padding:18px 26px;font-family:'Barlow Condensed',sans-serif;
  font-weight:900;font-size:1.2rem;letter-spacing:.5px;
  display:flex;align-items:center;gap:8px;
}
.ops-head{background:var(--green);}
.price-head2{background:var(--yellow);color:var(--navy);}
.ops-row2,.prow2{
  display:flex;justify-content:space-between;align-items:center;
  padding:14px 26px;border-bottom:1px solid rgba(255,255,255,.07);
  font-size:.88rem;
}
.ops-row2:last-child,.prow2:last-child{border-bottom:none;}
.oday{font-weight:700;color:rgba(255,255,255,.9);}
.otime{color:var(--green);font-weight:800;}
.plab{font-weight:700;color:rgba(255,255,255,.9);}
.plab small{display:block;font-size:.72rem;color:rgba(255,255,255,.45);font-weight:500;margin-top:2px;}
.pval-day{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.2rem;color:var(--yellow);}
.pval-night{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.2rem;color:var(--green);}

/* ====== CTA ====== */
.cta{
  background:linear-gradient(135deg,var(--green) 0%,var(--green-d) 100%);
  padding:80px 36px;text-align:center;position:relative;overflow:hidden;
}
.cta::before{content:'🏸';position:absolute;font-size:22rem;opacity:.04;top:50%;left:50%;transform:translate(-50%,-50%);}
.cta-title{font-family:'Barlow Condensed',sans-serif;font-size:clamp(2.2rem,5vw,3.8rem);font-weight:900;color:#fff;margin-bottom:14px;letter-spacing:.5px;}
.cta-desc{color:rgba(255,255,255,.85);font-size:1rem;margin-bottom:32px;max-width:520px;margin-left:auto;margin-right:auto;line-height:1.7;}
.btn-cta{
  background:#fff;color:var(--green-d);padding:16px 44px;
  border-radius:14px;font-family:'Barlow Condensed',sans-serif;
  font-weight:900;font-size:1.2rem;text-decoration:none;
  display:inline-flex;align-items:center;gap:8px;
  transition:all .25s;box-shadow:0 6px 24px rgba(0,0,0,.2);letter-spacing:.5px;
}
.btn-cta:hover{transform:translateY(-3px);box-shadow:0 10px 32px rgba(0,0,0,.25);}

/* ====== FOOTER ====== */
footer{background:var(--navy);padding:56px 36px 28px;}
.footer-g{
  max-width:1200px;margin:0 auto;
  display:grid;grid-template-columns:2fr 1fr 1fr;
  gap:48px;padding-bottom:36px;
  border-bottom:1px solid rgba(255,255,255,.08);
}
.fbrand2{display:flex;align-items:center;gap:10px;margin-bottom:16px;}
.flogo2{width:40px;height:40px;border-radius:10px;background:var(--green);display:flex;align-items:center;justify-content:center;font-size:1.3rem;}
.fname2{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.3rem;color:#fff;}
.fname2 span{color:var(--green);}
.fabout2{font-size:.82rem;color:rgba(255,255,255,.45);line-height:1.7;}
.fcon{margin-top:16px;font-size:.82rem;color:rgba(255,255,255,.45);line-height:2.1;}
.ftitle2{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1rem;text-transform:uppercase;letter-spacing:1px;color:var(--green);margin-bottom:16px;}
.flinks2{display:flex;flex-direction:column;gap:8px;}
.flinks2 a{color:rgba(255,255,255,.55);text-decoration:none;font-size:.84rem;font-weight:600;transition:color .2s;}
.flinks2 a:hover{color:var(--green);}
.footer-bot{max-width:1200px;margin:24px auto 0;display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;font-size:.78rem;color:rgba(255,255,255,.3);}

/* ====== BOTTOM NAV MOBILE ====== */
.bottom-nav{
  display:none;
  position:fixed;bottom:0;left:0;right:0;height:68px;
  background:#fff;border-top:2px solid var(--border);
  z-index:9999;padding:0 8px;
  padding-bottom:env(safe-area-inset-bottom);
  box-shadow:0 -4px 24px rgba(0,0,0,.1);
  align-items:stretch;justify-content:space-around;
}
.bnav-item{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-decoration:none;color:#9DB7A3;transition:all .2s;border-radius:10px;margin:6px 2px;padding:4px;}
.bnav-item:hover,.bnav-item.active{color:var(--green);}
.bnav-center{background:linear-gradient(135deg,var(--green),var(--green-d))!important;color:#fff!important;border-radius:14px!important;margin:4px!important;box-shadow:0 4px 16px rgba(20,174,92,.4);transform:translateY(-8px);}
.bnav-center:hover{transform:translateY(-10px)!important;}
.bnav-center .bnlbl{color:#fff!important;font-weight:800!important;}
.bnico{font-size:1.3rem;line-height:1;}
.bnlbl{font-family:'Nunito';font-size:.62rem;font-weight:700;margin-top:3px;}

/* ====== RESPONSIVE ====== */
@media(max-width:1100px){.courts-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:768px){
  .h-inner{grid-template-columns:1fr;}.h-right{display:none;}
  nav{padding:0 16px;}.nlinks{display:none;}.hbg{display:flex;}
  section{padding:60px 16px;}#jam-ops{padding:60px 16px;}
  .ops-inner{grid-template-columns:1fr;}
  .courts-grid{grid-template-columns:repeat(2,1fr);}
  .fac-grid{grid-template-columns:repeat(2,1fr);}
  .galeri-grid{grid-template-columns:1fr 1fr;grid-template-rows:auto;}.gi:first-child{grid-row:span 1;}
  .footer-g{grid-template-columns:1fr;gap:24px;}.footer-bot{flex-direction:column;}
  .bottom-nav{display:flex!important;}body{padding-bottom:76px;}
  .price-bar{gap:20px;padding:20px 16px;}
  .sched-table{font-size:.8rem;}.sched-table th,.sched-table td{padding:10px 10px;}
}
@media(max-width:520px){
  .courts-grid{grid-template-columns:1fr;}
  .h-title{font-size:3rem;}
  .h-stats{flex-wrap:wrap;gap:16px;}
  .galeri-grid{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <a href="index.php" class="nbrand">
    <div class="nlogo">🏸</div>
    <div class="nname">SIRMINTON<span>-SH</span></div>
  </a>
  <div class="nlinks">
    <a href="#lapangan">Lapangan</a>
    <a href="#jadwal">Jadwal</a>
    <a href="#fasilitas">Fasilitas</a>
    <?php if(isLoggedIn()): ?>
      <?php if(isAdmin()): ?><a href="admin/index.php">⚙ Admin</a><?php endif; ?>
      <a href="logout.php">Keluar</a>
      <a href="booking.php" class="nbtn">🏸 Booking</a>
    <?php else: ?>
      <a href="login.php">Masuk</a>
      <a href="booking.php" class="nbtn">🏸 Booking Sekarang</a>
    <?php endif; ?>
  </div>
  <button class="hbg" onclick="toggleMenu()"><span></span><span></span><span></span></button>
</nav>

<!-- MOBILE MENU -->
<div class="mmenu" id="mobileMenu">
  <a href="#lapangan" onclick="toggleMenu()">🏟 Lapangan</a>
  <a href="#jadwal" onclick="toggleMenu()">📅 Jadwal</a>
  <a href="#fasilitas" onclick="toggleMenu()">⚡ Fasilitas</a>
  <?php if(isLoggedIn()): ?>
    <?php if(isAdmin()): ?><a href="admin/index.php">⚙ Admin Panel</a><?php endif; ?>
    <a href="booking.php" class="mmbtn">🏸 Booking Sekarang</a>
    <a href="logout.php">👤 Keluar</a>
  <?php else: ?>
    <a href="login.php">👤 Masuk / Daftar</a>
    <a href="booking.php" class="mmbtn">🏸 Booking Sekarang</a>
  <?php endif; ?>
</div>

<!-- HERO -->
<section class="hero">
  <div class="h-shapes"><div class="hs1"></div><div class="hs2"></div><div class="hs3"></div></div>
  <div class="h-inner">
    <div class="h-left">
      <div class="h-tag">🏸 GOR Badminton · Kota Anda</div>
      <h1 class="h-title">
        <span class="sh">Selamat Datang di</span>
        LAPANGAN<br>
        BADMINTON<br>
        <span class="hl">SIRMINTON-SH</span>
      </h1>
      <p class="h-desc">Tersedia 4 lapangan badminton berkualitas tinggi. Booking mudah, harga terjangkau, fasilitas lengkap untuk semua kalangan.</p>
      <div class="h-btns">
        <a href="booking.php" class="btn-p">🏸 Booking Sekarang</a>
        <a href="#jadwal" class="btn-o">📅 Cek Jadwal</a>
      </div>
      <div class="h-stats">
        <div><div class="hs-num">4</div><div class="hs-lbl">Lapangan</div></div>
        <div><div class="hs-num">07:00</div><div class="hs-lbl">Buka Pagi</div></div>
        <div><div class="hs-num">22:00</div><div class="hs-lbl">Tutup Malam</div></div>
        <div><div class="hs-num">7</div><div class="hs-lbl">Hari/Minggu</div></div>
      </div>
    </div>

    <div class="h-right">
      <div class="h-main-img">
        <!-- 3D Render Lapangan Badminton -->
        <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=700&q=80" alt="Atlet Badminton SIRMINTON-SH">
        <div class="open-badge"><span class="odot"></span> Buka Sekarang</div>
      </div>
      <div class="price-float">
        <div class="pf-row">
          <div class="pf-item">
            <div class="pf-dot day"></div>
            <span class="pf-lbl">Pagi–Sore</span>
            <span class="pf-price">Rp 50.000<small style="font-family:Nunito;font-size:.6rem;color:var(--muted);font-weight:600">/jam</small></span>
          </div>
          <div class="pf-item">
            <div class="pf-dot night"></div>
            <span class="pf-lbl">Malam</span>
            <span class="pf-price">Rp 75.000<small style="font-family:Nunito;font-size:.6rem;color:var(--muted);font-weight:600">/jam</small></span>
          </div>
        </div>
      </div>
      <div class="courts-badge">
        <div class="cb-num">4</div>
        <div class="cb-lbl">Lapangan<br>Tersedia</div>
      </div>
    </div>
  </div>
</section>

<!-- INFO HARGA BAR -->
<div class="price-bar">
  <div class="pb-item">
    <div class="pb-ico day">☀️</div>
    <div>
      <div class="pb-label">Tarif Pagi – Sore</div>
      <div class="pb-val day">Rp 50.000 / Jam</div>
      <div class="pb-note">07:00 – 17:00 WIB · Semua Lapangan</div>
    </div>
  </div>
  <div class="pb-div"></div>
  <div class="pb-item">
    <div class="pb-ico night">🌙</div>
    <div>
      <div class="pb-label">Tarif Malam</div>
      <div class="pb-val night">Rp 75.000 / Jam</div>
      <div class="pb-note">17:00 – 22:00 WIB · Semua Lapangan</div>
    </div>
  </div>
  <div class="pb-div"></div>
  <div class="pb-item">
    <div class="pb-ico day">💰</div>
    <div>
      <div class="pb-label">DP Minimal</div>
      <div class="pb-val day">50% dari Total</div>
      <div class="pb-note">Untuk konfirmasi booking lapangan</div>
    </div>
  </div>
</div>

<!-- LAPANGAN -->
<section id="lapangan">
  <div class="container">
    <div class="s-lbl">🏟 4 Lapangan Tersedia</div>
    <h2 class="s-title">Pilih <span>Lapangan</span> Anda</h2>
    <p class="s-desc">Semua lapangan dengan lantai vinyl premium standar PBSI. Harga sama untuk semua lapangan, beda tarif pagi/sore dan malam.</p>
    <div class="courts-grid">
      <?php
      // 3D render images dari Unsplash yang terlihat seperti lapangan/stadion dari atas
      $c3d = [
        'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=500&q=80',
        'https://images.unsplash.com/photo-1622471453009-a7dae01eaefc?w=500&q=80',
        'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=500&q=80',
        'https://images.unsplash.com/photo-1547347298-4074fc3086f0?w=500&q=80',
      ];
      $labels = ['A','B','C','D'];
      foreach($courts as $i => $c): ?>
      <div class="court-card">
        <div class="court-img">
          <img src="<?= $c3d[$i % 4] ?>" alt="<?= htmlspecialchars($c['name']) ?>" loading="lazy">
          <div class="court-label">🏸 LAPANGAN <?= $labels[$i] ?></div>
        </div>
        <div class="c-body">
          <div class="c-name">LAPANGAN <?= $labels[$i] ?></div>
          <div class="c-desc"><?= htmlspecialchars($c['description']) ?></div>
          <div class="c-prices">
            <div class="cp-row day">
              <div><div class="cp-type">☀ Pagi – Sore</div><div class="cp-time">07:00 – 17:00</div></div>
              <div class="cp-price day">Rp <?= number_format($c['price_day'],0,',','.') ?><span style="font-family:Nunito;font-size:.6rem;color:var(--muted);font-weight:600">/jam</span></div>
            </div>
            <div class="cp-row night">
              <div><div class="cp-type">🌙 Malam</div><div class="cp-time">17:00 – 22:00</div></div>
              <div class="cp-price night">Rp <?= number_format($c['price_night'],0,',','.') ?><span style="font-family:Nunito;font-size:.6rem;color:var(--muted);font-weight:600">/jam</span></div>
            </div>
          </div>
          <a href="booking.php?court=<?= $c['id'] ?>" class="btn-bk">Pesan Lapangan <?= $labels[$i] ?> →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- JADWAL -->
<section id="jadwal">
  <div class="container">
    <div class="s-lbl">📅 Jadwal Minggu Ini</div>
    <h2 class="s-title">Cek <span>Ketersediaan</span> Lapangan</h2>
    <p class="s-desc">Pantau jadwal booking agar tidak bentrok. Diperbarui secara real-time.</p>
    <div class="day-tabs">
      <?php for($i=0;$i<7;$i++):
        $date=date('Y-m-d',strtotime("+$i days"));
        $dn=$days_id[date('w',strtotime($date))];
        $ds=date('d/m',strtotime($date));
        $hb=isset($schedule[$date])&&count($schedule[$date])>0;
      ?>
      <button class="dtab <?=$i===0?'active':''?>" onclick="showDay('<?=$date?>',this)">
        <div class="dtab-d"><?=$dn?></div>
        <div class="dtab-dt"><?=$ds?><?=$hb?' ●':''?></div>
      </button>
      <?php endfor; ?>
    </div>
    <?php for($i=0;$i<7;$i++):
      $date=date('Y-m-d',strtotime("+$i days"));
    ?>
    <div class="sched-panel <?=$i===0?'active':''?>" id="day-<?=$date?>">
      <?php if(isset($schedule[$date])&&count($schedule[$date])>0): ?>
      <div style="overflow-x:auto">
      <table class="sched-table">
        <thead><tr>
          <th>#</th><th>Lapangan</th><th>Nama Pemesan</th>
          <th>Jam Mulai</th><th>Jam Selesai</th><th>Durasi</th><th>Tarif</th><th>Status</th>
        </tr></thead>
        <tbody>
          <?php foreach($schedule[$date] as $idx=>$s): ?>
          <tr>
            <td><?=$idx+1?></td>
            <td><strong><?=htmlspecialchars($s['court_name']??'-')?></strong></td>
            <td class="sname"><?=htmlspecialchars($s['booking_name'])?></td>
            <td><?=date('H:i',strtotime($s['start_time']))?></td>
            <td><?=date('H:i',strtotime($s['end_time']))?></td>
            <td><?=$s['duration_hours']?> Jam</td>
            <td>
              <?php if(isset($s['price_type'])): ?>
              <span style="font-size:.72rem;font-weight:800;color:<?=$s['price_type']==='malam'?'var(--green-d)':'#B8860B'?>">
                <?=$s['price_type']==='malam'?'🌙 Malam':($s['price_type']==='campuran'?'☀🌙 Campuran':'☀ Pagi/Sore')?>
              </span>
              <?php else: ?>—<?php endif; ?>
            </td>
            <td><span class="badge badge-<?=$s['status']?>">
              <?=$s['status']==='confirmed'?'✓ Konfirmasi':($s['status']==='pending'?'⏳ Pending':'✗ Batal')?>
            </span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>
      <?php else: ?>
      <div class="empty-s">
        <span class="eico">🏸</span>
        <p>Belum ada booking pada hari ini — lapangan tersedia!</p>
        <a href="booking.php" style="color:var(--green);font-weight:800;text-decoration:none;display:inline-block;margin-top:12px;">Booking Sekarang →</a>
      </div>
      <?php endif; ?>
    </div>
    <?php endfor; ?>
  </div>
</section>

<!-- FASILITAS (hanya 4) -->
<section id="fasilitas">
  <div class="container">
    <div class="s-lbl">⚡ Fasilitas GOR</div>
    <h2 class="s-title">Fasilitas <span>Lengkap</span></h2>
    <p class="s-desc">Semua fasilitas tersedia untuk kenyamanan Anda selama bermain di SIRMINTON-SH.</p>
    <div class="fac-grid">
      <div class="fac-card">
        <div class="fac-ico-wrap">💡</div>
        <div class="fac-name">Lampu LED</div>
        <div class="fac-desc">Pencahayaan LED terang dan merata di seluruh lapangan, nyaman untuk bermain siang maupun malam hari</div>
      </div>
      <div class="fac-card">
        <div class="fac-ico-wrap">🍽️</div>
        <div class="fac-name">Kantin</div>
        <div class="fac-desc">Tersedia makanan, minuman dan snack energi untuk mengisi tenaga sebelum dan sesudah bermain</div>
      </div>
      <div class="fac-card">
        <div class="fac-ico-wrap">🕌</div>
        <div class="fac-name">Mushola</div>
        <div class="fac-desc">Fasilitas mushola bersih dan nyaman tersedia untuk beribadah, lengkap dengan peralatan sholat</div>
      </div>
      <div class="fac-card">
        <div class="fac-ico-wrap">🚻</div>
        <div class="fac-name">Toilet / WC</div>
        <div class="fac-desc">Toilet bersih dan terawat tersedia terpisah untuk pria dan wanita dengan fasilitas lengkap</div>
      </div>
    </div>
  </div>
</section>

<!-- JAM OPERASIONAL & HARGA -->
<section id="jam-ops">
  <div class="container">
    <div class="s-lbl" style="background:rgba(255,255,255,.08);color:var(--green);border-color:rgba(255,255,255,.12);">⏰ Info Penting</div>
    <h2 class="s-title" style="color:#fff;">Jam Buka & <span>Daftar Harga</span></h2>
    <div class="ops-inner">
      <div class="ops-card">
        <div class="ops-head">📅 Jam Operasional</div>
        <div>
          <div class="ops-row2"><span class="oday">Senin – Jumat</span><span class="otime">07:00 – 22:00</span></div>
          <div class="ops-row2"><span class="oday">Sabtu</span><span class="otime">06:00 – 23:00</span></div>
          <div class="ops-row2"><span class="oday">Minggu & Libur</span><span class="otime">06:00 – 22:00</span></div>
          <div class="ops-row2">
            <span class="oday" style="color:rgba(255,255,255,.4)">Libur Khusus</span>
            <span style="color:var(--yellow);font-weight:800;font-size:.82rem">Hubungi Kami</span>
          </div>
        </div>
      </div>
      <div class="price-card-2">
        <div class="price-head2">💰 Daftar Harga (Semua Lapangan)</div>
        <div>
          <div class="prow2">
            <div class="plab">☀ Tarif Pagi – Sore<small>Berlaku 07:00 – 17:00 WIB</small></div>
            <div class="pval-day">Rp 50.000 / Jam</div>
          </div>
          <div class="prow2">
            <div class="plab">🌙 Tarif Malam<small>Berlaku 17:00 – 22:00 WIB</small></div>
            <div class="pval-night">Rp 75.000 / Jam</div>
          </div>
          <div class="prow2">
            <div class="plab">💵 DP Minimal<small>Untuk konfirmasi booking</small></div>
            <div style="font-family:'Barlow Condensed';font-weight:900;font-size:1.2rem;color:rgba(255,255,255,.7);">50% Total</div>
          </div>
          <div class="prow2">
            <div class="plab">🏸 Jumlah Lapangan<small>Semua tersedia setiap hari</small></div>
            <div style="font-family:'Barlow Condensed';font-weight:900;font-size:1.2rem;color:var(--green);">4 Lapangan</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<div class="cta">
  <h2 class="cta-title">Ayo Booking Lapangan Sekarang! 🏸</h2>
  <p class="cta-desc">Jangan sampai kehabisan slot! Booking online mudah, cepat, dan tersedia 4 lapangan setiap hari.</p>
  <a href="booking.php" class="btn-cta">📋 BOOKING SEKARANG →</a>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-g">
    <div>
      <div class="fbrand2"><div class="flogo2">🏸</div><div class="fname2">SIRMINTON<span>-SH</span></div></div>
      <p class="fabout2">GOR Badminton SIRMINTON-SH hadir dengan 4 lapangan berkualitas, fasilitas lengkap, dan sistem booking online yang mudah untuk semua kalangan.</p>
      <div class="fcon">📍 Jl. Badminton Raya No. 1, Kota Anda<br>📞 (021) 1234-5678<br>✉ info@sirminton-sh.com<br>📱 WhatsApp: 0812-3456-7890</div>
    </div>
    <div>
      <div class="ftitle2">Menu</div>
      <div class="flinks2">
        <a href="index.php">🏠 Beranda</a>
        <a href="#lapangan">🏟 Lapangan</a>
        <a href="#jadwal">📅 Jadwal</a>
        <a href="#fasilitas">⚡ Fasilitas</a>
      </div>
    </div>
    <div>
      <div class="ftitle2">Akun</div>
      <div class="flinks2">
        <a href="login.php">🔐 Login</a>
        <a href="login.php?mode=register">📝 Daftar</a>
        <a href="booking.php">🏸 Booking</a>
        <a href="admin/index.php">⚙ Admin Panel</a>
      </div>
    </div>
  </div>
  <div class="footer-bot">
    <span>© <?=date('Y')?> SIRMINTON-SH. All rights reserved.</span>
    <span>🏸 GOR Badminton Premium</span>
  </div>
</footer>

<!-- BOTTOM NAV MOBILE -->
<nav class="bottom-nav">
  <a href="index.php" class="bnav-item active"><span class="bnico">🏠</span><span class="bnlbl">Beranda</span></a>
  <a href="#jadwal" class="bnav-item"><span class="bnico">📅</span><span class="bnlbl">Jadwal</span></a>
  <a href="booking.php" class="bnav-item bnav-center"><span class="bnico">🏸</span><span class="bnlbl">Booking</span></a>
  <a href="#fasilitas" class="bnav-item"><span class="bnico">⚡</span><span class="bnlbl">Fasilitas</span></a>
  <?php if(isLoggedIn()): ?>
  <a href="logout.php" class="bnav-item"><span class="bnico">👤</span><span class="bnlbl">Keluar</span></a>
  <?php else: ?>
  <a href="login.php" class="bnav-item"><span class="bnico">👤</span><span class="bnlbl">Masuk</span></a>
  <?php endif; ?>
</nav>

<script>
function toggleMenu(){const m=document.getElementById('mobileMenu');m.style.display=m.style.display==='flex'?'none':'flex';}
function showDay(date,btn){
  document.querySelectorAll('.sched-panel').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.dtab').forEach(b=>b.classList.remove('active'));
  const p=document.getElementById('day-'+date);if(p)p.classList.add('active');
  btn.classList.add('active');
}
</script>
</body>
</html>
