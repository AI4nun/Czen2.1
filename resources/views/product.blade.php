<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>CZEN SHOP - Produk</title>
<link rel="stylesheet" href="{{ asset('style.css') }}">
<style>
  .product-thumb-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
  }
  .product-card {
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
  }
  .product-card a {
    text-decoration: none;
    color: inherit;
    display: block;
  }
  .discovery-section {
    background: #f9fafb;
    border-bottom: 1px solid #eee;
  }
  .breadcrumb {
    padding: 16px 0;
    font-size: 0.9rem;
    color: #666;
  }
  .breadcrumb a {
    color: #56B280;
    text-decoration: none;
    cursor: pointer;
  }
  .breadcrumb a:hover {
    text-decoration: underline;
  }
  .breadcrumb span {
    margin: 0 6px;
  }
  .category-title {
    text-align: center;
    margin: 10px 0 40px;
  }
  .category-title h1 {
    font-size: 2.2rem;
    font-weight: 700;
    color: #16213e;
  }
  .product-name {
    font-size: 0.9rem;
    font-weight: 600;
    color: #1c1c1c;
    margin-bottom: 6px;
    line-height: 1.3;
  }
  .prod-heart { position: absolute; top: 10px; right: 10px; z-index: 6; background: rgba(255,255,255,0.94); border: 1px solid #eee; border-radius: 50%; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.12); }
  .prod-heart:hover { transform: scale(1.08); }
</style>
</head>
<body>

  <!-- HEADER -->
  <header class="site-header">
    <a href="{{ url('home.html') }}" class="logo" style="text-decoration:none;color:inherit;"><img src="{{ asset('images/logo.png') }}" alt="CZEN SHOP" style="height:52px;width:auto;display:block;margin:0 auto 2px;"><span style="font-size:0.95rem;font-weight:700;letter-spacing:0.5px;display:block;text-align:center;">CZEN SHOP</span></a>
    <nav class="main-nav">
      <a href="{{ url('product.html') }}" style="color:#56B280;font-weight:600;">Produk</a>
      <a href="{{ url('home.html#tentang') }}">Tentang</a>
      <a href="{{ url('home.html#hubungi') }}">Hubungi Kami</a>
      <a href="{{ url('photobooth.html') }}">Photobooth</a>
    </nav>
    <div class="header-icons">
      <button aria-label="Akun" onclick="window.location.href='{{ url('login.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;">👤</button>
      <button aria-label="Keranjang" onclick="window.location.href='{{ url('cart.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;position:relative;">🛒<span class="cart-badge" style="position:absolute;top:-6px;right:-8px;background:#56B280;color:white;border-radius:50%;width:16px;height:16px;font-size:9px;display:flex;align-items:center;justify-content:center;">0</span></button>
    </div>
  </header>

  <!-- PRODUCT LISTING -->
  <section class="section" style="padding-top:40px;">
    <div class="container">
      <div class="breadcrumb">
        <a href="{{ url('home.html') }}">Home</a><span>›</span><strong>Discovery</strong>
      </div>
      <!-- Filter bar -->
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:20px;">
        <input type="text" id="prodFilter" placeholder="🔍 Cari produk..." style="flex:1;max-width:300px;padding:10px 16px;border:1.5px solid #e0e0e0;border-radius:8px;font-size:0.9rem;font-family:Roboto;" oninput="filterProducts()">
        <select id="priceSort" onchange="filterProducts()" style="padding:10px 14px;border:1.5px solid #e0e0e0;border-radius:8px;font-size:0.9rem;font-family:Roboto;color:#555;cursor:pointer;">
          <option value="">Semua Harga</option>
          <option value="low">Harga: Rendah → Tinggi</option>
          <option value="high">Harga: Tinggi → Rendah</option>
        </select>
        <button onclick="resetFilter()" style="padding:10px 18px;background:#f0f0f0;border:none;border-radius:8px;font-size:0.85rem;cursor:pointer;font-family:Roboto;color:#555;">🔄 Reset</button>
      </div>
      <div class="category-title">
        <h1>Semua Produk</h1>
        <p>Jelajahi koleksi keramik foto kami</p>
      </div>

      <div class="product-grid" id="productGrid">
        @foreach($products as $p)
        <div class="product-card" style="position:relative;">
          <a href="{{ url('detail_product.html?id='.$p->id.'&product='.urlencode($p->name)) }}">
            <div class="product-thumb" style="padding:0;height:200px;background:#f7f8fa;">
              <img src="{{ $p->thumbnail_url }}" alt="{{ $p->name }}" class="product-thumb-img" loading="lazy">
            </div>
            <div class="product-info">
              <div class="product-name">{{ $p->name }}</div>
              <div class="product-price">{{ number_format($p->price, 0, ',', '.') }} IDR</div>
              <div style="font-size:0.72rem;color:#888;font-family:Roboto;margin-top:3px;">
                @if($p->total_stock === null)
                  Stok: Tersedia
                @elseif($p->total_stock <= 0)
                  Stok: Habis
                @else
                  Stok: {{ $p->total_stock }}
                @endif
                • Terjual: {{ $p->total_sold }}
              </div>
            </div>
          </a>
          <button type="button" class="prod-heart" data-id="{{ $p->id }}" title="Simpan ke wishlist">🤍</button>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="site-footer" id="hubungi">
    <div class="container">
      <div class="footer-top">
        <div class="footer-brand">
          <div class="footer-logo">
            <img src="{{ asset('images/logo.png') }}" alt="CZEN SHOP" style="height:32px;width:auto;vertical-align:middle;">
            <span>CZEN SHOP</span>
          </div>
          <p>Hadir sebagai tempat yang menggabungkan inspirasi desain keramik berkualitas dengan sudut photobooth estetik.</p>
        </div>
        <div class="footer-col">
          <h4>Discovery</h4>
          <ul>
            <li><a href="{{ url('product.html') }}" style="cursor:pointer;color:inherit;">New season</a></li>
            <li><a href="{{ url('product.html') }}" style="cursor:pointer;color:inherit;">Most searched</a></li>
            <li><a href="{{ url('product.html') }}" style="cursor:pointer;color:inherit;">Most selled</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>About</h4>
          <ul>
            <li>Help</li>
            <li><a href="{{ url('shipping.html') }}" style="cursor:pointer;color:inherit;">Shipping</a></li>
            <li>Affiliate</li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Info</h4>
          <ul>
            <li>Contact us</li>
            <li><a href="https://www.instagram.com/czen2020_shop/" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:none;">Instagram</a></li>
            <li>Privacy Policies</li>
            <li>Terms &amp; Conditions</li>
          </ul>
        </div>
      </div>
      <div class="footer-address">Ngantang, Kabupaten Malang</div>
      <div class="footer-bottom">
        <span>©CzenShop2020 All Rights Reserved.</span>
        <span>Designed by AINUN</span>
      </div>
    </div>
  </footer>

  <script src="{{ asset('js/database.js') }}"></script>
  <script src="{{ asset('js/app.js') }}"></script>
  <script>
    (function(){
      var C = window.CZEN;
      var A = C.auth;
      var products = C.products;
      var grid = document.getElementById('productGrid');

      function wishEmail(){
        var u = A.getUser();
        return (u && !A.isAdmin()) ? u.email : '';
      }
      function toggleWish(id, btn){
        var u = A.getUser();
        if(!u || A.isAdmin()){ location.href='login.html'; return; }
        C._wishlist.toggle(u.email, id);
        updateHeart(btn, id);
      }
      function updateHeart(btn, id){
        btn.textContent = C._wishlist.has(wishEmail(), id) ? '❤️' : '🤍';
      }

      function attachWishlistHandlers(){
        document.querySelectorAll('.prod-heart').forEach(function(heart){
          var id = parseInt(heart.getAttribute('data-id'), 10);
          updateHeart(heart, id);
          heart.onclick = function(e){
            e.stopPropagation();
            toggleWish(id, heart);
          };
        });
      }

      function renderAll(prods) {
        grid.innerHTML = '';
        prods.forEach(function(p) {
          var imgSrc = C.thumb(p);
          var name = p.name;
          var price = C.fmt(p.price||10000);
          var st = C.stockTotal(p);
          var stTxt = (st === null || st === undefined) ? 'Stok: Tersedia' : (st <= 0 ? 'Stok: Habis' : 'Stok: '+st);
          var sold = C.soldTotal(p);
          var card = document.createElement('div');
          card.className = 'product-card';
          card.style.position = 'relative';
          card.innerHTML = 
            '<a href="detail_product.html?id='+p.id+'&product='+encodeURIComponent(name)+'">'+
              '<div class="product-thumb" style="padding:0;height:200px;background:#f7f8fa;">'+
                '<img src="'+imgSrc+'" alt="'+name+'" class="product-thumb-img" loading="lazy">'+
              '</div>'+
              '<div class="product-info">'+
                '<div class="product-name">'+name+'</div>'+
                '<div class="product-price">'+price+' IDR</div>'+
                '<div style="font-size:0.72rem;color:#888;font-family:Roboto;margin-top:3px;">'+stTxt+' • Terjual: '+sold+'</div>'+
              '</div>'+
            '</a>';
          var heart = document.createElement('button');
          heart.type = 'button';
          heart.className = 'prod-heart';
          heart.setAttribute('data-id', p.id);
          heart.textContent = '🤍';
          heart.title = 'Simpan ke wishlist';
          heart.onclick = function(e){
            e.stopPropagation();
            toggleWish(p.id, heart);
          };
          card.appendChild(heart);
          grid.appendChild(card);
          updateHeart(heart, p.id);
        });
      }

      window.filterProducts = function() {
        var q = (document.getElementById('prodFilter').value||'').toLowerCase();
        var sort = document.getElementById('priceSort').value;
        var prodsList = (C.products && C.products.length) ? C.products : products;
        var filtered = prodsList.filter(function(p){ return p.name.toLowerCase().indexOf(q) > -1; });
        if (sort === 'low') filtered.sort(function(a,b){ return (a.price||0) - (b.price||0); });
        else if (sort === 'high') filtered.sort(function(a,b){ return (b.price||0) - (a.price||0); });
        renderAll(filtered);
      };

      window.resetFilter = function() {
        document.getElementById('prodFilter').value = '';
        document.getElementById('priceSort').value = '';
        renderAll(C.products || products);
      };

      attachWishlistHandlers();
    })();
  </script>

</body>
</html>
