<?php
// Cartes déposées pour une analyse, les plus récentes d'abord (affichées en vignettes sous l'analyse)
require __DIR__ . '/commun.php';
$analyse = (int)($_GET['analyse'] ?? 0);
if ($analyse < 1 || $analyse > ANALYSES) repondre(400, ['erreur' => 'Analyse inconnue.']);
$l = [];
foreach (glob(sprintf('%s/analyse-%02d/*', $RACINE, $analyse)) ?: [] as $f) {
  if (!is_file($f)) continue;
  $b = basename($f);
  // AAAAMMJJ-HHMMSS_Noms_xxxx.ext
  $noms = preg_match('/^\d{8}-\d{6}_(.+)_[0-9a-f]{4}\.\w+$/', $b, $m) ? str_replace('-', ' ', $m[1]) : '';
  $l[] = ['f' => $b, 'noms' => $noms, 'type' => pathinfo($b, PATHINFO_EXTENSION), 'date' => filemtime($f)];
}
usort($l, fn($a, $b) => $b['date'] <=> $a['date']);
repondre(200, ['ouvert' => ouvert(), 'fichiers' => $l]);
