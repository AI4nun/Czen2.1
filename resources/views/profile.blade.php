<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>CZEN SHOP - Profil & Pesanan Saya</title>
<link rel="stylesheet" href="{{ asset('style.css') }}">
<style>
  .prof-page { min-height:100vh; display:flex; flex-direction:column; background:#f9fafb; }
  .prof-body { flex:1; max-width:960px; margin:0 auto; padding:40px 20px 60px; width:100%; box-sizing:border-box; }
  .prof-header { background:white; border-radius:12px; padding:32px; box-shadow:0 2px 12px rgba(0,0,0,0.05); margin-bottom:20px; display:flex; align-items:center; gap:20px; }
  .prof-avatar { width:72px; height:72px; border-radius:50%; background:#56B280; display:flex; align-items:center; justify-content:center; color:white; font-size:2rem; font-weight:700; flex-shrink:0; overflow:hidden; }
  .prof-avatar img { width:100%; height:100%; object-fit:cover; }
  .prof-info { flex:1; font-family:Roboto; }
  .prof-info .name { font-size:1.2rem; font-weight:700; color:#16213e; }
  .prof-info .email { font-size:0.9rem; color:#6b6b6b; margin-top:2px; }
  .prof-info .actions { margin-top:12px; display:flex; gap:8px; flex-wrap:wrap; }
  .btn-sm { padding:8px 18px; border-radius:6px; font-size:0.85rem; font-weight:600; cursor:pointer; font-family:Roboto; border:none; display:inline-flex; align-items:center; gap:6px; }
  .btn-green { background:#56B280; color:white; }
  .btn-green:hover { background:#479f80; }
  .btn-outline { background:white; border:2px solid #56B280; color:#56B280; }
  .btn-outline:hover { background:#f0faf5; }
  .btn-red { background:#e74c3c; color:white; }
  .btn-red:hover { background:#c0392b; }

  .prof-tabs { display:flex; gap:4px; margin-bottom:16px; background:white; border-radius:8px; padding:4px; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
  .prof-tab { padding:10px 20px; border:none; background:none; border-radius:6px; font-family:Roboto; font-weight:600; font-size:0.9rem; cursor:pointer; color:#6b6b6b; transition:all 0.2s; }
  .prof-tab.active { background:#56B280; color:white; }
  .prof-tab:hover:not(.active) { background:#f0faf5; color:#56B280; }

  .order-card { background:white; border-radius:10px; padding:20px 24px; margin-bottom:12px; box-shadow:0 1px 8px rgba(0,0,0,0.04); border-left:4px solid #56B280; }
  .order-card .ord-header { display:flex; justify-content:space-between; align-items:start; margin-bottom:10px; flex-wrap:wrap; gap:8px; }
  .order-card .ord-id { font-family:Roboto; font-weight:700; font-size:0.95rem; color:#16213e; }
  .order-card .ord-date { font-family:Roboto; font-size:0.8rem; color:#888; }
  .order-card .ord-items { font-family:Roboto; font-size:0.85rem; color:#555; line-height:1.6; }
  .order-card .ord-footer { display:flex; justify-content:space-between; align-items:center; margin-top:12px; flex-wrap:wrap; gap:8px; }
  .order-card .ord-total { font-family:Roboto; font-weight:700; font-size:1rem; color:#16213e; }
  .badge { padding:4px 12px; border-radius:12px; font-size:0.75rem; font-weight:600; font-family:Roboto; }
  .badge-pending { background:#fef9e7; color:#b7950b; }
  .badge-paid { background:#e8f8f0; color:#56B280; }
  .badge-shipped { background:#e8f0fe; color:#2b6cb0; }
  .badge-delivered { background:#e8f8f0; color:#1a7a3a; }
  .badge-cancelled { background:#fef0f0; color:#e74c3c; }

  .empty-state { text-align:center; padding:60px 20px; background:white; border-radius:10px; }
  .empty-state .icon { font-size:4rem; margin-bottom:12px; }
  .empty-state h3 { font-family:Poppins; font-size:1.2rem; color:#16213e; margin-bottom:6px; }
  .empty-state p { font-family:Roboto; font-size:0.9rem; color:#888; margin-bottom:20px; }
  .info-card { background:white; border-radius:10px; padding:24px; box-shadow:0 1px 8px rgba(0,0,0,0.04); }
  .info-row { display:flex; justify-content:space-between; padding:12px 0; border-bottom:1px solid #eee; font-family:Roboto; font-size:0.9rem; }
  .info-row:last-child { border-bottom:none; }
  .info-row .lbl { color:#6b6b6b; }
  .info-row .val { color:#272727; font-weight:500; }
  .edit-btn { padding:6px 14px; background:#f0faf5; border:1px solid #56B280; color:#56B280; border-radius:6px; font-size:0.8rem; cursor:pointer; font-family:Roboto; font-weight:600; }
  .edit-btn:hover { background:#56B280; color:white; }
  .edit-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:1000; align-items:center; justify-content:center; }
  .edit-overlay.show { display:flex; }
  .edit-box { background:white; border-radius:14px; padding:32px; width:100%; max-width:440px; box-shadow:0 8px 40px rgba(0,0,0,0.15); }
  .edit-box h3 { font-family:Poppins; font-size:1.2rem; font-weight:700; color:#16213e; margin-bottom:16px; }
  .edit-box label { display:block; font-size:0.85rem; font-weight:600; color:#272727; margin-bottom:4px; font-family:Roboto; }
  .edit-box input, .edit-box textarea { width:100%; padding:12px 14px; border:1.5px solid #e0e0e0; border-radius:8px; font-size:0.95rem; margin-bottom:14px; box-sizing:border-box; font-family:'Alegreya Sans',sans-serif; }
  .edit-box .btn-row { display:flex; gap:8px; justify-content:flex-end; margin-top:8px; }
  .photo-upload { display:flex; align-items:center; gap:12px; margin-bottom:14px; }
  .photo-upload .preview { width:56px; height:56px; border-radius:50%; background:#f0f0f0; display:flex; align-items:center; justify-content:center; overflow:hidden; flex-shrink:0; }
  .photo-upload .preview img { width:100%; height:100%; object-fit:cover; }
  @media(max-width:600px){ .prof-header{flex-direction:column;text-align:center;} }
</style>
</head>
<body class="prof-page">

<header class="site-header">
  <a href="{{ url('home.html') }}" class="logo" style="text-decoration:none;color:inherit;">
    <img src="{{ asset('images/logo.png') }}" alt="CZEN SHOP" style="height:52px;width:auto;display:block;margin:0 auto 2px;"><span style="font-size:0.95rem;font-weight:700;letter-spacing:0.5px;display:block;text-align:center;">CZEN SHOP</span>
  </a>
  <nav class="main-nav">
    <a href="{{ url('product.html') }}">Produk</a><a href="{{ url('home.html#tentang') }}">Tentang</a><a href="{{ url('home.html#hubungi') }}">Hubungi Kami</a><a href="{{ url('photobooth.html') }}">Photobooth</a>
  </nav>
  <div class="header-icons">
    <button aria-label="Akun" onclick="location.href='{{ url('profile.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;">👤</button>
    <button aria-label="Keranjang" onclick="location.href='{{ url('cart.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;position:relative;">🛒<span class="cart-badge" style="position:absolute;top:-6px;right:-8px;background:#56B280;color:white;border-radius:50%;width:16px;height:16px;font-size:9px;display:flex;align-items:center;justify-content:center;">0</span></button>
  </div>
</header>

<div class="prof-body">
  <div class="prof-header">
    <div class="prof-avatar" id="profAvatar">
      @if($user->picture)
        <img src="{{ $user->picture }}" alt="Profile Picture">
      @else
        {{ strtoupper(substr($user->name ?: $user->email, 0, 1)) }}
      @endif
    </div>
    <div class="prof-info">
      <div class="name" id="profName">{{ $user->name ?: $user->email }}</div>
      <div class="email" id="profEmail">{{ $user->email }}</div>
      <div class="actions">
        <button class="btn-sm btn-green" onclick="location.href='{{ url('cart.html') }}'">🛒 Keranjang</button>
        <button class="btn-sm btn-outline" onclick="location.href='{{ url('product.html') }}'">🛍 Belanja</button>
        <button class="edit-btn" onclick="openEditProfile()">✏️ Edit Profil</button>
        <button class="btn-sm btn-red" onclick="doLogout()">Keluar</button>
      </div>
    </div>
  </div>

  <div class="prof-tabs">
    <button class="prof-tab active" onclick="openProfTab('orders',this)">📋 Pesanan Saya</button>
    <button class="prof-tab" onclick="openProfTab('wishlist',this)">❤️ Wishlist</button>
    <button class="prof-tab" onclick="openProfTab('reviews',this)">⭐ Ulasan Saya</button>
    <button class="prof-tab" onclick="openProfTab('info',this)">ℹ️ Info Akun</button>
  </div>

  <div id="tab-orders">
    <div id="orderList">
      @if($orders->count() == 0)
        <div class="empty-state">
          <div class="icon">📦</div>
          <h3>Belum ada pesanan</h3>
          <p>Pesanan Anda akan muncul di sini setelah checkout.</p>
          <a href="{{ url('product.html') }}" class="btn-sm btn-green">Mulai Belanja</a>
        </div>
      @else
        @foreach($orders as $o)
        <div class="order-card">
          <div class="ord-header">
            <span class="ord-id">{{ $o->id }}</span>
            <span class="badge badge-{{ strtolower($o->status) }}">{{ $o->status }}</span>
          </div>
          <div class="ord-items">
            @if(is_array($o->items))
              @foreach($o->items as $i)
                {{ $i['name'] ?? 'Produk' }} (x{{ $i['qty'] ?? 1 }}){{ !$loop->last ? ', ' : '' }}
              @endforeach
            @else
              -
            @endif
          </div>
          <div class="ord-footer">
            <span class="ord-date">{{ $o->created_at->format('d M Y, H:i') }}</span>
            <span class="ord-total">{{ number_format($o->total, 0, ',', '.') }} IDR</span>
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>

  <div id="tab-wishlist" style="display:none;">
    <div id="wishlistList"></div>
  </div>

  <div id="tab-reviews" style="display:none;">
    <div class="info-card" style="margin-bottom:20px;">
      <h3 style="font-family:Poppins;color:#16213e;margin-bottom:6px;">Tulis Ulasan</h3>
      <p style="font-family:Roboto;font-size:0.85rem;color:#888;margin-bottom:12px;">Rating & ulasanmu akan tampil di bagian Testimonials halaman Home.</p>
      <div id="starRow" style="font-size:1.7rem;margin-bottom:10px;cursor:pointer;color:#d8e6dc;user-select:none;"></div>
      <textarea id="reviewText" rows="3" placeholder="Bagikan pengalamanmu..." style="width:100%;padding:12px 14px;border:1.5px solid #e0e0e0;border-radius:8px;font-family:Roboto;font-size:0.95rem;box-sizing:border-box;"></textarea>
      <div style="display:flex;justify-content:flex-end;margin-top:12px;">
        <button class="btn-sm btn-green" onclick="submitMyReview()">Kirim Ulasan</button>
      </div>
      <div id="reviewMsg" style="font-family:Roboto;font-size:0.85rem;margin-top:10px;color:#56B280;"></div>
    </div>
    <div id="myReviewList"></div>
  </div>

  <div id="tab-info" style="display:none;">
    <div class="info-card">
      <div class="info-row"><span class="lbl">Nama</span><span class="val" id="infoName">{{ $user->name ?: '-' }}</span></div>
      <div class="info-row"><span class="lbl">Email</span><span class="val" id="infoEmail">{{ $user->email ?: '-' }}</span></div>
      <div class="info-row"><span class="lbl">Nomor HP</span><span class="val" id="infoPhone">{{ $user->phone ?: '-' }}</span></div>
      <div class="info-row"><span class="lbl">Status</span><span class="val" style="color:#56B280;">Aktif</span></div>
      <div class="info-row"><span class="lbl">Bergabung</span><span class="val" id="infoJoin">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span></div>
      <div class="info-row"><span class="lbl">Alamat</span><span class="val" id="infoAddress">{{ $user->address ?: '-' }}</span></div>
      <div class="info-row"><span class="lbl">Total Pesanan</span><span class="val" id="infoOrders">{{ $orders->count() }}</span></div>
    </div>
  </div>
</div>

<!-- Edit Profile Modal -->
<div class="edit-overlay" id="editOverlay">
  <div class="edit-box">
    <h3>Edit Profil</h3>
    <label>Foto Profil</label>
    <div class="photo-upload">
      <div class="preview" id="editPhotoPreview">
        @if($user->picture)
          <img src="{{ $user->picture }}" alt="">
        @else
          <span id="editPhotoInitial" style="font-size:1.5rem;font-weight:700;color:#56B280;">{{ strtoupper(substr($user->name ?: 'U', 0, 1)) }}</span>
        @endif
      </div>
      <div>
        <label class="btn-sm btn-outline" style="cursor:pointer;display:inline-block;margin-bottom:4px;">
          Pilih Foto
          <input type="file" accept="image/*" style="display:none;" onchange="handlePhotoUpload(this)">
        </label>
        <button type="button" class="btn-sm btn-red" onclick="removePhoto()" style="padding:6px 12px;font-size:0.75rem;">Hapus</button>
      </div>
    </div>
    <label>Nama Lengkap</label>
    <input type="text" id="editName" value="{{ $user->name }}">
    <label>Nomor Telepon</label>
    <input type="text" id="editPhone" value="{{ $user->phone }}" placeholder="08xxxxxxxxxx">
    <label>Alamat Lengkap</label>
    <textarea id="editAddress" rows="2" placeholder="Alamat rumah...">{{ $user->address }}</textarea>
    <div class="btn-row">
      <button class="btn-sm btn-outline" onclick="closeEditProfile()">Batal</button>
      <button class="btn-sm btn-green" onclick="saveProfile()">Simpan</button>
    </div>
  </div>
</div>

<footer class="site-footer"><div class="container">
  <div class="footer-top">
    <div class="footer-brand"><div class="footer-logo"><img src="{{ asset('images/logo.png') }}" alt="CZEN SHOP" style="height:26px;width:auto;vertical-align:middle;"><span>CZEN SHOP</span></div><p>Hadir sebagai tempat yang menggabungkan inspirasi desain keramik berkualitas dengan sudut photobooth estetik.</p></div>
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
  var A = C.auth;
  var user = A.getUser() || {!! json_encode($user) !!};

  window.openProfTab = function(tab, btn){
    document.querySelectorAll('.prof-tab').forEach(function(b){b.classList.remove('active');});
    btn.classList.add('active');
    ['orders','wishlist','reviews','info'].forEach(function(t){
      document.getElementById('tab-'+t).style.display = tab===t?'':'none';
    });
    if(tab==='wishlist') renderWishlist();
    if(tab==='reviews'){ buildMyStars(); renderMyReviews(); }
  };

  // ── Wishlist ──
  function renderWishlist(){
    var list = C._wishlist.list(user.email);
    var el = document.getElementById('wishlistList');
    var h = '';
    if(!list.length){
      h = '<div class="empty-state"><div class="icon">🤍</div><h3>Wishlist kosong</h3><p>Simpan produk favoritmu dengan klik ikon ❤️ di halaman produk.</p><a href="product.html" class="btn-sm btn-green">Lihat Produk</a></div>';
    } else {
      list.forEach(function(id){
        var p = C.find(id);
        if(!p) return;
        var src = C.thumb(p);
        h += '<div class="order-card" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">'+
          '<img src="'+src+'" style="width:70px;height:56px;object-fit:cover;border-radius:6px;">'+
          '<div style="flex:1;min-width:140px;"><div style="font-weight:700;font-family:Roboto;">'+p.name+'</div><div style="color:#56B280;font-weight:600;font-family:Roboto;">'+C.fmt(p.price)+' IDR</div></div>'+
          '<div style="display:flex;gap:8px;">'+
            '<button class="btn-sm btn-green" onclick="wishView('+p.id+')">🛒 Lihat</button>'+
            '<button class="btn-sm btn-red" onclick="wishRemove('+p.id+')">Hapus</button>'+
          '</div></div>';
      });
    }
    el.innerHTML = h;
  }
  window.wishView = function(id){
    var p = C.find(id);
    if(!p) return;
    location.href = 'detail_product.html?id='+p.id+'&product='+encodeURIComponent(p.name);
  };
  window.wishRemove = function(id){
    C._wishlist.remove(user.email, id);
    renderWishlist();
  };

  // ── Reviews ──
  var myRating = 0;
  function buildMyStars(){
    var row = document.getElementById('starRow');
    if(!row) return;
    row.innerHTML = '';
    for(var i=1;i<=5;i++){
      var s = document.createElement('span');
      s.textContent = '★';
      s.className = 'star-pick';
      s.setAttribute('data-v', i);
      s.style.cursor = 'pointer';
      s.style.color = i <= myRating ? '#56B280' : '#d8e6dc';
      s.onclick = function(){ myRating = parseInt(this.getAttribute('data-v'), 10); buildMyStars(); };
      row.appendChild(s);
    }
  }
  window.submitMyReview = function(){
    var text = document.getElementById('reviewText').value.trim();
    if(myRating < 1){ alert('Pilih rating bintang dulu.'); return; }
    if(!text){ alert('Tulis ulasanmu dulu.'); return; }
    C._reviews.add({ name: user.name || user.email, email: user.email, rating: myRating, text: text }, function(){
      document.getElementById('reviewText').value = '';
      myRating = 0;
      buildMyStars();
      document.getElementById('reviewMsg').textContent = 'Ulasan terkirim! Sudah tampil di halaman Home.';
      renderMyReviews();
    });
  };
  function renderMyReviews(){
    var list = C._reviews.list().filter(function(r){ return r.email === user.email; });
    var el = document.getElementById('myReviewList');
    var h = '';
    if(!list.length){
      h = '<div class="empty-state"><div class="icon">⭐</div><h3>Belum ada ulasan</h3><p>Ulasanmu akan tampil di sini dan di bagian Testimonials halaman Home.</p></div>';
    } else {
      list.forEach(function(r){
        var rating = Math.max(0, Math.min(5, parseInt(r.rating, 10) || 0));
        var stars = '';
        for(var i=0;i<5;i++){ stars += i < rating ? '★' : '<span style="color:#d8e6dc;">★</span>'; }
        h += '<div class="order-card">'+
          '<div style="display:flex;justify-content:space-between;align-items:center;">'+
            '<div style="color:#56B280;font-size:1.2rem;">'+stars+'</div>'+
            '<button class="btn-sm btn-red" onclick="delMyReview(\''+r.id+'\')">Hapus</button>'+
          '</div>'+
          '<div style="font-family:Roboto;margin-top:8px;color:#272727;">'+r.text+'</div>'+
          '<div style="font-size:0.8rem;color:#888;margin-top:6px;">'+C.fmtDate(r.date)+'</div>'+
        '</div>';
      });
    }
    el.innerHTML = h;
  }
  window.delMyReview = function(id){
    if(confirm('Hapus ulasan ini?')){ C._reviews.remove(id, function(){ renderMyReviews(); }); }
  };

  // ── Edit Profile ──
  var tempPhoto = null;
  window.openEditProfile = function(){
    document.getElementById('editOverlay').classList.add('show');
    document.getElementById('editName').value = user.name || '';
    document.getElementById('editAddress').value = user.address || '';
    document.getElementById('editPhone').value = user.phone || '';
  };
  window.closeEditProfile = function(){ document.getElementById('editOverlay').classList.remove('show'); };
  window.handlePhotoUpload = function(input){
    var file = input.files[0]; if(!file) return;
    C.compressImage(file, { maxDim: 512, quality: 0.85 }, function(dataUrl){
      if(!dataUrl){ alert('Gagal membaca gambar.'); return; }
      tempPhoto = dataUrl;
      document.getElementById('editPhotoPreview').innerHTML = '<img src="'+dataUrl+'">';
    });
  };
  window.removePhoto = function(){
    tempPhoto = null;
    user.picture = null;
    document.getElementById('editPhotoPreview').innerHTML = '<span id="editPhotoInitial" style="font-size:1.5rem;font-weight:700;color:#56B280;">'+((user.name||'U').charAt(0).toUpperCase())+'</span>';
  };
  window.saveProfile = function(){
    var name = document.getElementById('editName').value.trim();
    var address = document.getElementById('editAddress').value.trim();
    var phone = document.getElementById('editPhone').value.trim();
    if(!name){ alert('Nama wajib diisi.'); return; }

    var updateData = { name: name, address: address, phone: phone };
    if(tempPhoto) updateData.picture = tempPhoto;

    fetch('/profile/update', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]')||{}).content || '' },
      body: JSON.stringify(updateData)
    }).then(function(r){return r.json();}).then(function(res){
      if(res.ok){
        user.name = name;
        user.address = address;
        user.phone = phone;
        if(tempPhoto) user.picture = tempPhoto;
        A.setUser(user);
        alert('Profil berhasil diperbarui!');
        location.reload();
      } else {
        alert(res.msg || 'Gagal memperbarui profil');
      }
    });
  };

  window.doLogout = function(){
    if(confirm('Yakin ingin keluar?')){
      A.logout(function(){
        location.href = 'home.html';
      });
    }
  };
})();
</script>
</body>
</html>
