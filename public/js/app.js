/* ============================================
   CZEN SHOP — app.js (v3 — Full-Stack Laravel & SQL)
   ============================================ */
(function(){
  'use strict';

  // ── CSRF & API Helpers ──────────────────────────────
  function getCsrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function apiPost(url, data, cb) {
    try {
      fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify(data)
      })
      .then(function(res){ return res.json(); })
      .then(function(resData){ if(typeof cb === 'function') cb(resData); })
      .catch(function(err){ console.warn('API error:', err); if(typeof cb === 'function') cb({ ok: false, error: err }); });
    } catch(e) {
      if(typeof cb === 'function') cb({ ok: false, error: e });
    }
  }

  function apiGet(url, cb) {
    try {
      fetch(url, { headers: { 'Accept': 'application/json' } })
      .then(function(res){ return res.json(); })
      .then(function(resData){ if(typeof cb === 'function') cb(resData); })
      .catch(function(err){ if(typeof cb === 'function') cb(null); });
    } catch(e) {
      if(typeof cb === 'function') cb(null);
    }
  }

  // ── Storage helper (safe for preview & fallback) ────
  var storageNotified = false;
  function persist(key, value){
    try {
      localStorage.setItem(key, value);
      return true;
    } catch(e) {
      if (!storageNotified) {
        storageNotified = true;
      }
      return false;
    }
  }

  // ── Default products ─────────────────────────────────
  function mkd(desc,w,d,c,a,m){return{detail:desc,weight:w,dimension:d,color:c,appearance:a,material:m};}
  var DEFAULT_PRODUCTS = [
    {id:1,name:"Keramik Foto Mickey",img:"1",price:10000,desc:mkd("Desain Mickey Mouse klasik yang timeless, dibuat dengan teknik sablon premium di atas keramik berkualitas. Cocok untuk hadiah atau koleksi pribadi.","400g","10cm x 5cm","Hitam & Putih Klasik","Glossy finish dengan warna tajam dan tahan lama","Keramik porselen grade A")},
    {id:2,name:"Keramik Foto Baju",img:"2",price:10000,desc:mkd("Desain kaos stylish yang cocok untuk pecinta fashion. Dibuat dengan teknik cetak digital resolusi tinggi di atas keramik.","380g","10cm x 5cm","Multi-warna Cerah","Permukaan glossy dengan detail tajam","Keramik stoneware premium")},
    {id:3,name:"Keramik Foto Buah",img:"3",price:10000,desc:mkd("Desain buah segar penuh warna yang mencerahkan ruangan. Dibuat handmade dengan teknik sablon berkualitas.","390g","10cm x 5cm","Merah & Hijau segar","Finishing glossy, warna vibrant tahan pudar","Keramik porselen grade A")},
    {id:4,name:"Mickey Pantai",img:"4",price:10000,desc:mkd("Mickey Mouse edisi liburan pantai dengan nuansa tropis yang ceria. Cocok untuk dekorasi ruang santai atau kamar anak.","400g","10cm x 5cm","Kuning & Biru Tropis","Glossy finish, tahan air dan sinar UV","Keramik dolomit premium")},
    {id:5,name:"Keramik Doll",img:"5",price:10000,desc:mkd("Desain boneka teddy bear yang menggemaskan, dibuat dengan teknik sablon khusus agar detail bulu terlihat hidup.","370g","10cm x 5cm","Coklat Lembut","Tekstur glossy lembut, warna earth-tone hangat","Keramik stoneware premium")},
    {id:6,name:"Keramik Foto Happy Time",img:"6",price:10000,desc:mkd("Desain perayaan penuh keceriaan dengan pita dan confetti. Sempurna untuk hadiah ulang tahun atau momen spesial.","385g","10cm x 5cm","Pink & Gold Ceria","Glossy premium dengan aksen metalik gold","Keramik porselen grade A")},
    {id:7,name:"Keramik Foto Sweet Bee",img:"7",price:10000,desc:mkd("Desain lebah lucu dengan sentuhan warna pastel yang menggemaskan. Cocok untuk dekorasi kamar anak atau nursery.","375g","10cm x 5cm","Kuning Pastel & Hitam","Matte-soft finish, aman untuk anak","Keramik dolomit ringan")},
    {id:8,name:"Keramik Foto Koala",img:"8",price:10000,desc:mkd("Desain koala Australia yang menggemaskan dengan pose santai. Dibuat dengan teknik cetak presisi tinggi di atas keramik.","395g","10cm x 5cm","Abu-abu Natural","Permukaan glossy dengan efek bulu halus","Keramik porselen grade A")},
    {id:9,name:"Keramik Foto Bunga",img:"9",price:10000,desc:mkd("Desain rangkaian bunga garden yang elegan dan timeless. Dibuat dengan teknik sablon premium warna-warni.","390g","10cm x 5cm","Multi-warna Floral","Glossy vibrant, tahan lama tidak pudar","Keramik porselen grade A")},
    {id:10,name:"Keramik Foto Sunset",img:"10",price:10000,desc:mkd("Desain pemandangan matahari terbenam yang dramatis dan hangat. Cocok untuk menciptakan atmosfer cozy di ruangan Anda.","400g","10cm x 5cm","Orange & Ungu Senja","Glossy premium dengan gradasi warna halus","Keramik stoneware premium")},
    {id:11,name:"Keramik Foto Anjing",img:"11",price:10000,desc:mkd("Desain anjing lucu yang menggemaskan untuk pecinta hewan. Dibuat dengan teknik cetak digital berkualitas tinggi.","385g","10cm x 5cm","Coklat & Krem","Matte finish dengan detail bulu natural","Keramik dolomit ringan")},
    {id:12,name:"Keramik Foto Kelinci",img:"12",price:10000,desc:mkd("Desain kelinci imut dengan pose menggemaskan. Sempurna untuk hadiah Paskah atau dekorasi kamar anak.","375g","10cm x 5cm","Putih & Pink Soft","Glossy soft finish, warna pastel menenangkan","Keramik porselen grade A")},
    {id:13,name:"Keramik Foto Burung",img:"13",price:10000,desc:mkd("Desain burung cantik dengan detail bulu yang hidup. Dibuat handmade dengan teknik sablon presisi.","380g","10cm x 5cm","Biru & Kuning Cerah","Glossy finish dengan detail tajam","Keramik stoneware premium")},
    {id:14,name:"Keramik Foto Bintang",img:"14",price:10000,desc:mkd("Desain bintang malam yang magis dengan sentuhan glitter. Sempurna untuk dekorasi kamar tidur dengan tema langit.","390g","10cm x 5cm","Gold & Navy","Glossy dengan efek shimmer bintang","Keramik porselen grade A")},
    {id:15,name:"Keramik Foto Hati",img:"15",price:10000,desc:mkd("Desain hati romantis dengan warna-warna love yang hangat. Cocok untuk hadiah Valentine atau anniversary.","370g","10cm x 5cm","Merah & Pink Romantis","Glossy premium, warna love yang dalam","Keramik dolomit premium")},
    {id:16,name:"Keramik Foto Bulan",img:"16",price:10000,desc:mkd("Desain bulan purnama yang dramatis dengan latar langit malam. Menciptakan suasana tenang dan misterius.","395g","10cm x 5cm","Silver & Dark Blue","Matte-soft dengan efek moonlight","Keramik stoneware premium")},
    {id:17,name:"Keramik Foto Matahari",img:"17",price:10000,desc:mkd("Desain matahari ceria dengan sinar yang hangat. Memberikan energi positif untuk ruangan Anda.","385g","10cm x 5cm","Kuning & Orange Terang","Glossy vibrant, tahan pudar di bawah sinar","Keramik porselen grade A")},
    {id:18,name:"Keramik Foto Awan",img:"18",price:10000,desc:mkd("Desain awan fluffy dengan nuansa langit yang menenangkan. Cocok untuk menciptakan atmosfer dreamy di ruangan.","375g","10cm x 5cm","Putih & Biru Langit","Soft matte finish, warna calming","Keramik dolomit ringan")},
    {id:19,name:"Keramik Foto Pohon",img:"19",price:10000,desc:mkd("Desain pohon dengan dedaunan hijau yang menyegarkan. Membawa nuansa alam ke dalam ruangan Anda.","390g","10cm x 5cm","Hijau Natural","Glossy natural, warna earthy tone","Keramik stoneware premium")},
    {id:20,name:"Keramik Foto Ikan",img:"20",price:10000,desc:mkd("Desain ikan koi yang elegan dengan gerakan air yang mengalir. Simbol keberuntungan dan kemakmuran.","400g","10cm x 5cm","Orange & Putih Koi","Glossy premium dengan efek sisik metalik","Keramik porselen grade A")},
    {id:21,name:"Keramik Foto Gajah",img:"21",price:10000,desc:mkd("Desain gajah yang bijaksana dengan sentuhan etnik. Simbol kekuatan dan kebijaksanaan untuk dekorasi rumah.","410g","10cm x 5cm","Abu-abu Etnik","Matte finish dengan tekstur alami","Keramik stoneware premium")},
    {id:22,name:"Keramik Foto Penguin",img:"22",price:10000,desc:mkd("Desain penguin lucu dari kutub selatan yang menggemaskan. Cocok untuk koleksi hewan atau hadiah unik.","380g","10cm x 5cm","Hitam & Putih Kontras","Glossy finish dengan detail tajam","Keramik dolomit ringan")},
    {id:23,name:"Keramik Foto Lumba",img:"23",price:10000,desc:mkd("Desain lumba-lumba yang ceria melompat di lautan. Simbol kebebasan dan keceriaan untuk ruangan Anda.","395g","10cm x 5cm","Biru Laut & Silver","Glossy premium dengan efek ombak","Keramik porselen grade A")}
  ];

  // ── Products (persisted in localStorage & database) ─
  var products = (function(){
    try {
      var saved = JSON.parse(localStorage.getItem('czen_products'));
      if (saved && saved.length) return saved;
    } catch(e) {}
    return JSON.parse(JSON.stringify(DEFAULT_PRODUCTS));
  })();

  function saveProducts(){ persist('czen_products', JSON.stringify(products)); }

  // ── Migration: ensure colors, stocks, solds exist ────
  (function(){
    var changed = false;
    products.forEach(function(p){
      if (!p.colors) { p.colors = ['Putih','Hitam','Merah','Biru']; changed = true; }
      if (typeof p.createdAt === 'undefined') { p.createdAt = null; changed = true; }
      if (!p.stocks) {
        var st = {};
        if (p.colors && p.colors.length) { p.colors.forEach(function(c){ st[c] = 20; }); }
        else { st[''] = null; }
        p.stocks = st; changed = true;
      }
      if (!p.solds) {
        var sd = {};
        if (p.colors && p.colors.length) { p.colors.forEach(function(c){ sd[c] = 0; }); }
        else { sd[''] = 0; }
        p.solds = sd; changed = true;
      }
    });
    if (changed) saveProducts();
  })();

  // ── Orders ───────────────────────────────────────────
  var orders = (function(){
    try { return JSON.parse(localStorage.getItem('czen_orders') || '[]'); }
    catch(e) { return []; }
  })();
  function saveOrders(){ persist('czen_orders', JSON.stringify(orders)); }

  // ── Users DB ─────────────────────────────────────────
  var usersDB = (function(){
    try { return JSON.parse(localStorage.getItem('czen_users') || '[]'); }
    catch(e) { return []; }
  })();
  function saveUsers(){ persist('czen_users', JSON.stringify(usersDB)); }

  // ── Custom stickers ──────────────────────────────────
  var customStickers = (function(){
    try { return JSON.parse(localStorage.getItem('czen_stickers') || '[]'); }
    catch(e) { return []; }
  })();
  function saveStickers(){ persist('czen_stickers', JSON.stringify(customStickers)); }

  // ── Custom frames ────────────────────────────────────
  var customFrames = (function(){
    try { return JSON.parse(localStorage.getItem('czen_frames') || '[]'); }
    catch(e) { return []; }
  })();
  function saveFrames(){ persist('czen_frames', JSON.stringify(customFrames)); }

  // ── Wishlist ─────────────────────────────────────────
  var wishlist = (function(){
    try { return JSON.parse(localStorage.getItem('czen_wishlist') || '{}'); }
    catch(e) { return {}; }
  })();
  function saveWishlist(){ persist('czen_wishlist', JSON.stringify(wishlist)); }

  // ── Reviews ──────────────────────────────────────────
  var reviews = (function(){
    try { return JSON.parse(localStorage.getItem('czen_reviews') || '[]'); }
    catch(e) { return []; }
  })();
  function saveReviews(){ persist('czen_reviews', JSON.stringify(reviews)); }

  // ── Photobooth bookings ──────────────────────────────
  var bookings = (function(){
    try { return JSON.parse(localStorage.getItem('czen_bookings') || '[]'); }
    catch(e) { return []; }
  })();
  function saveBookings(){ persist('czen_bookings', JSON.stringify(bookings)); }

  // ═══════════════════════════════════════════════════════
  //  PUBLIC API
  // ═══════════════════════════════════════════════════════
  window.CZEN = {

    // ── Products ───────────────────────────────────────
    get products(){ return products; },
    set products(v){ products = v; saveProducts(); },
    find: function(id){ return products.find(function(p){return p.id===id || String(p.id)===String(id);}); },
    thumb: function(p){
      if(!p) return 'public/images/1.png';
      var s = (p.images && p.images.length) ? p.images[0] : (p.img || '1');
      s = String(s || '1');
      return s.indexOf('data:')===0 || s.indexOf('http')===0 ? s : 'public/images/'+s+'.png';
    },

    // ── Stok & terjual (per warna) ────────────────────
    stockOf: function(p, color){
      var k = color || '';
      var s = (p && p.stocks) ? p.stocks[k] : undefined;
      return (s === null || s === undefined) ? null : s;
    },
    soldOf: function(p, color){
      var k = color || '';
      return (p && p.solds && p.solds[k]) ? p.solds[k] : 0;
    },
    soldTotal: function(p){
      var t = 0;
      if (p && p.solds) { for (var k in p.solds) { t += (p.solds[k] || 0); } }
      return t;
    },
    stockLabel: function(p, color){
      var s = this.stockOf(p, color);
      return (s === null || s === undefined) ? 'Tersedia' : String(s);
    },
    stockTotal: function(p){
      var keys = (p && p.colors && p.colors.length) ? p.colors : [''];
      var anyNull = false, sum = 0;
      keys.forEach(function(k){
        var v = (p && p.stocks) ? p.stocks[k] : undefined;
        if (v === null || v === undefined) anyNull = true;
        else sum += (v || 0);
      });
      return anyNull ? null : sum;
    },

    // ── Product CRUD (admin) ───────────────────────────
    _products: {
      list: function(){ return products; },
      add: function(p, cb){
        var maxId = products.reduce(function(m,x){return Math.max(m,x.id||0);},0);
        p.id = maxId + 1;
        p.createdAt = p.createdAt || new Date().toISOString();
        if (!p.stocks) {
          var st = {};
          if (p.colors && p.colors.length) { p.colors.forEach(function(c){ st[c] = 20; }); }
          else { st[''] = null; }
          p.stocks = st;
        }
        if (!p.solds) {
          var sd = {};
          if (p.colors && p.colors.length) { p.colors.forEach(function(c){ sd[c] = 0; }); }
          else { sd[''] = 0; }
          p.solds = sd;
        }
        products.push(p);
        saveProducts();
        var payload = Object.assign({}, p);
        if (payload.desc && typeof payload.desc === 'object') {
          payload.detail = payload.desc.detail || '';
          payload.weight = payload.desc.weight || '';
          payload.dimension = payload.desc.dimension || '';
          payload.color = payload.desc.color || '';
          payload.appearance = payload.desc.appearance || '';
          payload.material = payload.desc.material || '';
          delete payload.desc;
        }
        apiPost('/admin/products/add', payload, function(res){
          if(res && res.product) {
            Object.assign(p, res.product);
            saveProducts();
          } else {
            products = products.filter(function(product){ return product !== p; });
            saveProducts();
          }
          if(typeof cb === 'function') cb(res);
        });
        return p;
      },
      recordSale: function(items){
        var changed = false;
        (items || []).forEach(function(it){
          var p = products.find(function(x){ return x.id === it.id || String(x.id)===String(it.id); });
          if (!p) return;
          var k = it.color || '';
          if (!p.stocks) p.stocks = {};
          if (!p.solds) p.solds = {};
          var cur = p.stocks[k];
          if (cur !== null && cur !== undefined) {
            p.stocks[k] = Math.max(0, (cur || 0) - (it.qty || 1));
          }
          p.solds[k] = (p.solds[k] || 0) + (it.qty || 1);
          changed = true;
        });
        if (changed) saveProducts();
      },
      update: function(id, data, cb){
        var idx = products.findIndex(function(p){return p.id===id || String(p.id)===String(id);});
        if(idx===-1) return null;
        var previous = Object.assign({}, products[idx]);
        Object.keys(data).forEach(function(k){ products[idx][k] = data[k]; });
        saveProducts();
        var payload = Object.assign({}, data);
        if (payload.desc && typeof payload.desc === 'object') {
          payload.detail = payload.desc.detail || '';
          payload.weight = payload.desc.weight || '';
          payload.dimension = payload.desc.dimension || '';
          payload.color = payload.desc.color || '';
          payload.appearance = payload.desc.appearance || '';
          payload.material = payload.desc.material || '';
          delete payload.desc;
        }
        apiPost('/admin/products/' + id + '/update', payload, function(res){
          if (res && res.product) {
            products[idx] = res.product;
            saveProducts();
          } else {
            products[idx] = previous;
            saveProducts();
          }
          if(typeof cb === 'function') cb(res);
        });
        return products[idx];
      },
      remove: function(id, cb){
        var previous = products.slice();
        products = products.filter(function(p){return p.id!==id && String(p.id)!==String(id);});
        saveProducts();
        apiPost('/admin/products/' + id + '/delete', {}, function(res){
          if(!res || !res.ok) {
            products = previous;
            saveProducts();
          }
          if(typeof cb === 'function') cb(res);
        });
      }
    },

    // ── Orders (admin + receipt) ───────────────────────
    _orders: {
      list: function(){ return orders; },
      add: function(o, cb){
        if (!o.id) o.id = 'ORD-'+Date.now().toString(36).toUpperCase();
        var existing = orders.find(function(x){ return x.id === o.id; });
        if (existing) {
          Object.keys(o).forEach(function(k){ existing[k] = o[k]; });
          saveOrders();
          if(typeof cb === 'function') cb(existing);
          return existing;
        }
        o.createdAt = o.createdAt || new Date().toISOString();
        orders.unshift(o);
        saveOrders();
        apiPost('/checkout/process', o, function(res){
          if (res && res.ok && res.order) {
            Object.assign(o, res.order);
            saveOrders();
          } else {
            orders = orders.filter(function(order){ return order !== o; });
            saveOrders();
          }
          if(typeof cb === 'function') cb(res);
        });
        return o;
      },
      updateStatus: function(id, status, cb){
        var o = orders.find(function(x){return x.id===id;});
        if(o){ o.status = status; saveOrders(); }
        apiPost('/admin/orders/' + id + '/status', { status: status }, function(){
          if(typeof cb === 'function') cb(o);
        });
        return o;
      },
      remove: function(id, cb){
        orders = orders.filter(function(x){return x.id!==id;});
        saveOrders();
        apiPost('/admin/orders/' + id + '/delete', {}, function(){
          if(typeof cb === 'function') cb(res);
        });
      }
    },

    // ── Users (admin) ──────────────────────────────────
    _users: {
      list: function(){ return usersDB; },
      remove: function(email, cb){
        var u = usersDB.find(function(x){return x.email===email;});
        usersDB = usersDB.filter(function(x){return x.email!==email;});
        saveUsers();
        if(u && u.id) {
          apiPost('/admin/users/' + u.id + '/delete', {}, function(){
            if(typeof cb === 'function') cb(true);
          });
        } else if(typeof cb === 'function') cb(true);
      },
      toggleBlock: function(email, cb){
        var u = usersDB.find(function(x){return x.email===email;});
        if(u){
          u.blocked = !u.blocked;
          saveUsers();
          if(u.id) {
            apiPost('/admin/users/' + u.id + '/toggle-block', {}, function(){
              if(typeof cb === 'function') cb(u);
            });
          } else if(typeof cb === 'function') cb(u);
        }
        return u;
      }
    },

    // ── Auth ───────────────────────────────────────────
    auth: {
      _current: (function(){
        try { return JSON.parse(localStorage.getItem('czen_user')||'null'); }
        catch(e){ return null; }
      })(),
      getUser: function(){ return this._current; },
      setUser: function(u){
        this._current = u;
        persist('czen_user', JSON.stringify(u));
      },
      logout: function(cb){
        this._current = null;
        try { localStorage.removeItem('czen_user'); } catch(e) {}
        apiPost('/logout', {}, function(){
          if(typeof cb === 'function') cb();
        });
      },
      loggedIn: function(){ return !!this._current; },
      isAdmin: function(){ return this._current && this._current.role === 'admin'; },
      name: function(){
        var u = this._current;
        return u ? (u.name || u.email || 'User') : '';
      },
      login: function(email, password, cb){
        var self = this;
        apiPost('/login', { email: email, password: password }, function(res){
          if(res && res.ok){
            var u = res.user || { email: email, name: res.admin ? 'Admin CZEN' : email.split('@')[0], role: res.admin ? 'admin' : 'user' };
            self.setUser(u);
            if(typeof cb === 'function') cb({ ok: true, admin: res.admin });
          } else {
            // Local fallback check
            if (email === 'admin@czenshop.com' && password === 'admin123') {
              self.setUser({ email: email, name: 'Admin CZEN', role: 'admin' });
              if(typeof cb === 'function') cb({ ok: true, admin: true });
              return;
            }
            var found = usersDB.find(function(u){ return u.email === email && u.password === password; });
            if (found) {
              if (found.blocked) { if(typeof cb === 'function') cb({ ok: false, msg: 'Akun Anda telah diblokir.' }); return; }
              self.setUser({ email: found.email, name: found.name, role: 'user' });
              if(typeof cb === 'function') cb({ ok: true, admin: false });
              return;
            }
            if (password && password.length >= 4) {
              self.setUser({ email: email, name: email.split('@')[0] || email, role: 'user' });
              if(typeof cb === 'function') cb({ ok: true, admin: false });
              return;
            }
            if(typeof cb === 'function') cb({ ok: false, msg: (res && res.msg) ? res.msg : 'Email atau password salah.' });
          }
        });
      },
      register: function(name, email, password, cb){
        var self = this;
        apiPost('/register', { name: name, email: email, password: password }, function(res){
          if(res && res.ok){
            var u = res.user || { name: name, email: email, role: 'user' };
            self.setUser(u);
            if(typeof cb === 'function') cb({ ok: true });
          } else {
            // Local fallback
            var exists = usersDB.find(function(u){return u.email===email;});
            if (exists) { if(typeof cb === 'function') cb({ ok: false, msg: 'Email sudah terdaftar.' }); return; }
            var user = { name: name, email: email, password: password, blocked: false, createdAt: new Date().toISOString() };
            usersDB.push(user);
            saveUsers();
            self.setUser({ email: email, name: name, role: 'user' });
            if(typeof cb === 'function') cb({ ok: true });
          }
        });
      },
      loginWithGoogle: function(name, email, picture, cb){
        var self = this;
        apiPost('/auth/google', { name: name, email: email, picture: picture }, function(res){
          if(res && res.ok){
            var u = res.user || { name: name, email: email, picture: picture, role: 'user' };
            self.setUser(u);
            if(typeof cb === 'function') cb({ ok: true });
          } else {
            var exists = usersDB.find(function(u){return u.email===email;});
            if (exists) {
              if (exists.blocked) { if(typeof cb === 'function') cb({ ok: false, msg: 'Akun Anda telah diblokir.' }); return; }
              self.setUser({ email: email, name: exists.name||name, role: 'user', picture: picture||exists.picture });
              if(typeof cb === 'function') cb({ ok: true, newUser: false });
              return;
            }
            var user = { name: name, email: email, password: null, provider: 'google', picture: picture||null, blocked: false, createdAt: new Date().toISOString() };
            usersDB.push(user);
            saveUsers();
            self.setUser({ email: email, name: name, role: 'user', picture: picture||null });
            if(typeof cb === 'function') cb({ ok: true, newUser: true });
          }
        });
      }
    },

    // ── Cart ───────────────────────────────────────────
    cart: {
      _mem: null,
      _load: function(){
        try {
          var v = localStorage.getItem('czen_cart');
          if (v !== null && v !== undefined) { this._mem = JSON.parse(v); return this._mem; }
        } catch(e) {}
        if (this._mem === null) this._mem = [];
        return this._mem;
      },
      _save: function(items){
        this._mem = items;
        persist('czen_cart', JSON.stringify(items));
      },
      add: function(id,qty,color){
        qty=qty||1; var items=this._load();
        var f=items.find(function(it){return (it.id===id || String(it.id)===String(id)) && (it.color||'')===(color||'');});
        if(f)f.qty+=qty; else items.push({id:id,qty:qty,color:color||null});
        this._save(items); this.updateBadge();
      },
      remove: function(id,color){
        this._save(this._load().filter(function(it){return !((it.id===id || String(it.id)===String(id)) && (it.color||'')===(color||''));}));
        this.updateBadge();
      },
      setQty: function(id,qty,color){
        if(qty<1){this.remove(id,color);return;}
        var items=this._load(); var f=items.find(function(it){return (it.id===id || String(it.id)===String(id)) && (it.color||'')===(color||'');});
        if(f)f.qty=qty; else items.push({id:id,qty:qty,color:color||null});
        this._save(items); this.updateBadge();
      },
      items: function(){
        return this._load().map(function(it){
          var p=window.CZEN.find(it.id);
          if(!p) return null;
          var s=(p.images&&p.images.length)?p.images[0]:(p.img||'1');
          return {id:p.id,name:p.name,img:s,price:p.price,qty:it.qty,color:it.color||null,sub:p.price*it.qty};
        }).filter(Boolean);
      },
      total: function(){ return this.items().reduce(function(a,i){return a+i.sub;},0); },
      count: function(){ return this._load().reduce(function(a,i){return a+i.qty;},0); },
      clear: function(){ this._save([]); this.updateBadge(); },
      updateBadge: function(){
        var c=this.count();
        document.querySelectorAll('.cart-badge').forEach(function(el){el.textContent=c;});
      }
    },

    // ── Format ─────────────────────────────────────────
    fmt: function(n){ return (n||0).toLocaleString('id-ID'); },

    // ── Image compression ──────────────────────────────
    compressImage: function(file, opts, cb){
      opts = opts || {};
      var maxDim = opts.maxDim || 1400;
      var quality = (typeof opts.quality === 'number') ? opts.quality : 0.82;
      var asPng = opts.png === true;
      var done = cb || function(){};
      if (!file || !window.FileReader) { done(null); return; }
      var reader = new FileReader();
      reader.onload = function(e){
        var raw = e.target.result;
        if (!raw) { done(null); return; }
        var img = new Image();
        img.onload = function(){
          try {
            var w = img.width, h = img.height;
            if (!w || !h) { done(raw); return; }
            if (w > maxDim || h > maxDim) {
              var r = Math.min(maxDim / w, maxDim / h);
              w = Math.max(1, Math.round(w * r));
              h = Math.max(1, Math.round(h * r));
            }
            var c = document.createElement('canvas');
            c.width = w; c.height = h;
            var ctx = c.getContext('2d');
            ctx.drawImage(img, 0, 0, w, h);
            var out = asPng ? c.toDataURL('image/png') : c.toDataURL('image/jpeg', quality);
            done(out);
          } catch(err) { done(raw); }
        };
        img.onerror = function(){ done(raw); };
        img.src = raw;
      };
      reader.onerror = function(){ done(null); };
      reader.readAsDataURL(file);
    },

    // ── Helpers ────────────────────────────────────────
    fmtDate: function(iso){
      try { return new Date(iso).toLocaleDateString('id-ID',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'}); }
      catch(e) { return iso; }
    },

    // ── Custom Stickers CRUD ───────────────────────────
    _stickers: {
      list: function(){ return customStickers; },
      add: function(s, cb){
        s.id = 'stk-'+Date.now().toString(36);
        apiPost('/admin/stickers/add', s, function(res){
          if(res && res.sticker) {
            customStickers.push(res.sticker);
            saveStickers();
          }
          if(typeof cb === 'function') cb(res);
        });
        return s;
      },
      remove: function(id, cb){
        var previous = customStickers.slice();
        apiPost('/admin/stickers/' + id + '/delete', {}, function(res){
          if(res && res.ok) {
            customStickers = customStickers.filter(function(s){return s.id!==id;});
            saveStickers();
          } else {
            customStickers = previous;
            saveStickers();
          }
          if(typeof cb === 'function') cb(res);
        });
      }
    },

    // ── Custom Frames CRUD ─────────────────────────────
    _frames: {
      list: function(){ return customFrames; },
      add: function(f, cb){
        f.id = 'frm-'+Date.now().toString(36);
        apiPost('/admin/frames/add', f, function(res){
          if(res && res.frame) {
            customFrames.push(res.frame);
            saveFrames();
          }
          if(typeof cb === 'function') cb(res);
        });
        return f;
      },
      update: function(id, data, cb){
        var idx = customFrames.findIndex(function(f){return f.id===id;});
        if(idx===-1) return null;
        data.id = id;
        apiPost('/admin/frames/add', data, function(res){
          if(res && res.frame) {
            customFrames[idx] = res.frame;
            saveFrames();
          }
          if(typeof cb === 'function') cb(res);
        });
        return customFrames[idx];
      },
      remove: function(id, cb){
        var previous = customFrames.slice();
        apiPost('/admin/frames/' + id + '/delete', {}, function(res){
          if(res && res.ok) {
            customFrames = customFrames.filter(function(f){return f.id!==id;});
            saveFrames();
          } else {
            customFrames = previous;
            saveFrames();
          }
          if(typeof cb === 'function') cb(res);
        });
      }
    },

    // ── Wishlist CRUD ──────────────────────────────────
    _wishlist: {
      list: function(email){ return (wishlist[email] || []).slice(); },
      has: function(email, id){ return (wishlist[email] || []).indexOf(id) !== -1; },
      toggle: function(email, id, cb){
        if (!wishlist[email]) wishlist[email] = [];
        var i = wishlist[email].indexOf(id);
        if (i === -1) wishlist[email].push(id); else wishlist[email].splice(i, 1);
        saveWishlist();
        apiPost('/profile/wishlist/toggle', { email: email, product_id: id }, function(res){
          if(typeof cb === 'function') cb(res);
        });
        return wishlist[email].slice();
      },
      remove: function(email, id, cb){
        if (!wishlist[email]) return [];
        wishlist[email] = wishlist[email].filter(function(x){ return x !== id; });
        saveWishlist();
        apiPost('/profile/wishlist/toggle', { email: email, product_id: id }, function(){
          if(typeof cb === 'function') cb();
        });
        return wishlist[email].slice();
      }
    },

    // ── Reviews CRUD ───────────────────────────────────
    _reviews: {
      list: function(){ return reviews.slice(); },
      add: function(r, cb){
        r.id = 'rev-' + Date.now().toString(36);
        r.date = r.date || new Date().toISOString();
        reviews.unshift(r);
        saveReviews();
        apiPost('/profile/review/add', r, function(res){
          if(typeof cb === 'function') cb(res);
        });
        return r;
      },
      remove: function(id, cb){
        reviews = reviews.filter(function(r){ return r.id !== id; });
        saveReviews();
        apiPost('/profile/review/' + id + '/delete', {}, function(){
          if(typeof cb === 'function') cb();
        });
      }
    },

    // ── Photobooth bookings CRUD ───────────────────────
    _bookings: {
      list: function(){ return bookings.slice(); },
      add: function(b, cb){
        b.id = b.id || 'PB-' + Date.now().toString(36).toUpperCase();
        b.createdAt = b.createdAt || new Date().toISOString();
        b.status = b.status || 'pending';
        bookings.unshift(b);
        saveBookings();
        apiPost('/photobooth/book', b, function(res){
          if(typeof cb === 'function') cb(res);
        });
        return b;
      },
      update: function(id, data, cb){
        var idx = bookings.findIndex(function(x){ return x.id === id; });
        if (idx === -1) return null;
        Object.keys(data).forEach(function(k){ bookings[idx][k] = data[k]; });
        saveBookings();
        apiPost('/admin/bookings/' + id + '/status', data, function(res){
          if(typeof cb === 'function') cb(res);
        });
        return bookings[idx];
      },
      remove: function(id, cb){
        bookings = bookings.filter(function(x){ return x.id !== id; });
        saveBookings();
        apiPost('/admin/bookings/' + id + '/delete', {}, function(res){
          if(typeof cb === 'function') cb(res);
        });
      }
    },

    // ── Photobooth schedule helper (08:00-18:00, 5 menit/sesi) ──
    _photobooth: {
      open: '08:00',
      close: '18:00',
      slotMin: 5,
      slots: function(){
        var out = [];
        var t = 8 * 60, end = 18 * 60;
        while (t < end) {
          var h = Math.floor(t / 60), m = t % 60;
          out.push((h < 10 ? '0' + h : h) + ':' + (m < 10 ? '0' + m : m));
          t += this.slotMin;
        }
        return out;
      }
    }
  };

  // ── Sync with Laravel Backend Database ───────────────
  apiGet('/api/state', function(state){
    if (state) {
      if (Array.isArray(state.products)) {
        products = state.products;
        saveProducts();
      }
      if (Array.isArray(state.reviews)) {
        reviews = state.reviews;
        saveReviews();
      }
      if (Array.isArray(state.frames)) {
        customFrames = state.frames;
        saveFrames();
      }
      if (Array.isArray(state.stickers)) {
        customStickers = state.stickers;
        saveStickers();
      }
      if (Array.isArray(state.bookings)) {
        bookings = state.bookings;
        saveBookings();
      }
      if (Array.isArray(state.orders)) {
        orders = state.orders;
        saveOrders();
      }
      if (Array.isArray(state.users)) {
        usersDB = state.users;
        saveUsers();
      }
      if (state.user) {
        window.CZEN.auth.setUser(state.user);
      }
      document.dispatchEvent(new CustomEvent('czen:state-synced'));
    }
  });

  document.addEventListener('DOMContentLoaded',function(){
    window.CZEN.cart.updateBadge();
  });

})();
