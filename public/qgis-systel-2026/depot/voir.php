<?php
// Affiche un fichier déposé (rangé hors du dossier www)
require __DIR__ . '/commun.php';
$analyse = (int)($_GET['analyse'] ?? 0);
$b = basename((string)($_GET['f'] ?? ''));
if ($analyse < 1 || $analyse > ANALYSES || !preg_match('/^[\w-]+\.(png|jpg|pdf)$/', $b, $m)) { http_response_code(404); exit; }
$chemin = sprintf('%s/analyse-%02d/%s', $RACINE, $analyse, $b);
if (!is_file($chemin)) { http_response_code(404); exit; }
header('Content-Type: ' . ['png' => 'image/png', 'jpg' => 'image/jpeg', 'pdf' => 'application/pdf'][$m[1]]);
header('Content-Length: ' . filesize($chemin));
header('Content-Disposition: inline; filename="' . $b . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=86400');
readfile($chemin);
