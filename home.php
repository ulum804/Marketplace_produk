<?php
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>KNiverse — Keliling Nikmat, Penuh Rasa!</title>

  <!-- Styles -->
  <style>
    :root{
      --orange:#ff8c42;
      --cream:#fff7e6;
      --dark:#2d2d2d;
      --muted:#6b6b6b;
      --glass: rgba(255,255,255,0.92);
      --accent-shadow: rgba(255,140,66,0.14);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0;font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial;color:var(--dark);background:linear-gradient(180deg,#fffaf0 0%,var(--cream) 100%);-webkit-font-smoothing:antialiased}

    /* Header */
    header{position:sticky;top:0;z-index:80;backdrop-filter:blur(8px);background:var(--glass);display:flex;align-items:center;justify-content:space-between;padding:12px 28px;border-bottom:3px solid rgba(255,140,66,0.06)}
    .logo{display:flex;align-items:center;gap:12px}
    .logo img{width:54px;height:54px;border-radius:12px;object-fit:cover;box-shadow:0 8px 24px var(--accent-shadow)}
    .logo h1{margin:0;font-size:1.05rem;letter-spacing:0.6px}
    nav a{margin-left:18px;text-decoration:none;color:var(--dark);font-weight:600;opacity:0.95}
    nav a.active,nav a:hover{color:var(--orange)}

    /* Hero */
    .hero{display:flex;gap:36px;align-items:center;justify-content:space-between;padding:64px 6%;background:linear-gradient(90deg,var(--orange),#ff9b5a);color:white;border-radius:0 0 28px 28px}
    .hero-left{max-width:640px}
    .hero h2{font-size:2.6rem;margin:0 0 10px;line-height:1.05}
    .tagline{display:inline-block;background:rgba(255,255,255,0.12);padding:6px 12px;border-radius:999px;font-weight:700;margin-top:10px}
    .hero p{margin:14px 0 22px;color:rgba(255,255,255,0.95);font-size:1.05rem}
    .cta-row{display:flex;gap:14px;align-items:center;flex-wrap:wrap}
    .btn-primary{background:white;color:var(--orange);padding:12px 20px;border-radius:12px;font-weight:800;text-decoration:none;box-shadow:0 10px 30px rgba(0,0,0,0.12);display:inline-block;transition:transform .15s ease}
    .btn-primary:hover{transform:translateY(-6px)}
    .btn-ghost{background:transparent;border:2px solid rgba(255,255,255,0.18);color:white;padding:10px 18px;border-radius:10px;font-weight:700;text-decoration:none}
    .hero-right img{width:420px;border-radius:18px;box-shadow:0 20px 40px rgba(0,0,0,0.18);transform-origin:center;animation:float 4s ease-in-out infinite}

    @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}

    /* USP */
    .usp{padding:44px 6%;display:flex;gap:18px;justify-content:center;flex-wrap:wrap;background:#fff}
    .usp-card{width:220px;background:linear-gradient(180deg,#fffaf6,#fff7ee);padding:18px;border-radius:14px;box-shadow:0 8px 28px rgba(0,0,0,0.06);text-align:center;font-weight:700}
    .usp-card small{display:block;color:var(--muted);font-weight:600;margin-top:8px;font-size:.9rem}

    /* Menu preview */
    .menu-preview{padding:48px 6%;background:linear-gradient(180deg,#fffbea 0%, #fff9f0 100%);border-top:6px solid rgba(255,140,66,0.04)}
    .menu-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px}
    .menu-card{background:white;border-radius:14px;padding:12px;box-shadow:0 12px 26px rgba(0,0,0,0.07);transition:transform .18s ease;overflow:hidden}
    .menu-card:hover{transform:translateY(-8px)}
    .menu-card img{width:100%;height:180px;object-fit:cover;border-radius:10px}
    .menu-card h4{color:var(--orange);margin:8px 0 4px}
    .menu-card p{margin:0;color:var(--muted);font-size:.95rem}

    /* Promo ribbon & badge */
    .promo-ribbon{position:fixed;left:20px;top:90px;background:var(--orange);color:white;padding:8px 12px;border-radius:999px;font-weight:800;box-shadow:0 8px 20px rgba(0,0,0,0.12);z-index:90;transform:rotate(-6deg)}
    .promo-ribbon small{display:block;font-weight:600;font-size:.78rem;opacity:.95}

    /* Testimonial */
    .testi{padding:48px 6%;background:white}
    .testi-grid{display:flex;gap:20px;flex-wrap:wrap;justify-content:center}
    .testi-card{background:linear-gradient(180deg,#fff7ee,#fffaf2);padding:18px;border-radius:12px;max-width:320px;box-shadow:0 8px 20px rgba(0,0,0,0.06)}

 footer {
    background: #0f1624;
    color: #fff;
    padding: 60px 20px 30px;
  }

  .footer-container {
    max-width: 1200px;
    margin: auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 40px;
  }

  .footer-brand {
    max-width: 350px;
  }

  .footer-logo {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .footer-logo img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ff8c42;
    object-fit: cover;
  }

  .footer-logo h2 {
    font-size: 1.4rem;
    font-weight: 600;
    margin: 0;
  }

  .footer-brand p {
    margin-top: 10px;
    color: #dcdcdc;
    font-size: 0.9rem;
    line-height: 1.5;
  }

  .footer-section h3 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 15px;
  }

  .footer-links ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .footer-links li {
    margin-bottom: 10px;
  }

  .footer-links a {
    color: #dcdcdc;
    text-decoration: none;
    transition: 0.3s;
  }

  .footer-links a:hover {
    color: #ff8c42;
  }

  .social-icons {
    display: flex;
    gap: 12px;
  }

  .social-icons a {
    width: 38px;
    height: 38px;
    background: #1a2435;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.3s;
  }

  .social-icons img {
    width: 18px;
    height: 18px;
  }

  .social-icons a:hover {
    background: #ff8c42;
  }

  .footer-line {
    width: 100%;
    height: 1px;
    background: rgba(255,255,255,0.16);
    margin-top: 40px;
  }

  @media(max-width: 768px) {
    .footer-container {
      flex-direction: column;
    }
  }
    /* Floating WA helper */
    .wa-btn{position:fixed;right:20px;bottom:20px;background:#25D366;color:white;padding:12px 16px;border-radius:999px;font-weight:800;text-decoration:none;box-shadow:0 12px 30px rgba(0,0,0,0.18);z-index:999}

    /* Promo popup (scroll) - top of voucher 
    .promo-popup{position:fixed;right:20px;bottom:140px;background:white;padding:14px 16px;border-radius:12px;border-left:6px solid var(--orange);box-shadow:0 20px 50px rgba(0,0,0,0.12);display:none;z-index:995;max-width:280px}
    .promo-popup strong{display:block;color:var(--dark);margin-bottom:6px}
*/
    /* Voucher popup (bottom) - sits below promo */
    .voucher-popup{position:fixed;right:20px;bottom:20px;background:rgba(0,0,0,0.45);display:flex;align-items:center;justify-content:center;z-index:9999;pointer-events:none}
    .voucher-box{pointer-events:auto;background:white;padding:18px;border-radius:12px;border:3px solid var(--orange);max-width:340px;text-align:center;box-shadow:0 20px 40px rgba(0,0,0,0.18)}
    .voucher-box h3{margin:0;color:var(--orange)}
    .claim-btn{background:var(--orange);color:white;border:none;padding:10px 16px;border-radius:10px;font-weight:800;cursor:pointer;margin-top:12px}

    /* Floating limited promo (small) */
    .floating-promo{position:fixed;left:20px;bottom:20px;background:#fff;padding:10px;border-radius:12px;border-left:6px solid var(--orange);box-shadow:0 12px 28px rgba(0,0,0,0.12);font-size:.9rem;z-index:980;display:none}

    /* Responsive tweaks */
    @media(max-width:900px){
      .hero{padding:40px 6%}
      .hero-right img{width:320px}
      .menu-card img{height:160px}
      .promo-popup{right:12px;left:12px;bottom:140px}
      .voucher-popup{right:12px;left:12px;bottom:12px}
    }
    @media(max-width:768px){
      header{padding:12px 20px}
      nav a{margin-left:10px;font-size:0.9rem}
      .hero h2{font-size:2.2rem}
      .hero p{font-size:1rem}
      .hero-left{max-width:100%}
      .hero-right img{width:280px}
      .usp-card{width:200px}
      .menu-preview{padding:36px 6%}
      .menu-card img{height:140px}
      .testi-card{max-width:280px}
      .footer-container{flex-direction:column}
    }
    @media(max-width:540px){
      .hero-right img{display:none}
      .usp{padding:28px 6%}
      .menu-grid{grid-template-columns:repeat(2,1fr)}
      .hero h2{font-size:1.8rem}
      .hero p{font-size:0.95rem}
      .cta-row{flex-direction:column;gap:10px}
      .btn-primary,.btn-ghost{width:100%;text-align:center}
      .usp-card{width:100%;max-width:280px}
      .menu-card img{height:120px}
      .promo-ribbon{font-size:0.85rem;padding:6px 10px}
      .wa-btn{right:15px;bottom:15px;padding:10px 14px;font-size:0.9rem}
      .voucher-box{max-width:280px}
      .floating-promo{left:15px;bottom:15px}
    }
    @media(max-width:480px){
      .hero{padding:30px 4%}
      .hero h2{font-size:1.6rem}
      .hero p{font-size:0.9rem}
      .tagline{font-size:0.9rem}
      .usp{padding:20px 4%}
      .usp-card{font-size:0.9rem}
      .menu-preview{padding:24px 4%}
      .menu-grid{grid-template-columns:1fr}
      .menu-card img{height:150px}
      .testi-grid{gap:15px}
      .testi-card{max-width:100%}
      .faq p{font-size:0.9rem}
      .lokasi div{font-size:0.9rem}
      .footer-container{gap:20px}
    }
    @media(max-width:320px){
      header{padding:10px 15px}
      .logo h1{font-size:1.2rem}
      .logo img{width:40px;height:40px}
      nav a{font-size:0.8rem;margin-left:8px}
      .hero h2{font-size:1.4rem}
      .hero p{font-size:0.85rem}
      .btn-primary,.btn-ghost{padding:10px 16px;font-size:0.9rem}
      .usp-card{padding:14px}
      .menu-card img{height:120px}
      .promo-ribbon{font-size:0.8rem}
      .wa-btn{font-size:0.8rem;padding:8px 12px}
      .voucher-box{padding:14px}
      .floating-promo{font-size:0.8rem;padding:8px}
    }
  </style>
</head>
<body>

  <!-- Promo ribbon -->
  <div class="promo-ribbon" id="ribbon">FREE ONGKIR <small>Min. Rp50.000</small></div>

  <!-- Header -->
  <header>
    <div class="logo">
      <img src="asset/logoUsaha.png" alt="logo">
      <div>
        <h1>KNIVERSE</h1>
        <div style="font-size:.78rem;color:var(--muted);margin-top:4px">Keliling Nikmat, Penuh Rasa</div>
      </div>
    </div>

    <nav>
      <a href="index.php?page=home" class="active">Home</a>
      <a href="index.php?page=about">About Us</a>
      <a href="index.php?page=menu">Menu</a>
      <a href="index.php?page=order">Order</a>
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero" role="region" aria-label="hero">
    <div class="hero-left">
      <div class="tagline">Sejuta Kenangan • Satu Rasa</div>
      <h2>KNIVERSE</h2>
      <p>Fresh daily. Resep rumahan. Packaging rapi. Rasa premium, service cepat, repeat-customer guaranteed.</p>

      <div class="cta-row">
        <!-- Pesan -> mengarah ke halaman order.html -->
        <a href="index.php?page=order" class="btn-primary">Pesan Sekarang — ke Halaman Order</a>
        <!-- Ghost untuk info -->
        <a href="index.php?page=about" class="btn-ghost">Tentang Kami</a>
      </div>

      <div style="margin-top:16px;color:rgba(255,255,255,0.92);font-weight:700">
        <span style="background:rgba(255,255,255,0.12);padding:6px 10px;border-radius:999px">Trusted • Homemade • Fast Delivery</span>
      </div>
    </div>

    <div class="hero-right">
      <img src="asset/Bannerd.jpg" alt="Banner KNiverse">
    </div>
  </section>

  <!-- USP -->
  <section class="usp" aria-label="keunggulan">
    <div class="usp-card">🍲 Fresh Daily<small>Siap setiap hari</small></div>
    <div class="usp-card">❤️ Homemade Quality<small>Sentuhan rumah, rasa premium</small></div>
    <div class="usp-card">🚚 Fast Delivery<small>Pengiriman cepat & aman</small></div>
    <div class="usp-card">🔥 Rasa Nagih<small>Repeat-order guarantee</small></div>
  </section>

  <!-- Highlight Promo Strip -->
  <div style="padding:14px 6%;text-align:center;background:#fff4e8;color:var(--orange);font-weight:800;font-size:.95rem;border-bottom:3px dashed var(--orange)">
    🎉 PROMO BULAN INI! Beli 3 menu bebas ongkir + Chili Oil GRATIS ✨
  </div>

 
  <!-- Menu preview -->
  <section class="menu-preview" id="menu" aria-label="menu favorit">
    <h3 style="text-align:center;color:var(--dark);margin-top:6px">Menu Favorit</h3>
    <div style="text-align:center;color:var(--muted);max-width:700px;margin:6px auto 22px">Pilih cepat, lalu ke halaman Order untuk mengisi data dan menyelesaikan pembayaran.</div>

    <div class="menu-grid">
      <article class="menu-card" data-id="wonton">
        <img src="asset/wontonhome.jpg" alt="Wonton Chili Oil">
        <h4>Wonton Chili Oil</h4>
        <p>Wonton lembut + chili oil homemade. Paket 6 pcs.</p>
      </article>

      <article class="menu-card" data-id="corndog">
        <img src="asset/corndoghome.jpg" alt="Corndog Crispy">
        <h4>Corndog Sosis Crispy</h4>
        <p>Renyah di luar, juicy di dalam. Saus sate khas.</p>
      </article>

      <article class="menu-card" data-id="dimsum">
        <img src="asset/dimsumhome.jpg" alt="Dimsum Premium">
        <h4>Dimsum Premium</h4>
        <p>Isi 6 pcs, tekstur lembut, cocok untuk sharing.</p>
      </article>
    </div>
  </section>
 <!-- Kenapa Harus KNiverse -->
  <section style="padding:60px 6%;background:white">
    <h2 style="text-align:center;margin:0;color:var(--dark);font-size:1.9rem;font-weight:800">Kenapa Harus KNiverse?</h2>
    <p style="text-align:center;color:var(--muted);max-width:700px;margin:10px auto 32px;font-size:1.05rem">
      Kami percaya camilan enak bukan cuma soal rasa — tapi pengalaman lengkap.
    </p>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:22px">
      <div style="background:#fff7ef;border-radius:14px;padding:18px;font-weight:600;box-shadow:0 8px 20px rgba(0,0,0,0.05)">
        👨‍🍳 Dibuat Setiap Hari <br><small style="color:var(--muted)">Selalu fresh, tanpa simpan lama</small>
      </div>

      <div style="background:#fff7ef;border-radius:14px;padding:18px;font-weight:600;box-shadow:0 8px 20px rgba(0,0,0,0.05)">
        🧴 Higienis & Aman <br><small style="color:var(--muted)">Quality control ketat</small>
      </div>

      <div style="background:#fff7ef;border-radius:14px;padding:18px;font-weight:600;box-shadow:0 8px 20px rgba(0,0,0,0.05)">
        ⭐ Rated 4.9/5 Customer <br><small style="color:var(--muted)">Dipercaya ratusan pelanggan</small>
      </div>

      <div style="background:#fff7ef;border-radius:14px;padding:18px;font-weight:600;box-shadow:0 8px 20px rgba(0,0,0,0.05)">
        🚀 Fast Response <br><small style="color:var(--muted)">Order cepat, packing rapi</small>
      </div>
    </div>
  </section>

  <!-- Signature Menu Extra -->
  <section class="menu-preview" style="padding-top:36px;padding-bottom:24px;background:linear-gradient(180deg,#fff9e9,#fff7ef)">
    <h3 style="text-align:center;color:var(--dark);margin-top:6px">Menu Signature Lainnya</h3>
    <div style="text-align:center;color:var(--muted);max-width:700px;margin:6px auto 22px">Klik menu untuk lihat detail di halaman Menu atau lanjut ke Order.</div>

    <div class="menu-grid">
      <article class="menu-card" data-id="gyoza">
        <img src="asset/jamurenokiy.jpg" alt="Gyoza Premium">
        <h4>Jamur enoki Crispy</h4>
        <p>jamur enoki yang cruncy, dibalut sauce spesial.</p>
      </article>

      <article class="menu-card" data-id="mochi">
        <img src="asset/tahubaksohome.jpg" alt="Mochi Dessert">
        <h4>Tahu bakso</h4>
        <p>daging lembut, dibalut dengan tahu yang premium serta sausage Tomat & Sambal.</p>
      </article>

      <article class="menu-card" data-id="sausage">
        <img src="asset/risol-mayo.jpg" alt="Saus Chili Garlic">
        <h4>Risol Mayo</h4>
        <p>crispiy pedas gurih — favorit pelanggan.</p>
      </article>
    </div>
  </section>

  <!-- Cara Order -->
  <section style="padding:60px 6%;background:linear-gradient(180deg,#fff8ef,#fff3e0)">
    <h2 style="text-align:center;color:var(--dark);margin-top:0;font-size:1.9rem;font-weight:800">Cara Order</h2>
    
    <div style="display:flex;flex-direction:column;gap:14px;max-width:520px;margin:22px auto;font-size:1.05rem">
      <div>1️⃣ Pilih menu di halaman Menu</div>
      <div>2️⃣ Klik tombol <strong>Pesan Sekarang</strong> untuk ke halaman Order</div>
      <div>3️⃣ Isi data & kirim (Nama / Menu / Jumlah / Alamat)</div>
      <div>4️⃣ Lakukan pembayaran (transfer / QRIS)</div>
      <div>5️⃣ Pesanan diproses & dikirim cepat 🚚✨</div>
    </div>

    <div style="text-align:center;margin-top:24px">
      <a href="index.php?page=about" class="btn-primary" style="display:inline-block;font-size:1.05rem;padding:14px 26px">
        Lanjut ke Halaman Order 🚀
      </a>
    </div>
  </section>

  <!-- Testimonial -->
  <section class="testi" aria-label="testimoni pelanggan">
    <h3 style="text-align:center;color:var(--dark)">Apa Kata Mereka?</h3>
    <div class="testi-grid">
      <div class="testi-card">"Rasanya nagih! Sambalnya pas, recommended." — <strong>Aulia</strong></div>
      <div class="testi-card">"Pesanan datang rapi & cepat. Bakal order lagi." — <strong>Rizky</strong></div>
      <div class="testi-card">"Servis oke, packaging rapih. Mantap!" — <strong>Dinda</strong></div>
    </div>
  </section>

  <!-- FAQ -->
  <section style="padding:50px 6%;background:#fffaf3">
    <h2 style="text-align:center;color:var(--dark);font-weight:800;font-size:1.9rem;margin:0 0 18px">FAQ</h2>
    <div style="max-width:650px;margin:auto;color:var(--dark);font-weight:600;font-size:1rem">
      <p>❓ <strong>Bisa COD?</strong><br>✅ Bisa Khusus Area Surabaya sekitar.</p>
      <p>❓ <strong>Frozen ada?</strong><br>✅ Ada — cocok buat stok di rumah</p>
      <p>❓ <strong>Minimal order?</strong><br>✅ Tidak ada, bebas pesan satuan boleh 😎</p>
    </div>
  </section>

  <!-- Lokasi & Jam Operasional -->
  <section style="padding:50px 6%;background:white;text-align:center">
    <h2 style="margin:0;color:var(--dark);font-weight:800;font-size:1.9rem">Lokasi & Jam Operasional</h2>
    <p style="color:var(--muted)">Siap melayani kamu setiap hari!</p>

    <div style="margin-top:18px;font-weight:700;color:var(--dark)">
      📍 Surabaya, Jawa Timur<br>
      🕒 08.00 — 17.00 WIB (Setiap Hari)
    </div>
  </section>

<!-- FOOTER -->
<footer>
  <div class="footer-container">

    <!-- Brand Section -->
    <div class="footer-brand">
      <div class="footer-logo">
        <!-- Ganti link logo -->
        <img src="asset/logoUsaha.png" alt="KNiverse Logo">
        <h2>KNiverse</h2>
      </div>
      <p>Sejuta Kenangan Satu Rasa! 
        Kami menghadirkan cita rasa terbaik dengan sentuhan modern, cocok dinikmati kapan saja — baik untuk camilan, makan siang praktis, hingga momen santai bersama teman dan keluarga.</p>
    </div>

    <!-- Quick Links -->
    <div class="footer-section footer-links">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="index.php?page=home">Home</a></li>
        <li><a href="index.php?page=about">About Us</a></li>
        <li><a href="index.php?page=menu">Menu</a></li>
        <li><a href="index.php?page=order">Order</a></li>
      </ul>
    </div>

    <!-- Social -->
    <div class="footer-section">
      <h3>Contact Us</h3>
      <div class="social-icons">
        <!-- IG icon -->
        <a href="https://www.instagram.com/kniversepenuhrasa_?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank">
          <img src="asset/instagram.png" alt="Instagram">
        </a>
        <!-- WA icon -->
        <a href="https://wa.me/qr/JCZK4W73S5T7F1" target="_blank">
          <img src="asset/whatsaap.png" alt="WhatsApp">
        </a>
      </div>
    </div>

  </div>

  <div class="footer-line"></div>
</footer>

  <!-- WhatsApp helper (NOT for ordering) -->
  <a class="wa-btn" id="waBtn" href="https://wa.me/628xxxxxx?text=Halo%20KNiverse%2C%20saya%20butuh%20bantuan%20terkait%20website%20(atau%20pertanyaan%20lain):%20">
    📩 Butuh Bantuan?
  </a>

  <!-- Promo popup (scroll) - sits above voucher (bottom:140px) -->
 <!--<div class="promo-popup" id="promoPopup" aria-hidden="true">
    <div>
      <strong>🎁 Promo Free Ongkir</strong>
      <div style="color:var(--muted);margin:6px 0">Gratis ongkir untuk pembelian ≥ Rp 50.000 (area tertentu).</div>
      <button onclick="hidePromo()" style="background:var(--orange);color:white;border:0;padding:8px 12px;border-radius:8px;cursor:pointer;font-weight:700">Tutup</button>
    </div>
  </div>--> 

  <!-- Voucher popup (auto show once) - bottom:20px -->
  <div class="voucher-popup" id="voucherPopup" style="display:none" aria-hidden="true">
    <div class="voucher-box" role="dialog" aria-labelledby="voucherTitle">
      <h3 id="voucherTitle">🎉 Selamat Datang!</h3>
      <p style="margin:8px 0">Klaim voucher <strong>Diskon Rp5.000</strong> untuk pesanan pertama. Klik klaim untuk dapatkan kode.</p>
      <button id="claimVoucher" class="claim-btn">Klaim Voucher</button>
    </div>
  </div>

  <!-- Floating limited promo (optional small pill) -->
  <div class="floating-promo" id="floatingPromo" aria-hidden="true">⚡ Promo Minggu Ini — <strong>Buy 2 Get 1!</strong></div>

  <!-- Scripts -->
  <script>
    // --- Promo popup show on scroll (but don't overlap voucher) ---
    (function(){
      const promo = document.getElementById('promoPopup');
      let shown = false;
      window.addEventListener('scroll', ()=> {
        if (!shown && window.scrollY > 300) {
          shown = true;
          promo.style.display = 'block';
        }
      });
    })();

    // --- Voucher popup (show once per session) ---
    (function(){
      const vp = document.getElementById('voucherPopup');
      const claimBtn = document.getElementById('claimVoucher');
      if(!localStorage.getItem('kniverse_voucher_claimed')){
        // show after slight delay
        setTimeout(()=> { vp.style.display = 'flex'; }, 1200);
      }
      claimBtn.addEventListener('click', ()=>{
        localStorage.setItem('kniverse_voucher_claimed','1');
        vp.style.display = 'none';
        // show small confirmation toast (use alert for simplicity)
        alert('Voucher Rp5.000 berhasil diklaim. Gunakan pada saat checkout!');
      });
    })();

    // --- Floating promo (small pill) show briefly ---
    (function(){
      const fp = document.getElementById('floatingPromo');
      // show for discovery, but only on wide screens
      if(window.innerWidth >= 480){
        fp.style.display = 'block';
        setTimeout(()=>{ fp.style.display = 'none'; }, 6500);
      }
    })();

    // --- Accessibility: close both via Escape ---
    document.addEventListener('keydown', (e)=> {
      if(e.key === 'Escape'){
        const vp = document.getElementById('voucherPopup');
        if(vp) vp.style.display = 'none';
        const pp = document.getElementById('promoPopup');
        if(pp) pp.style.display = 'none';
        const fp = document.getElementById('floatingPromo');
        if(fp) fp.style.display = 'none';
      }
    });

    // --- Hide promo handler (button) ---
    //function hidePromo(){
      //document.getElementById('promoPopup').style.display = 'none';
    //}

    // --- Ribbon small animation on scroll ---
    (function(){
      const ribbon = document.getElementById('ribbon');
      window.addEventListener('scroll', ()=> {
        if(!ribbon) return;
        if(window.scrollY > 150) ribbon.style.transform = 'rotate(0deg) translateY(-6px)';
        else ribbon.style.transform = 'rotate(-6deg) translateY(0)';
      });
    })();

    // --- Smooth scroll for internal anchors (if needed) ---
    (function(){ 
      document.querySelectorAll('a[href^="#"]').forEach(a=>{
        a.addEventListener('click', (e)=>{
          e.preventDefault();
          const target = document.querySelector(a.getAttribute('href'));
          if(target) target.scrollIntoView({behavior:'smooth'});
        });
      });
    })();
  </script>
</body>
</html>
