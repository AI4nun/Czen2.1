<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>CZEN SHOP - Login</title>
<link rel="stylesheet" href="{{ asset('style.css') }}">
<style>
  .auth-page { min-height:100vh; background:#f4f6f5; display:flex; flex-direction:column; }
  .auth-container { flex:1; display:flex; align-items:center; justify-content:center; padding:60px 20px; }
  .auth-box { background:#e6f7d7; border-radius:16px; box-shadow:0 8px 40px rgba(86,178,128,0.15); padding:44px 40px; width:100%; max-width:440px; border:1.5px solid rgba(86,178,128,0.2); }
  .auth-box h1 { font-family:Poppins; font-size:1.6rem; font-weight:700; color:#16213e; margin-bottom:4px; text-align:center; }
  .auth-box .subtitle { text-align:center; color:#6b6b6b; font-size:0.9rem; margin-bottom:24px; font-family:Roboto; }
  .auth-box label { display:block; font-size:0.85rem; font-weight:600; color:#1c1c1c; margin-bottom:4px; font-family:Roboto; }
  .auth-box input { width:100%; padding:13px 16px; border:1.5px solid #e0e8e0; border-radius:8px; font-size:0.95rem; font-family:'Alegreya Sans',sans-serif; margin-bottom:14px; box-sizing:border-box; transition:border-color 0.2s; background:#fafcfa; }
  .auth-box input:focus { border-color:#56B280; outline:none; background:#fff; }
  .auth-box .btn-full { width:100%; padding:14px; background:#56B280; color:white; border:none; border-radius:8px; font-size:1rem; font-weight:600; cursor:pointer; font-family:Roboto; margin-top:4px; transition:background 0.2s; }
  .auth-box .btn-full:hover { background:#479f80; }
  .btn-google { width:100%; padding:12px; background:white; color:#444; border:1.5px solid #e0e8e0; border-radius:8px; font-size:0.95rem; font-weight:500; cursor:pointer; font-family:Roboto; display:flex; align-items:center; justify-content:center; gap:10px; margin-bottom:16px; transition:background 0.2s; text-decoration:none; }
  .btn-google:hover { background:#f8faf8; border-color:#ccc; color:#222; }
  .divider { display:flex; align-items:center; gap:12px; margin:16px 0; color:#aaa; font-family:Roboto; font-size:0.8rem; }
  .divider span { flex:1; height:1px; background:#e0e8e0; }
  .auth-box .alt-link { text-align:center; margin-top:18px; font-size:0.88rem; color:#6b6b6b; font-family:Roboto; }
  .auth-box .alt-link a { color:#56B280; text-decoration:none; font-weight:600; cursor:pointer; }
  .auth-box .alt-link a:hover { text-decoration:underline; }
  .auth-box .err { color:#e74c3c; font-size:0.82rem; text-align:center; margin-bottom:10px; display:none; background:#fef0f0; padding:8px 12px; border-radius:6px; }
  .auth-box .alert-session { color:#e74c3c; font-size:0.85rem; text-align:center; margin-bottom:14px; background:#fef0f0; padding:10px 14px; border-radius:8px; border:1px solid #f5c6cb; }
  .auth-box .forgot { text-align:right; margin-top:-8px; margin-bottom:12px; }
  .auth-box .forgot a { color:#6b6b6b; font-size:0.8rem; font-family:Roboto; cursor:pointer; text-decoration:underline; }
  .auth-box .forgot a:hover { color:#56B280; }

  /* Forgot password modal */
  .fp-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:1000; align-items:center; justify-content:center; }
  .fp-overlay.show { display:flex; }
  .fp-box { background:white; border-radius:14px; padding:36px 32px; width:100%; max-width:400px; box-shadow:0 8px 40px rgba(0,0,0,0.15); }
  .fp-box h3 { font-family:Poppins; font-size:1.2rem; font-weight:700; color:#16213e; margin-bottom:4px; }
  .fp-box p { font-family:Roboto; font-size:0.85rem; color:#6b6b6b; margin-bottom:18px; }
  .fp-box input { width:100%; padding:13px 16px; border:1.5px solid #e0e8e0; border-radius:8px; font-size:0.95rem; margin-bottom:14px; box-sizing:border-box; }
  .fp-box .fp-msg { font-family:Roboto; font-size:0.82rem; color:#56B280; text-align:center; margin-bottom:8px; display:none; }
  .fp-box .fp-btns { display:flex; gap:8px; }
  .fp-box .fp-btns button { flex:1; padding:12px; border-radius:8px; font-weight:600; cursor:pointer; font-family:Roboto; font-size:0.9rem; border:none; }
  .fp-box .fp-btns .btn-send { background:#56B280; color:white; }
  .fp-box .fp-btns .btn-cancel { background:#f0f0f0; color:#555; }
  @media (max-width: 520px) {
    .auth-container { padding: 24px 14px; }
    .auth-box { padding: 30px 22px; }
    .auth-box h1 { font-size: 1.4rem; }
  }
</style>
</head>
<body class="auth-page">

<header class="site-header">
  <a href="{{ url('home.html') }}" class="logo" style="text-decoration:none;color:inherit;"><img src="{{ asset('images/logo.png') }}" alt="CZEN SHOP" style="height:52px;width:auto;display:block;margin:0 auto 2px;"><span style="font-size:0.95rem;font-weight:700;letter-spacing:0.5px;display:block;text-align:center;">CZEN SHOP</span></a>
  <nav class="main-nav">
    <a href="{{ url('product.html') }}">Produk</a><a href="{{ url('home.html#tentang') }}">Tentang</a><a href="{{ url('home.html#hubungi') }}">Hubungi Kami</a><a href="{{ url('photobooth.html') }}">Photobooth</a>
  </nav>
  <div class="header-icons">
    <button aria-label="Akun" onclick="location.href='{{ url('login.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;">👤</button>
    <button aria-label="Keranjang" onclick="location.href='{{ url('cart.html') }}'" style="cursor:pointer;background:none;border:none;font-size:1.2rem;position:relative;">🛒<span class="cart-badge" style="position:absolute;top:-6px;right:-8px;background:#56B280;color:white;border-radius:50%;width:16px;height:16px;font-size:9px;display:flex;align-items:center;justify-content:center;">0</span></button>
  </div>
</header>

<div class="auth-container">
  <div class="auth-box">
    <h1>Selamat Datang</h1>
    <p class="subtitle">Login ke akun CZEN SHOP Anda</p>

    @if(session('error'))
      <div class="alert-session">{{ session('error') }}</div>
    @endif

    <div class="err" id="errMsg"></div>

    <!-- Real Google Sign In Button -->
    <a href="{{ url('/auth/google/redirect') }}" class="btn-google" id="googleBtn" onclick="handleGoogleClick(event)">
      <svg width="20" height="20" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
      Sign in with Google
    </a>

    <div class="divider"><span></span>atau login dengan email<span></span></div>

    <label>Email atau Nomor Telepon</label>
    <input type="text" id="email" placeholder="Masukkan email atau nomor telepon">
    <label>Password</label>
    <input type="password" id="password" placeholder="Masukkan password">
    <div class="forgot"><a onclick="showForgot()">Lupa Sandi?</a></div>
    <button class="btn-full" onclick="doLogin()">Login</button>
    <div class="alt-link">Belum punya akun? <a href="{{ url('register.html') }}">Daftar Sekarang</a></div>
  </div>
</div>

<!-- Google Setup Helper Modal (Shown if Client ID is not configured yet in .env) -->
<div class="fp-overlay" id="googleSetupModal">
  <div class="fp-box" style="max-width:440px;">
    <h3>Konfigurasi Google OAuth</h3>
    <p>Untuk login langsung dengan akun Google resmi, pastikan <strong>GOOGLE_CLIENT_ID</strong> dan <strong>GOOGLE_CLIENT_SECRET</strong> sudah diisi di file <code>.env</code>.</p>
    <div style="background:#f9fafb;border:1px solid #e0e0e0;border-radius:8px;padding:12px;font-family:monospace;font-size:0.8rem;margin-bottom:14px;color:#333;line-height:1.5;">
      GOOGLE_CLIENT_ID=your-google-client-id.apps.googleusercontent.com<br>
      GOOGLE_CLIENT_SECRET=your-google-client-secret<br>
      GOOGLE_REDIRECT_URI={{ url('/auth/google/callback') }}
    </div>
    <p style="font-size:0.8rem;color:#888;margin-bottom:16px;">Atau Anda dapat langsung memasukkan email Google Anda di bawah ini untuk masuk:</p>
    <input type="text" id="directGoogleEmail" placeholder="nama@gmail.com">
    <div class="fp-btns">
      <button class="btn-cancel" onclick="closeGoogleSetup()">Tutup</button>
      <button class="btn-send" onclick="loginDirectGoogleEmail()">Lanjutkan</button>
    </div>
  </div>
</div>

<!-- Forgot Password Modal -->
<div class="fp-overlay" id="fpOverlay">
  <div class="fp-box">
    <h3>Lupa Sandi</h3>
    <p>Masukkan email Anda, kami akan mengirimkan link reset password.</p>
    <div class="fp-msg" id="fpMsg"></div>
    <input type="text" id="fpEmail" placeholder="Masukkan email Anda">
    <div class="fp-btns">
      <button class="btn-cancel" onclick="closeForgot()">Batal</button>
      <button class="btn-send" onclick="sendReset()">Kirim Reset Link</button>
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

<script src="https://accounts.google.com/gsi/client" async defer></script>
<script src="{{ asset('js/database.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script>
  var A = window.CZEN.auth;
  var HAS_GOOGLE_CLIENT = {{ config('services.google.client_id') && !str_starts_with(strtolower(config('services.google.client_id')), 'your-') ? 'true' : 'false' }};

  function doLogin() {
    var email = document.getElementById('email').value.trim();
    var pass  = document.getElementById('password').value.trim();
    var err   = document.getElementById('errMsg');
    if (!email || !pass) { err.style.display='block'; err.textContent='Semua kolom harus diisi.'; return; }
    
    A.login(email, pass, function(result){
      if (!result.ok) { err.style.display='block'; err.textContent=result.msg || 'Login gagal'; return; }
      location.href = result.admin ? 'admin.html' : 'profile.html';
    });
  }

  function handleGoogleClick(e) {
    if (HAS_GOOGLE_CLIENT) {
      // Direct redirect to real Google OAuth Screen
      return true;
    } else {
      e.preventDefault();
      document.getElementById('googleSetupModal').classList.add('show');
    }
  }

  function closeGoogleSetup() {
    document.getElementById('googleSetupModal').classList.remove('show');
  }

  function loginDirectGoogleEmail() {
    var email = document.getElementById('directGoogleEmail').value.trim();
    if (!email || email.indexOf('@') < 0) {
      alert('Masukkan alamat email Google yang valid.');
      return;
    }
    var name = email.split('@')[0].replace(/[._]/g,' ');
    name = name.charAt(0).toUpperCase() + name.slice(1);
    
    A.loginWithGoogle(name, email, null, function(res){
      if (res && res.ok) {
        location.href = 'profile.html';
      } else {
        alert(res.msg || 'Login gagal');
      }
    });
  }

  // Google One-Tap SDK Init (if client_id is present)
  window.onload = function() {
    var clientId = "{{ config('services.google.client_id') }}";
    if (clientId && window.google && google.accounts && google.accounts.id) {
      google.accounts.id.initialize({
        client_id: clientId,
        callback: function(response) {
          if (response.credential) {
            fetch('/auth/google', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
              },
              body: JSON.stringify({ credential: response.credential })
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
              if (res.ok) {
                location.href = 'profile.html';
              }
            });
          }
        }
      });
      google.accounts.id.prompt();
    }
  };

  window.showForgot = function(){ document.getElementById('fpOverlay').classList.add('show'); };
  window.closeForgot = function(){ document.getElementById('fpOverlay').classList.remove('show'); };

  window.sendReset = function(){
    var email = document.getElementById('fpEmail').value.trim();
    var msg = document.getElementById('fpMsg');
    if (!email) { msg.style.display='block'; msg.textContent='Mohon masukkan email Anda.'; msg.style.color='#e74c3c'; return; }
    msg.style.display = 'block';
    msg.style.color = '#56B280';
    msg.textContent = 'Link reset password telah dikirim ke '+email+'. Silakan cek inbox Anda.';
    document.getElementById('fpEmail').value = '';
    setTimeout(function(){ closeForgot(); msg.style.display='none'; }, 2500);
  };
</script>
</body>
</html>
