<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>CZEN SHOP - Admin Panel</title>
@php($homeUrl = url('home.html'))
@php($loginUrl = url('login.html'))
@php($imagesUrl = asset('images'))
<link rel="stylesheet" href="{{ asset('style.css') }}">
<style>
  .admin-page { min-height:100vh; display:flex; flex-direction:column; background:#f4f6f5; }
  .admin-topbar { background:#16213e; color:white; padding:0 40px; display:flex; align-items:center; justify-content:space-between; height:56px; }
  .admin-topbar .brand { font-family:Poppins; font-weight:700; font-size:1.1rem; display:flex; align-items:center; gap:8px; }
  .admin-topbar .brand span { color:#56B280; }
  .admin-topbar .user-info { font-family:Roboto; font-size:0.9rem; display:flex; align-items:center; gap:16px; }
  .admin-topbar .btn-sm { padding:6px 16px; border-radius:4px; font-size:0.8rem; cursor:pointer; border:none; font-family:Roboto; font-weight:600; }
  .btn-out { background:#e74c3c; color:white; }
  .btn-out:hover { background:#c0392b; }
  .btn-shop { background:#56B280; color:white; }
  .btn-shop:hover { background:#479f80; }
  .admin-body { flex:1; max-width:1300px; margin:0 auto; padding:30px 20px; width:100%; box-sizing:border-box; }
  .admin-tabs { display:flex; gap:4px; margin-bottom:24px; background:white; border-radius:8px; padding:4px; box-shadow:0 2px 8px rgba(0,0,0,0.04); flex-wrap:wrap; }
  .admin-tab { padding:12px 24px; border:none; background:none; border-radius:6px; font-family:Roboto; font-weight:600; font-size:0.95rem; cursor:pointer; color:#6b6b6b; transition:all 0.2s; }
  .admin-tab.active { background:#56B280; color:white; }
  .admin-tab:hover:not(.active) { background:#f0faf5; color:#56B280; }
  .admin-panel { background:white; border-radius:10px; padding:28px 30px; box-shadow:0 2px 10px rgba(0,0,0,0.04); }
  .admin-panel h2 { font-family:Poppins; font-size:1.3rem; font-weight:700; color:#16213e; margin-bottom:20px; }
  .stat-row { display:flex; gap:20px; margin-bottom:28px; flex-wrap:wrap; }
  .stat-card { flex:1; min-width:140px; background:#f9fafb; border-radius:8px; padding:20px; text-align:center; }
  .stat-card .num { font-family:Poppins; font-size:2rem; font-weight:700; color:#16213e; }
  .stat-card .lbl { font-family:Roboto; font-size:0.85rem; color:#6b6b6b; margin-top:4px; }
  table { width:100%; border-collapse:collapse; font-family:Roboto; font-size:0.9rem; }
  table th { text-align:left; padding:12px 10px; border-bottom:2px solid #e5e5e5; color:#6b6b6b; font-weight:600; font-size:0.82rem; text-transform:uppercase; }
  table td { padding:12px 10px; border-bottom:1px solid #eee; color:#272727; }
  table .actions { display:flex; gap:8px; }
  .btn-act { padding:5px 12px; border-radius:4px; border:none; font-size:0.8rem; cursor:pointer; font-family:Roboto; font-weight:600; }
  .btn-edit { background:#f0faf5; color:#56B280; border:1px solid #56B280; }
  .btn-edit:hover { background:#56B280; color:white; }
  .btn-del { background:#fef0f0; color:#e74c3c; border:1px solid #e74c3c; }
  .btn-del:hover { background:#e74c3c; color:white; }
  .btn-add { padding:10px 22px; background:#56B280; color:white; border:none; border-radius:6px; font-weight:600; cursor:pointer; font-family:Roboto; margin-bottom:16px; display:inline-block; }
  .btn-add:hover { background:#479f80; }
  .btn-block { background:#fef9e7; color:#b7950b; border:1px solid #f9e79f; }
  .btn-block:hover { background:#f9e79f; }
  .modal-overlay { display:none; position:fixed; top:0;left:0;right:0;bottom:0; background:rgba(0,0,0,0.4); z-index:1000; align-items:center; justify-content:center; }
  .modal-overlay.show { display:flex; }
  .modal { background:white; border-radius:12px; padding:32px; width:100%; max-width:620px; max-height:85vh; overflow-y:auto; box-shadow:0 10px 40px rgba(0,0,0,0.2); }
  .modal h3 { font-family:Poppins; font-size:1.2rem; font-weight:700; color:#16213e; margin-bottom:18px; }
  .modal label { display:block; font-size:0.85rem; font-weight:600; color:#272727; margin-bottom:4px; font-family:Roboto; }
  .modal input, .modal select, .modal textarea { width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-size:0.95rem; font-family:'Alegreya Sans',sans-serif; margin-bottom:14px; box-sizing:border-box; }
  .modal input:focus, .modal select:focus, .modal textarea:focus { border-color:#56B280; outline:none; }
  .modal .btn-row { display:flex; gap:10px; justify-content:flex-end; margin-top:8px; }
  .badge { padding:3px 10px; border-radius:12px; font-size:0.75rem; font-weight:600; }
  .badge-paid { background:#e8f8f0; color:#56B280; }
  .badge-pending { background:#fef9e7; color:#b7950b; }
  .badge-shipped { background:#e8f0fe; color:#2b6cb0; }
  .badge-blocked { background:#fef0f0; color:#e74c3c; }
  .badge-active { background:#e8f8f0; color:#56B280; }
  input.search { padding:8px 14px; border:1px solid #ddd; border-radius:6px; font-family:Roboto; font-size:0.9rem; margin-bottom:16px; width:260px; }
  .grid2 { display:grid; grid-template-columns:1fr 1fr; gap:0 16px; }
  .gallery { display:flex; flex-wrap:wrap; gap:12px; }
  .gallery-item { width:100px; background:white; border-radius:8px; border:1px solid #eee; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:8px; position:relative; }
  .gallery-item img { width:60px; height:60px; object-fit:contain; margin-bottom:4px; }
  .gallery-item span { font-size:0.7rem; font-family:Roboto; color:#272727; text-align:center; }
  .gallery-item .close-btn { position:absolute; top:-6px; right:-6px; width:18px; height:18px; border-radius:50%; background:#e74c3c; color:white; border:none; font-size:10px; cursor:pointer; }
  .upload-btn { display:inline-flex; align-items:center; gap:4px; padding:8px 12px; background:#f0faf5; color:#56B280; border:1px dashed #56B280; border-radius:6px; cursor:pointer; font-family:Roboto; font-size:0.8rem; white-space:nowrap; }

  @media (max-width: 768px) {
    .admin-topbar { padding: 0 16px; height: auto; min-height: 52px; flex-wrap: wrap; gap: 8px; padding-top: 8px; padding-bottom: 8px; }
    .admin-topbar .brand { font-size: 0.95rem; }
    .admin-topbar .user-info { gap: 8px; font-size: 0.8rem; }
    .admin-body { padding: 16px 10px; }
    .admin-tabs { overflow-x: auto; flex-wrap: nowrap; }
    .admin-tab { padding: 10px 14px; font-size: 0.8rem; white-space: nowrap; }
    .admin-panel { padding: 16px 14px; }
    .admin-panel h2 { font-size: 1.1rem; }
    table { font-size: 0.78rem; }
    table th, table td { padding: 8px 6px; }
    .stat-row { gap: 10px; }
    .stat-card { min-width: 110px; padding: 14px; }
    .stat-card .num { font-size: 1.4rem; }
    .grid2 { grid-template-columns: 1fr; }
    .modal { padding: 20px 16px; }
    .search { width: 100%; }
  }
</style>
</head>
<body class="admin-page" data-home-url="{{ $homeUrl }}" data-login-url="{{ $loginUrl }}" data-images-url="{{ $imagesUrl }}">

<div class="admin-topbar">
  <div class="brand"><img src="{{ asset('images/logo.png') }}" alt="CZEN SHOP" style="height:28px;width:auto;vertical-align:middle;margin-right:6px;">CZEN SHOP <span>Admin</span></div>
  <div class="user-info">
    <span id="adminName">Admin</span>
    <a class="btn-sm btn-shop" href="{{ url('home.html') }}">🏠 Toko</a>
    <button class="btn-sm btn-out" onclick="window.CZEN.auth.logout();location.href=document.body.dataset.homeUrl">Keluar</button>
  </div>
</div>

<div class="admin-body">
  <div class="admin-tabs">
    <button class="admin-tab active" onclick="openTab('dashboard',this)">📊 Dashboard</button>
    <button class="admin-tab" onclick="openTab('products',this)">📦 Produk</button>
    <button class="admin-tab" onclick="openTab('orders',this)">📋 Pesanan</button>
    <button class="admin-tab" onclick="openTab('users',this)">👥 Pengguna</button>
    <button class="admin-tab" onclick="openTab('templates',this)">🖼️ Template</button>
    <button class="admin-tab" onclick="openTab('stickers',this)">📌 Stiker</button>
    <button class="admin-tab" onclick="openTab('jadwal',this)">📅 Jadwal</button>
    <button class="admin-tab" onclick="openTab('photobooth-results',this)">📸 Hasil Photobooth</button>
  </div>

  <div class="admin-panel" id="panel-dashboard">
    <h2>Dashboard</h2>
    <div class="stat-row">
      <div class="stat-card"><div class="num" id="statProducts">{{ $products->count() }}</div><div class="lbl">Total Produk</div></div>
      <div class="stat-card"><div class="num" id="statOrders">{{ $orders->count() }}</div><div class="lbl">Total Pesanan</div></div>
      <div class="stat-card"><div class="num" id="statUsers">{{ $users->count() }}</div><div class="lbl">Pengguna</div></div>
      <div class="stat-card"><div class="num" id="statRevenue">{{ number_format($totalRevenue, 0, ',', '.') }} IDR</div><div class="lbl">Pendapatan</div></div>
      <div class="stat-card"><div class="num" id="statWallet" style="color:#56B280;">{{ number_format($wallet->balance, 0, ',', '.') }} IDR</div><div class="lbl">💼 E-Wallet (QRIS)</div></div>
    </div>
  </div>

  <div class="admin-panel" id="panel-products" style="display:none;">
    <h2>Manajemen Produk</h2>
    <button class="btn-add" onclick="openProdModal()">+ Tambah Produk</button>
    <input class="search" placeholder="🔍 Cari produk..." oninput="showProducts(this.value)">
    <div style="overflow-x:auto;"><table><thead><tr><th>ID</th><th>Gambar</th><th>Nama</th><th style="text-align:right;">Harga</th><th style="text-align:center;">Stok</th><th style="text-align:center;">Terjual</th><th style="text-align:center;">Aksi</th></tr></thead><tbody id="prodTable"></tbody></table></div>
  </div>

  <div class="admin-panel" id="panel-orders" style="display:none;">
    <h2>Manajemen Pesanan</h2>
    <input class="search" placeholder="🔍 Cari..." oninput="showOrders(this.value)">
    <div style="overflow-x:auto;"><table><thead><tr><th>Order ID</th><th>Pelanggan</th><th style="text-align:right;">Total</th><th>Status</th><th>Tanggal</th><th style="text-align:center;">Aksi</th></tr></thead><tbody id="ordTable"></tbody></table></div>
  </div>

  <div class="admin-panel" id="panel-users" style="display:none;">
    <h2>Manajemen Pengguna</h2>
    <input class="search" placeholder="🔍 Cari..." oninput="showUsers(this.value)">
    <div style="overflow-x:auto;"><table><thead><tr><th>Nama</th><th>Email</th><th>Status</th><th>Terdaftar</th><th style="text-align:center;">Aksi</th></tr></thead><tbody id="usrTable"></tbody></table></div>
  </div>

  <div class="admin-panel" id="panel-templates" style="display:none;">
    <h2>Template / Frame Kustom</h2>
    <p style="font-size:0.85rem;color:#6b6b6b;margin-bottom:16px;font-family:Roboto;">Upload gambar template, atur warna border, preset layout &amp; dekorasi.</p>
    <button class="btn-add" onclick="openFrmModal()">+ Tambah Template</button>
    <div style="overflow-x:auto;"><table><thead><tr><th>Preview</th><th>Nama</th><th>Tema</th><th>Border / Info</th><th style="text-align:center;">Aksi</th></tr></thead><tbody id="frmTable"></tbody></table></div>
  </div>

  <div class="admin-panel" id="panel-stickers" style="display:none;">
    <h2>Stiker Kustom</h2>
    <p style="font-size:0.85rem;color:#6b6b6b;margin-bottom:16px;font-family:Roboto;">Upload gambar PNG transparan untuk stiker photobooth.</p>
    <button class="btn-add" onclick="openStkModal()">+ Tambah Stiker</button>
    <div class="gallery" id="stkGallery"></div>
  </div>

  <div class="admin-panel" id="panel-jadwal" style="display:none;">
    <h2>Jadwal Photobooth</h2>
    <p style="font-size:0.85rem;color:#6b6b6b;margin-bottom:16px;font-family:Roboto;">Konfirmasi &amp; edit jadwal booking photobooth. Satu sesi = 5 menit, jam kerja 08:00 - 18:00.</p>
    <input class="search" placeholder="🔍 Cari nama / email / ID..." oninput="showBookings(this.value)">
    <div style="overflow-x:auto;"><table><thead><tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Jam</th><th>Status</th><th style="text-align:center;">Aksi</th></tr></thead><tbody id="bookTable"></tbody></table></div>
  </div>

  <div class="admin-panel" id="panel-photobooth-results" style="display:none;">
    <h2>Hasil Photobooth</h2>
    <div class="gallery">
      @forelse($photoboothResults as $result)
        <div class="gallery-item">
          <a href="{{ route('admin.photobooth-results.image', $result) }}" target="_blank" rel="noopener noreferrer"><img src="{{ route('admin.photobooth-results.image', $result) }}" alt="{{ $result->title }}"></a>
          <span>{{ $result->title }}<br><small>{{ $result->created_at->format('d M Y H:i') }}</small></span>
          <a class="btn-act btn-edit" href="{{ route('admin.photobooth-results.download', $result) }}">Download / Print</a>
        </div>
      @empty
        <div style="color:#aaa;font-family:Roboto;padding:20px;">Belum ada hasil photobooth tersimpan.</div>
      @endforelse
    </div>
  </div>
</div>

<!-- PRODUCT MODAL -->
<div class="modal-overlay" id="prodModal">
  <div class="modal">
    <h3 id="prodModalTitle">Tambah Produk</h3>
    <input type="hidden" id="prodId">
    <div class="grid2">
      <div><label>Nama</label><input type="text" id="prodName" placeholder="Nama produk"></div>
      <div><label>Harga (IDR)</label><input type="number" id="prodPrice" placeholder="10000" min="1000"></div>
      <div>
        <label>Gambar Utama</label>
        <div style="display:flex;gap:6px;align-items:flex-end;">
          <div style="flex:1;"><input type="text" id="prodImg" placeholder="Nomor file / URL" style="margin-bottom:0;"></div>
          <label class="upload-btn">📁 Upload<input type="file" id="prodFile" accept="image/*" style="display:none;" onchange="uploadImg(this,'prodImg','prodImgPreview')"></label>
        </div>
        <img id="prodImgPreview" src="" style="display:none;width:100%;max-height:100px;object-fit:contain;margin-top:8px;border-radius:6px;border:1px solid #eee;">
      </div>
      <div><label>Berat</label><input type="text" id="prodWeight" placeholder="400g"></div>
      <div><label>Ukuran</label><input type="text" id="prodDim" placeholder="10cm x 5cm"></div>
      <div><label>Warna</label><input type="text" id="prodColor" placeholder="Putih"></div>
      <div><label>Tampilan</label><input type="text" id="prodAppear" placeholder="Glossy finish..."></div>
      <div><label>Bahan</label><input type="text" id="prodMaterial" placeholder="Keramik grade A"></div>
      <div>
        <label>Pilihan Warna</label>
        <input type="text" id="prodColors" placeholder="Misal: Putih, Hitam, Merah, Biru" onchange="buildStockEditor()">
      </div>
      <div>
        <label>Stok per Warna</label>
        <div id="prodStocks" style="margin-top:4px;"></div>
      </div>
    </div>
    <div style="margin-top:12px;">
      <label>Galeri Gambar (opsional)</label>
      <div style="display:flex;gap:6px;align-items:center;margin-bottom:6px;">
        <div style="flex:1;"><input type="text" id="prodImgAdd" placeholder="Nomor file / URL" style="margin-bottom:0;"></div>
        <label class="upload-btn">📁 Multi<input type="file" id="prodFileMulti" accept="image/*" multiple style="display:none;" onchange="uploadMultiImg(this)"></label>
        <button type="button" class="btn-act btn-edit" onclick="addProdImg()">Tambah</button>
      </div>
      <div id="prodGallery" style="display:flex;flex-wrap:wrap;gap:8px;"></div>
    </div>
    <label style="margin-top:12px;">Deskripsi</label>
    <textarea id="prodDetail" placeholder="Deskripsi produk..." style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:6px;font-size:0.95rem;font-family:'Alegreya Sans',sans-serif;min-height:70px;resize:vertical;box-sizing:border-box;"></textarea>
    <div class="btn-row"><button class="btn-act btn-del" onclick="closeModal('prodModal')">Batal</button><button class="btn-act btn-edit" style="background:#56B280;color:white;border:none;" onclick="saveProd()">Simpan</button></div>
  </div>
</div>

<!-- FRAME MODAL -->
<div class="modal-overlay" id="frmModal">
  <div class="modal" style="max-width:680px;">
    <h3 id="frmModalTitle">Tambah Template Frame</h3>
    <input type="hidden" id="frmId">
    <div class="grid2">
      <div><label>Nama Template</label><input type="text" id="frmName" placeholder="Nama template"></div>
      <div><label>Tema</label><select id="frmTheme"><option value="event">🎉 Event</option><option value="valentine">Valentine</option><option value="halloween">Halloween</option><option value="christmas">Christmas</option><option value="newyear">New Year</option><option value="birthday">Birthday</option><option value="summer">Summer</option><option value="winter">Winter</option><option value="easter">Easter</option><option value="grad">Graduation</option><option value="wedding">Wedding</option><option value="baby">Baby</option><option value="travel">Travel</option><option value="retro">Retro</option><option value="custom">Custom</option></select></div>
      <div><label>Layout Preset</label><select id="frmLayoutPreset" onchange="applyLayoutPreset(this.value)"><option value="custom">Custom (atur sendiri)</option><option value="4strip">4-Strip Vert (360x1020)</option><option value="2x2">2x2 Grid (800x760)</option><option value="4flat">4-Flat Horiz (800x700)</option><option value="1big">1 Big Photo (800x700)</option><option value="6strip">6-Strip Vert (800x900)</option></select></div>
      <div><label>Warna Border</label><input type="color" id="frmBorderColor" value="#444444"></div>
    </div>
    <div style="margin:14px 0;padding:12px 14px;background:#fef9e7;border:1px solid #f9e79f;border-radius:8px;font-size:0.78rem;font-family:Roboto;color:#7d6608;line-height:1.6;">
      <strong>📐 Panduan Ukuran Gambar Template:</strong><br>
      <table style="width:100%;border-collapse:collapse;font-size:0.72rem;margin-top:6px;">
        <tr style="background:#f9e79f;"><th style="padding:4px;border:1px solid #e0c500;">Layout</th><th style="padding:4px;border:1px solid #e0c500;">Canvas</th><th style="padding:4px;border:1px solid #e0c500;">Slot (W×H)</th><th style="padding:4px;border:1px solid #e0c500;">Pad X/Y</th><th style="padding:4px;border:1px solid #e0c500;">Gap</th><th style="padding:4px;border:1px solid #e0c500;">Cols×Rows</th></tr>
        <tr><td style="padding:3px;border:1px solid #eee;">4-Strip</td><td style="padding:3px;border:1px solid #eee;">360×1020</td><td style="padding:3px;border:1px solid #eee;">300×225</td><td style="padding:3px;border:1px solid #eee;">30/50</td><td style="padding:3px;border:1px solid #eee;">4</td><td style="padding:3px;border:1px solid #eee;">1×4</td></tr>
        <tr><td style="padding:3px;border:1px solid #eee;">2×2 Grid</td><td style="padding:3px;border:1px solid #eee;">800×760</td><td style="padding:3px;border:1px solid #eee;">330×280</td><td style="padding:3px;border:1px solid #eee;">60/120</td><td style="padding:3px;border:1px solid #eee;">20</td><td style="padding:3px;border:1px solid #eee;">2×2</td></tr>
        <tr><td style="padding:3px;border:1px solid #eee;">4-Flat</td><td style="padding:3px;border:1px solid #eee;">800×700</td><td style="padding:3px;border:1px solid #eee;">170×260</td><td style="padding:3px;border:1px solid #eee;">60/220</td><td style="padding:3px;border:1px solid #eee;">8</td><td style="padding:3px;border:1px solid #eee;">4×1</td></tr>
        <tr><td style="padding:3px;border:1px solid #eee;">1 Big</td><td style="padding:3px;border:1px solid #eee;">800×700</td><td style="padding:3px;border:1px solid #eee;">640×500</td><td style="padding:3px;border:1px solid #eee;">80/100</td><td style="padding:3px;border:1px solid #eee;">0</td><td style="padding:3px;border:1px solid #eee;">1×1</td></tr>
        <tr><td style="padding:3px;border:1px solid #eee;">6-Strip</td><td style="padding:3px;border:1px solid #eee;">800×900</td><td style="padding:3px;border:1px solid #eee;">560×120</td><td style="padding:3px;border:1px solid #eee;">120/60</td><td style="padding:3px;border:1px solid #eee;">10</td><td style="padding:3px;border:1px solid #eee;">1×6</td></tr>
      </table>
      Area slot foto di dalam file template harus <strong>KOSONG / transparan</strong> agar foto tampil otomatis di belakangnya.
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:0 10px;margin-bottom:8px;">
      <div><label>Slot W</label><input type="number" id="frmSW" placeholder="600" min="50"></div>
      <div><label>Slot H</label><input type="number" id="frmSH" placeholder="180" min="50"></div>
      <div><label>Pad X</label><input type="number" id="frmPX" placeholder="100" min="0"></div>
      <div><label>Pad Y</label><input type="number" id="frmPY" placeholder="80" min="0"></div>
      <div><label>Gap</label><input type="number" id="frmGap" placeholder="14" min="0"></div>
      <div><label>Cols</label><input type="number" id="frmCols" placeholder="1" min="1" max="6"></div>
      <div><label>Rows</label><input type="number" id="frmRows" placeholder="4" min="1" max="6"></div>
      <div><label>Total Slots</label><input type="number" id="frmSlots" placeholder="4" min="1" max="36"></div>
    </div>
    <div class="grid2">
      <div>
        <label>Gambar Template</label>
        <div style="display:flex;gap:6px;align-items:flex-end;">
          <div style="flex:1;"><input type="text" id="frmImg" placeholder="URL / upload" style="margin-bottom:0;"></div>
          <label class="upload-btn">📁 Upload<input type="file" id="frmFile" accept="image/*" style="display:none;" onchange="uploadImg(this,'frmImg','frmImgPreview')"></label>
        </div>
      </div>
      <div>
        <label>Canvas W/H</label>
        <div style="display:flex;gap:6px;"><input type="number" id="frmCanvasW" placeholder="800" style="flex:1;"><input type="number" id="frmCanvasH" placeholder="1000" style="flex:1;"></div>
      </div>
    </div>
    <img id="frmImgPreview" src="" style="display:none;width:100%;max-height:140px;object-fit:contain;margin:12px 0;border-radius:6px;border:1px solid #eee;">
    <div class="btn-row"><button class="btn-act btn-del" onclick="closeModal('frmModal')">Batal</button><button class="btn-act btn-edit" style="background:#56B280;color:white;border:none;" onclick="saveFrm()">Simpan</button></div>
  </div>
</div>

<!-- STICKER MODAL -->
<div class="modal-overlay" id="stkModal">
  <div class="modal" style="max-width:480px;">
    <h3>Tambah Stiker</h3>
    <label>Nama / Emoji</label><input type="text" id="stkName" placeholder="Nama stiker">
    <label>Gambar (PNG Transparan)</label>
    <div style="display:flex;gap:6px;align-items:flex-end;">
      <div style="flex:1;"><input type="text" id="stkImg" placeholder="URL / upload" style="margin-bottom:0;"></div>
      <label class="upload-btn">📁<input type="file" id="stkFile" accept="image/*" style="display:none;" onchange="uploadImg(this,'stkImg','stkImgPreview',true)"></label>
    </div>
    <img id="stkImgPreview" src="" style="display:none;width:120px;height:120px;object-fit:contain;margin:12px auto;border-radius:8px;border:1px solid #eee;">
    <div class="btn-row"><button class="btn-act btn-del" onclick="closeModal('stkModal')">Batal</button><button class="btn-act btn-edit" style="background:#56B280;color:white;border:none;" onclick="saveStk()">Simpan</button></div>
  </div>
</div>

<!-- ORDER DETAIL MODAL -->
<div class="modal-overlay" id="ordDetailModal">
  <div class="modal" style="max-width:520px;">
    <h3>Detail Pesanan</h3>
    <div id="ordDetailContent" style="font-family:Roboto;font-size:0.9rem;color:#272727;line-height:1.7;"></div>
    <div class="btn-row"><button class="btn-act btn-edit" style="background:#56B280;color:white;border:none;" onclick="closeModal('ordDetailModal')">Tutup</button></div>
  </div>
</div>

<!-- ORDER STATUS MODAL -->
<div class="modal-overlay" id="ordStatusModal">
  <div class="modal" style="max-width:440px;">
    <h3>Update Status Pesanan</h3>
    <input type="hidden" id="ordIdInput">
    <label>Status</label>
    <select id="ordStatusSelect"><option value="Pending">Pending</option><option value="Paid">Paid</option><option value="Shipped">Shipped</option><option value="Delivered">Delivered</option><option value="Cancelled">Cancelled</option></select>
    <div class="btn-row"><button class="btn-act btn-del" onclick="closeModal('ordStatusModal')">Batal</button><button class="btn-act btn-edit" style="background:#56B280;color:white;border:none;" onclick="saveOrdStatus()">Simpan</button></div>
  </div>
</div>

<!-- BOOKING (JADWAL PHOTOBOOTH) MODAL -->
<div class="modal-overlay" id="bookModal">
  <div class="modal" style="max-width:440px;">
    <h3>Edit Jadwal Booking</h3>
    <input type="hidden" id="bookId">
    <label>Tanggal</label><input type="date" id="bookDate" onchange="refreshBookTime()">
    <label>Jam (sesi 5 menit)</label>
    <select id="bookTime"></select>
    <label>Status</label>
    <select id="bookStatus"><option value="pending">Menunggu</option><option value="confirmed">Dikonfirmasi</option><option value="cancelled">Dibatalkan</option></select>
    <div class="btn-row"><button class="btn-act btn-del" onclick="closeModal('bookModal')">Batal</button><button class="btn-act btn-edit" style="background:#56B280;color:white;border:none;" onclick="saveBooking()">Simpan</button></div>
  </div>
</div>

<script src="{{ asset('js/database.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script>
(function(){
  var C = window.CZEN;
  window.A = C.auth;
  if (!A.loggedIn() || !A.isAdmin()) { location.href=document.body.dataset.loginUrl; return; }
  document.getElementById('adminName').textContent = A.name();

  var F = C.fmt, FD = C.fmtDate;
  var escapeHtml = function(value){
    return String(value == null ? '' : value).replace(/[&<>"']/g, function(char){
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char];
    });
  };

  /* ── UTILS ──────────────────────────── */
  window.openTab = function(tab, btn){
    document.querySelectorAll('.admin-tab').forEach(function(b){b.classList.remove('active');});
    btn.classList.add('active');
    document.querySelectorAll('.admin-panel').forEach(function(p){p.style.display='none';});
    var el = document.getElementById('panel-'+tab);
    if(el) el.style.display='';
    if(tab==='dashboard') dashRefresh();
    if(tab==='products') showProducts();
    if(tab==='orders') showOrders();
    if(tab==='users') showUsers();
    if(tab==='templates') showFrames();
    if(tab==='stickers') showStickers();
    if(tab==='jadwal') showBookings();
  };
  window.closeModal = function(id){ document.getElementById(id).classList.remove('show'); };

  /* ── IMAGE UPLOAD ───────────────────── */
  window.uploadImg = function(input, targetId, previewId, png){
    var file = input.files[0]; if(!file) return;
    if(file.size > 10485760){ alert('Maksimal 10MB.'); input.value=''; return; }
    var opts = { maxDim: (png ? 512 : 1600), quality: 0.85, png: png === true };
    window.CZEN.compressImage(file, opts, function(dataUrl){
      if(!dataUrl){ alert('Gagal membaca gambar.'); return; }
      document.getElementById(targetId).value = dataUrl;
      var prev = document.getElementById(previewId);
      if(prev){ prev.src = dataUrl; prev.style.display = ''; }
    });
  };

  /* ── EDITOR STOK PER WARNA ──────────── */
  var buildStockEditor = window.buildStockEditor = function(){
    var wrap = document.getElementById('prodStocks');
    if(!wrap) return;
    wrap.innerHTML = '';
    var colors = (document.getElementById('prodColors').value.trim() || '')
      .split(',').map(function(s){ return s.trim(); }).filter(Boolean);
    var editingId = document.getElementById('prodId').value;
    var editingProd = editingId ? C.find(parseInt(editingId)) : null;
    var keys = colors.length ? colors : [''];
    keys.forEach(function(k){
      var row = document.createElement('div');
      row.style.cssText = 'display:flex;align-items:center;gap:8px;margin-bottom:6px;';
      var label = colors.length ? k : 'Umum';
      var stVal = '';
      if (editingProd && editingProd.stocks && editingProd.stocks[k] !== null && editingProd.stocks[k] !== undefined) stVal = editingProd.stocks[k];
      var sold = (editingProd && editingProd.solds && editingProd.solds[k]) || 0;
      row.innerHTML = '<span style="width:88px;font-family:Roboto;font-size:0.8rem;font-weight:600;color:#272727;flex-shrink:0;">'+label+'</span>'+
        '<input type="number" min="0" data-color="'+label.replace(/"/g,'&quot;')+'" placeholder="∞ (tak terbatas)" value="'+stVal+'" style="flex:1;margin-bottom:0;">'+
        '<span style="font-family:Roboto;font-size:0.75rem;color:#888;white-space:nowrap;">Terjual: '+sold+'</span>';
      wrap.appendChild(row);
    });
  };

  /* ── GALERI GAMBAR PRODUK ───────────── */
  var prodGallery = [];
  function renderProdGallery(){
    var el = document.getElementById('prodGallery');
    el.innerHTML = '';
    prodGallery.forEach(function(src, idx){
      var chip = document.createElement('div');
      chip.style.cssText = 'position:relative;width:64px;height:64px;border:1px solid #eee;border-radius:6px;overflow:hidden;background:#f7f8fa;';
      var img = document.createElement('img');
      img.src = src;
      img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
      var rm = document.createElement('button');
      rm.type = 'button'; rm.textContent = '✕';
      rm.style.cssText = 'position:absolute;top:2px;right:2px;width:16px;height:16px;border-radius:50%;background:#e74c3c;color:#fff;border:none;font-size:9px;cursor:pointer;';
      rm.onclick = function(){ prodGallery.splice(idx,1); renderProdGallery(); };
      chip.appendChild(img); chip.appendChild(rm);
      el.appendChild(chip);
    });
  }
  window.addProdImg = function(){
    var v = document.getElementById('prodImgAdd').value.trim();
    if(!v) return;
    prodGallery.push(v);
    document.getElementById('prodImgAdd').value = '';
    renderProdGallery();
  };
  window.uploadMultiImg = function(input){
    var files = input.files; if(!files || !files.length) return;
    for(var i=0;i<files.length;i++){
      (function(file){
        if(file.size > 10485760){ alert('Maksimal 10MB per gambar.'); return; }
        window.CZEN.compressImage(file, { maxDim: 1600, quality: 0.85 }, function(dataUrl){
          if(!dataUrl){ alert('Gagal membaca gambar.'); return; }
          prodGallery.push(dataUrl);
          renderProdGallery();
        });
      })(files[i]);
    }
    input.value = '';
  };

  /* ── DASHBOARD ──────────────────────── */
  function dashRefresh(){
    document.getElementById('statProducts').textContent = C.products.length;
    var orders = C._orders.list();
    document.getElementById('statOrders').textContent = orders.length;
    document.getElementById('statUsers').textContent = C._users.list().length;
    var rev = orders.reduce(function(a,o){return a+(o.total||0);},0);
    document.getElementById('statRevenue').textContent = F(rev)+' IDR';
  }

  /* ── PRODUCTS ───────────────────────── */
  var showProducts = window.showProducts = function(filter){
    filter = (filter||'').toLowerCase();
    var list = C._products.list().filter(function(p){return p.name.toLowerCase().indexOf(filter)>-1;});
    var h = '';
    list.forEach(function(p){
      var src = C.thumb(p);
      var st = C.stockTotal(p);
      var stTxt = (st === null || st === undefined) ? '∞' : st;
      h += '<tr><td>'+p.id+'</td><td><img src="'+src+'" style="width:50px;height:40px;object-fit:cover;border-radius:4px;"></td><td>'+p.name+'</td><td style="text-align:right;">'+F(p.price)+' IDR</td>'+
        '<td style="text-align:center;">'+stTxt+'</td><td style="text-align:center;">'+C.soldTotal(p)+'</td>'+
        '<td style="text-align:center;"><div class="actions" style="justify-content:center;"><button class="btn-act btn-edit" onclick="editProd('+p.id+')">Edit</button><button class="btn-act btn-del" onclick="delProd('+p.id+')">Hapus</button></div></td></tr>';
    });
    if(!h) h='<tr><td colspan="7" style="text-align:center;color:#aaa;padding:30px;">Belum ada produk.</td></tr>';
    document.getElementById('prodTable').innerHTML = h;
  };

  var openProdModal = window.openProdModal = function(id){
    document.getElementById('prodModal').classList.add('show');
    document.getElementById('prodImgPreview').style.display='none';
    document.getElementById('prodFile').value='';
    if(id){
      document.getElementById('prodModalTitle').textContent='Edit Produk';
      var p = C.find(id);
      if(p){
        document.getElementById('prodId').value=p.id;
        document.getElementById('prodName').value=p.name||'';
        document.getElementById('prodPrice').value=p.price||10000;
        document.getElementById('prodImg').value=p.img||'1';
        var iv = p.img||'';
        if(iv.indexOf('data:')===0){ document.getElementById('prodImgPreview').src=iv; document.getElementById('prodImgPreview').style.display=''; }
        else if(iv&&/^\d+$/.test(iv)){ document.getElementById('prodImgPreview').src=document.body.dataset.imagesUrl+'/'+iv+'.png'; document.getElementById('prodImgPreview').style.display=''; }
        var d = p.desc||p||{};
        document.getElementById('prodDetail').value=d.detail||'';
        document.getElementById('prodWeight').value=d.weight||'';
        document.getElementById('prodDim').value=d.dimension||'';
        document.getElementById('prodColor').value=d.color||'';
        document.getElementById('prodAppear').value=d.appearance||'';
        document.getElementById('prodMaterial').value=d.material||'';
        document.getElementById('prodColors').value=(p.colors||[]).join(', ');
        prodGallery = (p.images && p.images.length) ? p.images.slice() : [];
        document.getElementById('prodImgAdd').value = '';
        renderProdGallery();
        buildStockEditor();
      }
    } else {
      document.getElementById('prodModalTitle').textContent='Tambah Produk';
      ['prodId','prodName','prodDetail','prodWeight','prodDim','prodColor','prodAppear','prodMaterial','prodColors'].forEach(function(fn){document.getElementById(fn).value='';});
      document.getElementById('prodPrice').value='10000';
      document.getElementById('prodImg').value='1';
      prodGallery = [];
      document.getElementById('prodImgAdd').value = '';
      renderProdGallery();
      buildStockEditor();
    }
  };
  var editProd = window.editProd = function(id){ openProdModal(id); };
  var saveProd = window.saveProd = function(){
    var id = document.getElementById('prodId').value;
    var data = {
      name: document.getElementById('prodName').value.trim(),
      price: parseInt(document.getElementById('prodPrice').value)||10000,
      img: document.getElementById('prodImg').value.trim()||'1',
      desc: {
        detail: document.getElementById('prodDetail').value.trim(),
        weight: document.getElementById('prodWeight').value.trim(),
        dimension: document.getElementById('prodDim').value.trim(),
        color: document.getElementById('prodColor').value.trim(),
        appearance: document.getElementById('prodAppear').value.trim(),
        material: document.getElementById('prodMaterial').value.trim()
      },
      colors: (document.getElementById('prodColors').value.trim() || '')
        .split(',').map(function(s){ return s.trim(); }).filter(Boolean),
      images: prodGallery.slice()
    };
    var stockKeys = data.colors.length ? data.colors : [''];
    var stocks = {};
    stockKeys.forEach(function(k){
      var inp = document.querySelector('#prodStocks input[data-color="'+k.replace(/"/g,'&quot;')+'"]');
      var v = inp ? inp.value.trim() : '';
      stocks[k] = (v === '') ? null : Math.max(0, parseInt(v, 10) || 0);
    });
    var existingProd = id ? C.find(parseInt(id)) : null;
    var solds = (existingProd && existingProd.solds) ? existingProd.solds : {};
    stockKeys.forEach(function(k){ if(!(k in solds)) solds[k] = 0; });
    data.stocks = stocks;
    data.solds = solds;
    if(data.images.length && data.images[0].indexOf('data:') !== 0){ data.img = data.images[0]; }
    if(!data.name){ alert('Nama produk wajib diisi.'); return; }
    var onSaved = function(res){
      if(!res || !res.ok){ alert((res && res.msg) || 'Produk gagal disimpan ke database.'); return; }
      closeModal('prodModal'); showProducts();
    };
    if(id) C._products.update(parseInt(id), data, onSaved);
    else C._products.add(data, onSaved);
  };
  var delProd = window.delProd = function(id){
    if(!confirm('Hapus produk #'+id+'?')) return;
    C._products.remove(id, function(res){
      if(!res || !res.ok){ alert('Produk gagal dihapus dari database.'); showProducts(); return; }
      showProducts();
    });
  };

  /* ── ORDERS ─────────────────────────── */
  var showOrders = window.showOrders = function(filter){
    filter = (filter||'').toLowerCase();
    var list = C._orders.list().filter(function(o){return (o.id||'').toLowerCase().indexOf(filter)>-1||(o.email||'').toLowerCase().indexOf(filter)>-1||(o.contact||'').toLowerCase().indexOf(filter)>-1;});
    var h = '';
    list.forEach(function(o){
      var oid = o.id;
      var badge = (o.status==='Paid'||!o.status)?'paid':(o.status==='Shipped'?'shipped':(o.status==='Delivered'?'shipped':'pending'));
      var method = (o.payment_method==='QRIS'||o.method==='QRIS') ? '📱 QRIS' : '💳 Card';
      h += '<tr><td><strong style="cursor:pointer;color:#56B280;text-decoration:underline;" onclick="viewOrder(&quot;'+oid+'&quot;)">'+oid+'</strong><div style="font-size:0.7rem;color:#888;">'+method+'</div></td><td>'+(o.contact||o.first_name||o.email||'-')+'</td><td style="text-align:right;">'+F(o.total||0)+' IDR</td>'+
        '<td><span class="badge badge-'+badge+'">'+(o.status||'Paid')+'</span></td><td>'+FD(o.createdAt||o.created_at||o.date)+'</td>'+
        '<td style="text-align:center;"><div class="actions" style="justify-content:center;"><button class="btn-act btn-edit" onclick="editOrd(&quot;'+oid+'&quot;)">Status</button><button class="btn-act btn-del" onclick="delOrd(&quot;'+oid+'&quot;)">Hapus</button></div></td></tr>';
    });
    if(!h) h='<tr><td colspan="6" style="text-align:center;color:#aaa;padding:30px;">Belum ada pesanan.</td></tr>';
    document.getElementById('ordTable').innerHTML = h;
  };
  var viewOrder = window.viewOrder = function(id){
    var o = C._orders.list().find(function(x){return x.id===id;});
    if(!o){ alert('Pesanan tidak ditemukan.'); return; }
    var itemsHtml = '';
    if (o.items && o.items.length) {
      o.items.forEach(function(i){
        itemsHtml += '<div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f0f0f0;"><span>'+escapeHtml(i.name)+(i.color?' <span style="color:#56B280;">('+escapeHtml(i.color)+')</span>':'')+' x'+escapeHtml(i.qty)+'</span><span style="font-weight:600;">'+F((i.price||0)*i.qty)+' IDR</span></div>';
      });
    } else {
      itemsHtml = '<div style="color:#888;padding:8px 0;">Tidak ada data item.</div>';
    }
    var method = (o.payment_method==='QRIS'||o.method==='QRIS') ? '📱 QRIS' : '💳 Credit Card' + (o.card_last||o.cardLast ? ' (****'+(o.card_last||o.cardLast)+')' : '');
    var phone = String(o.phone || '').replace(/[^0-9]/g, '');
    if(phone.indexOf('0') === 0) phone = '62' + phone.slice(1);
    var messageText = 'Halo ' + (o.first_name || o.contact || 'Pelanggan') + ', kami menghubungi Anda terkait pesanan ' + o.id + '.';
    var contactLink = phone ? '<textarea id="ordCustomerMessage" rows="3" style="width:100%;box-sizing:border-box;padding:8px;border:1px solid #ddd;border-radius:6px;margin-bottom:8px;">'+escapeHtml(messageText)+'</textarea><button type="button" class="btn-act btn-edit" onclick="sendOrderMessage(&quot;'+phone+'&quot;)">Kirim pesan WhatsApp</button>' : '<span style="color:#888;">Nomor telepon tidak tersedia</span>';
    var address = [o.address, o.city, o.province, o.postal].filter(Boolean).map(escapeHtml).join(', ') || '-';
    var shippingCost = Number(o.shipping_cost != null ? o.shipping_cost : (o.shipCost || 0));
    var h = '<div style="background:#f9fafb;border-radius:8px;padding:14px;margin-bottom:10px;">'+
      '<div><strong>'+escapeHtml(o.id)+'</strong></div>'+
      '<div style="color:#888;font-size:0.8rem;">'+FD(o.createdAt||o.created_at||o.date)+'</div>'+
    '</div>'+
    '<div style="margin-bottom:10px;"><strong>Pelanggan:</strong><br>'+escapeHtml([o.first_name,o.last_name].filter(Boolean).join(' ')||o.contact||o.email||'-')+'<br>Email: '+escapeHtml(o.email||o.contact||'-')+'<br>Nomor telepon: '+escapeHtml(o.phone||'-')+'</div>'+
    '<div style="margin-bottom:10px;"><strong>Alamat jalan, kota, provinsi, kode pos:</strong><br>'+address+'</div>'+
    '<div style="margin-bottom:10px;"><strong>Metode Pembayaran:</strong> '+escapeHtml(method)+'</div>'+
    '<div style="margin-bottom:10px;"><strong>Opsi Pengiriman:</strong><br>'+escapeHtml(o.shipping_method||'Standard Shipping')+'<br>Biaya: '+(shippingCost===0?'Gratis':F(shippingCost)+' IDR')+'<br>Catatan: '+escapeHtml(o.shipping_note||'-')+'</div>'+
    '<div style="margin-bottom:10px;"><strong>Item yang Dipesan:</strong>'+itemsHtml+'</div>'+
    '<div style="margin:12px 0;">'+contactLink+'</div>'+
    '<div style="display:flex;justify-content:space-between;border-top:1px solid #eee;padding-top:8px;"><span>Subtotal</span><strong>'+F(o.subtotal||0)+' IDR</strong></div>'+
    '<div style="display:flex;justify-content:space-between;font-weight:700;font-size:1.05rem;border-top:2px solid #eee;padding-top:10px;"><span>Total</span><span style="color:#56B280;">'+F(o.total||0)+' IDR</span></div>';
    document.getElementById('ordDetailContent').innerHTML = h;
    document.getElementById('ordDetailModal').classList.add('show');
  };
  window.sendOrderMessage = function(phone){
    var message = document.getElementById('ordCustomerMessage').value.trim();
    if(!message){ alert('Isi pesan untuk pelanggan terlebih dahulu.'); return; }
    window.open('https://wa.me/'+phone+'?text='+encodeURIComponent(message), '_blank', 'noopener,noreferrer');
  };

  var editOrd = window.editOrd = function(id){
    document.getElementById('ordIdInput').value = id;
    var o = C._orders.list().find(function(x){return x.id===id;});
    document.getElementById('ordStatusSelect').value = (o&&o.status)||'Paid';
    document.getElementById('ordStatusModal').classList.add('show');
  };
  var saveOrdStatus = window.saveOrdStatus = function(){
    C._orders.updateStatus(document.getElementById('ordIdInput').value, document.getElementById('ordStatusSelect').value);
    closeModal('ordStatusModal'); showOrders();
  };
  var delOrd = window.delOrd = function(id){ if(!confirm('Hapus '+id+'?')) return; C._orders.remove(id); showOrders(); };

  /* ── USERS ──────────────────────────── */
  var showUsers = window.showUsers = function(filter){
    filter = (filter||'').toLowerCase();
    var list = C._users.list().filter(function(u){return (u.name||'').toLowerCase().indexOf(filter)>-1||(u.email||'').toLowerCase().indexOf(filter)>-1;});
    var h = '';
    list.forEach(function(u){
      var email = u.email;
      var provider = (u.provider==='google') ? ' <span style="font-size:0.7rem;color:#4285F4;">(Google)</span>' : '';
      h += '<tr><td><strong>'+(u.name||'-')+'</strong>'+provider+'</td><td>'+email+'</td>'+
        '<td><span class="badge '+(u.blocked?'badge-blocked':'badge-active')+'">'+(u.blocked?'Diblokir':'Aktif')+'</span></td><td>'+FD(u.createdAt||u.created_at)+'</td>'+
        '<td style="text-align:center;"><div class="actions" style="justify-content:center;"><button class="btn-act btn-block" onclick="toggleUsr(&quot;'+email+'&quot;)">'+(u.blocked?'Buka':'Blokir')+'</button><button class="btn-act btn-del" onclick="delUsr(&quot;'+email+'&quot;)">Hapus</button></div></td></tr>';
    });
    if(!h) h='<tr><td colspan="5" style="text-align:center;color:#aaa;padding:30px;">Belum ada pengguna.</td></tr>';
    document.getElementById('usrTable').innerHTML = h;
  };
  var toggleUsr = window.toggleUsr = function(email){ var u = C._users.toggleBlock(email); if(u) alert('Pengguna '+(u.blocked?'diblokir':'diaktifkan')+'.'); showUsers(); };
  var delUsr = window.delUsr = function(email){ if(!confirm('Hapus '+email+'?')) return; C._users.remove(email); showUsers(); };

  /* ── FRAMES ─────────────────────────── */
  var showFrames = window.showFrames = function(){
    var list = C._frames.list(); var h = '';
    list.forEach(function(f){
      var fid = f.id;
      var src = f.url || f.img || '';
      var preview = src ? '<img src="'+src+'" style="width:80px;height:60px;object-fit:contain;border-radius:4px;">' : '<div style="width:80px;height:60px;background:#f0f0f0;border-radius:4px;border:1px solid #ddd;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">🖼️</div>';
      var slotW = f.slotW || f.slot_w;
      var slotH = f.slotH || f.slot_h;
      var slotInfo = slotW ? (slotW+'x'+slotH+' / '+f.slots+' slots') : (f.custom?'Custom':'-');
      h += '<tr><td>'+preview+'</td><td><strong>'+f.name+'</strong></td><td>'+(f.theme||'custom')+'</td><td>'+slotInfo+'</td>'+
        '<td style="text-align:center;"><div class="actions" style="justify-content:center;"><button class="btn-act btn-edit" onclick="editFrm(&quot;'+fid+'&quot;)">Edit</button><button class="btn-act btn-del" onclick="delFrm(&quot;'+fid+'&quot;)">Hapus</button></div></td></tr>';
    });
    if(!h) h='<tr><td colspan="5" style="text-align:center;color:#aaa;padding:30px;">Belum ada template. Upload template dengan panduan ukuran di atas.</td></tr>';
    document.getElementById('frmTable').innerHTML = h;
  };

  window.openFrmModal = function(id){
    document.getElementById('frmModal').classList.add('show');
    document.getElementById('frmImgPreview').style.display='none';
    document.getElementById('frmFile').value='';
    var fields = ['frmId','frmName','frmImg','frmSW','frmSH','frmPX','frmPY','frmGap','frmCols','frmRows','frmSlots','frmCanvasW','frmCanvasH'];
    if(id){
      document.getElementById('frmModalTitle').textContent='Edit Template';
      var f = C._frames.list().find(function(x){return x.id===id;});
      if(f){
        document.getElementById('frmId').value=f.id;
        document.getElementById('frmName').value=f.name||'';
        document.getElementById('frmTheme').value=f.theme||'custom';
        document.getElementById('frmBorderColor').value=f.borderColor||f.border_color||'#444444';
        document.getElementById('frmImg').value=f.url||f.img||'';
        document.getElementById('frmSW').value=f.slotW||f.slot_w||'';
        document.getElementById('frmSH').value=f.slotH||f.slot_h||'';
        document.getElementById('frmPX').value=f.padX||f.pad_x||'';
        document.getElementById('frmPY').value=f.padY||f.pad_y||'';
        document.getElementById('frmGap').value=f.gap||'';
        document.getElementById('frmCols').value=f.cols||'';
        document.getElementById('frmRows').value=f.rows||'';
        document.getElementById('frmSlots').value=f.slots||'';
        document.getElementById('frmCanvasW').value=f.canvasW||f.canvas_w||'';
        document.getElementById('frmCanvasH').value=f.canvasH||f.canvas_h||'';
        document.getElementById('frmLayoutPreset').value=f.layout||'custom';
        var isrc = f.url||f.img||'';
        if(isrc){ document.getElementById('frmImgPreview').src=isrc; document.getElementById('frmImgPreview').style.display=''; }
      }
    } else {
      document.getElementById('frmModalTitle').textContent='Tambah Template';
      fields.forEach(function(fn){document.getElementById(fn).value='';});
      document.getElementById('frmTheme').value='custom';
      document.getElementById('frmBorderColor').value='#444444';
      document.getElementById('frmLayoutPreset').value='custom';
    }
  };
  
  window.applyLayoutPreset = function(v){
    var presets = {
      '4strip': {sw:300,sh:225,px:30, py:50, gap:4, c:1,r:4,slots:4,cw:360,ch:1020},
      '2x2':    {sw:330,sh:280,px:60, py:120,gap:20,c:2,r:2,slots:4,cw:800,ch:760},
      '4flat':  {sw:170,sh:260,px:60, py:220,gap:8, c:4,r:1,slots:4,cw:800,ch:700},
      '1big':   {sw:640,sh:500,px:80, py:100,gap:0, c:1,r:1,slots:1,cw:800,ch:700},
      '6strip': {sw:560,sh:120,px:120,py:60, gap:10,c:1,r:6,slots:6,cw:800,ch:900}
    };
    var p = presets[v];
    if(p){
      document.getElementById('frmSW').value=p.sw;
      document.getElementById('frmSH').value=p.sh;
      document.getElementById('frmPX').value=p.px;
      document.getElementById('frmPY').value=p.py;
      document.getElementById('frmGap').value=p.gap;
      document.getElementById('frmCols').value=p.c;
      document.getElementById('frmRows').value=p.r;
      document.getElementById('frmSlots').value=p.slots;
      document.getElementById('frmCanvasW').value=p.cw;
      document.getElementById('frmCanvasH').value=p.ch;
    }
  };
  var editFrm = window.editFrm = function(id){ openFrmModal(id); };
  var saveFrm = window.saveFrm = function(){
    var id = document.getElementById('frmId').value;
    var name = document.getElementById('frmName').value.trim();
    var img = document.getElementById('frmImg').value.trim();
    if(!name){ alert('Nama wajib diisi.'); return; }
    if(!img){ alert('Gambar template wajib diupload/diisi.'); return; }

    var slotW = parseInt(document.getElementById('frmSW').value)||600;
    var slotH = parseInt(document.getElementById('frmSH').value)||180;
    var padX  = parseInt(document.getElementById('frmPX').value)||100;
    var padY  = parseInt(document.getElementById('frmPY').value)||80;
    var gap   = parseInt(document.getElementById('frmGap').value)||14;
    var cols  = parseInt(document.getElementById('frmCols').value)||1;
    var rows  = parseInt(document.getElementById('frmRows').value)||4;
    var slots = parseInt(document.getElementById('frmSlots').value)||4;
    var canvasW = parseInt(document.getElementById('frmCanvasW').value)||800;
    var canvasH = parseInt(document.getElementById('frmCanvasH').value)||1000;

    var data = {
      name: name,
      theme: document.getElementById('frmTheme').value,
      layout: document.getElementById('frmLayoutPreset').value,
      borderColor: document.getElementById('frmBorderColor').value,
      url: img,
      img: img,
      slotW: slotW, slotH: slotH, padX: padX, padY: padY,
      gap: gap, cols: cols, rows: rows, slots: slots,
      canvasW: canvasW, canvasH: canvasH,
      custom: true
    };
    var onSaved = function(res){
      if(!res || !res.ok){ alert((res && res.msg) || 'Template gagal disimpan ke database.'); return; }
      closeModal('frmModal'); showFrames();
      alert('Template "'+name+'" tersimpan dan tersedia di Photobooth!');
    };
    if(id) C._frames.update(id, data, onSaved); else C._frames.add(data, onSaved);
  };
  var delFrm = window.delFrm = function(id){
    if(!confirm('Hapus template?')) return;
    C._frames.remove(id, function(res){
      if(!res || !res.ok){ alert('Template gagal dihapus dari database.'); return; }
      showFrames();
    });
  };

  /* ── STICKERS ───────────────────────── */
  var showStickers = window.showStickers = function(){
    var list = C._stickers.list(); var h = '';
    list.forEach(function(s){
      var id = s.id;
      var src = s.url || s.img || '';
      h += '<div class="gallery-item">' +
        '<img src="'+src+'">' +
        '<span>'+s.name+'</span>' +
        '<button class="close-btn" onclick="delStk(&quot;'+id+'&quot;)">✕</button>' +
      '</div>';
    });
    if(!h) h='<div style="color:#aaa;font-family:Roboto;padding:20px;">Belum ada stiker.</div>';
    document.getElementById('stkGallery').innerHTML = h;
  };
  var openStkModal = window.openStkModal = function(){
    document.getElementById('stkModal').classList.add('show');
    document.getElementById('stkName').value='';
    document.getElementById('stkImg').value='';
    document.getElementById('stkImgPreview').style.display='none';
  };
  var saveStk = window.saveStk = function(){
    var name = document.getElementById('stkName').value.trim();
    var img = document.getElementById('stkImg').value.trim();
    if(!name||!img){ alert('Nama dan gambar wajib diisi.'); return; }
    C._stickers.add({name:name, url:img, img:img}, function(res){
      if(!res || !res.ok){ alert((res && res.msg) || 'Stiker gagal disimpan ke database.'); return; }
      closeModal('stkModal'); showStickers();
    });
  };
  var delStk = window.delStk = function(id){
    if(!confirm('Hapus stiker?')) return;
    C._stickers.remove(id, function(res){
      if(!res || !res.ok){ alert('Stiker gagal dihapus dari database.'); return; }
      showStickers();
    });
  };

  /* ── JADWAL PHOTOBOOTH ─────────────── */
  function fmtDateId(d){
    try { return new Date(d + 'T00:00:00').toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'}); }
    catch(e) { return d; }
  }

  var showBookings = window.showBookings = function(filter){
    filter = (filter||'').toLowerCase();
    var list = C._bookings.list().filter(function(b){
      return (b.id||'').toLowerCase().indexOf(filter)>-1
        || (b.name||'').toLowerCase().indexOf(filter)>-1
        || (b.email||'').toLowerCase().indexOf(filter)>-1;
    });
    list.sort(function(a,b){ return (a.date+' '+a.time).localeCompare(b.date+' '+b.time); });
    var h = '';
    list.forEach(function(b){
      var st = b.status || 'pending';
      var badge = st==='confirmed' ? 'badge-paid' : (st==='cancelled' ? 'badge-blocked' : 'badge-pending');
      var stLabel = st==='confirmed' ? 'Dikonfirmasi' : (st==='cancelled' ? 'Dibatalkan' : 'Menunggu');
      h += '<tr><td><strong>'+b.id+'</strong></td>'+
        '<td>'+(b.name||'-')+'<div style="font-size:0.7rem;color:#888;">'+(b.phone||b.email||'')+'</div></td>'+
        '<td>'+fmtDateId(b.date)+'</td><td>'+(b.time||'-')+'</td>'+
        '<td><span class="badge '+badge+'">'+stLabel+'</span></td>'+
        '<td style="text-align:center;"><div class="actions" style="justify-content:center;">'+
          (st!=='confirmed' ? '<button class="btn-act btn-edit" onclick="confirmBooking(&quot;'+b.id+'&quot;)">✔ Konfirmasi</button>' : '')+
          '<button class="btn-act btn-block" onclick="openBookingModal(&quot;'+b.id+'&quot;)">Edit</button>'+
          '<button class="btn-act btn-del" onclick="delBooking(&quot;'+b.id+'&quot;)">Hapus</button>'+
        '</div></td></tr>';
    });
    if(!h) h='<tr><td colspan="6" style="text-align:center;color:#aaa;padding:30px;">Belum ada booking photobooth.</td></tr>';
    document.getElementById('bookTable').innerHTML = h;
  };

  var confirmBooking = window.confirmBooking = function(id){
    C._bookings.update(id, {status:'confirmed'});
    showBookings();
  };

  var delBooking = window.delBooking = function(id){
    if(!confirm('Hapus booking '+id+'?')) return;
    C._bookings.remove(id);
    showBookings();
  };

  var refreshBookTime = window.refreshBookTime = function(){
    var id = document.getElementById('bookId').value;
    var date = document.getElementById('bookDate').value;
    var cur = document.getElementById('bookTime').value;
    var b = C._bookings.list().find(function(x){ return x.id===id; });
    var slots = C._photobooth.slots();
    var booked = C._bookings.list().filter(function(x){
      return x.date === date && x.status !== 'cancelled' && (!b || x.id !== b.id);
    }).map(function(x){ return x.time; });
    var sel = document.getElementById('bookTime');
    sel.innerHTML = '';
    slots.forEach(function(t){
      var o = document.createElement('option');
      o.value = t;
      o.textContent = t + (booked.indexOf(t) !== -1 ? ' (terisi)' : '');
      if(booked.indexOf(t) !== -1) o.disabled = true;
      if((b && t === b.time) || (!b && t === cur)) o.selected = true;
      sel.appendChild(o);
    });
  };

  var openBookingModal = window.openBookingModal = function(id){
    var b = C._bookings.list().find(function(x){ return x.id===id; });
    if(!b){ alert('Booking tidak ditemukan.'); return; }
    document.getElementById('bookId').value = b.id;
    document.getElementById('bookDate').value = b.date || '';
    document.getElementById('bookStatus').value = b.status || 'pending';
    refreshBookTime();
    document.getElementById('bookModal').classList.add('show');
  };

  var saveBooking = window.saveBooking = function(){
    var id = document.getElementById('bookId').value;
    var date = document.getElementById('bookDate').value;
    var time = document.getElementById('bookTime').value;
    var status = document.getElementById('bookStatus').value;
    if(!date){ alert('Tanggal wajib diisi.'); return; }
    if(!time){ alert('Jam wajib dipilih.'); return; }
    var conflict = C._bookings.list().some(function(x){
      return x.id !== id && x.date === date && x.time === time && x.status !== 'cancelled';
    });
    if(conflict){ alert('Slot '+date+' '+time+' sudah terisi booking lain.'); return; }
    C._bookings.update(id, {date:date, time:time, status:status});
    closeModal('bookModal');
    showBookings();
  };

  /* ── INIT ───────────────────────────── */
  dashRefresh();
  document.addEventListener('czen:state-synced', function(){
    showProducts(); showOrders(); showUsers(); showFrames(); showStickers(); showBookings(); dashRefresh();
  });
})();
</script>
</body>
</html>
