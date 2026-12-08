<?php
require __DIR__ . '/povezava.php';
zahtevaj_admin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$st = db()->prepare('SELECT * FROM recepti WHERE id = ?');
$st->execute([$id]);
$recept = $st->fetch();
if (!$recept) { http_response_code(404); exit('Recept ne obstaja. <a href="recepti.php">Nazaj</a>'); }

$vrednosti = [
    'avtor' => $recept['avtor'], 'email' => $recept['email'], 'ime_jedi' => $recept['ime_jedi'],
    'regija' => $recept['regija'], 'cas' => $recept['cas_priprave'], 'zahtevnost' => $recept['zahtevnost'],
    'sestavine' => $recept['sestavine'], 'postopek' => $recept['postopek'],
];
$napake = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    preveri_csrf();
    [$vrednosti, $napake] = validiraj_recept($_POST);
    if (!$napake) {
        db()->prepare('UPDATE recepti SET ime_jedi=?, regija=?, cas_priprave=?, zahtevnost=?, sestavine=?, postopek=?, avtor=?, email=? WHERE id=?')
            ->execute([$vrednosti['ime_jedi'], $vrednosti['regija'], $vrednosti['cas'], $vrednosti['zahtevnost'],
                       $vrednosti['sestavine'], $vrednosti['postopek'], $vrednosti['avtor'], $vrednosti['email'], $id]);
        $_SESSION['flash'] = 'Recept »' . $vrednosti['ime_jedi'] . '« je bil posodobljen.';
        header('Location: recepti.php');
        exit;
    }
}
glava('Uredi recept', 'Urejanje recepta', 'Administratorski način', 'recepti');
?>
        <section class="kartica">
            <h2>Uredi: <?= e($recept['ime_jedi']) ?></h2>
            <?php if ($napake): ?><div class="sporocilo napaka"><?= e(implode(' ', $napake)) ?></div><?php endif; ?>
            <form method="post" action="uredi.php?id=<?= $id ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <input type="hidden" name="id" value="<?= $id ?>">
                <?php izpisi_polja($vrednosti); ?>
                <div class="vrstica-gumbov">
                    <button type="submit" class="gumb">Shrani spremembe</button>
                    <a class="gumb-mali gumb-sekundarni" href="recepti.php">Prekliči</a>
                </div>
            </form>
        </section>
<?php noga();
