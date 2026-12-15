<?php
// Page enseignant : liste et téléchargement des dépôts. Mot de passe = secret GitHub DEPOT_MOT_DE_PASSE,
// écrit dans mdp.php au moment du déploiement (jamais dans le dépôt public).
require __DIR__ . '/commun.php';
$mdp = @include __DIR__ . '/mdp.php';
session_set_cookie_params(['httponly' => true, 'secure' => true, 'samesite' => 'Strict']);
session_start();
if (!is_string($mdp) || strlen($mdp) < 8) { http_response_code(503); exit('Page enseignant non configurée (secret DEPOT_MOT_DE_PASSE absent).'); }
if (isset($_POST['mdp'])) {
  usleep(500000);
  if (hash_equals($mdp, (string)$_POST['mdp'])) { session_regenerate_id(true); $_SESSION['prof'] = 1; }
  header('Location: admin.php'); exit;
}
if (isset($_GET['sortir'])) { session_destroy(); header('Location: admin.php'); exit; }
$prof = !empty($_SESSION['prof']);

if ($prof && isset($_GET['f'])) {   // téléchargement d'un fichier
  $chemin = realpath($RACINE . '/' . $_GET['f']);
  if (!$chemin || !str_starts_with($chemin, realpath($RACINE) . '/') || !is_file($chemin) || basename($chemin)[0] === '.') { http_response_code(404); exit('Introuvable.'); }
  header('Content-Type: application/octet-stream');
  header('Content-Disposition: attachment; filename="' . basename($chemin) . '"');
  header('Content-Length: ' . filesize($chemin));
  readfile($chemin); exit;
}
if ($prof && isset($_GET['zip']) && class_exists('ZipArchive')) {   // tout en un zip
  $tmp = tempnam(sys_get_temp_dir(), 'rendus');
  $z = new ZipArchive(); $z->open($tmp, ZipArchive::OVERWRITE);
  foreach (fichiers($RACINE) as $f) $z->addFile($f, basename(dirname($f)) . '/' . basename($f));
  $z->close();
  header('Content-Type: application/zip');
  header('Content-Disposition: attachment; filename="rendus-systel-2026.zip"');
  header('Content-Length: ' . filesize($tmp));
  readfile($tmp); unlink($tmp); exit;
}
header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex');
$e = fn($s) => htmlspecialchars($s, ENT_QUOTES);
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1"><title>Dépôts Systel 2026</title>
<style>body{font:16px/1.5 system-ui,sans-serif;max-width:900px;margin:2rem auto;padding:0 1rem;color:#16242b}
h1{font-size:1.5rem}h2{font-size:1.1rem;margin-top:1.5rem}a{color:#c75628}table{border-collapse:collapse;width:100%}
td{padding:.2rem .5rem;border-bottom:1px solid #ddd}small{color:#666}</style></head><body>
<h1>Dépôts des cartes, Systel 2026</h1>
<?php if (!$prof): ?>
<form method="post"><label>Mot de passe <input type="password" name="mdp" autofocus></label> <button>Entrer</button></form>
<?php else:
  $tous = fichiers($RACINE); sort($tous);
  $vol = array_sum(array_map('filesize', $tous));
?>
<p><?= count($tous) ?> fichier(s) sur <?= NB_MAX ?>, <?= round($vol / 1048576, 1) ?> Mo.
Dépôt <?= ouvert() ? 'ouvert jusqu’au ' . $e(FERMETURE) : '<b>fermé</b>' ?>.
<?php if ($tous && class_exists('ZipArchive')): ?> · <a href="?zip=1">Tout télécharger (zip)</a><?php endif; ?>
· <a href="?sortir=1">Se déconnecter</a></p>
<?php $par = []; foreach ($tous as $f) $par[basename(dirname($f))][] = $f;
foreach ($par as $a => $liste): ?>
<h2><?= $e(str_replace('analyse-', 'Analyse ', $a)) ?> <small>(<?= count($liste) ?>)</small></h2>
<table><?php foreach ($liste as $f): $rel = $a . '/' . basename($f); ?>
<tr><td><a href="?f=<?= $e(rawurlencode($a) . '/' . rawurlencode(basename($f))) ?>"><?= $e(basename($f)) ?></a></td>
<td><small><?= round(filesize($f) / 1024) ?> ko</small></td></tr>
<?php endforeach; ?></table>
<?php endforeach; endif; ?>
</body></html>
