<?php
require __DIR__ . '/povezava.php';
if (je_admin()) { header('Location: recepti.php'); exit; }
$napaka = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    preveri_csrf();
    $up = trim($_POST['uporabnik'] ?? '');
    $ge = $_POST['geslo'] ?? '';
    $st = db()->prepare('SELECT * FROM admini WHERE uporabnik = ?');
    $st->execute([$up]);
    $admin = $st->fetch();
    if ($admin && password_verify($ge, $admin['geslo_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $admin['uporabnik'];
        header('Location: recepti.php');
        exit;
    }
    $napaka = 'Napačno uporabniško ime ali geslo.';
}
glava('Admin prijava', 'Prijava administratorja', 'Samo za urejanje in brisanje objavljenih receptov', 'prijava');
?>
        <section class="kartica prijava-okvir">
            <h2>Prijava</h2>
            <?php if ($napaka): ?><div class="sporocilo napaka"><?= e($napaka) ?></div><?php endif; ?>
            <form method="post" action="prijava.php">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <div class="obrazec-skupina">
                    <label for="uporabnik">Uporabniško ime:</label>
                    <input type="text" id="uporabnik" name="uporabnik" autofocus>
                </div>
                <div class="obrazec-skupina">
                    <label for="geslo">Geslo:</label>
                    <input type="password" id="geslo" name="geslo">
                </div>
                <button type="submit" class="gumb">Prijavi se</button>
            </form>
        </section>
<?php noga();
