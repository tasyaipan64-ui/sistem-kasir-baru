(function () {
  'use strict';

  /* ========== AUDIO (dibuat lewat kode, tanpa file) ========== */
  var ctx = null;
  var suaraAktif = true;
  try { suaraAktif = localStorage.getItem('suara') !== 'off'; } catch (e) {}

  function getCtx() {
    try {
      if (!ctx) {
        var AC = window.AudioContext || window.webkitAudioContext;
        if (!AC) return null;
        ctx = new AC();
      }
      if (ctx.state === 'suspended') ctx.resume();
      return ctx;
    } catch (e) {
      return null;
    }
  }

  function nada(freq, durasi, tipe, volume, tunda) {
    if (!suaraAktif) return;
    var c = getCtx();
    if (!c) return;
    var mulai = c.currentTime + (tunda || 0);
    var osc = c.createOscillator();
    var gain = c.createGain();
    osc.type = tipe || 'sine';
    osc.frequency.value = freq;
    gain.gain.setValueAtTime(0.0001, mulai);
    gain.gain.exponentialRampToValueAtTime(volume || 0.15, mulai + 0.01);
    gain.gain.exponentialRampToValueAtTime(0.0001, mulai + durasi);
    osc.connect(gain);
    gain.connect(c.destination);
    osc.start(mulai);
    osc.stop(mulai + durasi + 0.05);
  }

  var suara = {
    klik: function () { nada(660, 0.08, 'triangle', 0.12); },
    tik: function () { nada(900, 0.04, 'square', 0.04); },
    sukses: function () {
      nada(523, 0.15, 'sine', 0.18, 0);
      nada(659, 0.15, 'sine', 0.18, 0.12);
      nada(784, 0.3, 'sine', 0.18, 0.24);
    },
    error: function () {
      nada(220, 0.2, 'sawtooth', 0.12, 0);
      nada(160, 0.3, 'sawtooth', 0.12, 0.18);
    }
  };

  /* ========== TOMBOL SUARA ========== */
  function buatTombolSuara() {
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'sound-toggle';
    b.title = 'Hidupkan / matikan suara';
    b.textContent = suaraAktif ? '🔊' : '🔇';
    b.addEventListener('click', function (e) {
      e.stopPropagation();
      suaraAktif = !suaraAktif;
      try { localStorage.setItem('suara', suaraAktif ? 'on' : 'off'); } catch (err) {}
      b.textContent = suaraAktif ? '🔊' : '🔇';
      if (suaraAktif) suara.klik();
    });
    document.body.appendChild(b);
  }

  /* ========== BUNYI KLIK + EFEK RIPPLE ========== */
  document.addEventListener('click', function (e) {
    if (e.target.closest('.btn, .navbar a, button')) {
      suara.klik();
    }

    var btn = e.target.closest('.btn');
    if (!btn) return;
    var rect = btn.getBoundingClientRect();
    var ukuran = Math.max(rect.width, rect.height);
    var r = document.createElement('span');
    r.className = 'ripple-effect';
    r.style.width = ukuran + 'px';
    r.style.height = ukuran + 'px';
    r.style.left = (e.clientX - rect.left - ukuran / 2) + 'px';
    r.style.top = (e.clientY - rect.top - ukuran / 2) + 'px';
    btn.appendChild(r);
    setTimeout(function () { r.remove(); }, 600);
  });

  /* ========== JAM DI NAVBAR ========== */
  function jam() {
    var el = document.getElementById('jam');
    if (!el) return;
    function tampil() {
      var d = new Date();
      el.textContent = '🕒 ' +
        d.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' }) +
        ' · ' +
        d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }
    tampil();
    setInterval(tampil, 1000);
  }

  /* ========== ANGKA BERPUTAR (DASHBOARD) ========== */
  function animasiAngka() {
    document.querySelectorAll('[data-count]').forEach(function (el) {
      var target = parseInt(el.dataset.count, 10) || 0;
      var awalan = el.dataset.prefix || '';
      var durasi = 1000;
      var mulai = performance.now();

      function langkah(t) {
        var p = Math.min((t - mulai) / durasi, 1);
        var halus = 1 - Math.pow(1 - p, 3);
        el.textContent = awalan + Math.round(target * halus).toLocaleString('id-ID');
        if (p < 1) requestAnimationFrame(langkah);
      }
      requestAnimationFrame(langkah);
    });
  }

  /* ========== BARIS TABEL MUNCUL BERGANTIAN ========== */
  function animasiBaris() {
    document.querySelectorAll('table tr').forEach(function (tr, i) {
      if (i === 0) return;
      tr.classList.add('row-in');
      tr.style.animationDelay = Math.min(i * 40, 600) + 'ms';
    });
  }

  /* ========== HALAMAN KASIR ========== */
  function hitungTotal() {
    var total = 0;
    document.querySelectorAll('.qty').forEach(function (i) {
      total += (parseInt(i.value, 10) || 0) * parseInt(i.dataset.harga, 10);
    });
    return total;
  }

  function halamanKasir() {
    // Bunyi tik saat mengetik qty atau uang bayar
    document.querySelectorAll('.qty, #bayar').forEach(function (i) {
      i.addEventListener('input', suara.tik);
    });

    // Angka total "membal" setiap berubah
    var totalEl = document.getElementById('total');
    if (totalEl) {
      new MutationObserver(function () {
        totalEl.classList.remove('pop');
        void totalEl.offsetWidth;
        totalEl.classList.add('pop');
      }).observe(totalEl, { childList: true, characterData: true, subtree: true });
    }

    // Bunyi sukses / error saat tombol Proses Transaksi ditekan
    var form = document.querySelector('form[action="simpan.php"]');
    if (!form) return;
    var terkirim = false;

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (terkirim) return;
      terkirim = true;

      var bayar = parseInt(document.getElementById('bayar').value, 10) || 0;
      var total = hitungTotal();

      if (total > 0 && bayar >= total) {
        suara.sukses();
      } else {
        suara.error();
      }
      setTimeout(function () { form.submit(); }, 450);
    });
  }

  /* ========== CONFETTI (HALAMAN STRUK) ========== */
  function confetti() {
    var canvas = document.createElement('canvas');
    canvas.id = 'confetti';
    document.body.appendChild(canvas);
    var g = canvas.getContext('2d');
    var warna = ['#6366f1', '#06b6d4', '#f43f5e', '#f59e0b', '#10b981', '#8b5cf6'];

    function ukuran() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    }
    ukuran();
    window.addEventListener('resize', ukuran);

    var partikel = [];
    for (var n = 0; n < 140; n++) {
      partikel.push({
        x: Math.random() * canvas.width,
        y: -20 - Math.random() * canvas.height * 0.5,
        w: 6 + Math.random() * 6,
        h: 8 + Math.random() * 8,
        c: warna[Math.floor(Math.random() * warna.length)],
        vy: 2 + Math.random() * 3,
        vx: -1.5 + Math.random() * 3,
        r: Math.random() * Math.PI,
        vr: -0.2 + Math.random() * 0.4
      });
    }

    var frame = 0;
    function gambar() {
      g.clearRect(0, 0, canvas.width, canvas.height);
      partikel.forEach(function (p) {
        p.x += p.vx;
        p.y += p.vy;
        p.r += p.vr;
        g.save();
        g.translate(p.x, p.y);
        g.rotate(p.r);
        g.fillStyle = p.c;
        g.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
        g.restore();
      });
      frame++;
      if (frame < 220) {
        requestAnimationFrame(gambar);
      } else {
        canvas.remove();
      }
    }
    gambar();
  }

  /* ========== JALANKAN ========== */
  buatTombolSuara();
  jam();
  animasiAngka();
  animasiBaris();
  halamanKasir();

  if (document.querySelector('[data-confetti]')) {
    confetti();
  }
  if (document.querySelector('.alert')) {
    suara.error();
  }
})();