<?php
require __DIR__ . '/povezava.php';
// Obiskovalci vidijo samo potrjene recepte, admin vidi vse (čakajoči so na vrhu)
if (je_admin()) {
    $recepti = db()->query("SELECT * FROM recepti ORDER BY (status = 'caka') DESC, ime_jedi")->fetchAll();
} else {
    $recepti = db()->query("SELECT * FROM recepti WHERE status = 'objavljen' ORDER BY ime_jedi")->fetchAll();
}
$stCakajocih = count(array_filter($recepti, fn($r) => $r['status'] === 'caka'));
$sporocilo = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
glava('Pregled receptov', 'Zbirka domačih receptov', 'Poiščite najljubšo jed iz vaše najljubše slovenske regije', 'recepti');
?>
        <?php if ($sporocilo): ?>
            <div class="sporocilo uspeh"><?= e($sporocilo) ?></div>
        <?php endif; ?>

        <?php if (je_admin() && $stCakajocih > 0): ?>
            <div class="sporocilo napaka">Receptov, ki čakajo na potrditev: <strong><?= $stCakajocih ?></strong>. Označeni so z oznako »Čaka«.</div>
        <?php endif; ?>

        <section class="kartica">
            <h2>Iskanje in filtriranje</h2>
            <div class="iskanje-okvir">
                <label for="vnos-iskanje">Išči po imenu ali regiji:</label>
                <input type="text" id="vnos-iskanje" placeholder="Npr. Potica ali Gorenjska...">
            </div>
        </section>

        <section class="kartica">
            <table id="tabela-receptov">
                <caption>Seznam tradicionalnih slovenskih jedi</caption>
                <thead>
                    <tr>
                        <th>Ime jedi</th>
                        <th>Regija</th>
                        <th>Čas priprave</th>
                        <th>Zahtevnost</th>
                        <?php if (je_admin()): ?><th>Dejanja</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recepti as $r): ?>
                    <tr class="<?= $r['status'] === 'caka' ? 'vrstica-caka' : '' ?>" data-sestavine="<?= e($r['sestavine']) ?>"
                        data-postopek="<?= e($r['postopek']) ?>"
                        data-avtor="<?= e($r['avtor']) ?>">
                        <td><?= e($r['ime_jedi']) ?><?php if ($r['status'] === 'caka'): ?> <span class="znacka">Čaka</span><?php endif; ?></td>
                        <td><?= e($r['regija']) ?></td>
                        <td><?= (int)$r['cas_priprave'] ?> min</td>
                        <td><?= e($r['zahtevnost']) ?></td>
                        <?php if (je_admin()): ?>
                        <td class="dejanja">
                            <?php if ($r['status'] === 'caka'): ?>
                            <form method="post" action="odobri.php">
                                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <button type="submit" class="gumb-mali potrdi">Potrdi</button>
                            </form>
                            <?php endif; ?>
                            <a class="gumb-mali" href="uredi.php?id=<?= (int)$r['id'] ?>">Uredi</a>
                            <form method="post" action="brisi.php"
                                  onsubmit="return confirm('Res želite izbrisati recept »<?= e(addslashes($r['ime_jedi'])) ?>«?');">
                                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <button type="submit" class="gumb-mali nevarno">Briši</button>
                            </form>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$recepti): ?>
                    <tr><td colspan="5">Še ni nobenega recepta.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </section>

        <section id="podrobnosti-okvir" class="kartica">
            <h3 id="podrobnosti-naslov">Podrobnosti recepta</h3>
            <div id="podrobnosti-besedilo">Izberite recept iz tabele za ogled podrobnosti.</div>
        </section>
<?php noga();
