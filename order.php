<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>KNiverse – Pemesanan</title>
  <style>
    :root {
      --orange:#ff8c42;
      --soft-orange:#ffbb7c;
      --light-orange: #ffe4c2;
      --cream:#fff8ef;
      --dark:#2b2b2b;
      --muted:#6b6b6b;
      --shadow: rgba(15,15,15,0.08);
    }
    * { box-sizing: border-box }
    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      background: linear-gradient(180deg,#fffaf0 0%,var(--cream) 100%);
      color: var(--dark);
      line-height: 1.7;
    }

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

    .container{max-width:1100px;margin:28px auto;padding:0 18px}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
    .card{background:white;padding:20px;border-radius:14px;box-shadow:0 8px 20px var(--shadow)}
    h2{margin-top:0;color:var(--orange)}
    .menu-list{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
    .menu-item{border:2px solid #fff4ea;border-radius:10px;padding:12px;display:flex;flex-direction:column;transition:all 0.3s ease}
    .menu-item:hover{border-color:var(--orange);box-shadow:0 4px 12px rgba(255,140,66,0.2)}
    .menu-item .title{font-weight:700;color:var(--dark)}
    .menu-item .desc{font-size:13px;color:var(--muted);margin:4px 0}
    .menu-item .price{font-weight:800;margin-top:4px;color:var(--orange)}
    .menu-item button{margin-top:8px;padding:8px;border:0;border-radius:8px;background:var(--orange);color:#fff;font-weight:700;cursor:pointer;transition:all 0.3s ease}
    .menu-item button:hover{background:#ff7a2e;transform:translateY(-2px)}

    input, textarea {
      width:100%;padding:10px;margin-top:4px;border-radius:8px;border:2px solid #ddd;font-size:14px;font-family:"Poppins",sans-serif;transition:border 0.3s ease
    }
    input:focus, textarea:focus{outline:none;border-color:var(--orange)}

    .cart-item{
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:12px;
      border-bottom:1px solid #f1f1f1;
      background:#fffbf5;
      border-radius:8px;
      margin-bottom:8px
    }
    .cart-item-info{flex:1}
    .cart-item-name{font-weight:700;color:var(--dark);margin-bottom:4px}
    .cart-item-price{font-size:14px;color:var(--muted)}
    
    .quantity-controls{
      display:flex;
      align-items:center;
      gap:8px;
      margin-top:6px
    }
    .qty-btn{
      width:28px;
      height:28px;
      border:2px solid var(--orange);
      background:white;
      color:var(--orange);
      border-radius:6px;
      cursor:pointer;
      font-weight:700;
      display:flex;
      align-items:center;
      justify-content:center;
      transition:all 0.2s ease
    }
    .qty-btn:hover{background:var(--orange);color:white}
    .qty-input{
      width:50px;
      text-align:center;
      padding:4px;
      border:2px solid var(--light-orange);
      border-radius:6px;
      font-weight:700;
      font-size:14px
    }
    
    .cart-item-remove{
      background:none;
      border:none;
      color:#dc2626;
      font-weight:700;
      cursor:pointer;
      padding:8px;
      border-radius:6px;
      transition:all 0.2s ease
    }
    .cart-item-remove:hover{background:#fee2e2}

    .btn{
      display:inline-block;
      padding:12px 20px;
      border:0;
      border-radius:10px;
      background:var(--orange);
      color:white;
      font-weight:800;
      cursor:pointer;
      margin-top:12px;
      width:100%;
      transition:all 0.3s ease
    }
    .btn:hover{background:#ff7a2e;transform:translateY(-2px);box-shadow:0 6px 20px rgba(255,140,66,0.3)}
    .btn:disabled{opacity:0.6;cursor:not-allowed;transform:none}

    .empty{color:var(--muted);font-style:italic;padding:20px;text-align:center;background:#f9f9f9;border-radius:8px}

    footer{
      background: #0f1624;
      color: #fff;
      padding: 60px 20px 30px;
      margin-top:40px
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

    /* POPUP */
    .popup-overlay{
      position:fixed;top:0;left:0;width:100%;height:100%;
      background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;
      visibility:hidden;opacity:0;transition:0.3s;z-index:200
    }
    .popup-overlay.active{visibility:visible;opacity:1}
    .popup{
      background:white;padding:24px;border-radius:16px;width:320px;text-align:center;
      box-shadow:0 10px 40px rgba(0,0,0,0.2)
    }
    .popup img{width:200px;margin:10px 0;border-radius:10px;border:1px solid #eee}
    .popup button{background:var(--orange);color:white;border:0;padding:10px 18px;border-radius:8px;font-weight:700;cursor:pointer;transition:all 0.3s ease}
    .popup button:hover{background:#ff7a2e}
    


    .total-summary{
      background:var(--light-orange);
      padding:16px;
      border-radius:10px;
      margin-top:12px;
      border-left:4px solid var(--orange)
    }
    .total-summary-row{
      display:flex;
      justify-content:space-between;
      margin-bottom:8px;
      font-size:14px
    }
    .total-summary-row.grand-total{
      font-size:18px;
      font-weight:800;
      color:var(--orange);
      padding-top:8px;
      border-top:2px solid var(--orange);
      margin-top:8px
    }

    @media(max-width:880px){
      .grid{grid-template-columns:1fr}
      header{padding:12px 20px}
      nav a{margin-left:10px;font-size:0.9rem}
      .menu-list{grid-template-columns:1fr}
      .footer-container{flex-direction:column}
    }
  </style>
</head>
<body>
  <!-- Header - Same as about.html -->
  <header id="mainHeader">
    <div class="logo">
      <img src="asset/logoUsaha.png" alt="Logo KNiverse">
      <div class="logo-text">
        <h1>KNIVERSE</h1>
        <p>Keliling Nikmat, Penuh Rasa</p>
      </div>
    </div>
    <nav>
     <a href="index.php?page=home" >Home</a>
      <a href="index.php?page=about">About Us</a>
      <a href="index.php?page=menu">Menu</a>
      <a href="index.php?page=order" class="active">Order</a>
    </nav>
  </header>

  <main class="container">
    <div class="grid">
      <!-- MENU -->
      <section>
        <div class="card">
          <h2>🍽️ Menu Kami</h2>
          <p style="color:var(--muted);font-size:14px;margin-bottom:16px">Pilih menu yang ingin Anda pesan</p>
          <div class="menu-list" id="menuList"></div>
        </div>
      </section>

      <!-- FORM -->
      <aside>
        <div class="card" id="order">
          <h2>📝 Form Pemesanan</h2>
          <form id="orderForm">
            <label style="font-weight:600;color:var(--dark)">Nama Pemesan
              <input type="text" id="custName" required placeholder="Masukkan nama lengkap">
            </label>

            <label style="font-weight:600;color:var(--dark);margin-top:12px;display:block">Alamat Pengiriman
              <textarea id="custAddress" rows="2" required placeholder="Masukkan alamat lengkap"></textarea>
            </label>

            <label style="font-weight:600;color:var(--dark);margin-top:12px;display:block">Catatan (Opsional)
              <textarea id="custNote" rows="2" placeholder="Contoh: tanpa saos, level pedas sedang"></textarea>
            </label>

            <div style="margin-top:20px">
              <h3 style="color:var(--orange)">🛒 Keranjang Belanja</h3>
              <div id="cartList" class="empty" style="margin-top:12px">Belum ada item ditambahkan.</div>
              
              <div class="total-summary" id="totalSummary" style="display:none">
                <div class="total-summary-row">
                  <span>Subtotal:</span>
                  <span id="subtotal">Rp 0</span>
                </div>
                <div class="total-summary-row grand-total">
                  <span>Total Pembayaran:</span>
                  <span id="cartTotal">Rp 0</span>
                </div>
              </div>

              <button class="btn" type="submit" id="submitBtn" disabled>💳 Submit Pesanan</button>
            </div>
          </form>
        </div>
      </aside>
    </div>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="footer-container">
      <div class="footer-brand">
        <div class="footer-logo">
          <img src="asset/logoUsaha.png" alt="KNiverse Logo">
          <h2>KNiverse</h2>
        </div>
        <p>Sejuta Kenangan Satu Rasa! 
          Kami menghadirkan cita rasa terbaik dengan sentuhan modern, cocok dinikmati kapan saja – baik untuk camilan, makan siang praktis, hingga momen santai bersama teman dan keluarga.</p>
      </div>

      <div class="footer-section footer-links">
        <h3>Quick Links</h3>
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
            <img src="asset/instagram.png" alt="Instagram">
          </a>
          <a href="https://wa.me/qr/JCZK4W73S5T7F1" target="_blank">
            <img src="asset/whatsaap.png" alt="WhatsApp">
          </a>
        </div>
      </div>
    </div>

    <div class="footer-line"></div>
  </footer>

  <!-- POPUP QRIS -->
  <!-- <div class="popup-overlay" id="popupQris">
    <div class="popup">
      <h3 style="color:var(--orange);margin-top:0">💳 Scan QRIS untuk Pembayaran</h3>
      <img src="qris.jpg" alt="QRIS BCA">
      <p style="font-size:14px;color:var(--muted)">Setelah selesai bayar, klik tombol di bawah.</p>
      <button id="donePay">✅ Selesai Bayar</button>
    </div>
  </div> -->

  <script>
    // Header scroll effect
    window.addEventListener('scroll', function() {
      const header = document.getElementById('mainHeader');
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });

    const menuData = [
      {id:'dimsum', name:'Dimsum Chili Oil', price:15000, desc:'Dimsum isi ayam udang lembut dengan chili oil khas KNiverse.'},
      {id:'wonton', name:'Wonton Chili Oil', price:12000, desc:'Wonton lembut dengan isian daging ayam dicampur dengan udang disiram chili oil pedas gurih.'},
      {id:'corndog', name:'Corndog Sosis Crispy', price:10000, desc:'Corndog sosis crispy luar dalam, gurihnya nagih!'},
      {id:'risol', name:'Risol Mayo', price:14000, desc:'Risol mayo isi ayam lembut dengan saus gurih.'},
      {id:'siomay', name:'Siomay Chili Oil', price:13000, desc:'Siomay udang segar lembut dan gurih.'},
      {id:'enoki', name:'Jamur Enoki Crispy', price:8000, desc:'Berisi jamur enoki yang gurih dan renyah dibalut dengan saus sambal atau tomat.'},
      {id:'tahu', name:'Tahu Bakso', price:5000, desc:'Tahu isi bakso ayam gurih berisi 2 tahu bakso yang cocok buat teman makan siang.'},
      {id:'brownies', name:'Brownies Jumnawa', price:10000, desc:'Memiliki beberapa rasa favorit sepanjang masa, terdiri dari rasa original, strawberry, melon, oreo, milo.'}
    ];
    
    const formatRupiah=n=>n.toLocaleString('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0});

    const menuList=document.getElementById('menuList');
    const cartList=document.getElementById('cartList');
    const cartTotal=document.getElementById('cartTotal');
    const subtotal=document.getElementById('subtotal');
    const totalSummary=document.getElementById('totalSummary');
    const submitBtn=document.getElementById('submitBtn');

    // Tampilkan semua menu
    menuData.forEach(m=>{
      const el=document.createElement('div');
      el.className='menu-item';
      el.innerHTML=`<div class="title">${m.name}</div>
        <div class="desc">${m.desc}</div>
        <div class="price">${formatRupiah(m.price)}</div>
        <button data-id="${m.id}">+ Tambah ke Keranjang</button>`;
      menuList.appendChild(el);
    });

    // Sistem keranjang dengan quantity
    let cart=[];
    
    function renderCart(){
      if(cart.length===0){
        cartList.innerHTML='<div class="empty">Belum ada item ditambahkan.</div>';
        totalSummary.style.display='none';
        submitBtn.disabled=true;
        return;
      }
      
      cartList.innerHTML = '';
      totalSummary.style.display='block';
      
      cart.forEach((c,i)=>{
        const itemDiv = document.createElement('div');
        itemDiv.className = 'cart-item';
        itemDiv.innerHTML = `
          <div class="cart-item-info">
            <div class="cart-item-name">${c.name}</div>
            <div class="cart-item-price">${formatRupiah(c.price)} × ${c.quantity} = ${formatRupiah(c.price * c.quantity)}</div>
            <div class="quantity-controls">
              <button class="qty-btn" data-action="decrease" data-index="${i}">−</button>
              <input type="number" class="qty-input" value="${c.quantity}" min="1" data-index="${i}" readonly>
              <button class="qty-btn" data-action="increase" data-index="${i}">+</button>
            </div>
          </div>
          <button class="cart-item-remove" data-index="${i}">🗑️ Hapus</button>
        `;
        cartList.appendChild(itemDiv);
      });
      
      updateTotal();
      submitBtn.disabled=false;
    }

    function updateTotal() {
      const total = cart.reduce((t,c)=>t+(c.price * c.quantity),0);
      subtotal.textContent = formatRupiah(total);
      cartTotal.textContent = formatRupiah(total);
    }

    // Event listener untuk tombol tambah menu
    menuList.addEventListener('click',e=>{
      if(e.target.tagName==='BUTTON'){
        const id=e.target.dataset.id;
        const m=menuData.find(x=>x.id===id);
        const existingItem = cart.find(c=>c.id===id);
        
        if(existingItem) {
          existingItem.quantity += 1;
        } else {
          cart.push({...m, quantity: 1});
        }
        
        renderCart();
        document.querySelector('#order').scrollIntoView({behavior:'smooth'});
      }
    });

    // Event listener untuk quantity controls dan hapus
    cartList.addEventListener('click',e=>{
      const target = e.target;
      const index = parseInt(target.dataset.index);
      
      if(target.classList.contains('qty-btn')) {
        const action = target.dataset.action;
        if(action === 'increase') {
          cart[index].quantity += 1;
        } else if(action === 'decrease' && cart[index].quantity > 1) {
          cart[index].quantity -= 1;
        }
        renderCart();
      }
      
      if(target.classList.contains('cart-item-remove')) {
        cart.splice(index, 1);
        renderCart();
      }
    });



    // Submit form
    document.getElementById('orderForm').addEventListener('submit',e=>{
      e.preventDefault();
      const name=document.getElementById('custName').value.trim();
      const address=document.getElementById('custAddress').value.trim();
      const note=document.getElementById('custNote').value.trim();

      if(!name||!address||cart.length===0)return alert('Lengkapi semua data dan tambahkan pesanan!');

      const tanggal=new Date().toLocaleString('id-ID');
      const total=cart.reduce((t,c)=>t+(c.price * c.quantity),0);
      const itemList=cart.map(c=>`${c.name} (${c.quantity}x)`).join(', ');

      const orderData={nama:name,item:itemList,alamat:address,catatan:note,total:total,tanggal:tanggal};

      // Kirim langsung ke PHP tanpa popup pembayaran
      console.log("Mengirim ke PHP:", orderData);

      fetch("submit_order.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `nama=${encodeURIComponent(orderData.nama)}&alamat=${encodeURIComponent(orderData.alamat)}&catatan=${encodeURIComponent(orderData.catatan)}&produk=${encodeURIComponent(orderData.item)}&total=${orderData.total}`
      })
      .then(res => res.text())
      .then(res => {
        if (res === "success") {
          cart = [];
          renderCart();
          alert('✅ Pesanan berhasil direkam!');
          document.getElementById('orderForm').reset();
        } else {
          alert('Gagal menyimpan ke database.');
        }
      });
    });

    renderCart();
  </script>
</body>
</html>