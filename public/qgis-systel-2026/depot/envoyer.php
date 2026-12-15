<?php
require __DIR__ . '/commun.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') repondre(405, ['erreur' => 'Méthode non autorisée.']);
if (!ouvert()) repondre(403, ['erreur' => 'Le dépôt est fermé.']);
if (!empty($_POST['site_web'])) repondre(200, ['ok' => true]);   // piège à robots : on fait semblant

$analyse = (int)($_POST['analyse'] ?? 0);
$equipe  = trim((string)($_POST['equipe'] ?? ''));
if ($analyse < 1 || $analyse > ANALYSES) repondre(400, ['erreur' => 'Analyse inconnue.']);
if (mb_strlen($equipe) < 2 || mb_strlen($equipe) > 80) repondre(400, ['erreur' => 'Indiquez vos noms (2 à 80 caractères).']);

$f = $_FILES['fichier'] ?? null;
if (!$f || ($f['error'] ?? 1) !== UPLOAD_ERR_OK) {
  $e = $f['error'] ?? 0;
  repondre(400, ['erreur' => in_array($e, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE]) ? 'Fichier trop lourd (10 Mo au maximum).' : 'Aucun fichier reçu.']);
}
if ($f['size'] > TAILLE_MAX) repondre(400, ['erreur' => 'Fichier trop lourd (10 Mo au maximum).']);

// Type réel du fichier, d'après ses premiers octets (pas d'après son nom)
$debut = file_get_contents($f['tmp_name'], false, null, 0, 8);
if (str_starts_with($debut, "\x89PNG")) $ext = 'png';
elseif (str_starts_with($debut, "\xFF\xD8\xFF")) $ext = 'jpg';
elseif (str_starts_with($debut, '%PDF')) $ext = 'pdf';
else repondre(400, ['erreur' => 'Seuls les PNG, JPG et PDF sont acceptés.']);

// Limites globales et par adresse
$tous = fichiers($RACINE);
if (count($tous) >= NB_MAX) repondre(429, ['erreur' => 'Le dépôt est plein. Prévenez l’enseignant.']);
if (array_sum(array_map('filesize', $tous)) + $f['size'] > VOLUME_MAX) repondre(429, ['erreur' => 'Le dépôt est plein. Prévenez l’enseignant.']);

$journal = $RACINE . '/.envois.json';
$h = fopen($journal, 'c+');
flock($h, LOCK_EX);
$envois = json_decode(stream_get_contents($h) ?: '{}', true) ?: [];
$ip = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
$maintenant = time();
foreach ($envois as $k => $t) { $envois[$k] = array_values(array_filter($t, fn($x) => $x > $maintenant - 3600)); if (!$envois[$k]) unset($envois[$k]); }
if (count($envois[$ip] ?? []) >= PAR_HEURE) { flock($h, LOCK_UN); fclose($h); repondre(429, ['erreur' => 'Trop d’envois depuis cet ordinateur. Réessayez dans une heure.']); }
$envois[$ip][] = $maintenant;
ftruncate($h, 0); rewind($h); fwrite($h, json_encode($envois)); flock($h, LOCK_UN); fclose($h);

// Rangement : analyse-NN/AAAAMMJJ-HHMMSS_noms_xxxx.ext
$dossier = sprintf('%s/analyse-%02d', $RACINE, $analyse);
if (!is_dir($dossier)) mkdir($dossier, 0750, true);
$noms = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $equipe) ?: 'equipe';
$noms = trim(preg_replace('/[^A-Za-z0-9]+/', '-', $noms), '-') ?: 'equipe';
$nom = sprintf('%s_%s_%s.%s', date('Ymd-His'), substr($noms, 0, 60), bin2hex(random_bytes(2)), $ext);
if (!move_uploaded_file($f['tmp_name'], "$dossier/$nom")) repondre(500, ['erreur' => 'Enregistrement impossible. Prévenez l’enseignant.']);
chmod("$dossier/$nom", 0640);
repondre(200, ['ok' => true, 'message' => 'Merci, votre fichier est bien déposé.']);
