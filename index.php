<?php
// Target Icecast Listen2MyRadio server
$target = "http://78.129.237.51:23479";

// Ambil path request (misal: /status-json.xsl atau /stream)
$path = $_SERVER['REQUEST_URI'];
$url = $target . $path;

// Set header agar tidak di-cache
header("Access-Control-Allow-Origin: *");
header("Content-Type: " . (strpos($path, '.xsl') !== false ? "application/json" : "audio/mpeg"));

// Ambil data dari server asli
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);

// Tampilkan hasil ke client
echo $data;
?>
