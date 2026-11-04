<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>CZEN SHOP</title>
<link rel="stylesheet" href="{{ asset('style.css') }}">
<style>
  .product-card { cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
  .product-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); }
  .product-card a { text-decoration: none; color: inherit; display: block; }
  .footer-col ul li { cursor: pointer; }
  .footer-col ul li:hover { color: #56B280; }
  .btn { cursor: pointer; text-decoration: none; }
  .main-nav a { cursor: pointer; }
  .main-nav a:hover { color: #56B280; }
  .prod-heart { position: absolute; top: 10px; right: 10px; z-index: 6; background: rgba(255,255,255,0.94); border: 1px solid #eee; border-radius: 50%; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.12); }
  .prod-heart:hover { transform: scale(1.08); }
  .star-pick { cursor: pointer; transition: transform 0.1s; }
  .star-pick:hover { transform: scale(1.2); }
</style>
</head>
<body>

  <!-- HEADER -->
  <header class="site-header">
    <div class="logo">
      <img src="{{ asset('images/logo.png') }}" alt="CZEN SHOP" style="height:52px;width:auto;display:block;margin:0 auto 2px;">
      <span style="font-size:0.95rem;font-weight:700;letter-spacing:0.5px;">CZEN SHOP</span>
    </div>
    <nav class="main-nav">
      <a href="{{ url('product.html') }}">Produk</a>
      <a href="#tentang">Tentang</a>
      <a href="#hubungi">Hubungi Kami</a>
      <a href="{{ url('photobooth.html') }}">Photobooth</a>
    </nav>
    <div class="header-icons">
      <button aria-label="Akun" onclick="window.location.href='{{ url('login.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;">👤</button>
      <button aria-label="Keranjang" onclick="window.location.href='{{ url('cart.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;position:relative;">🛒<span class="cart-badge" style="position:absolute;top:-6px;right:-8px;background:#56B280;color:white;border-radius:50%;width:16px;height:16px;font-size:9px;display:flex;align-items:center;justify-content:center;">0</span></button>
    </div>
  </header>

  <!-- HERO -->
  <section class="hero" style="padding:0; min-height:0; background-image:url('{{ asset('images/bg-head.jpg') }}'); background-size:cover; background-position:center; background-repeat:no-repeat; display:flex; align-items:center; justify-content:center;">
    <div class="hero-card" style="margin:120px auto; max-width:560px;">
      <div class="hero-sprout">🌱</div>
      <h1>From timeless tiles to timeless memories.</h1>
      <p>Temukan koleksi keramik berkualitas dan abadikan setiap momen di photobooth yang dirancang dengan nuansa modern dan Instagramable</p>
      <a href="{{ url('product.html') }}" class="btn">Koleksi Kami</a>
    </div>
  </section>

  <!-- PRODUK -->
  <section class="section" id="produk">
    <div class="container">
      <div class="section-heading">
        <h2>Produk</h2>
        <p>Order it for you or for your beloved ones</p>
      </div>

      <div class="product-grid" id="homeProductGrid">
        @foreach($products->take(8) as $p)
        <div class="product-card" style="position:relative;">
          <a href="{{ url('detail_product.html?id='.$p->id.'&product='.urlencode($p->name)) }}" style="text-decoration:none;color:inherit;display:block;">
            <div class="product-thumb">
              <img src="{{ $p->thumbnail_url }}" class="product-thumb-img" alt="{{ $p->name }}" loading="lazy">
            </div>
            <div class="product-info">
              <h3>{{ $p->name }}</h3>
              <div class="product-price">{{ number_format($p->price, 0, ',', '.') }} IDR</div>
            </div>
          </a>
          <button class="prod-heart" data-id="{{ $p->id }}" title="Simpan ke wishlist">🤍</button>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="features" id="tentang">
    <div class="container features-inner">
      <div class="features-text">
        <h2>New Features<br>Only One at<br>CZENSHOP</h2>
        <p class="features-tagline">Buat Momen yang tak terlupakan bersama Czen</p>
        <ul class="features-list">
          <li><span class="check">✓</span> Buat Momen Bersama CZEN</li>
          <li><span class="check">✓</span> Buat Photo Frame mu sendiri</li>
          <li><span class="check">✓</span> Kreativitaskan imajinasi</li>
          <li><span class="check">✓</span> Banyak pilihan dan event template</li>
        </ul>
        <button class="btn" onclick="window.location.href='{{ url('photobooth.html') }}'">Lebih Lanjut</button>
      </div>

      <div class="features-image">
        <div class="mock-strip">
          <div class="panel panel-dark">
            <div class="strip-label">9th Anniversary NCT127</div>
            <div class="photo-slot">photo</div>
            <div class="photo-slot">photo</div>
            <div class="big-label">ON THE<br>127 BEAT</div>
            <div class="photo-slot">photo</div>
          </div>
          <div class="panel panel-light">
            <div class="photo-slot light">photo</div>
            <div class="photo-slot light">photo</div>
            <div class="photo-slot light">photo</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section class="testimonials">
    <div class="container">
      <div class="section-heading">
        <h2>Testimonials</h2>
        <p>Beberapa Testimoni Pelanggan Kami</p>
      </div>

      <div class="testi-grid" id="testiGrid">
        @foreach($reviews as $r)
        <div class="testi-card dynamic">
          <div class="testi-avatar" style="background:#56B280;">{{ strtoupper(substr($r->name, 0, 1)) }}</div>
          <div class="testi-stars">
            @for($i = 0; $i < 5; $i++)
              @if($i < $r->rating)★@else<span class="empty">★</span>@endif
            @endfor
          </div>
          <div class="testi-quote">&ldquo;{{ $r->text }}&rdquo;</div>
          <div class="testi-name">{{ $r->name }}</div>
        </div>
        @endforeach
      </div>

      <div style="text-align:center;margin-top:40px;">
        <button id="btnReview" class="btn" onclick="toggleReviewForm()">✍️ Tulis Ulasan</button>
      </div>
      <div id="reviewForm" style="display:none;max-width:560px;margin:24px auto 0;background:#fff;border-radius:12px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:left;">
        <h3 style="font-family:Poppins;color:#16213e;margin-bottom:6px;">Berikan Ulasan</h3>
        <p style="font-family:Roboto;font-size:0.85rem;color:#888;margin-bottom:14px;">Ulasanmu akan tampil di bagian testimonials ini.</p>
        <div id="starRow" style="font-size:1.7rem;margin-bottom:12px;cursor:pointer;color:#d8e6dc;user-select:none;"></div>
        <textarea id="reviewText" rows="3" placeholder="Tulis pengalamanmu di CZEN SHOP..." style="width:100%;padding:12px 14px;border:1.5px solid #e0e0e0;border-radius:8px;font-family:Roboto;font-size:0.95rem;box-sizing:border-box;"></textarea>
        <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:14px;">
          <button class="btn" style="background:#eee;color:#555;" onclick="toggleReviewForm()">Batal</button>
          <button class="btn" onclick="submitReview()">Kirim Ulasan</button>
        </div>
        <div id="reviewMsg" style="font-family:Roboto;font-size:0.85rem;margin-top:10px;color:#56B280;"></div>
      </div>
    </div>
  </section>

  <!-- POPULAR -->
  <section class="section">
    <div class="container">
      <div class="section-heading">
        <h2>Popular</h2>
        <p>Produk Terpopuler kami</p>
      </div>

      <div class="product-grid" id="homePopularGrid">
        @foreach($popular as $p)
        <div class="product-card" style="position:relative;">
          <a href="{{ url('detail_product.html?id='.$p->id.'&product='.urlencode($p->name)) }}" style="text-decoration:none;color:inherit;display:block;">
            <div class="product-thumb">
              <img src="{{ $p->thumbnail_url }}" class="product-thumb-img" alt="{{ $p->name }}" loading="lazy">
            </div>
            <div class="product-info">
              <h3>{{ $p->name }}</h3>
              <div class="product-price">{{ number_format($p->price, 0, ',', '.') }} IDR</div>
              <div style="font-size:0.72rem;color:#999;font-family:Roboto;margin-top:3px;">🔥 Terjual: {{ $p->total_sold }}</div>
            </div>
          </a>
          <button class="prod-heart" data-id="{{ $p->id }}" title="Simpan ke wishlist">🤍</button>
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
            <li onclick="window.location.href='{{ url('product.html') }}'">New season</li>
            <li onclick="window.location.href='{{ url('product.html') }}'">Most searched</li>
            <li onclick="window.location.href='{{ url('product.html') }}'">Most selled</li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>About</h4>
          <ul>
            <li>Help</li>
            <li onclick="window.location.href='{{ url('shipping.html') }}'">Shipping</li>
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

  function esc(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }

  // ── Wishlist ─────────────────────────────
  function wishEmail(){
    var u = A.getUser();
    return (u && !A.isAdmin()) ? u.email : '';
  }
  function toggleWish(id, btn){
    var u = A.getUser();
    if(!u || A.isAdmin()){ location.href='login.html'; return; }
    C._wishlist.toggle(u.email, id);
    if(btn) updateHeart(btn, id);
  }
  function updateHeart(btn, id){
    var on = C._wishlist.has(wishEmail(), id);
    btn.textContent = on ? '❤️' : '🤍';
  }

  function attachHearts(container){
    container.querySelectorAll('.prod-heart').forEach(function(btn){
      var id = parseInt(btn.getAttribute('data-id'), 10);
      updateHeart(btn, id);
      btn.onclick = function(e){
        e.stopPropagation();
        toggleWish(id, btn);
      };
    });
  }

  attachHearts(document);

  // ── Testimonials (rating & ulasan user) ──
  var reviewRating = 0;

  function buildStars(){
    var row = document.getElementById('starRow');
    if(!row) return;
    row.innerHTML = '';
    for(var i=1;i<=5;i++){
      var s = document.createElement('span');
      s.textContent = '★';
      s.className = 'star-pick';
      s.setAttribute('data-v', i);
      s.style.color = i <= reviewRating ? '#56B280' : '#d8e6dc';
      s.onclick = function(){ reviewRating = parseInt(this.getAttribute('data-v'), 10); buildStars(); };
      row.appendChild(s);
    }
  }

  window.toggleReviewForm = function(){
    var f = document.getElementById('reviewForm');
    var show = f.style.display === 'none';
    f.style.display = show ? '' : 'none';
    if(show) buildStars();
  };

  window.submitReview = function(){
    var u = A.getUser();
    if(!u || A.isAdmin()){ location.href='login.html'; return; }
    var text = document.getElementById('reviewText').value.trim();
    if(reviewRating < 1){ alert('Pilih rating bintang dulu.'); return; }
    if(!text){ alert('Tulis ulasanmu dulu.'); return; }
    
    // Save to Laravel backend + client CZEN
    C._reviews.add({ name: u.name || u.email, email: u.email, rating: reviewRating, text: text }, function(res){
      document.getElementById('reviewText').value = '';
      reviewRating = 0;
      document.getElementById('reviewMsg').textContent = 'Terima kasih! Ulasanmu sudah tampil di testimonials.';
      buildStars();
      setTimeout(function(){ location.reload(); }, 900);
    });
  };
})();
</script>

</body>
</html>
