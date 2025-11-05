// Small client script: live location, copy location, enhance UX (no external APIs)
document.addEventListener('DOMContentLoaded', function () {
  // existing live location code (assumes IDs exist)
  const liveBtn = document.getElementById('btn-live-loc');
  const coordBox = document.getElementById('live-coords');
  const lokasiInput = document.querySelector('input[name="lokasi"]');
  const copyBtn = document.getElementById('btn-copy-loc');

  function setCoords(lat, lon) {
    const text = `Lat: ${lat.toFixed(5)}, Lon: ${lon.toFixed(5)}`;
    if (coordBox) coordBox.textContent = text;
    if (lokasiInput && lokasiInput.value.trim() === '') {
      lokasiInput.value = `Koordinat (${lat.toFixed(5)}, ${lon.toFixed(5)})`;
    }
  }

  if (liveBtn) {
    liveBtn.addEventListener('click', function () {
      if (!navigator.geolocation) { alert('Geolocation tidak didukung.'); return; }
      liveBtn.disabled = true;
      liveBtn.textContent = 'Mencari lokasi...';
      navigator.geolocation.getCurrentPosition(function (pos) {
        setCoords(pos.coords.latitude, pos.coords.longitude);
        liveBtn.textContent = 'Lokasi ditemukan ✓';
        setTimeout(()=>{ liveBtn.textContent='Gunakan Lokasi'; liveBtn.disabled=false; }, 900);
      }, function (err) {
        alert('Gagal memperoleh lokasi: ' + (err.message||'unknown'));
        liveBtn.textContent = 'Gunakan Lokasi';
        liveBtn.disabled = false;
      }, { enableHighAccuracy:true, timeout:10000 });
    });
  }

  if (copyBtn && coordBox) {
    copyBtn.addEventListener('click', function () {
      const text = coordBox.textContent || '';
      if (!text) { alert('Tidak ada koordinat'); return; }
      navigator.clipboard?.writeText(text).then(()=> {
        copyBtn.textContent = 'Tersalin ✓';
        setTimeout(()=> copyBtn.textContent = 'Salin Lokasi', 900);
      }).catch(()=>alert('Gagal salin.'));
    });
  }

  // dark mode toggle
  const btnDark = document.getElementById('btn-dark-mode');
  if (btnDark) {
    const saved = localStorage.getItem('bb-dark');
    if (saved === '1') document.body.classList.add('dark-mode');
    btnDark.addEventListener('click', function () {
      document.body.classList.toggle('dark-mode');
      const on = document.body.classList.contains('dark-mode') ? '1' : '0';
      localStorage.setItem('bb-dark', on);
      btnDark.textContent = document.body.classList.contains('dark-mode') ? 'Light' : 'Dark';
    });
  }

  // smooth anchors
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) { e.preventDefault(); target.scrollIntoView({behavior:'smooth'}); }
    });
  });
});