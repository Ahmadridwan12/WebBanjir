<?php
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/controllers/HomeController.php';

session_start();

// flood info
$floodInfo = getFloodInfoIndonesia();

// sample incidents (demo)
$sampleIncidents = [
    ['id'=>1,'lokasi'=>'Jakarta - Jl. Sudirman','deskripsi'=>'Genangan setinggi 30 cm','severity'=>'low','hotspot'=>'Jawa','time'=>'2025-11-01 08:30'],
    ['id'=>2,'lokasi'=>'Bekasi - Perumahan A','deskripsi'=>'Air masuk rumah, butuh evakuasi ringan','severity'=>'medium','hotspot'=>'Jawa','time'=>'2025-11-03 14:10'],
    ['id'=>3,'lokasi'=>'Palembang - Bantaran Sungai','deskripsi'=>'Banjir bandang, arus deras','severity'=>'high','hotspot'=>'Sumatra','time'=>'2025-11-02 20:45'],
];

// handle quick report (saved to session for demo)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_report'])) {
    $new = [
        'id' => time(),
        'lokasi' => trim($_POST['lokasi'] ?? ''),
        'deskripsi' => trim($_POST['deskripsi'] ?? ''),
        'severity' => in_array($_POST['severity'] ?? '', ['low','medium','high']) ? $_POST['severity'] : 'low',
        'hotspot' => trim($_POST['hotspot'] ?? 'Lainnya'),
        'time' => date('Y-m-d H:i:s')
    ];
    if (!isset($_SESSION['user_reports'])) { $_SESSION['user_reports'] = []; }
    $_SESSION['user_reports'][] = $new;
    header('Location: ' . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// combine incidents
$incidents = $sampleIncidents;
if (!empty($_SESSION['user_reports'])) {
    $incidents = array_merge(array_reverse($_SESSION['user_reports']), $incidents);
}

// filters
$q = trim($_GET['q'] ?? '');
$severityFilter = $_GET['severity'] ?? 'all';
$hotspotFilter = $_GET['hotspot'] ?? '';

$filtered = array_filter($incidents, function($item) use ($q, $severityFilter, $hotspotFilter) {
    if ($severityFilter !== 'all' && ($item['severity'] ?? '') !== $severityFilter) return false;
    if ($hotspotFilter !== '' && stripos(($item['hotspot'] ?? '') . ' ' . ($item['lokasi'] ?? ''), $hotspotFilter) === false) return false;
    if ($q !== '' && stripos(($item['lokasi'] ?? '') . ' ' . ($item['deskripsi'] ?? ''), $q) === false) return false;
    return true;
});

// simple stats
$stats = ['low'=>0,'medium'=>0,'high'=>0];
foreach ($incidents as $it) {
    $s = $it['severity'] ?? 'low';
    if (isset($stats[$s])) $stats[$s]++;
}

function buildQuery(array $overrides = []) {
    $base = array_merge($_GET, $overrides);
    return '?' . http_build_query($base);
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Bencana Banjir - Telusuri & Lapor</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand">
        <div class="logo">BB</div>
        <div>
          <h1>Bencana Banjir</h1>
          <div class="subtitle">Telusuri laporan, filter, dan laporkan cepat</div>
        </div>
      </div>
      <div style="display:flex;gap:8px;align-items:center">
        <button id="btn-dark-mode" class="btn btn-ghost">Dark</button>
        <a class="btn btn-primary" href="#report-form">Lapor Cepat</a>
      </div>
    </div>
  </header>

  <main class="container">
    <?php echo renderFloodInfoIndonesia($floodInfo); ?>

    <?php include __DIR__ . '/partials/search.php'; ?>
    <?php include __DIR__ . '/partials/live.php'; ?>
    <?php include __DIR__ . '/partials/reports.php'; ?>

  </main>

  <footer class="site-footer">
    <div class="container">
      <small>Kontak darurat: 112 | Sumber data: BNPB, BMKG (contoh)</small>
    </div>
  </footer>

  <script src="js/app.js"></script>
</body>
</html>