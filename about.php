<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Kami - KNiverse</title>

  <!-- AOS Animation Library -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    :root{
      --orange:#ff8c42;
      --soft-orange:#ffbb7c;
      --light-orange: #ffe4c2;
      --cream:#fff8ef;
      --dark:#2b2b2b;
      --red:#a30000;
      --yellow:#ffe07c;
      --glass: rgba(255,255,255,0.7);
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:"Poppins",sans-serif;background:linear-gradient(180deg,#fffaf0 0%,var(--cream) 100%);color:var(--dark);line-height:1.7;overflow-x:hidden}

    /* Header */
    header{position:sticky;top:0;z-index:80;backdrop-filter:blur(8px);background:var(--glass);display:flex;align-items:center;justify-content:space-between;padding:12px 28px;border-bottom:3px solid rgba(255,140,66,0.06)}

    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .logo img {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      object-fit: cover;
      cursor: pointer;
    }

    .logo-text h1 {
      font-size: 1.5rem;
      font-weight: 700;
      margin: 0;
      color: var(--dark);
      letter-spacing: 0.5px;
    }

    .logo-text p {
      font-size: 0.75rem;
      margin: 0;
      color: #666;
      font-weight: 400;
    }

    nav a {
      text-decoration: none;
      color: var(--dark);
      margin-left: 32px;
      font-weight: 500;
      font-size: 1rem;
      transition: all 0.3s ease;
      position: relative;
    }

    nav a::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--orange);
      transition: width 0.3s ease;
    }

    nav a:hover::after,
    nav a.active::after {
      width: 100%;
    }

    nav a:hover,
    nav a.active {
      color: var(--orange);
    }

    /* Hero */
    .hero{position:relative;padding:100px 20px 80px;text-align:center;background-image:url('asset/kawaii-pattern.png');background-size:400px;background-repeat:repeat;display:flex;justify-content:center;align-items:center}
    .hero .card{
      display:grid;
      grid-template-columns:1.2fr 280px;
      gap:70px;
      align-items:center;
      background:linear-gradient(180deg, rgba(255,255,255,0.96), rgba(255,255,255,0.92));
      padding:32px 32px 32px 50px;
      border-radius:18px;
      max-width:1100px;
      box-shadow:0 12px 36px rgba(0,0,0,0.08);
      margin-right:-140px;
      margin-left:-10%;
    }
    .card-text{text-align:left}
    .hero h2{font-size:2.4rem;margin:0 0 10px}
    .hero p{margin:0;font-size:1.05rem;color:#333}

    /* Hero extras: badges, CTAs and maskot */
    .hero-badges{display:flex;gap:10px;justify-content:flex-start;margin-top:14px;flex-wrap:wrap}
    .hero-badge{background:var(--soft-orange);color:#7a3b00;padding:8px 12px;border-radius:999px;font-weight:700;box-shadow:0 6px 18px rgba(0,0,0,0.06)}
    .hero-ctas{display:flex;gap:12px;justify-content:center;margin-top:16px}
    .btn-outline{background:transparent;border:2px solid var(--orange);color:var(--orange);padding:10px 14px;border-radius:10px;font-weight:800;cursor:pointer;text-decoration:none}
    .hero-maskot{width:160px;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,0.12);display:block;margin:0 auto}

    /* Decorative soft blob */
    .hero::after{content:'';position:absolute;right:8%;bottom:-40px;width:260px;height:140px;background:radial-gradient(circle at 30% 30%, rgba(255,204,153,0.18), rgba(255,140,66,0.06));border-radius:50%;filter:blur(12px);pointer-events:none}

    @media(max-width:768px){
      .hero .card{grid-template-columns:1fr; padding:20px; gap:16px}
      .card-text{text-align:center}
      .hero-badges{justify-content:center}
      .hero-maskot{width:140px;margin-top:12px}
      .hero::after{display:none}
    }

    /* particles removed: decorative bubble animation disabled for performance/clarity */

    /* CTA modal styles */
    #ctaBackdrop.show{display:block;opacity:1}
    #ctaModal.show{transform:translate(-50%,-50%);opacity:1}
    @media(max-width:480px){
      #ctaModal{padding:16px}
      #ctaBackdrop{background:rgba(0,0,0,0.55)}
    }

    .badge-section{display:flex;justify-content:center;gap:28px;padding:30px 20px;background:transparent;z-index:10;position:relative}
    .badge-item{text-align:center;background:linear-gradient(180deg,#fff 0%,#fff7ea 100%);padding:14px 18px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.06)}
    .badge-item span{font-size:2.2rem}

    /* About */
    .about-section{padding:48px 6%;background:#fffbea;border-radius:18px;margin:24px auto;max-width:1200px}
    .story{display:flex;gap:28px;align-items:center;flex-wrap:wrap}
    
    /* RESPONSIVE IMAGE with smooth hover animation */
    .story img{
      width:420px;
      border-radius:14px;
      box-shadow:0 8px 24px rgba(0,0,0,0.09);
      transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
      cursor:pointer;
    }
    
    .story img:hover{
      transform: translateY(-15px) rotate(3deg) scale(1.08);
      box-shadow:0 25px 50px rgba(255, 140, 66, 0.35);
    }
    
    @media(max-width:768px){
      .story img{
        width:100%;
        max-width:100%;
      }
    }
    
    .highlight-box{background:var(--yellow);padding:18px;border-radius:12px;font-weight:700;margin:18px 0;border-left:8px solid var(--orange)}

    /* Values grid */
    .values{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;padding:26px;background:white;border-radius:12px;margin-top:18px}
    .value-card{background:linear-gradient(180deg,var(--soft-orange),#ffd69a);padding:20px;border-radius:12px;text-align:center;font-weight:700;box-shadow:0 6px 16px rgba(0,0,0,0.06)}

    /* Gallery */
    .gallery{padding:36px 6%;background:white;border-radius:12px;margin:28px auto;max-width:1200px}
    .gallery-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px}
    .gallery-grid img{width:100%;border-radius:10px;cursor:pointer;transition:transform .18s ease}
    .gallery-grid img:hover{transform:translateY(-6px) scale(1.02)}

    /* Badge ribbon */
    .ribbon{position:relative}
    .ribbon::after{content:"Top Seller";position:absolute;top:10px;left:10px;background:var(--orange);color:white;padding:6px 10px;border-radius:8px;font-weight:700;font-size:0.85rem;box-shadow:0 4px 10px rgba(0,0,0,0.12)}

    /* Testimonials */
    .testi-section{padding:40px 6%;text-align:center}
    .testi-grid{display:flex;gap:18px;flex-wrap:wrap;justify-content:center}
    .testi-card{background:#fff7e6;padding:18px;border-radius:12px;width:300px;box-shadow:0 6px 18px rgba(0,0,0,0.06)}

    /* Delivery table */
    .delivery{padding:36px 6%;background:#fffbea;border-radius:12px;margin-top:18px}
    .delivery table{width:100%;border-collapse:collapse;background:white;border-radius:10px;overflow:hidden;box-shadow:0 8px 20px rgba(0,0,0,0.06)}
    .delivery th, .delivery td{padding:12px;text-align:left}
    .delivery tr:nth-child(even){background:#fffaf2}

    /* Map */
    .map{padding:26px 6%;text-align:center}
    .map iframe{width:100%;height:360px;border:0;border-radius:10px}

    /* Footer */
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
      cursor: pointer;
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
      cursor: pointer;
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

    /* Micro-interactions */
    .btn{background:var(--orange);color:white;padding:10px 16px;border-radius:10px;border:0;font-weight:700;cursor:pointer;transition:transform .12s ease,box-shadow .12s}
    .btn:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,0.12)}
    .food-item{transition:transform .18s ease;cursor:pointer}
    .food-item:hover{transform:translateY(-8px) rotate(-1deg)}
    .food-item:active{transform:scale(0.95) rotate(2deg)}

    /* Image click animations */
    @keyframes shake{0%,100%{transform:rotate(0)}25%{transform:rotate(-5deg)}75%{transform:rotate(5deg)}}
    @keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.15)}}
    @keyframes bounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-20px)}}
    @keyframes spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}
    @keyframes wiggle{0%,100%{transform:rotate(0) scale(1)}25%{transform:rotate(-10deg) scale(1.05)}50%{transform:rotate(10deg) scale(1.1)}75%{transform:rotate(-5deg) scale(1.05)}}
    
    .animate-shake{animation:shake .5s ease}
    .animate-pulse{animation:pulse .6s ease}
    .animate-bounce{animation:bounce .6s ease}
    .animate-spin{animation:spin .8s ease}
    .animate-wiggle{animation:wiggle .7s ease}

    /* Scroll reveal text animations */
    .reveal-text{opacity:0;transform:translateX(-50px);transition:all .8s ease}
    .reveal-text.active{opacity:1;transform:translateX(0)}
    .reveal-text-right{opacity:0;transform:translateX(50px);transition:all .8s ease}
    .reveal-text-right.active{opacity:1;transform:translateX(0)}
    .reveal-text-up{opacity:0;transform:translateY(30px);transition:all .8s ease}
    .reveal-text-up.active{opacity:1;transform:translateY(0)}

    /* Scroll reveal image animations */
    .reveal-img{opacity:0;transform:scale(0.8) rotate(-5deg);transition:all 1s ease}
    .reveal-img.active{opacity:1;transform:scale(1) rotate(0)}
    .reveal-img-slide{opacity:0;transform:translateX(-100px);transition:all 1s ease}
    .reveal-img-slide.active{opacity:1;transform:translateX(0)}

    @keyframes pop-in{0%{transform:scale(.4);opacity:0}60%{transform:scale(1.08);}100%{transform:scale(1);opacity:1}}
    .ribbon-animate{animation:ribbon-pop 1s ease forwards}
    @keyframes ribbon-pop{0%{transform:scale(.6) rotate(-10deg);}60%{transform:scale(1.12) rotate(2deg);}100%{transform:scale(1) rotate(0deg);}}

    /* small screens */
    @media(max-width:768px){
      header{padding:12px 20px}
      nav a{margin-left:10px;font-size:0.9rem}
      .hero{padding:80px 16px}
      .gallery-grid{grid-template-columns:repeat(2,1fr)}
      .footer-container{flex-direction:column}
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header id="mainHeader">
    <div class="logo">
      <img src="asset/logoUsaha.png" alt="Logo KNiverse" class="clickable-img">
      <div class="logo-text">
        <h1>KNIVERSE</h1>
        <p>Keliling Nikmat, Penuh Rasa</p>
      </div>
    </div>
    <nav>
      <a href="index.php?page=home">Home</a>
      <a href="index.php?page=about" class="active">About Us</a>
      <a href="index.php?page=menu">Menu</a>
      <a href="index.php?page=order">Order</a>
    </nav>
  </header>

  <!-- Promo Popup -->
  <div id="promo-popup" style="position:fixed;bottom:20px;right:20px;background:white;padding:18px 22px;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,0.1);display:none;z-index:999;border:2px solid var(--orange);animation:pop-in .6s ease forwards">
    <strong style="color:var(--orange);font-size:1.1rem">🎉 Promo Spesial!</strong>
    <p style="margin:6px 0 10px;color:#444;font-size:.95rem">Belanja di atas <b>Rp 50.000</b> dapat <b>FREE ONGKIR</b> area surabaya!</p>
    <button onclick="document.getElementById('promo-popup').style.display='none'" style="background:var(--orange);color:#fff;border:0;padding:6px 12px;border-radius:8px;cursor:pointer;font-weight:600">Tutup</button>
  </div>

  <!-- particle layer removed -->

  <!-- CTA Modal Backdrop and Modal (hidden by default) -->
  <div id="ctaBackdrop" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:1500;opacity:0;transition:opacity .28s ease"></div>

<div id="ctaModal" role="dialog" aria-hidden="true" aria-labelledby="ctaTitle" style="position:fixed;left:65%;top:50%;transform:translate(-50%,100vh);max-width:420px;width:92%;background:white;padding:20px 18px;border-radius:14px;box-shadow:0 24px 60px rgba(0,0,0,0.25);z-index:1600;opacity:0;transition:transform .45s cubic-bezier(.22,.9,.36,1),opacity .32s ease">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
      <div>
        <h3 id="ctaTitle" style="margin:0;color:var(--dark);font-size:1.15rem">Siap pesan? Pilih langkah selanjutnya</h3>
        <p style="margin:6px 0 0;color:#666;font-size:.95rem">Lihat menu kami atau langsung lanjut ke order.</p>
      </div>
      <button id="ctaClose" aria-label="Tutup" style="background:transparent;border:0;font-size:20px;cursor:pointer;color:#888">✕</button>
    </div>

    <div style="display:flex;gap:10px;justify-content:center;margin-top:16px">
      <a href="menu.html" class="btn" style="flex:1;text-align:center">Lihat Menu</a>
      <a href="order.html" class="btn-outline" style="flex:1;text-align:center">Pesan Sekarang</a>
    </div>
  </div>

  <section class="hero" data-aos="fade-up">
    <div class="card">
      <div class="card-text">
        <h2 class="reveal-text-up">Mengenal KNiverse</h2>
        <p class="reveal-text-up">Berawal dari dapur kecil dengan mimpi besar — menghadirkan jajanan rumahan yang hangat, lezat, dan penuh nostalgia ke setiap sudut kota. Kami membawa cita rasa yang membuat momen sederhana jadi istimewa.</p>

        <div class="hero-badges">
          <div class="hero-badge">🥟 Homemade</div>
          <div class="hero-badge">🚚 Fast Delivery</div>
          <div class="hero-badge">⭐ Premium Taste</div>
        </div>

      </div>

      <div class="card-media">
        <img src="asset/maskot.png" alt="Versa Maskot" class="hero-maskot reveal-img clickable-img">
      </div>
    </div>
  </section>

  <section class="badge-section" data-aos="zoom-in">
    <div class="badge-item"><span>🔥</span><p>Freshly Made Daily</p></div>
    <div class="badge-item"><span>⭐</span><p>Authentic Flavor</p></div>
    <div class="badge-item"><span>🍽</span><p>Diverse Menu</p></div>
    <div class="badge-item"><span>💛</span><p>Made with Care</p></div>
  </section>

  <main>
    <section class="about-section" data-aos="fade-right">
      <div class="story">
        <img src="asset/aboutus1.jpg" alt="Proses Membuat Dimsum KNiverse" class="food-item ribbon reveal-img-slide clickable-img" />
        <div>
          <h3 class="reveal-text">Awal Perjalanan</h3>
          <p class="reveal-text">KNiverse berdiri pada April 2025 dengan misi sederhana: membawa rasa jajanan sekolah dan jajanan rumahan yang bikin kangen, tapi dengan kualitas premium yang bisa dinikmati semua kalangan.</p>
          <p class="reveal-text">Kami memulai produksi dari dapur kecil, satu kukusan kecil, dan modal keberanian. Perlahan tapi pasti, rasa kami dikenali — karena kami percaya, makanan yang dibuat dengan hati selalu menemukan tempatnya.</p>
          <div class="highlight-box reveal-text-up">Kami percaya: makanan bukan sekadar mengenyangkan — tapi menciptakan momen, cerita, dan senyum.</div>

          <h4 class="reveal-text">Visi</h4>
          <p class="reveal-text">Menjadi pilihan utama camilan hangat yang menyatukan rasa tradisi dan inovasi modern.</p>
          <h4 class="reveal-text">Misi</h4>
          <ul class="reveal-text">
            <li>Menggunakan bahan berkualitas dan proses higienis.</li>
            <li>Menciptakan menu yang familiar namun punya sentuhan unik.</li>
            <li>Menyediakan pengalaman pemesanan cepat dan aman.</li>
          </ul>
        </div>
      </div>

      <div class="story" data-aos="fade-left" style="margin-top:18px">
        <div>
          <h3 class="reveal-text-right">Kenapa Homemade?</h3>
          <p class="reveal-text-right">Di KNiverse, setiap produk dibuat fresh setiap hari tanpa bahan pengawet. Kami mengutamakan kualitas bahan, kebersihan, dan proses pembuatan yang detail.</p>
          <p class="reveal-text-right">Dari Dimsum, Wonton, Corndog, hingga Tahu bakso kami — semuanya dibuat dengan tangan, dengan kualitas yang selalu kami jaga.</p>
        </div>
        <img src="asset/about2.jpeg" alt="Proses Homemade KNiverse" class="food-item reveal-img clickable-img" />
      </div>

      <div class="values" data-aos="fade-up">
        <div class="value-card">🥣 Bahan Premium</div>
        <div class="value-card">🧼 Higienis & Aman</div>
        <div class="value-card">❤ Cita Rasa Rumahan</div>
        <div class="value-card">✨ Selalu Fresh</div>
        <div class="value-card">🚀 Inovasi Rasa</div>
      </div>
    </section>
    
    <section class="gallery" data-aos="zoom-in">
      <h3 style="color:var(--orange);" class="reveal-text-up">Menu Favorit</h3>
      <p style="color:#555;" class="reveal-text-up">Klik foto untuk memperbesar dan lihat animasinya!</p>
      <div class="gallery-grid">
        <img src="asset/gallery1.jpg" alt="Dimsum" onclick="openLightbox('asset/gallery1.jpg')" class="clickable-img reveal-img" />
        <img src="asset/gallery2.png" alt="Wonton" onclick="openLightbox('asset/gallery2.png')" class="clickable-img reveal-img" />
        <img src="asset/gallery3.jpg" alt="Corndog" onclick="openLightbox('asset/gallery3.jpg')" class="clickable-img reveal-img" />
        <img src="asset/gallery4.jpg" alt="Saus Signature" onclick="openLightbox('asset/gallery4.jpg')" class="clickable-img reveal-img" />
      </div>
    </section>

    <section class="testi-section" data-aos="fade-up">
      <h3 style="color:var(--orange);" class="reveal-text-up">Apa Kata Mereka?</h3>
      <div class="testi-grid">
        <div class="testi-card">"Dimsumnya lembut dan juicy banget! Rasanya autentik dan bikin nagih 🤤✨"<br><strong>- Rina, Mahasiswa</strong></div>
        <div class="testi-card">"Pelayanan ramah, pengiriman cepat, dan rasanya TOP! Wajib repeat order 🔥"<br><strong>- Dimas, Content Creator</strong></div>
        <div class="testi-card">"Nostalgia jajanan semasa masih sekolah! Cocok buat camilan keluarga 🥰"<br><strong>- Ibu Santi</strong></div>
      </div>
    </section>

    <!-- Maskot -->
    <section style="padding:36px 6%;text-align:center;background:#fff7ea;border-radius:12px;margin:18px 6%" data-aos="zoom-in">
      <img src="asset/maskot.png" alt="Maskot KNiverse" style="width:180px;border-radius:12px" class="reveal-img clickable-img" />
      <h3 style="color:var(--orange)" class="reveal-text-up">Kenalkan: Versa</h3>
      <p class="reveal-text-up">Versa si maskot ceria yang suka mengantar camilan manis ke semua orang!</p>
      <div style="font-size:2rem" class="reveal-text-up">🍤 🧀 🥟 🍡</div>
    </section>
    
    <section class="delivery" data-aos="fade-up">
      <h3 style="color:var(--orange);" class="reveal-text-up">Area Pengiriman & Ongkos Kirim</h3>
      <table>
        <tr style="background:var(--orange);color:white"><th>Area</th><th>Ongkir</th></tr>
        <tr><td>surabaya timur</td><td>Rp 5.000</td></tr>
        <tr><td>surabaya pusat</td><td>Rp 8.000</td></tr>
        <tr><td>Surabaya Utara</td><td>Rp 10.000</td></tr>
        <tr><td>Surabaya Selatan</td><td>Rp 15.000</td></tr>
        <tr><td>Surabaya Barat</td><td>Rp 20.000</td></tr>
      </table>
      <p style="margin-top:12px;font-weight:700;color:var(--red);background:#fff3d6;padding:10px;border-radius:8px;border-left:6px solid var(--orange);">
        🎁 Promo spesial: Setiap pembelian di atas Rp 50.000 mendapatkan FREE ONGKIR! 🚚✨
      </p>
    </section>

    <section class="map" data-aos="fade-up">
      <h3 style="color:var(--orange);" class="reveal-text-up">Lokasi Pickup / Outlet</h3>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.482751821274!2d112.77295041043126!3d-7.29953289267768!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fa5a0e1c41a7%3A0xfbdb6671c5dde1b7!2sJl.%20Semolowaru%20Utara%20III%20B%20No.40%2C%20RT.004%2FRW.01%2C%20Semolowaru%2C%20Kec.%20Sukolilo%2C%20Surabaya%2C%20Jawa%20Timur%2060119!5e0!3m2!1sid!2sid!4v1761974928884!5m2!1sid!2sid"></iframe>
    </section>
  </main>

  <!-- Lightbox modal -->
  <div id="lightbox" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.85);align-items:center;justify-content:center;z-index:200;cursor:pointer">
    <img id="lightbox-img" src="" style="max-width:90%;max-height:90%;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.6)" />
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <div class="footer-brand">
        <div class="footer-logo">
          <img src="asset/logoUsaha.png" alt="KNiverse Logo" class="clickable-img">
          <h2>KNiverse</h2>
        </div>
        <p>Sejuta Kenangan Satu Rasa! 
          Kami menghadirkan cita rasa terbaik dengan sentuhan modern, cocok dinikmati kapan saja — baik untuk camilan, makan siang praktis, hingga momen santai bersama teman dan keluarga.</p>
      </div>

      <div class="footer-section footer-links">
        <h3>Quick Button</h3>
        <ul>
           <li><a href="index.php?page=home">Home</a></li>
        <li><a href="index.php?page=about">About Us</a></li>
        <li><a href="index.php?page=menu">Menu</a></li>
        <li><a href="index.php?page=order">Order</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h3>Contact Us</h3>
        <div class="social-icons">
          <a href="https://www.instagram.com/kniversepenuhrasa_?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank">
            <img src="asset/instagram.png" alt="Instagram" class="clickable-img">
          </a>
          <a href="https://wa.me/62895631669080?text=Halo%20Min%2C%20saya%20ingin%20bertanya%20mengenai%20produk." target="_blank">
            <img src="asset/whatsaap.png" alt="WhatsApp" class="clickable-img">
          </a>
        </div>
      </div>
    </div>

    <div class="footer-line"></div>
  </footer>

  <!-- Scripts -->
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    window.addEventListener('scroll', function() {
      const header = document.getElementById('mainHeader');
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });

    // Scroll reveal animations for text and images
    function revealOnScroll() {
      const revealElements = document.querySelectorAll('.reveal-text, .reveal-text-right, .reveal-text-up, .reveal-img, .reveal-img-slide');
      
      revealElements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;
        
        if (elementTop < window.innerHeight - elementVisible) {
          element.classList.add('active');
        }
      });
    }

    // Call on scroll and on load
    window.addEventListener('scroll', revealOnScroll);
    window.addEventListener('load', revealOnScroll);

    // Random animation for ALL clickable images
    const animations = ['animate-shake', 'animate-pulse', 'animate-bounce', 'animate-spin', 'animate-wiggle'];
    
    document.querySelectorAll('.clickable-img').forEach(img => {
      img.addEventListener('click', function(e) {
        // Prevent default action for social media icons inside links
        if (this.closest('.social-icons')) {
          e.stopPropagation();
        }
        
        // Random animation
        const randomAnim = animations[Math.floor(Math.random() * animations.length)];
        this.classList.add(randomAnim);
        
        // Remove animation after it completes
        setTimeout(() => {
          this.classList.remove(randomAnim);
        }, 800);
      });
    });

    // show popup after scroll
    let popupShown = false;
    window.addEventListener('scroll', () => {
      if (!popupShown && window.scrollY > 300) {
        popupShown = true;
        document.getElementById('promo-popup').style.display = 'block';
      }
    });

    // add ribbon animation on scroll
    const ribbonEl = document.querySelector('.ribbon');
    window.addEventListener('scroll', () => {
      if (ribbonEl && window.scrollY > 200) {
        ribbonEl.classList.add('ribbon-animate');
      }
    });

    AOS.init({duration: 800, once: true});

    // particle animation removed to reduce visual noise and improve performance

    // CTA modal: show after short delay and allow closing via backdrop, close button, or ESC
    (function(){
      const backdrop = document.getElementById('ctaBackdrop');
      const modal = document.getElementById('ctaModal');
      const closeBtn = document.getElementById('ctaClose');
      if(!backdrop || !modal) return;

      function showModal(){
        backdrop.style.display = 'block';
        // small timeout to allow CSS transition
        setTimeout(()=>{
          backdrop.classList.add('show');
          modal.classList.add('show');
          modal.setAttribute('aria-hidden','false');
        },40);
      }

      function hideModal(){
        modal.classList.remove('show');
        backdrop.classList.remove('show');
        modal.setAttribute('aria-hidden','true');
        setTimeout(()=>{ backdrop.style.display = 'none'; },320);
      }

      // show modal after 1.2s, unless voucher popup already claimed (avoid overlapping)
      setTimeout(()=>{
        if(!localStorage.getItem('kniverse_cta_dismissed')) showModal();
      },1200);

      backdrop.addEventListener('click', hideModal);
      closeBtn.addEventListener('click', ()=>{ localStorage.setItem('kniverse_cta_dismissed','1'); hideModal(); });

      document.addEventListener('keydown', e=>{
        if(e.key === 'Escape') hideModal();
      });
    })();

    // lightbox
    function openLightbox(src) {
      const lb = document.getElementById('lightbox');
      const img = document.getElementById('lightbox-img');
      img.src = src;
      lb.style.display = 'flex';
    }
    
    document.getElementById('lightbox').addEventListener('click', function() {
      this.style.display = 'none';
      document.getElementById('lightbox-img').src = '';
    });

    // micro interaction: small shake on badges
    document.querySelectorAll('.badge-item').forEach((b, i) => {
      b.addEventListener('mouseenter', () => b.style.transform = 'scale(1.03) rotate(-1deg)');
      b.addEventListener('mouseleave', () => b.style.transform = '');
    });

    // small accessibility: keyboard close lightbox
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        document.getElementById('lightbox').style.display = 'none';
        document.getElementById('lightbox-img').src = '';
      }
    });
  </script>
</body>
</html>