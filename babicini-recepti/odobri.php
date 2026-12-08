<?php
require __DIR__ . '/povezava.php';
zahtevaj_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: recepti.php'); exit; }
preveri_csrf();
$id = (int)($_POST['id'] ?? 0);
$st = db()->prepare("UPDATE recepti SET status = 'objavljen' WHERE id = ?");
$st->execute([$id]);
$_SESSION['flash'] = 'Recept je potrjen in objavljen.';
header('Location: recepti.php');
exit;
