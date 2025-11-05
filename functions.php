<?php
// This file contains utility functions that can be used throughout the application

function formatDate($date) {
    return date("F j, Y", strtotime($date));
}

function escapeHtml($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Mengembalikan informasi ringkas tentang banjir di Indonesia.
 * Hanya PHP (array/data) — tidak menggunakan JSON.
 * Gunakan getFloodInfoIndonesia() untuk mendapat data dan
 * renderFloodInfoIndonesia() untuk mendapatkan HTML siap tampil.
 */
function getFloodInfoIndonesia(): array {
    return [
        'overview' => 'Banjir di Indonesia sering terjadi saat musim hujan. Penyebab umum: curah hujan tinggi, pendangkalan sungai, alih fungsi lahan, dan drainase yang buruk.',
        'season' => 'Musim hujan utama bervariasi per wilayah; umumnya puncak antara November sampai Maret.',
        'major_hotspots' => [
            'Jawa: Jakarta, Bekasi, Bogor, Tangerang',
            'Sumatra: Aceh, Medan, Palembang',
            'Kalimantan: beberapa kota pesisir dan hulu sungai',
            'Sulawesi & Nusa Tenggara: banjir bandang pada musim tertentu'
        ],
        'annual_notes' => 'Setiap tahun ribuan kejadian banjir tercatat dengan puluhan hingga ratusan ribu orang terdampak — angka berubah tiap tahun. Untuk data resmi gunakan sumber BNPB/BMKG.',
        'safety_tips' => [
            'Siapkan tas darurat (dokumen, obat, pakaian kering, senter, powerbank).',
            'Pantau peringatan resmi dari BMKG/BNPB dan media lokal.',
            'Jauhi aliran air deras dan jangan mengemudi lewat genangan dalam.',
            'Matikan listrik/gas jika kondisi memungkinkan dan aman.',
            'Pindah ke lokasi aman (tempat lebih tinggi) bila air naik.'
        ],
        'resources' => [
            'BNPB' => 'https://bnpb.go.id',
            'BMKG' => 'https://www.bmkg.go.id',
            'Data & peta lokal' => 'Cek website pemerintah daerah atau dinas terkait'
        ],
        'last_updated' => date('Y-m-d H:i:s')
    ];
}

/**
 * Render HTML sederhana untuk menampilkan informasi banjir.
 * Menggunakan escapeHtml() untuk menghindari XSS.
 */
function renderFloodInfoIndonesia(array $info = null): string {
    if ($info === null) {
        $info = getFloodInfoIndonesia();
    }

    $html = '<div class="flood-info card">';
    $html .= '<h3>Informasi Banjir - Indonesia</h3>';
    $html .= '<p>' . escapeHtml($info['overview']) . '</p>';
    $html .= '<p><strong>Musim puncak:</strong> ' . escapeHtml($info['season']) . '</p>';

    $html .= '<p><strong>Daerah rawan (contoh):</strong></p><ul>';
    foreach ($info['major_hotspots'] as $place) {
        $html .= '<li>' . escapeHtml($place) . '</li>';
    }
    $html .= '</ul>';

    $html .= '<p><strong>Catatan tahunan:</strong> ' . escapeHtml($info['annual_notes']) . '</p>';

    $html .= '<p><strong>Tips Keselamatan:</strong></p><ul>';
    foreach ($info['safety_tips'] as $tip) {
        $html .= '<li>' . escapeHtml($tip) . '</li>';
    }
    $html .= '</ul>';

    $html .= '<p><strong>Sumber & Link:</strong></p><ul>';
    foreach ($info['resources'] as $label => $link) {
        $html .= '<li><a href="' . escapeHtml($link) . '" target="_blank" rel="noopener">' . escapeHtml($label) . '</a></li>';
    }
    $html .= '</ul>';

    $html .= '<small class="muted">Terakhir diperbarui: ' . escapeHtml($info['last_updated']) . '</small>';
    $html .= '</div>';

    return $html;
}
?>