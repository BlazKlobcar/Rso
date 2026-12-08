<?php
require __DIR__ . '/povezava.php';
glava('Začetna', 'Recepti naših babic', 'Ohranjamo kulinarično dediščino in okuse domače kuhinje', 'domov');
?>
        <section class="kartica">
            <h2>Tradicionalna slovenska kuhinja</h2>
            <p>Dobrodošli na spletnem mestu, posvečenem skrivnostim kuhinj naših babic. Tukaj boste našli preverjene recepte, ki so se prenašali iz roda v rod in ustvarjali toplino doma.</p>

            <div class="slika-okvir">
                <img src="slike/potica.jpg" alt="Slovenska orehova potica" class="odzivna-slika">
            </div>
        </section>

        <div class="dvo-stolpec">
            <article class="kartica">
                <h3>Osnovne babičine sestavine</h3>
                <p>Prava domača kuha temelji na preprostih, a kakovostnih sestavinah:</p>
                <ul>
                    <li>Domača moka, jajca in maslo</li>
                    <li>Sveža zelišča z vrta</li>
                    <li>Suho sadje in oreščki</li>
                    <li>Lokalno pridelana zelenjava</li>
                </ul>
            </article>

            <aside class="kartica poravnava-center">
                <h3>Babičin skrivni nasvet</h3>
                <p id="nasvet-besedilo">Kliknite spodnji gumb za moder nasvet današnjega dne!</p>
                <button id="gumb-nasvet" class="gumb">Prikaži nasvet</button>
            </aside>
        </div>
<?php noga();
