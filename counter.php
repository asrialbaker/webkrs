<?php
/**
 * KRS Travel — pengira pelawat ringkas.
 * Simpan kiraan dalam counter.json di direktori yang sama.
 * Panggil  /counter.php          -> baca sahaja
 *          /counter.php?hit=1    -> tambah satu lawatan, kemudian baca
 *
 * Nota: fail ini mesti berkebenaran 644 (bukan 664/666) supaya
 * suPHP/suEXEC cPanel sudi menjalankannya.
 */

// Nombor permulaan (ubah jika mahu bermula daripada kiraan sedia ada).
define('KRS_BASE_COUNT', 0);

$store = dirname(__FILE__) . '/counter.json';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

$hit = isset($_GET['hit']) && $_GET['hit'] === '1';

$fh = @fopen($store, 'c+');
if ($fh === false) {
    $fh = @fopen($store, 'w+');
}
if ($fh === false) {
    http_response_code(500);
    echo json_encode(array('error' => 'store-unavailable'));
    exit;
}

@flock($fh, LOCK_EX);

$raw   = stream_get_contents($fh);
$data  = json_decode($raw ? $raw : '', true);
$count = (is_array($data) && isset($data['count'])) ? (int) $data['count'] : 0;

if ($hit) {
    $count++;
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode(array('count' => $count)));
    fflush($fh);
}

@flock($fh, LOCK_UN);
fclose($fh);

echo json_encode(array('count' => $count + KRS_BASE_COUNT));
