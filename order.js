//   const menuData = [
//       {id:'dimsum', name:'Dimsum Chili Oil', price:15000, desc:'Dimsum isi ayam udang lembut dengan chili oil khas KNiverse.'},
//       {id:'wonton', name:'Wonton Chili Oil', price:12000, desc:'Wonton lembut dengan isian daging ayam dicampur dengan udang disiram chili oil pedas gurih.'},
//       {id:'corndog', name:'Corndog Sosis Crispy', price:10000, desc:'Corndog sosis crispy luar dalam, gurihnya nagih!'},
//       {id:'gyoza', name:'Risol mayo', price:14000, desc:'Gyoza isi ayam lembut dengan saus gurih Jepang.'},
//       {id:'siomay', name:'Siomay chili oil', price:13000, desc:'Siomay udang segar lembut dan gurih.'},
//       {id:'lumpia', name:'jamur enoki Crispy', price:8000, desc:'berisi jamur enoki yang gurih dan renyah dibalut dengan saus sambal atau tomat.'},
//       {id:'tahu', name:'Tahu Bakso', price:5000, desc:'Tahu isi bakso ayam gurih berisi 2 tahu bakso yang cocok buat teman makan siang.'},
//       {id:'brownies', name:'Brownies Jumnawa', price:10000, desc:'memiliki beberapa rasa favorit sepanjang masa, terdiri dari rasa original, strawberry,melon, oreo, milo.'}
//     ];
//     const formatRupiah=n=>n.toLocaleString('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0});

//     const menuList=document.getElementById('menuList');
//     const cartList=document.getElementById('cartList');
//     const cartTotal=document.getElementById('cartTotal');
//     const submitBtn=document.getElementById('submitBtn');
//     const popup=document.getElementById('popupQris');
//     const donePay=document.getElementById('donePay');
//     const previewData=document.getElementById('previewData');
//     const ORDERS_KEY='kniverse_orders_v5';

//     // tampilkan semua menu
//     menuData.forEach(m=>{
//       const el=document.createElement('div');
//       el.className='menu-item';
//       el.innerHTML=`<div class="title">${m.name}</div>
//         <div class="desc">${m.desc}</div>
//         <div class="price">${formatRupiah(m.price)}</div>
//         <button data-id="${m.id}">Tambah</button>`;
//       menuList.appendChild(el);
//     });

//     // sistem keranjang
//     let cart=[];
//     function renderCart(){
//       if(cart.length===0){
//         cartList.innerHTML='Belum ada item ditambahkan.';cartList.className='empty';
//         cartTotal.textContent='Rp 0';submitBtn.disabled=true;return;
//       }
//       cartList.classList.remove('empty');
//       cartList.innerHTML=cart.map((c,i)=>`
//         <div class="cart-item">
//           <span>${c.name} — ${formatRupiah(c.price)}</span>
//           <button data-i="${i}">❌</button>
//         </div>`).join('');
//       const total=cart.reduce((t,c)=>t+c.price,0);
//       cartTotal.textContent=formatRupiah(total);
//       submitBtn.disabled=false;
//     }

//     menuList.addEventListener('click',e=>{
//       if(e.target.tagName==='BUTTON'){
//         const id=e.target.dataset.id;
//         const m=menuData.find(x=>x.id===id);
//         if(!cart.find(c=>c.id===id)) cart.push(m);
//         renderCart();
//         document.querySelector('#order').scrollIntoView({behavior:'smooth'});
//       }
//     });

//     cartList.addEventListener('click',e=>{
//       if(e.target.tagName==='BUTTON'){
//         const idx=e.target.dataset.i;
//         cart.splice(idx,1);
//         renderCart();
//       }
//     });

//     function loadOrders(){try{return JSON.parse(localStorage.getItem(ORDERS_KEY))||[]}catch(e){return []}}
//     function saveOrders(arr){localStorage.setItem(ORDERS_KEY,JSON.stringify(arr))}
//     function renderOrders(){
//       const wrap=document.getElementById('ordersWrap');
//       const data=loadOrders();
//       if(!data.length){wrap.innerHTML='<div class="empty">Belum ada pesanan yang dibayar.</div>';return;}
//       let html='<table class="orders-table" width="100%"><tr><th>Nama</th><th>Pesanan</th><th>Alamat</th><th>Total</th><th>Tanggal</th></tr>';
//       data.slice().reverse().forEach(o=>{
//         html+=`<tr><td>${o.nama}</td><td>${o.item}</td><td>${o.alamat}</td><td>${formatRupiah(o.total)}</td><td>${o.tanggal}</td></tr>`;
//       });
//       html+='</table>';wrap.innerHTML=html;
//     }

//     // Update preview setiap input berubah
//     document.getElementById('orderForm').addEventListener('input',()=>{
//       const name=document.getElementById('custName').value.trim()||'-';
//       const address=document.getElementById('custAddress').value.trim()||'-';
//       const note=document.getElementById('custNote').value.trim()||'-';
//       previewData.innerHTML=`<strong>Nama:</strong> ${name}<br>
//       <strong>Alamat:</strong> ${address}<br>
//       <strong>Catatan:</strong> ${note}`;
//     });

//     // Submit form
//     let pendingOrder=null;
//     document.getElementById('orderForm').addEventListener('submit',e=>{
//       e.preventDefault();
//       const name=document.getElementById('custName').value.trim();
//       const address=document.getElementById('custAddress').value.trim();
//       const note=document.getElementById('custNote').value.trim();
//       if(!name||!address||cart.length===0)return alert('Lengkapi semua data dan tambahkan pesanan!');
//       const tanggal=new Date().toLocaleString('id-ID');
//       const total=cart.reduce((t,c)=>t+c.price,0);
//       const itemList=cart.map(c=>`${c.name}`).join(', ');
//       pendingOrder={nama:name,item:itemList,alamat:address,catatan:note,total:total,tanggal:tanggal};
//       popup.classList.add('active');
//     });
// donePay.addEventListener('click',()=>{
//   if(!pendingOrder) return;

//   // Kirim ke PHP
//   console.log("Mengirim ke PHP:", pendingOrder);

//   fetch("submit_order.php", {
//     method: "POST",
//     headers: {
//       "Content-Type": "application/x-www-form-urlencoded"
//     },
//     body: `nama=${encodeURIComponent(pendingOrder.nama)}&alamat=${encodeURIComponent(pendingOrder.alamat)}&catatan=${encodeURIComponent(pendingOrder.catatan)}&produk=${encodeURIComponent(pendingOrder.item)}&total=${pendingOrder.total}`
//   })
//   .then(res => res.text())
//   .then(res => {
//     if (res === "success") {
//       const orders = loadOrders();
//       orders.push(pendingOrder);
//       saveOrders(orders);
//       pendingOrder = null;
//       cart = [];
//       renderCart();
//       popup.classList.remove('active');
//       alert('Pembayaran diterima! Pesanan berhasil direkam ✅');
//       renderOrders();
//       document.getElementById('orderForm').reset();
//       previewData.innerHTML = '';
//     } else {
//       alert('Gagal menyimpan ke database.');
//     }
//   });
// });


//     document.getElementById('year').textContent=new Date().getFullYear();
//     renderCart();renderOrders();