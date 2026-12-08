<?php
require __DIR__ . '/povezava.php';
zahtevaj_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: recepti.php'); exit; }
preveri_csrf();
$id = (int)($_POST['id'] ?? 0);
$st = db()->prepare('DELETE FROM recepti WHERE id = ?');
$st->execute([$id]);
$_SESSION['flash'] = $st->rowCount() ? 'Recept je bil izbrisan.' : 'Recepta ni bilo mogoče najti.';
header('Location: recepti.php');
exit;
