<?php
// Dépôt des cartes des étudiants (Systel 2026) : réglages communs.
// Les fichiers sont rangés HORS du dossier www, pour que le déploiement (lftp --delete) ne les efface pas
// Ils sont affichés en vignettes sous chaque analyse par liste.php et voir.php.
const FERMETURE   = '2026-12-16 23:59:59';   // heure de Paris : après cette date, plus aucun dépôt
const TAILLE_MAX  = 10 * 1024 * 1024;       // 10 Mo par fichier
const NB_MAX      = 400;                    // nombre total de fichiers acceptés
const VOLUME_MAX  = 1500 * 1024 * 1024;     // 1,5 Go au total
const PAR_HEURE   = 15;                     // envois par adresse IP et par heure
const ANALYSES    = 30;

date_default_timezone_set('Europe/Paris');
$RACINE = dirname($_SERVER['DOCUMENT_ROOT'] ?: dirname(__DIR__, 3)) . '/rendus-systel-2026';
if (!is_dir($RACINE)) @mkdir($RACINE, 0750, true);

function ouvert(): bool { return time() <= strtotime(FERMETURE); }

function repondre(int $code, array $data): void {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  header('Cache-Control: no-store');
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

function fichiers(string $racine): array {
  $l = [];
  foreach (glob($racine . '/analyse-*/*') ?: [] as $f) if (is_file($f)) $l[] = $f;
  return $l;
}
