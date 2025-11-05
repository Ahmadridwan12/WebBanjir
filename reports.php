<?php
// expects $filtered, $stats
?>
<section class="card">
  <div style="display:flex;justify-content:space-between;align-items:center">
    <h3>Laporan & Statistik</h3>
    <div style="display:flex;gap:8px">
      <a href="export.php" class="btn btn-ghost" title="Export laporan yang Anda simpan">Export CSV</a>
    </div>
  </div>

  <div style="display:flex;gap:12px;margin-top:8px;flex-wrap:wrap">
    <div class="live-box"><div><div class="live-label">Rendah</div><div class="live-coords"><?php echo $stats['low']; ?></div></div></div>
    <div class="live-box"><div><div class="live-label">Sedang</div><div class="live-coords"><?php echo $stats['medium']; ?></div></div></div>
    <div class="live-box"><div><div class="live-label">Tinggi</div><div class="live-coords"><?php echo $stats['high']; ?></div></div></div>
  </div>

  <div class="results" style="margin-top:12px">
    <h4>Hasil (<?php echo count($filtered); ?>)</h4>
    <?php if (count($filtered) === 0): ?>
      <div class="muted">Tidak ada laporan yang sesuai filter.</div>
    <?php else: ?>
      <?php foreach ($filtered as $item): ?>
        <div class="item fade-in">
          <div style="flex:1">
            <strong><?php echo escapeHtml($item['lokasi'] ?? '—'); ?></strong>
            <div class="meta"><?php echo escapeHtml($item['hotspot'] ?? '—'); ?> — <?php echo escapeHtml($item['time'] ?? '—'); ?></div>
            <p style="margin-top:8px"><?php echo escapeHtml($item['deskripsi'] ?? '—'); ?></p>
          </div>
          <div style="margin-left:12px;white-space:nowrap">
            <div class="sev-<?php echo escapeHtml($item['severity'] ?? 'low'); ?>"><?php echo ucfirst(escapeHtml($item['severity'] ?? 'low')); ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>