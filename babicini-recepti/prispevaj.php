<?php
require __DIR__ . '/povezava.php';
$napake = [];
$vrednosti = [];
$shranjen = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    preveri_csrf();
    [$vrednosti, $napake] = validiraj_recept($_POST);
    if (!$napake) {
        $st = db()->prepare('INSERT INTO recepti (ime_jedi, regija, cas_priprave, zahtevnost, sestavine, postopek, avtor, email, status)
                             VALUES (?,?,?,?,?,?,?,?,?)');
        $st->execute([$vrednosti['ime_jedi'], $vrednosti['regija'], $vrednosti['cas'], $vrednosti['zahtevnost'],
                      $vrednosti['sestavine'], $vrednosti['postopek'], $vrednosti['avtor'], $vrednosti['email'], 'caka']);
        $shranjen = $vrednosti;
        $vrednosti = [];
    }
}
glava('Prispevaj recept', 'Prispevajte svoj recept', 'Delite družinske kulinarične skrivnosti z ostalimi ljubitelji domače hrane', 'prispevaj');
?>
        <section class="kartica">
            <h2>Obrazec za vnos recepta</h2>

            <?php if ($napake): ?>
                <div class="sporocilo napaka"><?= e(implode(' ', $napake)) ?></div>
            <?php endif; ?>
            <?php if ($shranjen): ?>
                <div class="sporocilo uspeh">Hvala! Vaš recept je shranjen in čaka na potrditev administratorja. Po potrditvi bo viden v zbirki.</div>
            <?php endif; ?>

            <form id="obrazec-recept" method="post" action="prispevaj.php">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <?php izpisi_polja($vrednosti); ?>
                <button type="submit" class="gumb">Oddaj recept</button>
            </form>
        </section>

        <?php if ($shranjen): ?>
        <section id="prikaz-prispevka" class="kartica">
            <h2>Oddan recept (čaka na potrditev)</h2>
            <p><strong>Avtor:</strong> <?= e($shranjen['avtor']) ?> (<?= e($shranjen['email']) ?>)</p>
            <p><strong>Recept:</strong> <?= e($shranjen['ime_jedi']) ?></p>
            <p><strong>Regija:</strong> <?= e($shranjen['regija']) ?></p>
            <p><strong>Čas priprave:</strong> <?= (int)$shranjen['cas'] ?> min</p>
            <p><strong>Zahtevnost:</strong> <?= e($shranjen['zahtevnost']) ?></p>
            <p><strong>Sestavine:</strong></p>
            <p class="pre-line"><?= e($shranjen['sestavine']) ?></p>
            <p><strong>Postopek:</strong></p>
            <p class="pre-line"><?= e($shranjen['postopek']) ?></p>
            
        </section>
        <?php endif; ?>
<?php noga();
