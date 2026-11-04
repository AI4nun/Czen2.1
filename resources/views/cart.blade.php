<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>CZEN SHOP - Keranjang</title>
<link rel="stylesheet" href="{{ asset('style.css') }}">
<style>
  .cart-page { min-height: 100vh; display: flex; flex-direction: column; background: #fff; }
  .cart-body { flex: 1; max-width: 1200px; margin: 0 auto; padding: 40px 40px 80px; width: 100%; box-sizing: border-box; }
  .cart-body h1 { font-family: Poppins; font-size: 1.8rem; font-weight: 700; color: #16213e; text-align: center; margin-bottom: 32px; }
  .cart-table { width: 100%; border-collapse: collapse; }
  .cart-table th { text-align: left; padding: 14px 0; border-bottom: 1px solid #e5e5e5; font-family: Roboto; font-weight: 500; font-size: 0.95rem; color: #272727; }
  .cart-table td { padding: 20px 0; border-bottom: 1px solid #eee; vertical-align: middle; }
  .cart-item { display: flex; align-items: center; gap: 16px; }
  .cart-item img { width: 100px; height: 80px; object-fit: cover; border-radius: 6px; background: #f7f8fa; }
  .cart-item .info h3 { font-family: Poppins; font-size: 1rem; font-weight: 600; color: #272727; margin: 0 0 4px; }
  .cart-item .info .remove { color: #56B280; font-size: 0.85rem; font-family: Roboto; cursor: pointer; text-decoration: underline; }
  .qty-box { display: inline-flex; align-items: center; border: 1px solid #56B280; border-radius: 4px; overflow: hidden; }
  .qty-box button { width: 32px; height: 32px; border: none; background: none; font-size: 1.1rem; cursor: pointer; color: #56B280; font-family: Roboto; }
  .qty-box button:disabled { color: #ccc; cursor: default; }
  .qty-box .qty-val { width: 36px; text-align: center; font-family: Roboto; font-size: 0.95rem; font-weight: 500; color: #272727; }
  .price-col, .sub-col { font-family: Roboto; font-weight: 500; font-size: 1rem; color: #272727; }
  .cart-summary { margin-top: 30px; text-align: right; }
  .cart-summary .sub { font-family: Roboto; font-size: 1.1rem; color: #272727; margin-bottom: 8px; }
  .cart-summary .note { font-size: 0.85rem; color: #9e9e9e; margin-bottom: 16px; font-family: Roboto; }
  .btn-checkout { display: inline-block; padding: 14px 40px; background: #56B280; color: white; border: none; border-radius: 6px; font-size: 1.1rem; font-weight: 600; cursor: pointer; font-family: Roboto; }
  .btn-checkout:hover { background: #479f80; }
  .btn-back { color: #56B280; font-size: 1rem; font-family: Roboto; cursor: pointer; text-decoration: underline; margin-right: 20px; }
  .empty-cart { text-align: center; padding: 60px 20px; }
  .empty-cart .icon { font-size: 4rem; margin-bottom: 16px; }
  .empty-cart p { font-family: Roboto; color: #6b6b6b; font-size: 1rem; margin-bottom: 20px; }
  .empty-cart .btn-shop { display: inline-block; padding: 12px 30px; background: #56B280; color: white; border-radius: 6px; font-family: Roboto; font-weight: 600; cursor: pointer; text-decoration: none; }
  /* ── Mobile responsive ── */
  @media (max-width: 768px) {
    .cart-body { padding: 20px 14px 60px; }
    .cart-body h1 { font-size: 1.4rem; }
    .cart-table thead { display: none; }
    .cart-table tr { display: block; border: 1px solid #eee; border-radius: 10px; margin-bottom: 14px; padding: 12px; }
    .cart-table td { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border: none; }
    .cart-table td::before { content: attr(data-label); font-weight: 600; font-size: 0.8rem; color: #888; margin-right: 10px; }
    .cart-item img { width: 70px; height: 56px; }
    .cart-item .info h3 { font-size: 0.9rem; }
    .cart-summary { text-align: center; }
    .btn-checkout { width: 100%; }
    .btn-back { display: block; margin: 0 0 12px; }
  }
</style>
</head>
<body class="cart-page">

<header class="site-header">
  <a href="{{ url('home.html') }}" class="logo" style="text-decoration:none;color:inherit;"><img src="{{ asset('images/logo.png') }}" alt="CZEN SHOP" style="height:52px;width:auto;display:block;margin:0 auto 2px;"><span style="font-size:0.95rem;font-weight:700;letter-spacing:0.5px;display:block;text-align:center;">CZEN SHOP</span></a>
  <nav class="main-nav">
    <a href="{{ url('product.html') }}">Produk</a>
    <a href="{{ url('home.html#tentang') }}">Tentang</a>
    <a href="{{ url('home.html#hubungi') }}">Hubungi Kami</a>
    <a href="{{ url('photobooth.html') }}">Photobooth</a>
  </nav>
  <div class="header-icons">
    <button aria-label="Akun" onclick="location.href='{{ url('login.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;">👤</button>
    <button aria-label="Keranjang" onclick="location.href='{{ url('cart.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;position:relative;">🛒<span class="cart-badge" style="position:absolute;top:-6px;right:-8px;background:#56B280;color:white;border-radius:50%;width:16px;height:16px;font-size:9px;display:flex;align-items:center;justify-content:center;">0</span></button>
  </div>
</header>

<div class="cart-body">
  <h1 id="cartTitle">Keranjang Item</h1>
  <div id="cartContent"></div>
</div>

<footer class="site-footer"><div class="container">
  <div class="footer-top">
    <div class="footer-brand"><div class="footer-logo"><img src="{{ asset('images/logo.png') }}" alt="CZEN SHOP" style="height:32px;width:auto;vertical-align:middle;"><span>CZEN SHOP</span></div><p>Hadir sebagai tempat yang menggabungkan inspirasi desain keramik berkualitas dengan sudut photobooth estetik.</p></div>
    <div class="footer-col"><h4>Discovery</h4><ul><li onclick="location.href='{{ url('product.html') }}'" style="cursor:pointer;">New season</li><li onclick="location.href='{{ url('product.html') }}'" style="cursor:pointer;">Most searched</li><li onclick="location.href='{{ url('product.html') }}'" style="cursor:pointer;">Most selled</li></ul></div>
    <div class="footer-col"><h4>About</h4><ul><li>Help</li><li onclick="location.href='{{ url('shipping.html') }}'" style="cursor:pointer;">Shipping</li><li>Affiliate</li></ul></div>
    <div class="footer-col"><h4>Info</h4><ul><li>Contact us</li><li><a href="https://www.instagram.com/czen2020_shop/" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:none;">Instagram</a></li><li>Privacy Policies</li><li>Terms &amp; Conditions</li></ul></div>
  </div>
  <div class="footer-address">Ngantang, Kabupaten Malang</div>
  <div class="footer-bottom"><span>©CzenShop2020 All Rights Reserved.</span><span>Designed by AINUN</span></div>
</div></footer>

<script src="{{ asset('js/database.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script>
(function(){
  var C = window.CZEN;
  function esc(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

  function render(){
    var items = C.cart.items();
    var ct = document.getElementById('cartContent');
    var title = document.getElementById('cartTitle');

    if (items.length === 0) {
      title.textContent = 'Keranjang Kosong';
      ct.innerHTML = '<div class="empty-cart"><div class="icon">🛒</div><p>Belum ada item di keranjang Anda.</p><a href="product.html" class="btn-shop">Mulai Belanja</a></div>';
      return;
    }

    title.textContent = 'Keranjang Item (' + items.length + ')';

    var table = document.createElement('table');
    table.className = 'cart-table';
    table.innerHTML = '<thead><tr><th>Produk</th><th style="text-align:center;">Kuantitas</th><th style="text-align:right;">Harga</th><th style="text-align:right;">Subtotal</th></tr></thead>';
    var tbody = document.createElement('tbody');

    items.forEach(function(i){
      var tr = document.createElement('tr');

      var td1 = document.createElement('td');
      td1.setAttribute('data-label','Produk');
      var src = (i.img||'').indexOf('data:')===0 || (i.img||'').indexOf('http')===0 ? i.img : 'public/images/'+(i.img||'1')+'.png';
      td1.innerHTML = '<div class="cart-item"><img src="'+src+'" alt="'+esc(i.name)+'"><div class="info"><h3>'+esc(i.name)+'</h3>'+
        (i.color ? '<div style="font-size:0.8rem;color:#888;font-family:Roboto;margin:2px 0 4px;">Warna: <span style="display:inline-block;padding:1px 10px;background:#f0faf5;border:1px solid #56B280;border-radius:10px;color:#56B280;">'+esc(i.color)+'</span></div>' : '')+
        '<span class="remove">Hapus</span></div></div>';
      td1.querySelector('.remove').onclick = function(){ C.cart.remove(i.id, i.color||null); render(); };

      var td2 = document.createElement('td');
      td2.setAttribute('data-label','Kuantitas');
      td2.style.textAlign = 'center';
      var qb = document.createElement('div');
      qb.className = 'qty-box';
      var minus = document.createElement('button'); minus.textContent = '−'; minus.disabled = i.qty<=1;
      minus.onclick = function(){ C.cart.setQty(i.id, i.qty-1, i.color||null); render(); };
      var qv = document.createElement('span'); qv.className = 'qty-val'; qv.textContent = i.qty;
      var plus = document.createElement('button'); plus.textContent = '+';
      plus.onclick = function(){ C.cart.setQty(i.id, i.qty+1, i.color||null); render(); };
      qb.appendChild(minus); qb.appendChild(qv); qb.appendChild(plus);
      td2.appendChild(qb);

      var td3 = document.createElement('td'); td3.className = 'price-col'; td3.setAttribute('data-label','Harga');
      td3.style.textAlign = 'right'; td3.textContent = C.fmt(i.price) + ' IDR';

      var td4 = document.createElement('td'); td4.className = 'sub-col'; td4.setAttribute('data-label','Subtotal');
      td4.style.textAlign = 'right'; td4.textContent = C.fmt(i.sub) + ' IDR';

      tr.appendChild(td1); tr.appendChild(td2); tr.appendChild(td3); tr.appendChild(td4);
      tbody.appendChild(tr);
    });
    table.appendChild(tbody);

    var summary = document.createElement('div');
    summary.className = 'cart-summary';
    summary.innerHTML = '<div class="sub">Sub-total: <strong>'+C.fmt(C.cart.total())+' IDR</strong></div>'+
      '<div class="note">PPN dan Ongkir akan dihitung nanti</div>'+
      '<span class="btn-back">← Kembali Berbelanja</span>'+
      '<button class="btn-checkout">Check-out</button>';
    summary.querySelector('.btn-back').onclick = function(){ location.href='product.html'; };
    summary.querySelector('.btn-checkout').onclick = function(){ doCheckout(); };

    ct.innerHTML = '';
    ct.appendChild(table);
    ct.appendChild(summary);
  }

  window.doCheckout = function(){
    if(C.cart.count()===0){ alert('Keranjang masih kosong!'); return; }
    var user = (window.CZEN && window.CZEN.auth) ? window.CZEN.auth.getUser() : null;
    if(!user || window.CZEN.auth.isAdmin()){
      alert('Anda harus login terlebih dahulu untuk checkout.');
      location.href='login.html';
      return;
    }
    location.href='auth.html';
  };

  render();
})();
</script>
</body>
</html>
