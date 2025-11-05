<?php
// expects $q, $severityFilter, $hotspotFilter, $floodInfo, buildQuery()
?>
<section class="card">
  <h3>Cari & Filter Laporan</h3>
  <form method="get" action="">
    <div class="filters">
      <input type="search" name="q" class="input" placeholder="Cari lokasi atau deskripsi..." value="<?php echo escapeHtml($q); ?>" style="flex:1">
      <select name="severity" class="input">
        <option value="all"<?php echo $severityFilter==='all'?' selected':''; ?>>Semua tingkat</option>
        <option value="low"<?php echo $severityFilter==='low'?' selected':''; ?>>Rendah</option>
        <option value="medium"<?php echo $severityFilter==='medium'?' selected':''; ?>>Sedang</option>
        <option value="high"<?php echo $severityFilter==='high'?' selected':''; ?>>Tinggi</option>
      </select>
      <button type="submit" class="btn btn-primary">Terapkan</button>
      <a href="<?php echo strtok($_SERVER["REQUEST_URI"], '?'); ?>" class="btn btn-ghost">Reset</a>
    </div>
  </form>

  <div>
    <strong>Telusuri hotspot cepat:</strong>
    <div class="hotspot-badges">
      <?php foreach ($floodInfo['major_hotspots'] as $hs): 
        $label = trim(explode(':', $hs, 2)[0]); ?>
        <a class="badge" href="<?php echo buildQuery(['hotspot' => $label, 'q' => '']); ?>"><?php echo escapeHtml($label); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>