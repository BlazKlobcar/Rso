<?php
// Skupne nastavitve, povezava z bazo, pomožne funkcije
session_start();

const DB_HOST = 'localhost';
const DB_IME  = 'recepti_babic';
const DB_UPORABNIK = 'root';   // XAMPP privzeto
const DB_GESLO = '';           // XAMPP privzeto (prazno)

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_IME . ';charset=utf8mb4',
                DB_UPORABNIK, DB_GESLO,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $ex) {
            exit('Napaka pri povezavi z bazo. Ste zagnali MySQL v XAMPP in odprli <a href="namesti.php">namesti.php</a>?');
        }
    }
    return $pdo;
}

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function je_admin(): bool { return !empty($_SESSION['admin']); }

function zahtevaj_admin(): void {
    if (!je_admin()) { header('Location: prijava.php'); exit; }
}

function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function preveri_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Neveljavna zahteva (CSRF).');
    }
}

const REGIJE = ['Gorenjska', 'Štajerska', 'Primorska', 'Goriška', 'Prekmurje', 'Dolenjska', 'Osrednjeslovenska'];
const ZAHTEVNOSTI = ['Enostavno', 'Srednje', 'Zahtevno'];

// Preveri podatke obrazca. Vrne [podatki, napake]
function validiraj_recept(array $p): array {
    $d = [
        'avtor'      => trim($p['avtor'] ?? ''),
        'email'      => trim($p['email'] ?? ''),
        'ime_jedi'   => trim($p['ime_jedi'] ?? ''),
        'regija'     => $p['regija'] ?? '',
        'cas'        => (int)($p['cas'] ?? 0),
        'zahtevnost' => $p['zahtevnost'] ?? '',
        'sestavine'  => trim($p['sestavine'] ?? ''),
        'postopek'   => trim($p['postopek'] ?? ''),
    ];
    $n = [];
    if ($d['avtor'] === '') $n[] = 'Prosimo, vnesite vaše ime.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $n[] = 'Vnesite veljaven e-poštni naslov.';
    if ($d['ime_jedi'] === '') $n[] = 'Vnesite ime recepta.';
    if (!in_array($d['regija'], REGIJE, true)) $n[] = 'Izberite regijo izvora.';
    if ($d['cas'] < 1 || $d['cas'] > 1440) $n[] = 'Čas priprave naj bo med 1 in 1440 minutami.';
    if (!in_array($d['zahtevnost'], ZAHTEVNOSTI, true)) $n[] = 'Izberite zahtevnost priprave.';
    if (mb_strlen($d['sestavine']) < 5) $n[] = 'Vnesite sestavine (vsaj 5 znakov).';
    if (mb_strlen($d['postopek']) < 10) $n[] = 'Postopek priprave mora vsebovati vsaj 10 znakov.';
    return [$d, $n];
}

// Skupna polja obrazca (za dodajanje in urejanje)
function izpisi_polja(array $v): void { ?>
    <div class="obrazec-skupina">
        <label for="avtor">Vaše ime in priimek:</label>
        <input type="text" id="avtor" name="avtor" value="<?= e($v['avtor'] ?? '') ?>">
    </div>
    <div class="obrazec-skupina">
        <label for="email">Vaš e-poštni naslov:</label>
        <input type="email" id="email" name="email" value="<?= e($v['email'] ?? '') ?>">
    </div>
    <div class="obrazec-skupina">
        <label for="ime_jedi">Ime recepta / jedi:</label>
        <input type="text" id="ime_jedi" name="ime_jedi" value="<?= e($v['ime_jedi'] ?? '') ?>">
    </div>
    <div class="obrazec-skupina">
        <label for="regija">Regija izvora:</label>
        <select id="regija" name="regija">
            <option value="">-- Izberite regijo --</option>
            <?php foreach (REGIJE as $r): ?>
                <option value="<?= e($r) ?>" <?= ($v['regija'] ?? '') === $r ? 'selected' : '' ?>><?= e($r) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="obrazec-skupina">
        <label for="cas">Čas priprave (v minutah):</label>
        <input type="number" id="cas" name="cas" min="1" max="1440" value="<?= e($v['cas'] ?? '') ?>">
    </div>
    <div class="obrazec-skupina">
        <label>Zahtevnost priprave:</label>
        <div class="radio-skupina">
            <?php foreach (ZAHTEVNOSTI as $z): ?>
                <label><input type="radio" name="zahtevnost" value="<?= e($z) ?>" <?= ($v['zahtevnost'] ?? '') === $z ? 'checked' : '' ?>> <?= e($z) ?></label>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="obrazec-skupina">
        <label for="sestavine">Sestavine:</label>
        <textarea id="sestavine" name="sestavine" rows="5"><?= e($v['sestavine'] ?? '') ?></textarea>
    </div>
    <div class="obrazec-skupina">
        <label for="postopek">Postopek priprave:</label>
        <textarea id="postopek" name="postopek" rows="6"><?= e($v['postopek'] ?? '') ?></textarea>
    </div>
<?php }

// Glava, noga
function glava(string $naslovStrani, string $h1, string $podnaslov, string $aktivna): void {
    $a = fn($ime) => $aktivna === $ime ? ' class="aktiven"' : '';
    ?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recepti naših babic - <?= e($naslovStrani) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1 id="glavni-naslov"><?= e($h1) ?></h1>
        <p><?= e($podnaslov) ?></p>
    </header>

    <nav>
        <ul>
            <li><a href="index.php"<?= $a('domov') ?>>Domov</a></li>
            <li><a href="recepti.php"<?= $a('recepti') ?>>Pregled receptov</a></li>
            <li><a href="prispevaj.php"<?= $a('prispevaj') ?>>Prispevaj recept</a></li>
            <?php if (je_admin()): ?>
                <li class="desno"><a href="odjava.php">Odjava (<?= e($_SESSION['admin']) ?>)</a></li>
            <?php else: ?>
                <li class="desno"><a href="prijava.php"<?= $a('prijava') ?>>Admin prijava</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main class="vsebina-kontejner">
<?php }

function noga(): void { ?>
    </main>

    <footer>
        <p>Projektna naloga, Računalniški sistemi in omrežja, 4. letnik</p>
    </footer>

    <script src="skripta.js"></script>
</body>
</html>
<?php }
