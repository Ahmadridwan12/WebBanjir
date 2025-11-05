<?php
// expects JS to handle #btn-live-loc and #btn-copy-loc; report form posts to index.php
?>
<section class="card">
  <h3>Live Location & Lapor</h3>

  <div class="live-box fade-in" style="margin-bottom:10px">
    <div>
      <div class="live-label">Live Location</div>
      <div id="live-coords" class="live-coords">Belum ada koordinat</div>
    </div>
    <div style="margin-left:auto;display:flex;gap:8px;align-items:center">
      <button id="btn-live-loc" type="button" class="btn btn-secondary">Gunakan Lokasi</button>
      <button id="btn-copy-loc" type="button" class="btn btn-ghost">Salin Lokasi</button>
    </div>
  </div>

  <div id="map-placeholder" class="fade-in" style="margin-bottom:12px">Peta / lokasi akan muncul di sini (placeholder)</div>

  <div id="report-form" class="report-form">
    <form method="post" action="">
      <input type="hidden" name="save_report" value="1">
      <label>Lokasi</label>
      <input type="text" name="lokasi" required class="input" placeholder="Contoh: Jl. Sudirman, Jakarta">
      <label>Deskripsi singkat</label>
      <input type="text" name="deskripsi" class="input" placeholder="Ketinggian air, korban, kebutuhan...">
      <label>Hotspot (pilih atau isi)</label>
      <input type="text" name="hotspot" class="input" placeholder="Contoh: Jawa">
      <label>Tingkat Keparahan</label>
      <select name="severity" class="input">
        <option value="low">Rendah</option>
        <option value="medium">Sedang</option>
        <option value="high">Tinggi</option>
      </select>

      <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
        <button type="submit" class="btn btn-primary">Simpan Laporan</button>
        <button type="reset" class="btn btn-ghost">Bersihkan</button>
      </div>
    </form>
  </div>
</section>