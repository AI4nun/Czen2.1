<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>CZEN SHOP — Photobooth</title>
<link rel="stylesheet" href="{{ asset('style.css') }}">
<style>
  :root {
    --pink: #ff69b4; --purple: #b44dff; --cyan: #00e5ff; --green: #39ff14;
    --yellow: #ffe600; --bg: #0a0a0a; --surface: #1a1a2e;
  }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Poppins','Segoe UI',sans-serif; background:var(--bg); color:#fff; min-height:100vh; overflow-x:hidden; }
  .booth-page { min-height:100vh; display:flex; flex-direction:column; }

  .booth-topbar { background:#111; padding:0 30px; height:58px; display:flex; align-items:center; justify-content:space-between; border-bottom:2px solid var(--cyan); gap:12px; flex-wrap:wrap; }
  .booth-topbar .brand { font-weight:800; font-size:1.1rem; display:flex; align-items:center; gap:8px; color:#fff; text-decoration:none; }
  .booth-nav-tabs { display:flex; gap:6px; background:#1e1e38; padding:4px; border-radius:8px; border:1px solid #333; }
  .booth-nav-btn { padding:6px 14px; border:none; background:none; border-radius:6px; font-family:Roboto; font-size:0.82rem; font-weight:700; color:#aaa; cursor:pointer; transition:all 0.2s; }
  .booth-nav-btn.active { background:var(--cyan); color:#000; box-shadow:0 0 12px rgba(0,229,255,0.4); }
  .booth-topbar .links { display:flex; gap:16px; align-items:center; }
  .booth-topbar .links a { color:#aaa; text-decoration:none; font-size:0.85rem; font-family:Roboto; transition:color 0.2s; }
  .booth-topbar .links a:hover { color:var(--cyan); }
  .booth-topbar .btn-back { padding:6px 16px; background:var(--cyan); color:#000; border-radius:4px; font-weight:600; border:none; cursor:pointer; font-family:Roboto; font-size:0.8rem; }

  .booth-main { flex:1; display:flex; gap:20px; max-width:1440px; margin:0 auto; padding:24px 20px; width:100%; box-sizing:border-box; }

  /* ── Camera (left) ─────────────── */
  .booth-camera { flex:1; display:flex; flex-direction:column; align-items:center; min-width:0; max-width:480px; }
  .camera-wrapper { position:relative; width:100%; max-width:440px; aspect-ratio:3/4; background:#111; border-radius:16px; overflow:hidden; border:3px solid #333; box-shadow:0 0 40px rgba(180,77,255,0.2); }
  .camera-wrapper video { width:100%; height:100%; object-fit:cover; transform:scaleX(-1); }
  .camera-wrapper canvas { display:none; }
  .camera-overlay { position:absolute; inset:0; pointer-events:none; }
  .camera-grid { position:absolute; inset:8px; display:grid; grid-template-rows:1fr 1fr 1fr 1fr; gap:4px; }
  .camera-grid .grid-cell { border:1px dashed rgba(255,255,255,0.15); border-radius:4px; }
  .camera-flash { position:absolute; inset:0; background:white; opacity:0; transition:opacity 0.1s; pointer-events:none; border-radius:13px; z-index:9; }
  .camera-flash.fire { opacity:1; transition:opacity 0s; }
  .camera-label { position:absolute; bottom:12px; left:0; right:0; text-align:center; font-size:0.7rem; color:rgba(255,255,255,0.4); letter-spacing:6px; text-transform:uppercase; font-family:Roboto; }
  .filter-badge { position:absolute; top:12px; right:12px; background:rgba(0,0,0,0.6); color:var(--cyan); padding:4px 10px; border-radius:12px; font-size:0.65rem; font-family:Roboto; letter-spacing:1px; pointer-events:none; }
  .layout-badge { position:absolute; top:12px; left:12px; background:rgba(0,0,0,0.6); color:var(--pink); padding:4px 10px; border-radius:12px; font-size:0.65rem; font-family:Roboto; letter-spacing:1px; pointer-events:none; }
  .countdown-overlay { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; pointer-events:none; z-index:10; }
  .countdown-num { font-size:6.5rem; font-weight:900; color:var(--cyan); text-shadow:0 0 40px rgba(0,229,255,0.8); animation:popIn 0.3s ease-out; }
  @keyframes popIn { 0%{transform:scale(1.8);opacity:0;} 100%{transform:scale(1);opacity:1;} }

  .booth-controls { margin-top:14px; display:flex; gap:10px; align-items:center; flex-wrap:wrap; justify-content:center; width:100%; }
  .btn-y2k { padding:12px 24px; border:none; border-radius:8px; font-size:0.95rem; font-weight:700; cursor:pointer; letter-spacing:1px; text-transform:uppercase; transition:all 0.2s; font-family:Poppins; }
  .btn-y2k.primary { background:linear-gradient(135deg,var(--pink),var(--purple)); color:white; box-shadow:0 4px 20px rgba(255,105,180,0.3); }
  .btn-y2k.primary:hover { transform:translateY(-2px); box-shadow:0 6px 30px rgba(255,105,180,0.5); }
  .btn-y2k.secondary { background:transparent; color:var(--cyan); border:2px solid var(--cyan); }
  .btn-y2k.secondary:hover { background:rgba(0,229,255,0.1); }

  /* ── Center: Preview Strip ──────── */
  .booth-preview-area { width:330px; display:flex; flex-direction:column; gap:12px; }
  .preview-card { background:var(--surface); border-radius:12px; padding:16px; border:1px solid #2a2a3e; }
  .preview-card h3 { font-size:0.8rem; font-weight:700; color:var(--cyan); margin-bottom:10px; letter-spacing:2px; text-transform:uppercase; }
  .strip-canvas-wrap { width:100%; background:#000; border-radius:8px; overflow:hidden; border:2px solid #333; min-height:260px; display:flex; align-items:center; justify-content:center; }
  .strip-canvas-wrap canvas { width:100%; height:auto; display:block; }
  .btn-strip { width:100%; padding:11px; border-radius:8px; font-weight:700; cursor:pointer; font-size:0.82rem; letter-spacing:1px; border:none; font-family:Poppins; margin-top:6px; }
  .btn-dl { background:linear-gradient(135deg,var(--green),var(--cyan)); color:#000; }
  .btn-dl:hover { opacity:0.9; }
  .btn-pr { background:transparent; border:2px solid var(--pink); color:var(--pink); }
  .btn-pr:hover { background:rgba(255,105,180,0.1); }

  /* ── Right: Panel ────────────────── */
  .booth-panel { width:420px; display:flex; flex-direction:column; gap:12px; max-height:calc(100vh - 110px); overflow-y:auto; padding-right:4px; }
  .booth-panel::-webkit-scrollbar { width:5px; }
  .booth-panel::-webkit-scrollbar-thumb { background:#333; border-radius:3px; }
  .panel-card { background:var(--surface); border-radius:12px; padding:16px; border:1px solid #2a2a3e; }
  .panel-card h3 { font-size:0.8rem; font-weight:700; color:var(--cyan); margin-bottom:10px; letter-spacing:2px; text-transform:uppercase; }

  /* Filters */
  .filter-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:6px; }
  .filter-chip { padding:8px 4px; border:2px solid #333; border-radius:8px; text-align:center; cursor:pointer; transition:all 0.2s; font-family:Roboto; font-size:0.7rem; color:#aaa; user-select:none; }
  .filter-chip:hover { border-color:var(--purple); color:#fff; transform:translateY(-1px); }
  .filter-chip.active { border-color:var(--cyan); background:rgba(0,229,255,0.12); color:var(--cyan); font-weight:700; }
  .filter-chip .swatch { width:100%; height:20px; border-radius:4px; margin-bottom:3px; }

  /* Layout */
  .layout-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:6px; }
  .layout-chip { padding:10px 4px; border:2px solid #333; border-radius:8px; text-align:center; cursor:pointer; font-family:Roboto; font-size:0.68rem; color:#aaa; transition:all 0.2s; user-select:none; }
  .layout-chip:hover { border-color:var(--purple); color:#fff; }
  .layout-chip.active { border-color:var(--pink); background:rgba(255,105,180,0.12); color:var(--pink); font-weight:700; }
  .layout-chip .preview { width:100%; height:36px; border-radius:4px; margin-bottom:4px; display:flex; flex-direction:column; gap:1px; }
  .layout-chip .preview div { flex:1; background:#333; border-radius:1px; }

  /* Frames */
  .frame-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:6px; }
  .frame-chip { padding:10px 4px; border:2px solid #333; border-radius:8px; text-align:center; cursor:pointer; font-family:Roboto; font-size:0.68rem; color:#aaa; transition:all 0.2s; user-select:none; }
  .frame-chip:hover { border-color:var(--green); color:#fff; }
  .frame-chip.active { border-color:var(--green); background:rgba(57,255,20,0.12); color:var(--green); font-weight:700; }
  .frame-chip .fpreview { width:100%; height:40px; border-radius:4px; margin-bottom:4px; display:flex; align-items:center; justify-content:center; font-size:0.75rem; background:#111; }

  /* Stickers */
  .sticker-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:6px; }
  .sticker-btn { aspect-ratio:1; border:2px solid #333; border-radius:8px; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:1.5rem; transition:all 0.2s; background:transparent; user-select:none; }
  .sticker-btn:hover { border-color:var(--pink); transform:scale(1.1); background:rgba(255,105,180,0.08); }
  .sticker-btn.active { border-color:var(--pink); background:rgba(255,105,180,0.2); box-shadow:0 0 10px rgba(255,105,180,0.3); }
  .active-tags { display:flex; flex-wrap:wrap; gap:4px; margin-top:6px; min-height:24px; }
  .active-tag { padding:3px 8px; background:rgba(255,105,180,0.12); border:1px solid rgba(255,105,180,0.3); border-radius:10px; font-size:0.85rem; cursor:pointer; display:flex; align-items:center; gap:3px; font-family:Roboto; }
  .active-tag .rm { font-size:0.6rem; opacity:0.5; }
  .active-tag:hover { background:rgba(255,105,180,0.3); }
  .hint { font-size:0.65rem; color:#777; margin-top:4px; font-family:Roboto; }

  /* Modal */
  .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:1000; align-items:center; justify-content:center; }
  .modal-overlay.show { display:flex; }
  .modal-result { background:#111; border-radius:16px; padding:24px; max-width:360px; width:90%; text-align:center; border:2px solid var(--cyan); position:relative; max-height:90vh; overflow-y:auto; }
  .modal-result img { width:100%; border-radius:8px; margin-bottom:14px; box-shadow:0 4px 20px rgba(0,229,255,0.2); }
  .modal-result h2 { font-size:1.1rem; color:var(--cyan); margin-bottom:6px; font-family:Poppins; }
  .modal-result p { color:#888; font-size:0.78rem; margin-bottom:14px; font-family:Roboto; }
  .modal-result .btn-row { display:flex; gap:10px; justify-content:center; }
  .modal-result .btn-row button { padding:10px 20px; font-size:0.8rem; }
  .close-modal { position:absolute; top:12px; right:16px; background:none; border:none; color:#888; font-size:1.5rem; cursor:pointer; }
  .close-modal:hover { color:#fff; }

  /* ── Booking Section ── */
  #bookingView { display:none; max-width:880px; margin:0 auto; padding:24px 20px 60px; width:100%; }

  @media (max-width:1200px) {
    .booth-main { flex-wrap:wrap; justify-content:center; }
    .booth-camera { max-width:380px; }
    .booth-preview-area { width:280px; }
    .booth-panel { width:360px; }
  }
  @media (max-width:800px) {
    .booth-topbar { padding: 8px 16px; height:auto; }
    .booth-main { flex-direction:column; align-items:center; padding:16px 10px; }
    .booth-camera, .booth-preview-area, .booth-panel { width:100%; max-width:440px; }
  }
</style>
</head>
<body class="booth-page" data-studio-access="{{ $canAccessStudio ? 'true' : 'false' }}">

<div class="booth-topbar">
  <a href="{{ url('home.html') }}" class="brand">
    <img src="{{ asset('images/logo.png') }}" alt="CZEN" style="height:38px;width:auto;vertical-align:middle;margin-right:6px;">
    <span style="background:linear-gradient(90deg,var(--pink),var(--cyan));background-clip:text;-webkit-background-clip:text;-webkit-text-fill-color:transparent;">CZEN PHOTOBOOTH</span>
  </a>

  <!-- Top View Mode Switcher -->
  <div class="booth-nav-tabs">
    @if($canAccessStudio)
      <button class="booth-nav-btn active" id="tabPhotobooth" onclick="switchView('booth')">📸 Studio Photobooth</button>
    @endif
    <button class="booth-nav-btn{{ $canAccessStudio ? '' : ' active' }}" id="tabBooking" onclick="switchView('booking')">📅 Booking Jadwal (5 Menit)</button>
  </div>

  <div class="links">
    <a href="{{ url('product.html') }}">🛍 Produk</a>
    @if($canAccessStudio)<a href="{{ url('admin.html') }}">⚙ Admin</a>@endif
    <a class="btn-back" href="{{ url('home.html') }}">← Toko</a>
  </div>
</div>

<!-- ========================================================
     1. PHOTOBOOTH VIEW (Camera, Effects, Layouts, Frames, Stickers, Zoom)
     ======================================================== -->
<div class="booth-main" id="boothView" @if(!$canAccessStudio) style="display:none;" @endif>
  <!-- CAMERA (LEFT) -->
  <div class="booth-camera">
    <div class="camera-wrapper" id="cameraWrapper">
      <video id="video" autoplay playsinline></video>
      <canvas id="canvas"></canvas>
      <div class="camera-overlay"><div class="camera-grid"><div class="grid-cell"></div><div class="grid-cell"></div><div class="grid-cell"></div><div class="grid-cell"></div></div></div>
      
      <div class="camera-flash" id="flash"></div>
      <div class="countdown-overlay" id="countdownOverlay" style="display:none;"><span class="countdown-num" id="countdownNum">3</span></div>
      <div class="camera-label">y2k photobooth</div>
    </div>
    <div class="booth-controls">
      <button class="btn-y2k primary" id="btnCapture" onclick="B.capture()">📸 MULAI POTRET</button>
      <button class="btn-y2k secondary" id="btnReset" onclick="B.reset()">↺ Reset All</button>
      <button class="btn-y2k secondary" id="btnRetake" onclick="B.retake()" style="color:#ff6b6b;border-color:#ff6b6b;">📷 Retake Foto</button>
    </div>
    
    <!-- Sticker editor canvas (interactive drag pad) -->
    <div id="stickerDragPad" style="width:100%;max-width:440px;aspect-ratio:3/4;position:relative;background:#111;border-radius:12px;overflow:hidden;border:2px dashed #333;margin-top:14px;min-height:220px;cursor:crosshair;">
      <div id="dragBg" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:#555;font-family:Roboto;font-size:0.8rem;text-align:center;pointer-events:none;z-index:0;padding:20px;line-height:1.6;">
        ✨ Area Stiker ✨<br>Pilih stiker dari panel kanan<br>Drag untuk memindahkan • Scroll / Pinch untuk resize
      </div>
    </div>
  </div>

  <!-- PREVIEW STRIP (CENTER) -->
  <div class="booth-preview-area">
    <div class="preview-card">
      <h3>🖼️ Preview Strip</h3>
      <div class="strip-canvas-wrap"><canvas id="stripPreview"></canvas></div>
      
      <!-- Photo Zoom & Pan Controls -->
      <div style="margin-top:10px;padding:10px;background:#1a1a2e;border-radius:8px;border:1px solid #2a2a3e;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
          <span style="font-size:0.7rem;color:#00e5ff;font-family:Roboto;font-weight:700;">🔍 Zoom &amp; Posisi Foto</span>
          <select id="photoSelect" onchange="selectPhoto(this.value)" style="background:#222;color:#fff;border:1px solid #444;border-radius:4px;font-size:0.75rem;padding:3px 8px;font-family:Roboto;">
            <option value="0">Foto 1</option><option value="1">Foto 2</option><option value="2">Foto 3</option><option value="3">Foto 4</option>
            <option value="4">Foto 5</option><option value="5">Foto 6</option>
          </select>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
          <button onclick="adjustZoom(-0.1)" style="background:#333;color:#fff;border:none;border-radius:4px;width:26px;height:26px;cursor:pointer;font-size:1rem;font-weight:700;">−</button>
          <input type="range" id="zoomSlider" min="1" max="2.5" step="0.05" value="1" oninput="setZoom(parseFloat(this.value))" style="flex:1;accent-color:#00e5ff;">
          <button onclick="adjustZoom(0.1)" style="background:#333;color:#fff;border:none;border-radius:4px;width:26px;height:26px;cursor:pointer;font-size:1rem;font-weight:700;">+</button>
          <button onclick="fitZoom()" style="background:#333;color:#39ff14;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;font-size:0.65rem;font-family:Roboto;white-space:nowrap;font-weight:700;">FIT</button>
        </div>
        <div style="display:flex;align-items:center;gap:6px;margin-top:6px;">
          <span style="font-size:0.65rem;color:#888;width:34px;font-family:Roboto;">Geser:</span>
          <button onclick="panPhoto(-5,0)" style="background:#333;color:#fff;border:none;border-radius:4px;width:22px;height:22px;cursor:pointer;font-size:0.75rem;">◀</button>
          <button onclick="panPhoto(0,-5)" style="background:#333;color:#fff;border:none;border-radius:4px;width:22px;height:22px;cursor:pointer;font-size:0.75rem;">▲</button>
          <button onclick="panPhoto(0,5)" style="background:#333;color:#fff;border:none;border-radius:4px;width:22px;height:22px;cursor:pointer;font-size:0.75rem;">▼</button>
          <button onclick="panPhoto(5,0)" style="background:#333;color:#fff;border:none;border-radius:4px;width:22px;height:22px;cursor:pointer;font-size:0.75rem;">▶</button>
          <button onclick="resetPan()" style="background:#333;color:#ffe600;border:none;border-radius:4px;padding:2px 8px;cursor:pointer;font-size:0.62rem;font-family:Roboto;margin-left:auto;font-weight:700;">RESET</button>
        </div>
      </div>

      <button class="btn-y2k btn-primary btn-strip btn-dl" onclick="B.download()">⬇ Download Strip (.PNG)</button>
      <button class="btn-y2k btn-strip btn-pr" onclick="B.print()">🖨 Print Strip</button>
      @if($canAccessStudio)<button class="btn-y2k btn-strip btn-pr" id="btnSaveResult" onclick="B.saveResult()">💾 Simpan ke Database</button>@endif
    </div>
  </div>

  <!-- PANEL SELECTION (RIGHT) -->
  <div class="booth-panel">
    <div class="panel-card">
      <h3>🎨 Warna Border &amp; Background</h3>
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
        <input type="color" id="borderColorPick" value="#444444" onchange="setBorderColor(this.value)" style="width:40px;height:32px;border:none;border-radius:4px;cursor:pointer;">
        <span style="font-family:Roboto;font-size:0.75rem;color:#aaa;">Warna Border Custom</span>
      </div>
      <div style="display:flex;gap:8px;">
        <button class="frame-chip" id="bgWhite" onclick="setBg('white',this)" style="flex:1;padding:8px;border:2px solid #333;border-radius:6px;background:#fff;color:#000;cursor:pointer;font-family:Roboto;font-size:0.75rem;font-weight:700;">⬜ Putih</button>
        <button class="frame-chip active" id="bgBlack" onclick="setBg('black',this)" style="flex:1;padding:8px;border:2px solid #333;border-radius:6px;background:#000;color:#fff;cursor:pointer;font-family:Roboto;font-size:0.75rem;font-weight:700;">⬛ Hitam</button>
      </div>
    </div>

    <div class="panel-card"><h3>✨ Efek &amp; Filter Visual</h3><div class="filter-grid" id="filterGrid"></div></div>
    <div class="panel-card"><h3>📐 Pilihan Layout Strip</h3><div class="layout-grid" id="layoutGrid"></div></div>
    <div class="panel-card">
      <h3>🖼️ Template Frame &amp; Tema</h3>
      <select id="frameThemeFilter" style="width:100%;padding:9px 10px;margin-bottom:10px;border-radius:6px;border:1px solid #333;background:#111;color:#fff;font-family:Roboto;font-size:0.78rem;">
        <option value="basic">🎨 Basic</option>
        <option value="valentine">❤️ Valentine</option><option value="birthday">🎂 Birthday</option>
        <option value="christmas">🎄 Christmas</option><option value="halloween">🎃 Halloween</option>
        <option value="newyear">🎆 New Year</option><option value="summer">☀️ Summer</option>
        <option value="grad">🎓 Graduation</option><option value="wedding">💒 Wedding</option>
        <option value="baby">👶 Baby</option><option value="travel">✈️ Travel</option>
        <option value="retro">💿 Retro</option><option value="event">🎉 Event</option><option value="custom">🖼️ Custom</option>
      </select>
      <div class="frame-grid" id="frameGrid"></div>
    </div>
    <div class="panel-card">
      <h3>⭐ Pilihan Stiker</h3>
      <div class="sticker-grid" id="stickerGrid"></div>
      <div class="active-tags" id="activeTags"></div>
      <div class="hint">💡 Klik stiker di atas, lalu posisikan di area bawah kamera</div>
    </div>
  </div>
</div>

<!-- ========================================================
     2. BOOKING VIEW (Date, Time 5-min slots, Form, My Bookings)
     ======================================================== -->
<div id="bookingView">
  <div style="background:#1a1a2e;border:1px solid #2a2a3e;border-radius:16px;padding:28px;margin-bottom:24px;">
    <h1 style="font-size:1.5rem;color:#00e5ff;margin-bottom:6px;font-family:Poppins;">📅 Booking Sesi Studio Photobooth</h1>
    <p style="color:#aaa;font-family:Roboto;font-size:0.9rem;margin-bottom:22px;">Pilih tanggal dan jam sesi foto Anda. Setiap sesi berdurasi <strong style="color:#00e5ff;">5 menit</strong>, jam operasional <strong style="color:#00e5ff;">08:00 - 18:00</strong>.</p>
    
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;">
      <div>
        <label style="display:block;font-size:0.8rem;color:#aaa;margin-bottom:6px;font-family:Roboto;">Nama Lengkap</label>
        <input id="bkName" type="text" placeholder="Masukkan nama Anda" required autocomplete="name" style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid #333;background:#111;color:#fff;font-family:Roboto;box-sizing:border-box;">
      </div>
      <div>
        <label style="display:block;font-size:0.8rem;color:#aaa;margin-bottom:6px;font-family:Roboto;">Nomor WhatsApp / HP</label>
        <input id="bkPhone" type="tel" placeholder="08xxxxxxxxxx" required minlength="8" autocomplete="tel" style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid #333;background:#111;color:#fff;font-family:Roboto;box-sizing:border-box;">
      </div>
    </div>

    <div style="margin-bottom:16px;">
      <label style="display:block;font-size:0.8rem;color:#aaa;margin-bottom:6px;font-family:Roboto;">Pilihan Paket Sesi</label>
      <select id="bkPackage" style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid #333;background:#111;color:#fff;font-family:Roboto;box-sizing:border-box;">
        <option value="4-Strip Y2K Edition">📸 4-Strip Y2K Edition (Cetak 2 Strip + Digital File)</option>
        <option value="6-Strip Vintage Session">🎞 6-Strip Vintage Session (Cetak 2 Strip + Digital File)</option>
        <option value="2x2 Grid Party Edition">✨ 2x2 Grid Party Edition (Cetak Full Grid + Digital File)</option>
        <option value="Unlimited Studio 15 Min">🌟 Paket Khusus 15 Menit (Cetak Unlimited + Semua File)</option>
      </select>
    </div>

    <label style="display:block;font-size:0.8rem;color:#aaa;margin-bottom:6px;font-family:Roboto;">Pilih Hari / Tanggal</label>
    <input id="bkDate" type="date" style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid #333;background:#111;color:#fff;font-family:Roboto;margin-bottom:18px;box-sizing:border-box;color-scheme:dark;">

    <label style="display:block;font-size:0.8rem;color:#aaa;margin-bottom:6px;font-family:Roboto;">Pilih Jam Sesi (5 Menit per Sesi)</label>
    <div id="bkSlots" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(76px,1fr));gap:6px;max-height:300px;overflow-y:auto;padding:4px;margin-bottom:18px;border:1px solid #222;border-radius:8px;background:#111;"></div>

    <div id="bkMsg" style="font-family:Roboto;font-size:0.85rem;margin-bottom:12px;min-height:20px;color:#ffe600;"></div>
    <button id="bkSubmit" class="btn-y2k primary" style="width:100%;" onclick="submitBooking()">📸 Pesan Sesi Sekarang</button>
  </div>

  <div style="background:#1a1a2e;border:1px solid #2a2a3e;border-radius:16px;padding:24px;">
    <h2 style="font-size:1.1rem;color:#00e5ff;margin-bottom:14px;font-family:Poppins;letter-spacing:1px;">🗓️ RIWAYAT BOOKING SAYA</h2>
    <div id="myBookings"></div>
  </div>
</div>

<!-- RESULT MODAL -->
<div class="modal-overlay" id="resultModal" onclick="if(event.target===this)this.classList.remove('show')">
  <div class="modal-result">
    <button class="close-modal" onclick="document.getElementById('resultModal').classList.remove('show')">✕</button>
    <img id="resultImg" src="" alt="Photo Strip">
    <h2>✨ Photo Strip Siap! ✨</h2>
    <p>Hasil cetak aesthetic photo strip CZEN</p>
    <div class="btn-row">
      <button class="btn-y2k btn-primary btn-strip btn-dl" style="width:auto;padding:12px 24px;" onclick="B.download()">⬇ Download</button>
      @if($canAccessStudio)<button class="btn-y2k secondary" onclick="B.saveResult()">💾 Simpan</button>@endif
      <button class="btn-y2k secondary" onclick="document.getElementById('resultModal').classList.remove('show')">Tutup</button>
    </div>
  </div>
</div>

<script src="{{ asset('js/database.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script>
(function(){
  var C = window.CZEN;
  var A = window.CZEN.auth;
  var canAccessStudio = document.body.getAttribute('data-studio-access') === 'true';
  var selectedSlot = null;

  // ── Switch between Photobooth & Booking View ──────────
  window.switchView = function(view){
    if(view === 'booth' && !canAccessStudio) view = 'booking';
    var boothView = document.getElementById('boothView');
    var bookingView = document.getElementById('bookingView');
    var tabBooth = document.getElementById('tabPhotobooth');
    var tabBk = document.getElementById('tabBooking');

    if (view === 'booking') {
      boothView.style.display = 'none';
      bookingView.style.display = 'block';
      if(tabBooth) tabBooth.classList.remove('active');
      if(tabBk) tabBk.classList.add('active');
      initBookingPage();
    } else {
      boothView.style.display = 'flex';
      bookingView.style.display = 'none';
      if(tabBooth) tabBooth.classList.add('active');
      if(tabBk) tabBk.classList.remove('active');
    }
  };

  // ── Booking Functions ────────────────────────────────
  function initBookingPage(){
    var dateInput = document.getElementById('bkDate');
    if(!dateInput) return;
    var user = A.getUser();
    if (user) {
      document.getElementById('bkName').value = user.name || '';
      document.getElementById('bkPhone').value = user.phone || '';
    }
    var today = new Date();
    var mm = today.getMonth()+1, dd = today.getDate();
    dateInput.min = today.getFullYear() + '-' + (mm<10?'0'+mm:mm) + '-' + (dd<10?'0'+dd:dd);
    if (!dateInput.value) {
      dateInput.value = dateInput.min;
    }
    dateInput.removeEventListener('change', renderSlots);
    dateInput.addEventListener('change', renderSlots);
    renderSlots();
    renderMyBookings();
  }

  function renderSlots(){
    var date = document.getElementById('bkDate').value;
    var wrap = document.getElementById('bkSlots');
    wrap.innerHTML = '';
    if(!date){
      wrap.innerHTML = '<p style="color:#888;font-family:Roboto;font-size:0.85rem;grid-column:1/-1;padding:10px;">Pilih tanggal terlebih dahulu.</p>';
      return;
    }
    var slots = getBookingSlots();
    var booked = C._bookings.list().filter(function(b){
      return b.date === date && b.status !== 'cancelled';
    }).map(function(b){ return b.time; });

    slots.forEach(function(t){
      var b = document.createElement('button');
      b.type = 'button';
      var isBooked = booked.indexOf(t) !== -1;
      b.textContent = t;
      b.disabled = isBooked;
      b.style.cssText = 'padding:8px 4px;border-radius:6px;cursor:pointer;font-family:Roboto;font-size:0.72rem;border:1px solid #333;background:#1a1a2e;color:'+(isBooked?'#555':'#ccc')+';'+(isBooked?'text-decoration:line-through;cursor:not-allowed;':'');
      if(isBooked){ b.title = 'Sudah dipesan'; }
      else {
        b.onclick = function(){
          document.querySelectorAll('#bkSlots button').forEach(function(x){
            if(!x.disabled){ x.style.borderColor='#333'; x.style.background='#1a1a2e'; x.style.color='#ccc'; x.style.fontWeight='400'; }
          });
          b.style.borderColor = '#00e5ff';
          b.style.background = 'rgba(0,229,255,0.2)';
          b.style.color = '#00e5ff';
          b.style.fontWeight = '700';
          selectedSlot = t;
        };
      }
      wrap.appendChild(b);
    });
  }

  function getBookingSlots(){
    var slots = [];
    var minutes = 8 * 60;
    var closing = 18 * 60;
    while(minutes < closing){
      var hour = Math.floor(minutes / 60);
      var minute = minutes % 60;
      slots.push((hour < 10 ? '0' : '') + hour + ':' + (minute < 10 ? '0' : '') + minute);
      minutes += 5;
    }
    return slots;
  }

  window.submitBooking = function(){
    var date = document.getElementById('bkDate').value;
    var name = document.getElementById('bkName').value.trim();
    var phone = document.getElementById('bkPhone').value.trim();
    var pkg = document.getElementById('bkPackage').value;
    var msg = document.getElementById('bkMsg');
    msg.style.color = '#ffe600';
    if(!date){ msg.textContent = 'Pilih tanggal terlebih dahulu.'; return; }
    if(!selectedSlot){ msg.textContent = 'Pilih jam sesi yang tersedia.'; return; }
    if(!name){ msg.textContent = 'Nama pemesan wajib diisi.'; return; }
    if(!phone){ msg.textContent = 'Nomor WhatsApp / HP wajib diisi.'; return; }

    var user = A.getUser();
    if(!user || !user.email){ msg.textContent = 'Sesi login tidak ditemukan. Silakan login kembali.'; return; }
    var email = user.email;

    C._bookings.add({
      email: email,
      name: name,
      phone: phone,
      date: date,
      time: selectedSlot,
      package: pkg,
      status: 'pending'
    }, function(){
      msg.style.color = '#39ff14';
      msg.textContent = '✅ Berhasil! Sesi ' + date + ' pukul ' + selectedSlot + ' telah dipesan.';
      selectedSlot = null;
      renderSlots();
      renderMyBookings();
    });
  };

  function renderMyBookings(){
    var user = A.getUser();
    var wrap = document.getElementById('myBookings');
    if(!wrap) return;
    var list = C._bookings.list();
    if (user && user.email) {
      list = list.filter(function(b){ return b.email === user.email; });
    }
    list.sort(function(a,b){ return (b.date+' '+b.time).localeCompare(a.date+' '+a.time); });
    if(!list.length){
      wrap.innerHTML = '<p style="color:#888;font-family:Roboto;font-size:0.85rem;">Belum ada jadwal booking yang tercatat.</p>';
      return;
    }
    var h = '';
    list.forEach(function(b){
      var st = b.status === 'confirmed'
        ? '<span style="color:#39ff14;font-weight:700;">✔ Dikonfirmasi</span>'
        : b.status === 'cancelled'
          ? '<span style="color:#ff6b6b;font-weight:700;">✕ Dibatalkan</span>'
          : '<span style="color:#ffe600;font-weight:700;">⏳ Menunggu Konfirmasi</span>';
      var dLabel = b.date;
      try { dLabel = new Date(b.date+'T00:00:00').toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'}); } catch(e){}
      h += '<div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;background:#111;border:1px solid #2a2a3e;border-radius:8px;padding:12px 16px;margin-bottom:8px;font-family:Roboto;">'+
        '<div><div style="font-weight:700;color:#fff;">'+dLabel+' • '+b.time+' <span style="font-size:0.75rem;color:#00e5ff;margin-left:6px;">('+ (b.package||'Photobooth') +')</span></div><div style="font-size:0.72rem;color:#888;">ID: '+b.id+' • Pemesan: '+ (b.name||'-') +'</div></div>'+
        '<div>'+st+'</div>'+
      '</div>';
    });
    wrap.innerHTML = h;
  }

  // ═══════════════════════════════════════════════════════
  //  PHOTOBOOTH ENGINE (Camera, Filters, Frames, Drag Pad)
  // ═══════════════════════════════════════════════════════
  var video = document.getElementById('video');
  var canvas = document.getElementById('canvas');
  var ctx = canvas.getContext('2d');
  var photos = []; // {raw, vw, vh}
  var currentPhoto = 0;
  var currentFilter = 'none';
  var currentLayout = '4strip';
  var currentFrame = 'classic';
  var activeStickers = []; // {emoji, x(%), y(%), size, img, custom}
  var stream = null, isCapturing = false, allowStripGen = false;
  var bgColor = 'black';
  var photoZooms = [1,1,1,1,1,1]; // zoom per photo
  var photoOffX = [0,0,0,0,0,0];  // pan offset X %
  var photoOffY = [0,0,0,0,0,0];  // pan offset Y %
  var activePhotoIdx = 0;         // selected photo index for zoom/pan
  var customBorderColor = '';
  var selectedFrameTheme = 'basic';
  var loadedImages = {};

  // Helper for decorative emojis
  function hDeco(sctx, emoji, x, y, size){
    var args = Array.prototype.slice.call(arguments, 2);
    sctx.font = (size || 14) + 'px "Segoe UI Emoji","Apple Color Emoji","Noto Color Emoji",sans-serif';
    sctx.textAlign = 'center'; sctx.textBaseline = 'middle';
    for(var i=0; i<args.length; i+=3){
      sctx.fillText(args[i], args[i+1], args[i+2]);
    }
  }

  var FILTERS = [
    {id:'none',label:'Normal',color:'#888'},{id:'90s-fade',label:'90s Fade',color:'#c9a88c'},
    {id:'sepia',label:'Sepia',color:'#c4a46c'},{id:'darkroom',label:'Darkroom',color:'#2a1a0a'},
    {id:'bw',label:'B&W',color:'#666'},{id:'fuji',label:'Fuji Film',color:'#8bc4a0'},
    {id:'vivid',label:'Vivid',color:'#ff4488'},{id:'warm',label:'Warm Glow',color:'#e8a040'},
    {id:'cool',label:'Cool Blue',color:'#4090e8'},{id:'vintage',label:'Vintage',color:'#b09070'},
    {id:'glitch',label:'Glitch',color:'#ff00ff'},{id:'pastel',label:'Pastel',color:'#e8c8d8'}
  ];

  var LAYOUTS = [
    {id:'4strip',label:'4-Strip',desc:'Vertikal',slots:4},{id:'2x2',label:'2×2 Grid',desc:'Persegi',slots:4},
    {id:'4flat',label:'4-Flat',desc:'Horizontal',slots:4},{id:'1big',label:'1 Big',desc:'Satu foto',slots:1},
    {id:'6strip',label:'6-Strip',desc:'6 vertikal',slots:6}
  ];

  var FRAMES = [
    // ═══ BASIC ═══
    {id:'classic',label:'Classic',theme:'basic',style:{outer:'#444',inner:'none',width:3,radius:0,title:true}},
    {id:'neon',label:'Neon',theme:'basic',style:{outer:'rgba(0,229,255,0.7)',inner:'rgba(255,105,180,0.3)',width:3,radius:0,title:true}},
    {id:'pink-pop',label:'Pink Pop',theme:'basic',style:{outer:'#ff69b4',inner:'rgba(255,105,180,0.2)',width:3,radius:4,title:true}},
    {id:'bold',label:'Bold White',theme:'basic',style:{outer:'#fff',inner:'none',width:6,radius:0,title:true}},
    {id:'dashed',label:'Dashed',theme:'basic',style:{outer:'#888',inner:'none',width:2,radius:0,title:true,dashed:true}},
    {id:'double',label:'Double',theme:'basic',style:{outer:'#666',inner:'#333',width:3,radius:0,title:true,double:true}},
    {id:'rounded',label:'Rounded',theme:'basic',style:{outer:'#555',inner:'none',width:2,radius:16,title:true}},
    {id:'vhs',label:'VHS',theme:'basic',style:{outer:'#333',inner:'rgba(0,229,255,0.1)',width:2,radius:20,title:true}},
    {id:'polaroid',label:'Polaroid',theme:'basic',style:{outer:'#ddd',inner:'none',width:2,radius:4,title:true,polaroid:true}},
    // ═══ THEMED TEMPLATES ═══
    {id:'tpl-valentine-pink',label:'Valentine Pink',theme:'valentine',desc:'❤️',templatePrefix:'valentine-pink',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#ff4d6d'}},
    {id:'tpl-valentine-rose',label:'Rose Garden',theme:'valentine',desc:'🌹',templatePrefix:'valentine-rose',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#c9184a'}},
    {id:'tpl-birthday-colorful',label:'Birthday Party',theme:'birthday',desc:'🎂',templatePrefix:'birthday-colorful',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#ff6b6b'}},
    {id:'tpl-birthday-gold',label:'Birthday Gold',theme:'birthday',desc:'🎉',templatePrefix:'birthday-gold',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#f9ca24'}},
    {id:'tpl-christmas-red',label:'Christmas Red',theme:'christmas',desc:'🎄',templatePrefix:'christmas-red',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#c41e3a'}},
    {id:'tpl-christmas-green',label:'Merry Christmas',theme:'christmas',desc:'🎅',templatePrefix:'christmas-green',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#2d6a4f'}},
    {id:'tpl-halloween-orange',label:'Halloween',theme:'halloween',desc:'🎃',templatePrefix:'halloween-orange',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#ff6d00'}},
    {id:'tpl-halloween-purple',label:'Spooky Night',theme:'halloween',desc:'👻',templatePrefix:'halloween-purple',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#7b2d8e'}},
    {id:'tpl-newyear-gold',label:'New Year 2026',theme:'newyear',desc:'🎆',templatePrefix:'newyear-gold',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#d4a017'}},
    {id:'tpl-newyear-silver',label:'New Year Eve',theme:'newyear',desc:'🎇',templatePrefix:'newyear-silver',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#8899aa'}},
    {id:'tpl-wedding-white',label:'Wedding Day',theme:'wedding',desc:'💒',templatePrefix:'wedding-white',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#d4d4d4'}},
    {id:'tpl-wedding-gold',label:'Wedding Gold',theme:'wedding',desc:'💍',templatePrefix:'wedding-gold',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#c9a96e'}},
    {id:'tpl-summer-blue',label:'Summer Vibes',theme:'summer',desc:'☀️',templatePrefix:'summer-blue',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#06d6a0'}},
    {id:'tpl-summer-sunset',label:'Sunset Beach',theme:'summer',desc:'🌅',templatePrefix:'summer-sunset',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#ff9f1c'}},
    {id:'tpl-grad-navy',label:'Graduation',theme:'grad',desc:'🎓',templatePrefix:'grad-navy',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#1d3557'}},
    {id:'tpl-grad-gold',label:'Class of 2026',theme:'grad',desc:'🌟',templatePrefix:'grad-gold',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#b8860b'}},
    {id:'tpl-baby-pink',label:'Baby Shower',theme:'baby',desc:'👶',templatePrefix:'baby-pink',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#f8ad9d'}},
    {id:'tpl-baby-blue',label:'Welcome Baby',theme:'baby',desc:'🍼',templatePrefix:'baby-blue',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#90e0ef'}},
    {id:'tpl-travel-passport',label:'Travel Diary',theme:'travel',desc:'✈️',templatePrefix:'travel-passport',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#2b2d42'}},
    {id:'tpl-retro-neon',label:'Retro Vibes',theme:'retro',desc:'💿',templatePrefix:'retro-neon',
      style:{outer:'none',inner:'none',width:0,radius:0,title:true,titleColor:'#ff00ff'}},
    {id:'none',label:'No Frame',theme:'basic',style:{outer:'none',inner:'none',width:0,radius:0,title:false}}
  ];

  // Merge Custom Frames from Admin
  try {
    var customFrames = C._frames.list();
    customFrames.forEach(function(cf){
      FRAMES.push({
        id: cf.id,
        label: cf.name,
        theme: cf.theme || 'custom',
        layout: cf.layout || 'custom',
        desc: '🖼️',
        customTemplate: true,
        rawImg: cf.url || cf.img || '',
        slotW: cf.slot_w || cf.slotW || 600,
        slotH: cf.slot_h || cf.slotH || 180,
        padX: cf.pad_x || cf.padX || 100,
        padY: cf.pad_y || cf.padY || 80,
        gap: cf.gap || 14,
        cols: cf.cols || 1,
        rows: cf.rows || 4,
        slots: cf.slots || 4,
        canvasW: cf.canvas_w || cf.canvasW || 800,
        canvasH: cf.canvas_h || cf.canvasH || 1000,
        style: { outer:'none', inner:'none', width:0, radius:0, title:true, titleColor: cf.border_color || cf.borderColor || '#00e5ff' }
      });
    });
  } catch(e){}

  var STICKERS = ['❤️','⭐','🦋','✨','💿','🌸','💜','🔥','👽','🌈','💎','🎀','🍒','🫧','⚡','🌙','🎵','👾','🪩','💋','🕶️','🍭','🧸','💚','💛'];

  // Merge Custom Stickers from Admin
  try {
    var customStk = C._stickers.list();
    customStk.forEach(function(cs){
      STICKERS.push({ emoji: cs.name, img: cs.url || cs.img, custom: true, name: cs.name });
    });
  } catch(e){}

  document.addEventListener('czen:state-synced', function(){
    FRAMES = FRAMES.filter(function(item){ return !item.customTemplate; });
    STICKERS = STICKERS.filter(function(item){ return typeof item !== 'object' || !item.custom; });
    C._frames.list().forEach(function(cf){
      FRAMES.push({
        id: cf.id, label: cf.name, theme: cf.theme || 'custom', layout: cf.layout || 'custom',
        desc: '🖼️', customTemplate: true, rawImg: cf.url || cf.img || '',
        slotW: cf.slot_w || cf.slotW || 600, slotH: cf.slot_h || cf.slotH || 180,
        padX: cf.pad_x || cf.padX || 100, padY: cf.pad_y || cf.padY || 80,
        gap: cf.gap || 14, cols: cf.cols || 1, rows: cf.rows || 4, slots: cf.slots || 4,
        canvasW: cf.canvas_w || cf.canvasW || 800, canvasH: cf.canvas_h || cf.canvasH || 1000,
        style: { outer:'none', inner:'none', width:0, radius:0, title:true, titleColor: cf.border_color || cf.borderColor || '#00e5ff' }
      });
    });
    C._stickers.list().forEach(function(cs){
      STICKERS.push({ emoji: cs.name, img: cs.url || cs.img, custom: true, name: cs.name });
    });
    buildFrames();
    buildStickers();
  });

  var layout = LAYOUTS[0], frame = FRAMES[0];
  photos = new Array(layout.slots).fill(null);

  window.setBg = function(color, btn){
    bgColor = color;
    document.querySelectorAll('#bgWhite,#bgBlack').forEach(function(b){b.classList.remove('active');});
    if(btn) btn.classList.add('active');
    renderStrip();
  };

  window.setBorderColor = function(color){
    customBorderColor = color;
    renderStrip();
  };

  // ════ BUILD UI GRIDS ════════════
  function buildFilters(){
    var g = document.getElementById('filterGrid'); g.innerHTML = '';
    FILTERS.forEach(function(f){
      var d = document.createElement('div');
      d.className = 'filter-chip' + (f.id === currentFilter ? ' active' : '');
      d.innerHTML = '<div class="swatch" style="background:'+f.color+';"></div>' + f.label;
      d.addEventListener('click', function(){
        currentFilter = f.id;
        document.querySelectorAll('#filterGrid .filter-chip').forEach(function(c){c.classList.remove('active');});
        d.classList.add('active');
        renderStrip();
      });
      g.appendChild(d);
    });
  }

  function buildLayouts(){
    var g = document.getElementById('layoutGrid'); g.innerHTML = '';
    LAYOUTS.forEach(function(l){
      var d = document.createElement('div');
      d.className = 'layout-chip' + (l.id === currentLayout ? ' active' : '');
      var ph = '<div class="preview" style="display:grid;';
      if(l.id === '4strip') ph += 'grid-template-rows:repeat(4,1fr);grid-template-columns:1fr;';
      else if(l.id === '2x2') ph += 'grid-template-rows:repeat(2,1fr);grid-template-columns:repeat(2,1fr);';
      else if(l.id === '4flat') ph += 'grid-template-rows:1fr;grid-template-columns:repeat(4,1fr);';
      else if(l.id === '1big') ph += 'grid-template-rows:1fr;grid-template-columns:1fr;';
      else ph += 'grid-template-rows:repeat(6,1fr);grid-template-columns:1fr;';
      ph += 'gap:1px;">';
      for(var i=0;i<l.slots;i++) ph += '<div></div>'; ph += '</div>';
      d.innerHTML = ph + l.label + '<div style="font-size:0.55rem;color:#555;margin-top:1px;">' + l.desc + '</div>';
      d.addEventListener('click', function(){
        currentLayout = l.id; layout = l;
        document.querySelectorAll('#layoutGrid .layout-chip').forEach(function(c){c.classList.remove('active');});
        d.classList.add('active');
        var old = photos.slice(0, l.slots);
        while(old.length < l.slots) old.push(null);
        photos = old;
        currentPhoto = Math.min(currentPhoto, l.slots);
        if(!frameSupportsLayout(frame, currentLayout)){
          var compatible = FRAMES.filter(function(f){ return f.theme === selectedFrameTheme && frameSupportsLayout(f, currentLayout); });
          if(!compatible.length) compatible = FRAMES.filter(function(f){ return frameSupportsLayout(f, currentLayout); });
          frame = compatible[0] || FRAMES[0];
          currentFrame = frame.id;
          selectedFrameTheme = frame.theme;
          document.getElementById('frameThemeFilter').value = selectedFrameTheme;
        }
        buildFrames();
        renderStrip();
      });
      g.appendChild(d);
    });
  }

  function buildFrames(){
    var g = document.getElementById('frameGrid'); g.innerHTML = '';
    var themeNames = {basic:'🎨 Basic',valentine:'❤️ Valentine',halloween:'🎃 Halloween',christmas:'🎄 Christmas',newyear:'🎆 New Year',birthday:'🎂 Birthday',summer:'☀️ Summer',winter:'❄️ Winter',easter:'🐰 Easter',grad:'🎓 Graduation',wedding:'💒 Wedding',baby:'👶 Baby',travel:'✈️ Travel',retro:'💿 Retro',event:'🎉 Event',custom:'🖼️ Custom'};
    var themeOrder = ['basic','valentine','halloween','christmas','newyear','birthday','summer','winter','easter','grad','wedding','baby','travel','retro','event','custom'];
    
    themeOrder.forEach(function(th){
      if(th !== selectedFrameTheme) return;
      var themeFrames = FRAMES.filter(function(f){ return f.theme === th && frameSupportsLayout(f, currentLayout); });
      if(!themeFrames.length) return;
      var hdr = document.createElement('div');
      hdr.style.cssText = 'grid-column:1/-1;font-size:0.65rem;color:#00e5ff;font-family:Roboto;padding:6px 0 2px;letter-spacing:1px;border-bottom:1px solid #222;margin-top:4px;font-weight:700;';
      hdr.textContent = themeNames[th] || th;
      g.appendChild(hdr);

      themeFrames.forEach(function(f){
        var d = document.createElement('div');
        d.className = 'frame-chip' + (f.id === currentFrame ? ' active' : '');
        if(f.templatePrefix){
          var prevSrc = "{{ asset('frames') }}/" + f.templatePrefix + '_' + currentLayout + '.png';
          d.innerHTML = '<img src="'+prevSrc+'" style="width:100%;height:40px;object-fit:cover;border-radius:4px;margin-bottom:2px;">' + f.label;
        } else if(f.customTemplate && f.rawImg){
          d.innerHTML = '<img src="'+f.rawImg+'" style="width:100%;height:40px;object-fit:cover;border-radius:4px;margin-bottom:2px;">' + f.label;
        } else {
          var style = '';
          if(f.style.outer !== 'none') style += 'border:'+f.style.width+'px solid '+f.style.outer+';';
          if(f.style.double) style += 'outline:2px solid '+f.style.outer+';outline-offset:2px;';
          if(f.style.dashed) style += 'border-style:dashed;';
          if(f.style.radius) style += 'border-radius:'+f.style.radius+'px;';
          var icon = (f.desc || f.label.charAt(0));
          d.innerHTML = '<div class="fpreview" style="'+style+'">'+icon+'</div>' + f.label;
        }
        d.addEventListener('click', function(){
          currentFrame = f.id; frame = f;
          document.querySelectorAll('#frameGrid .frame-chip').forEach(function(c){c.classList.remove('active');});
          d.classList.add('active');
          renderStrip();
        });
        g.appendChild(d);
      });
    });
  }

  function frameSupportsLayout(f, layoutId){
    if(f.customTemplate) return !f.layout || f.layout === 'custom' || f.layout === layoutId;
    if(f.id === 'tpl-newyear-gold') return ['4strip','4flat','6strip'].indexOf(layoutId) !== -1;
    return true;
  }

  document.getElementById('frameThemeFilter').addEventListener('change', function(){
    selectedFrameTheme = this.value;
    var compatible = FRAMES.filter(function(f){ return f.theme === selectedFrameTheme && frameSupportsLayout(f, currentLayout); });
    if(!compatible.length){
      selectedFrameTheme = 'basic';
      this.value = selectedFrameTheme;
      compatible = FRAMES.filter(function(f){ return f.theme === selectedFrameTheme && frameSupportsLayout(f, currentLayout); });
    }
    if(compatible.length){ frame = compatible[0]; currentFrame = frame.id; }
    buildFrames();
    renderStrip();
  });

  function buildStickers(){
    var g = document.getElementById('stickerGrid'); g.innerHTML = '';
    STICKERS.forEach(function(s){
      var b = document.createElement('button');
      var key = (typeof s === 'object') ? (s.name || s.emoji) : s;
      var isActive = activeStickers.some(function(x){ return (x.name || x.emoji) === key; });
      b.className = 'sticker-btn' + (isActive ? ' active' : '');
      if(typeof s === 'object' && s.custom && s.img){
        b.innerHTML = '<img src="'+s.img+'" style="width:70%;height:70%;object-fit:contain;pointer-events:none;">';
        b.title = key;
      } else {
        var display = (typeof s === 'object') ? (s.emoji || s.name) : s;
        b.textContent = display;
        b.title = display;
      }
      b.addEventListener('click', function(){
        var idx = activeStickers.findIndex(function(x){ return (x.name || x.emoji) === key; });
        if(idx >= 0){
          activeStickers.splice(idx, 1);
          b.classList.remove('active');
        } else {
          var stickerData = { x:50, y:50, size:44 };
          if(typeof s === 'object'){
            stickerData.emoji = s.emoji || s.name;
            stickerData.name = s.name || s.emoji;
            stickerData.img = s.img || null;
            stickerData.custom = s.custom || false;
          } else {
            stickerData.emoji = s;
            stickerData.name = s;
            stickerData.img = null;
            stickerData.custom = false;
          }
          activeStickers.push(stickerData);
          b.classList.add('active');
        }
        updateActiveTags();
        renderDragPad();
        renderStrip();
      });
      g.appendChild(b);
    });
  }

  function updateActiveTags(){
    var el = document.getElementById('activeTags');
    if(activeStickers.length === 0){
      el.innerHTML = '<span style="font-size:0.65rem;color:#555;">Belum ada stiker aktif</span>';
      return;
    }
    el.innerHTML = '';
    activeStickers.forEach(function(s, i){
      var t = document.createElement('span'); t.className = 'active-tag';
      var emoji = (s.emoji || s.name || '?');
      t.innerHTML = (s.custom && s.img ? '<img src="'+s.img+'" style="width:14px;height:14px;object-fit:contain;vertical-align:middle;"> ' : '') + emoji + '<span class="rm">✕</span>';
      t.title = 'Klik untuk hapus';
      t.addEventListener('click', function(){
        activeStickers.splice(i, 1);
        updateActiveTags();
        renderDragPad();
        refreshStickerBtns();
        renderStrip();
      });
      el.appendChild(t);
    });
    refreshStickerBtns();
  }

  function refreshStickerBtns(){
    document.querySelectorAll('#stickerGrid .sticker-btn').forEach(function(b){
      var key = b.title || b.textContent || '';
      b.classList.toggle('active', activeStickers.some(function(x){ return (x.name || x.emoji) === key; }));
    });
  }

  // ════ DRAG PAD (STICKER CANVAS) ════
  var dragPad, dragItem = null, pinchDist = 0;

  function renderDragPad(){
    dragPad = document.getElementById('stickerDragPad');
    dragPad.querySelectorAll('.stick-el').forEach(function(el){ el.remove(); });

    activeStickers.forEach(function(s, i){
      var div = document.createElement('div');
      div.className = 'stick-el';
      if(s.custom && s.img){
        div.innerHTML = '<img src="'+s.img+'" style="width:100%;height:100%;object-fit:contain;pointer-events:none;">';
      } else if(s.emoji){
        div.textContent = s.emoji;
      } else {
        div.textContent = s.name || '?';
      }
      div.style.cssText = 'position:absolute;left:'+s.x+'%;top:'+s.y+'%;font-size:'+s.size+'px;transform:translate(-50%,-50%);cursor:grab;user-select:none;z-index:5;filter:drop-shadow(0 2px 4px rgba(0,0,0,0.5));transition:filter 0.1s;';
      div.addEventListener('mouseenter', function(){ div.style.filter='drop-shadow(0 0 10px rgba(255,105,180,0.8))'; });
      div.addEventListener('mouseleave', function(){ if(!dragItem || dragItem.el !== div) div.style.filter='drop-shadow(0 2px 4px rgba(0,0,0,0.5))'; });

      div.addEventListener('mousedown', function(e){ startDrag(e, i, div); });
      div.addEventListener('touchstart', function(e){ startDrag(e, i, div); }, { passive:false });

      var del = document.createElement('span');
      del.textContent = '✕';
      del.style.cssText = 'position:absolute;top:-8px;right:-8px;width:18px;height:18px;border-radius:50%;background:#e74c3c;color:white;font-size:10px;display:none;align-items:center;justify-content:center;cursor:pointer;line-height:1;font-weight:bold;';
      div.addEventListener('mouseenter', function(){ del.style.display='flex'; });
      div.addEventListener('mouseleave', function(){ if(!dragItem) del.style.display='none'; });
      del.addEventListener('click', function(e){
        e.stopPropagation();
        activeStickers.splice(i, 1);
        updateActiveTags();
        renderDragPad();
        renderStrip();
      });
      div.appendChild(del);
      dragPad.appendChild(div);
    });

    dragPad.onclick = function(e){
      if(dragItem || activeStickers.length === 0 || e.target !== dragPad) return;
      var r = dragPad.getBoundingClientRect();
      var x = ((e.clientX - r.left) / r.width) * 100;
      var y = ((e.clientY - r.top) / r.height) * 100;
      var last = activeStickers[activeStickers.length - 1];
      activeStickers.push({ emoji: last.emoji, name: last.name, img: last.img, custom: last.custom, x: Math.round(x), y: Math.round(y), size: 44 });
      updateActiveTags();
      renderDragPad();
      renderStrip();
    };
  }

  function startDrag(e, idx, div){
    e.preventDefault();
    dragItem = { idx: idx, el: div };
    div.style.cursor = 'grabbing';
    div.style.zIndex = '10';
    document.addEventListener('mousemove', onDrag);
    document.addEventListener('mouseup', endDrag);
    document.addEventListener('touchmove', onDrag, { passive:false });
    document.addEventListener('touchend', endDrag);
  }

  function onDrag(e){
    if(!dragItem || !dragPad) return;
    var r = dragPad.getBoundingClientRect();
    if(e.touches && e.touches.length >= 2){
      var t1 = e.touches[0], t2 = e.touches[1];
      var dist = Math.hypot(t2.clientX - t1.clientX, t2.clientY - t1.clientY);
      if(pinchDist > 0){
        var factor = dist / pinchDist;
        var st = activeStickers[dragItem.idx];
        st.size = Math.max(20, Math.min(120, st.size * factor));
        dragItem.el.style.fontSize = st.size + 'px';
      }
      pinchDist = dist;
      return;
    }
    var cx = e.clientX || (e.touches && e.touches[0].clientX) || 0;
    var cy = e.clientY || (e.touches && e.touches[0].clientY) || 0;
    var x = Math.max(5, Math.min(95, ((cx - r.left) / r.width) * 100));
    var y = Math.max(5, Math.min(95, ((cy - r.top) / r.height) * 100));
    dragItem.el.style.left = x + '%';
    dragItem.el.style.top = y + '%';
    activeStickers[dragItem.idx].x = Math.round(x);
    activeStickers[dragItem.idx].y = Math.round(y);
    renderStrip();
  }

  function endDrag(){
    if(dragItem){
      dragItem.el.style.cursor = 'grab';
      dragItem.el.style.zIndex = '5';
      dragItem = null;
    }
    pinchDist = 0;
    document.removeEventListener('mousemove', onDrag);
    document.removeEventListener('mouseup', endDrag);
    document.removeEventListener('touchmove', onDrag);
    document.removeEventListener('touchend', endDrag);
  }

  document.getElementById('stickerDragPad').addEventListener('wheel', function(e){
    e.preventDefault();
    if(activeStickers.length === 0) return;
    var last = activeStickers[activeStickers.length - 1];
    last.size = Math.max(20, Math.min(100, last.size - e.deltaY * 0.15));
    renderDragPad();
    renderStrip();
  }, { passive:false });

  // ════ CAMERA ═══════════════════
  async function initCamera(){
    try {
      stream = await navigator.mediaDevices.getUserMedia({
        video: { width: { ideal: 640 }, height: { ideal: 480 }, facingMode: 'user' },
        audio: false
      });
      video.srcObject = stream;
      await video.play();
    } catch(e) {
      console.warn('Camera access error:', e);
    }
  }

  // ════ CAPTURE ══════════════════
  window.B = {};
  B.capture = function(){
    if(isCapturing) return;
    if(currentPhoto >= layout.slots) B.reset();
    isCapturing = true;
    countdown(3);
  };

  function countdown(n){
    var ov = document.getElementById('countdownOverlay');
    var ne = document.getElementById('countdownNum');
    if(n <= 0){
      ov.style.display = 'none';
      capturePhoto();
      isCapturing = false;
      return;
    }
    ov.style.display = 'flex';
    ne.textContent = n;
    ne.style.animation = 'none';
    void ne.offsetWidth;
    ne.style.animation = 'popIn 0.3s ease-out';
    setTimeout(function(){ countdown(n - 1); }, 900);
  }

  function capturePhoto(){
    var vw = video.videoWidth || 640, vh = video.videoHeight || 480;
    canvas.width = vw; canvas.height = vh;
    ctx.save();
    ctx.translate(vw, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0, vw, vh);
    ctx.restore();

    photos[currentPhoto] = { raw: canvas.toDataURL('image/jpeg', 0.95), vw: vw, vh: vh };
    photoZooms[currentPhoto] = 1;
    photoOffX[currentPhoto] = 0;
    photoOffY[currentPhoto] = 0;
    currentPhoto++;

    var fl = document.getElementById('flash');
    fl.classList.add('fire');
    setTimeout(function(){ fl.classList.remove('fire'); }, 150);
    renderStrip();

    if(currentPhoto >= layout.slots){
      allowStripGen = true;
      document.getElementById('btnCapture').textContent = '📸 ULANGI';
      setTimeout(function(){
        renderStripReady(function(){ showResult(); });
      }, 500);
    } else {
      document.getElementById('btnCapture').textContent = '📸 FOTO ' + (currentPhoto + 1) + '/' + layout.slots;
    }
  }

  // ════ FILTERS ══════════════════
  function applyFilterToDataUrl(dataUrl, vw, vh, filter){
    if(filter === 'none') return dataUrl;
    var tc = document.createElement('canvas'); tc.width = vw; tc.height = vh;
    var tctx = tc.getContext('2d');
    var img = new Image(); img.src = dataUrl;
    tctx.drawImage(img, 0, 0, vw, vh);
    var id = tctx.getImageData(0, 0, vw, vh), d = id.data;
    for(var i=0; i<d.length; i+=4){
      var r = d[i], g = d[i+1], b = d[i+2];
      switch(filter){
        case '90s-fade': d[i]=Math.min(255,r*0.82+30); d[i+1]=Math.min(255,g*0.82+25); d[i+2]=Math.min(255,b*0.82+18); break;
        case 'sepia': d[i]=Math.min(255,r*0.393+g*0.769+b*0.189); d[i+1]=Math.min(255,r*0.349+g*0.686+b*0.168); d[i+2]=Math.min(255,r*0.272+g*0.534+b*0.131); break;
        case 'darkroom': d[i]=Math.max(0,Math.min(255,r*1.35-25)); d[i+1]=Math.max(0,Math.min(255,g*1.25-25)); d[i+2]=Math.max(0,Math.min(255,b*1.15-25)); break;
        case 'bw': var gr=0.299*r+0.587*g+0.114*b; d[i]=d[i+1]=d[i+2]=gr; break;
        case 'fuji': d[i]=Math.min(255,r*1.08+5); d[i+1]=Math.min(255,g*0.94); d[i+2]=Math.min(255,b*1.06-8); break;
        case 'vivid': d[i]=Math.min(255,r*1.4); d[i+1]=Math.min(255,g*1.2); d[i+2]=Math.min(255,b*1.3); break;
        case 'warm': d[i]=Math.min(255,r*1.15+15); d[i+1]=Math.min(255,g*1.05+5); d[i+2]=Math.max(0,b*0.8-10); break;
        case 'cool': d[i]=Math.max(0,r*0.85-5); d[i+1]=Math.min(255,g*1.05); d[i+2]=Math.min(255,b*1.2+10); break;
        case 'vintage': d[i]=Math.min(255,r*0.9+25); d[i+1]=Math.min(255,g*0.85+15); d[i+2]=Math.min(255,b*0.7+10); break;
        case 'glitch': if(Math.floor(i/4)%12<3){d[i]=Math.min(255,r*1.5);d[i+1]=0;d[i+2]=Math.min(255,b*1.3);}else{d[i]=Math.max(0,r-10);d[i+1]=Math.min(255,g+10);d[i+2]=Math.max(0,b-15);} break;
        case 'pastel': d[i]=Math.min(255,r*0.75+60); d[i+1]=Math.min(255,g*0.75+60); d[i+2]=Math.min(255,b*0.75+60); break;
      }
    }
    tctx.putImageData(id, 0, 0);
    return tctx.canvas.toDataURL('image/jpeg', 0.95);
  }

  function getFilteredUrl(idx){
    var p = photos[idx]; if(!p) return null;
    return applyFilterToDataUrl(p.raw, p.vw, p.vh, currentFilter);
  }

  // ════ RENDER STRIP ════════════
  function renderStrip(){
    var pW = 300, pH = 225, gap = 4;
    var cols = 1, rows = 4;
    switch(layout.id){
      case '4strip': cols=1; rows=4; break;
      case '2x2': cols=2; rows=2; break;
      case '4flat': cols=4; rows=1; pW=170; pH=260; break;
      case '1big': cols=1; rows=1; pW=360; pH=480; break;
      case '6strip': cols=1; rows=6; pW=280; pH=180; break;
    }
    var totalW = pW * cols + gap * (cols - 1);
    var totalH = pH * rows + gap * (rows - 1);
    var pad = 30, topPad = 50, botPad = 28;

    var tplInfo = null;
    if(frame.templatePrefix || frame.customTemplate){
      var baseW = 800, baseH = 1000;
      if(!frame.customTemplate){
        var tDim = { '4strip':[360,1020], '2x2':[800,760], '4flat':[800,700], '1big':[800,700], '6strip':[800,900] };
        var td = tDim[currentLayout] || [800,1000];
        baseW = td[0]; baseH = td[1];
      } else {
        baseW = frame.canvasW || 800;
        baseH = frame.canvasH || 1000;
      }
      var scale = Math.min(480 / baseW, 1);
      tplInfo = { W: baseW * scale, H: baseH * scale, scale: scale };
    }

    var sc = document.createElement('canvas');
    if(tplInfo){
      sc.width = Math.round(tplInfo.W);
      sc.height = Math.round(tplInfo.H);
      pad = 0; topPad = 0; botPad = 0;
      totalW = sc.width; totalH = sc.height;
    } else {
      sc.width = totalW + pad * 2;
      sc.height = totalH + topPad + botPad + pad;
    }
    var sctx = sc.getContext('2d');
    sctx.fillStyle = bgColor === 'white' ? '#fff' : '#111';
    sctx.fillRect(0, 0, sc.width, sc.height);

    // Frame outer border
    if(frame.style && frame.style.outer !== 'none'){
      var useColor = (frame.theme === 'basic' && customBorderColor) ? customBorderColor : frame.style.outer;
      sctx.strokeStyle = useColor;
      sctx.lineWidth = frame.style.width || 3;
      if(frame.style.dashed) sctx.setLineDash([8,4]); else sctx.setLineDash([]);
      var bx = pad - 8, by = topPad - 12, bw = totalW + 16, bh = totalH + 24;
      if(frame.style.radius) drawRoundRect(sctx, bx, by, bw, bh, frame.style.radius);
      else sctx.strokeRect(bx, by, bw, bh);
      sctx.setLineDash([]);
    }

    // Inner & double borders
    if(frame.style && frame.style.inner && frame.style.inner !== 'none'){
      var useInner = (frame.theme === 'basic' && customBorderColor) ? customBorderColor : frame.style.inner;
      sctx.strokeStyle = useInner;
      sctx.lineWidth = Math.max(1, (frame.style.width || 3) - 1);
      sctx.strokeRect(pad - 4, topPad - 8, totalW + 8, totalH + 16);
    }
    if(frame.style && frame.style.double){
      sctx.strokeStyle = frame.style.outer;
      sctx.lineWidth = 1;
      sctx.strokeRect(pad - 4, topPad - 8, totalW + 8, totalH + 16);
    }

    function renderTemplateFrame(slots, tplImg){
      var ph = document.createElement('canvas'); ph.width = sc.width; ph.height = sc.height;
      var pctx = ph.getContext('2d');
      for(var si=0; si<slots.length; si++){
        var sl = slots[si];
        if(!photos[si]) continue;
        var u = getFilteredUrl(si); if(!u) continue;
        var img = loadedImages[u] || new Image();
        if(!loadedImages[u]) img.src = u;
        if(!img.complete) continue;
        var pw = (photos[si] && photos[si].vw) ? photos[si].vw : 640;
        var pht = (photos[si] && photos[si].vh) ? photos[si].vh : 480;
        var k = Math.max(sl.w / pw, sl.h / pht);
        var fw = pw * k, fh = pht * k;
        var zz = photoZooms[si] || 1; fw *= zz; fh *= zz;
        var oX = (photoOffX[si] || 0) / 100 * sl.w, oY = (photoOffY[si] || 0) / 100 * sl.h;
        var mX = (fw - sl.w) / 2, mY = (fh - sl.h) / 2;
        if(mX < 0) mX = 0; if(mY < 0) mY = 0;
        oX = Math.max(-mX, Math.min(mX, oX)); oY = Math.max(-mY, Math.min(mY, oY));
        pctx.save();
        pctx.beginPath();
        pctx.rect(sl.x, sl.y, sl.w, sl.h);
        pctx.clip();
        pctx.drawImage(img, sl.x + (sl.w - fw) / 2 + oX, sl.y + (sl.h - fh) * 0.30 + oY, fw, fh);
        pctx.restore();
      }
      sctx.drawImage(ph, 0, 0);
      try {
        if(tplImg && tplImg.complete) {
          var overlay = document.createElement('canvas');
          overlay.width = sc.width; overlay.height = sc.height;
          var octx = overlay.getContext('2d');
          octx.drawImage(tplImg, 0, 0, sc.width, sc.height);
          var pixels = octx.getImageData(0, 0, overlay.width, overlay.height);
          for(var pi = 0; pi < pixels.data.length; pi += 4){
            if(pixels.data[pi] < 45 && pixels.data[pi + 1] < 45 && pixels.data[pi + 2] < 45){
              pixels.data[pi + 3] = 0;
            }
          }
          octx.putImageData(pixels, 0, 0);
          sctx.drawImage(overlay, 0, 0);
        }
      } catch(e){}
    }

    if(frame.templatePrefix || frame.customTemplate){
      try {
        if(frame.customTemplate){
          var tz = {
            W: frame.canvasW || 800,
            H: frame.canvasH || 1000,
            sw: frame.slotW || 600,
            sh: frame.slotH || 180,
            px: frame.padX || 100,
            py: frame.padY || 80,
            gap: frame.gap || 14,
            c: frame.cols || 1,
            r: frame.rows || 4
          };
          var txS = sc.width / tz.W, tyS = sc.height / tz.H;
          var tslots = [];
          for(var si2=0; si2<layout.slots; si2++){
            var c2 = si2 % tz.c, r2 = Math.floor(si2 / tz.c);
            tslots.push({ x:(tz.px+c2*(tz.sw+tz.gap))*txS, y:(tz.py+r2*(tz.sh+tz.gap))*tyS, w:tz.sw*txS, h:tz.sh*tyS });
          }
          var tplImg = loadedImages[frame.rawImg] || new Image();
          if(!loadedImages[frame.rawImg]) tplImg.src = frame.rawImg;
          renderTemplateFrame(tslots, tplImg);
        } else {
          var tplSrc = "{{ asset('frames') }}/" + frame.templatePrefix + '_' + currentLayout + '.png';
          var tplImg2 = loadedImages[tplSrc] || new Image();
          if(!loadedImages[tplSrc]) tplImg2.src = tplSrc;
          var tSizes = {
            '4strip': { W:360, H:1020, sw:300, sh:225, px:30, py:50, gap:4, c:1, r:4 },
            '2x2':    { W:800, H:760,  sw:330, sh:280, px:60, py:120, gap:20, c:2, r:2 },
            '4flat':  { W:800, H:700,  sw:170, sh:260, px:60, py:220, gap:8,  c:4, r:1 },
            '1big':   { W:800, H:700,  sw:640, sh:500, px:80, py:100, gap:0,  c:1, r:1 },
            '6strip': { W:800, H:900,  sw:560, sh:120, px:120, py:60, gap:10, c:1, r:6 }
          };
          var tz2 = tSizes[currentLayout] || tSizes['4strip'];
          var txS2 = sc.width / tz2.W, tyS2 = sc.height / tz2.H;
          var tslots2 = [];
          for(var si3=0; si3<layout.slots; si3++){
            var c3 = si3 % tz2.c, r3 = Math.floor(si3 / tz2.c);
            tslots2.push({ x:(tz2.px+c3*(tz2.sw+tz2.gap))*txS2, y:(tz2.py+r3*(tz2.sh+tz2.gap))*tyS2, w:tz2.sw*txS2, h:tz2.sh*tyS2 });
          }
          renderTemplateFrame(tslots2, tplImg2);
        }
      } catch(e){}
    } else {
      // Standard layout
      for(var idx=0; idx<rows*cols; idx++){
        var col = idx % cols, row = Math.floor(idx / cols);
        var x = pad + col * (pW + gap), y = topPad + row * (pH + gap);
        if(idx < layout.slots && photos[idx]){
          var url = getFilteredUrl(idx);
          if(url){
            var img2 = loadedImages[url] || new Image();
            if(!loadedImages[url]) img2.src = url;
            if(!img2.complete) continue;
            var pvw = (photos[idx] && photos[idx].vw) ? photos[idx].vw : 640;
            var pvh = (photos[idx] && photos[idx].vh) ? photos[idx].vh : 480;
            var fs = Math.max(pW / pvw, pH / pvh);
            var fw2 = pvw * fs, fh2 = pvh * fs;
            var z2 = photoZooms[idx] || 1, ox2 = (photoOffX[idx] || 0) / 100 * pW, oy2 = (photoOffY[idx] || 0) / 100 * pH;
            fw2 *= z2; fh2 *= z2;
            sctx.save();
            sctx.beginPath();
            sctx.rect(x, y, pW, pH);
            sctx.clip();
            var mX3 = (fw2 - pW) / 2, mY3 = (fh2 - pH) / 2;
            if(mX3 < 0) mX3 = 0; if(mY3 < 0) mY3 = 0;
            ox2 = Math.max(-mX3, Math.min(mX3, ox2)); oy2 = Math.max(-mY3, Math.min(mY3, oy2));
            sctx.drawImage(img2, x + (pW - fw2) / 2 + ox2, y + (pH - fh2) * 0.30 + oy2, fw2, fh2);
            sctx.restore();
          }
        }
        sctx.strokeStyle = '#444';
        sctx.lineWidth = 1;
        sctx.strokeRect(x, y, pW, pH);
      }

      if(frame.style && frame.style.deco){
        var bx2 = pad - 8, by2 = topPad - 12, bw2 = totalW + 16, bh2 = totalH + 24;
        frame.style.deco(sctx, sc.width, sc.height, bx2, by2, bw2, bh2);
      }
    }

    // Title for themed frames
    if(frame.style && frame.style.title !== false && frame.theme !== 'basic' && frame.id !== 'none'){
      var ttl = frame.label || layout.label;
      if(frame.theme === 'halloween') ttl = '🎃 TRICK OR TREAT 🎃';
      else if(frame.theme === 'valentine') ttl = '❤️ BE MINE ❤️';
      else if(frame.theme === 'christmas') ttl = '🎄 MERRY XMAS 🎄';
      else if(frame.theme === 'newyear') ttl = '🎆 HNY 2026 🎆';
      else if(frame.theme === 'birthday') ttl = '🎂 HAPPY BDAY 🎂';
      else if(frame.theme === 'summer') ttl = '☀️ SUMMER VIBES ☀️';
      else if(frame.theme === 'winter') ttl = '❄️ WINTER MAGIC ❄️';
      else if(frame.theme === 'easter') ttl = '🐰 HAPPY EASTER 🐰';
      else if(frame.theme === 'grad') ttl = '🎓 CLASS OF 2026 🎓';
      else if(frame.theme === 'baby') ttl = '👶 WELCOME BABY 👶';
      else if(frame.theme === 'wedding') ttl = '💒 FOREVER LOVE 💒';
      else if(frame.theme === 'travel') ttl = '✈️ TRAVEL DIARY ✈️';
      else if(frame.theme === 'retro') ttl = '💿 RETRO VIBES 💿';
      
      var titleY = (frame.templatePrefix || frame.customTemplate) ? (topPad - 8) : (pad - 6);
      sctx.font = 'bold 16px Poppins';
      sctx.textAlign = 'center';
      sctx.fillStyle = frame.style.titleColor || (bgColor === 'white' ? '#111' : '#fff');
      sctx.fillText(ttl, pad + totalW / 2, titleY);
    }

    // Global Stickers on Strip
    activeStickers.forEach(function(st){
      var sx = pad + (st.x / 100) * totalW;
      var sy = topPad + (st.y / 100) * totalH;
      var sz = (st.size / 40 * 48);
      if(st.img && st.custom){
        sctx.save();
        sctx.translate(sx, sy);
        sctx.shadowColor = 'rgba(0,0,0,0.5)';
        sctx.shadowBlur = 3;
        try {
          var si = new Image(); si.src = st.img;
          sctx.drawImage(si, -sz/2, -sz/2, sz, sz);
        } catch(e){}
        sctx.restore();
      } else {
        sctx.font = (st.size / 40 * 36) + 'px "Segoe UI Emoji","Apple Color Emoji","Noto Color Emoji",sans-serif';
        sctx.textAlign = 'center';
        sctx.textBaseline = 'middle';
        sctx.shadowColor = 'rgba(0,0,0,0.6)';
        sctx.shadowBlur = 4;
        sctx.fillText(st.emoji, sx, sy);
        sctx.shadowColor = 'transparent';
        sctx.shadowBlur = 0;
      }
    });

    // Date/Time footer
    sctx.fillStyle = bgColor === 'white' ? '#666' : '#888';
    sctx.font = '8px Roboto';
    sctx.textAlign = 'center';
    var now = new Date();
    sctx.fillText(now.toLocaleDateString('id-ID',{year:'numeric',month:'long',day:'numeric'}) + ' • CZEN PHOTOBOOTH', sc.width/2, sc.height - 10);

    var previewCanvas = document.getElementById('stripPreview');
    previewCanvas.width = sc.width; previewCanvas.height = sc.height;
    var pctx = previewCanvas.getContext('2d');
    pctx.drawImage(sc, 0, 0);
    previewCanvas._dataUrl = sc.toDataURL('image/png');
  }

  function drawRoundRect(ctx,x,y,w,h,r){
    ctx.beginPath();
    ctx.moveTo(x+r,y); ctx.lineTo(x+w-r,y); ctx.quadraticCurveTo(x+w,y,x+w,y+r);
    ctx.lineTo(x+w,y+h-r); ctx.quadraticCurveTo(x+w,y+h,x+w-r,y+h);
    ctx.lineTo(x+r,y+h); ctx.quadraticCurveTo(x,y+h,x,y+h-r);
    ctx.lineTo(x,y+r); ctx.quadraticCurveTo(x,y,x+r,y);
    ctx.closePath(); ctx.stroke();
  }

  function showResult(){
    if(!allowStripGen) return;
    var pc = document.getElementById('stripPreview');
    document.getElementById('resultImg').src = pc._dataUrl || '';
    document.getElementById('resultModal').classList.add('show');
  }

  function loadImage(src){
    if(loadedImages[src]) return Promise.resolve(loadedImages[src]);
    return new Promise(function(resolve){
      var img = new Image();
      img.onload = function(){ loadedImages[src] = img; resolve(img); };
      img.onerror = function(){ resolve(null); };
      img.src = src;
    });
  }

  function renderStripReady(cb){
    var tplSrc = null;
    if(frame.templatePrefix){
      tplSrc = "{{ asset('frames') }}/" + frame.templatePrefix + '_' + currentLayout + '.png';
    } else if(frame.customTemplate && frame.rawImg){
      tplSrc = frame.rawImg;
    }
    var loaders = [];
    if(tplSrc) loaders.push(loadImage(tplSrc));
    for(var i=0; i<layout.slots; i++){
      if(photos[i]) loaders.push(loadImage(getFilteredUrl(i)));
    }
    Promise.all(loaders).then(function(){
      renderStrip();
      if(cb) cb();
    });
  }

  // ════ EXPORTS & CONTROLS (PERBAIKAN) ═══════
  B.download = function(){
    if(!allowStripGen && currentPhoto < layout.slots){
      alert('Ambil ' + layout.slots + ' foto terlebih dahulu ya! 📸');
      return;
    }
    var pc = document.getElementById('stripPreview');
    renderStripReady(function(){
      var a = document.createElement('a');
      a.href = pc._dataUrl || '';
      a.download = 'czen-photobooth-' + Date.now() + '.png';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
    });
  };

  B.saveResult = function(){
    if(!allowStripGen || !document.getElementById('stripPreview')._dataUrl){
      alert('Selesaikan pengambilan foto terlebih dahulu.');
      return;
    }
    var button = document.getElementById('btnSaveResult');
    if(button) { button.disabled = true; button.textContent = 'Menyimpan...'; }
    fetch('/admin/photobooth-results', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({
        title: 'Photobooth ' + new Date().toLocaleString('id-ID'),
        image: document.getElementById('stripPreview')._dataUrl
      })
    }).then(function(response){
      return response.json().then(function(data){ return { ok: response.ok, data: data }; });
    }).then(function(result){
      if(!result.ok) throw new Error(result.data.message || 'Hasil gagal disimpan.');
      alert('Hasil photobooth tersimpan. Admin dapat mengunduhnya dari Manajemen Pesanan > Hasil Photobooth.');
    }).catch(function(error){
      alert(error.message || 'Gagal menyimpan hasil photobooth.');
    }).finally(function(){
      if(button) { button.disabled = false; button.textContent = '💾 Simpan ke Database'; }
    });
  };

  B.print = function(){
    if(!allowStripGen && currentPhoto < layout.slots){
      alert('Ambil ' + layout.slots + ' foto terlebih dahulu ya! 📸');
      return;
    }
    var pc = document.getElementById('stripPreview');
    renderStripReady(function(){
      var imgSrc = pc._dataUrl || '';
      var printWindow = window.open('', '_blank', 'width=500,height=900');
      if(!printWindow) {
        alert('Popup diblokir oleh browser. Izinkan popup untuk mencetak strip foto.');
        return;
      }
      
      // Menggunakan penulisan dokumen HTML yang aman dari syntax error
      printWindow.document.open();
      printWindow.document.write([
        '<!DOCTYPE html>',
        '<' + 'html>',
        '<' + 'head>',
        '  <title>CZEN Photobooth - Print</title>',
        '  <style>',
        '    body { margin:0; background:#fff; padding:20px; display:flex; justify-content:center; align-items:center; }',
        '    img { max-width:100%; height:auto; box-shadow:0 4px 20px rgba(0,0,0,0.2); }',
        '  </style>',
        '<' + '/head>',
        '<' + 'body>',
        '  <img src="' + imgSrc + '" alt="Photo Strip">',
        '<' + '/body>',
        '<' + '/html>'
      ].join('\n'));
      printWindow.document.close();

      setTimeout(function(){
        printWindow.focus();
        printWindow.print();
        printWindow.close();
      }, 500);
    });
  };

  B.retake = function(){
    var idx = activePhotoIdx;
    if(currentPhoto > 0) idx = Math.min(currentPhoto - 1, layout.slots - 1);
    photos[idx] = null;
    currentPhoto = idx;
    allowStripGen = false;
    photoZooms[idx] = 1;
    photoOffX[idx] = 0;
    photoOffY[idx] = 0;
    document.getElementById('btnCapture').textContent = '📸 RETAKE FOTO ' + (idx + 1);
    renderStrip();
  };

  B.reset = function(){
    photos = new Array(layout.slots).fill(null);
    currentPhoto = 0;
    allowStripGen = false;
    isCapturing = false;
    photoZooms = [1,1,1,1,1,1];
    photoOffX = [0,0,0,0,0,0];
    photoOffY = [0,0,0,0,0,0];
    document.getElementById('btnCapture').textContent = '📸 MULAI POTRET';
    renderStrip();
  };

  // ════ ZOOM / PAN CONTROLS ═══════
  window.selectPhoto = function(idx){
    idx = parseInt(idx, 10);
    activePhotoIdx = idx;
    document.getElementById('zoomSlider').value = photoZooms[idx] || 1;
    document.getElementById('photoSelect').value = idx;
  };

  window.adjustZoom = function(delta){
    var z = Math.max(1, Math.min(2.5, (photoZooms[activePhotoIdx] || 1) + delta));
    setZoom(z);
  };

  window.setZoom = function(z){
    photoZooms[activePhotoIdx] = Math.max(1, z);
    document.getElementById('zoomSlider').value = z;
    renderStrip();
  };

  window.fitZoom = function(){
    photoZooms[activePhotoIdx] = 1;
    photoOffX[activePhotoIdx] = 0;
    photoOffY[activePhotoIdx] = 0;
    document.getElementById('zoomSlider').value = 1;
    renderStrip();
  };

  window.panPhoto = function(dx, dy){
    photoOffX[activePhotoIdx] = Math.max(-50, Math.min(50, (photoOffX[activePhotoIdx] || 0) + dx));
    photoOffY[activePhotoIdx] = Math.max(-50, Math.min(50, (photoOffY[activePhotoIdx] || 0) + dy));
    renderStrip();
  };

  window.resetPan = function(){
    photoOffX[activePhotoIdx] = 0;
    photoOffY[activePhotoIdx] = 0;
    photoZooms[activePhotoIdx] = 1;
    document.getElementById('zoomSlider').value = 1;
    renderStrip();
  };

  // ════ INITIALIZATION ═══════════
  buildFilters();
  buildLayouts();
  buildFrames();
  buildStickers();
  updateActiveTags();
  renderStripReady();
  renderDragPad();
  if(canAccessStudio) initCamera();
  if(!canAccessStudio) switchView('booking');

  window.addEventListener('beforeunload', function(){
    if(stream) {
      stream.getTracks().forEach(function(t){ t.stop(); });
    }
  });
})();
</script>
</body>
</html>
