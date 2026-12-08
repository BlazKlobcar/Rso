//Babičin nasvet (index.php)

const gumbNasvet = document.getElementById('gumb-nasvet');
const besediloNasvet = document.getElementById('nasvet-besedilo');

if (gumbNasvet && besediloNasvet) {
    const nasveti = [
        "Testo za potico mora vedno vzhajati na toplem in brez prepiha!",
        "Ščepec soli v sladkem testu poudari vse ostale okuse.",
        "Krompir za žgance naj bo vedno dobro skuhan in vroč.",
        "Pravih ajdovih žgancev nikoli ne mešamo preveč agresivno.",
        "Ljubezen je najpomembnejša sestavina vsake dobre domače jedi."
    ];

    gumbNasvet.addEventListener('click', () => {
        const indeks = Math.floor(Math.random() * nasveti.length);
        besediloNasvet.textContent = nasveti[indeks];
        besediloNasvet.style.fontWeight = "bold";
        besediloNasvet.style.color = "#8c2d19";
    });
}

//Tabela, filtriranje in podrobnosti (recepti.php)

const vnosIskanje = document.getElementById('vnos-iskanje');
const tabelaReceptov = document.getElementById('tabela-receptov');
const podrobnostiNaslov = document.getElementById('podrobnosti-naslov');
const podrobnostiBesedilo = document.getElementById('podrobnosti-besedilo');

if (tabelaReceptov) {
    const vrstice = tabelaReceptov.querySelectorAll('tbody tr[data-postopek]');

    // Filtriranje po imenu in regiji
    if (vnosIskanje) {
        vnosIskanje.addEventListener('input', (x) => {
            const niz = x.target.value.toLowerCase().trim();
            vrstice.forEach(vrstica => {
                const besedilo = (vrstica.children[0].textContent + ' ' + vrstica.children[1].textContent).toLowerCase();
                vrstica.classList.toggle('skrito', !besedilo.includes(niz));
            });
        });
    }

    // Podrobnosti ob kliku na vrstico (podatki pridejo iz baze preko data- atributov)
    vrstice.forEach(vrstica => {
        vrstica.addEventListener('click', (x) => {
            if (x.target.closest('.dejanja')) return; // klik na Uredi/Briši ne odpira podrobnosti

            podrobnostiNaslov.textContent = vrstica.children[0].textContent;
            podrobnostiBesedilo.textContent = '';

            const dodaj = (naslov, vsebina) => {
                const h = document.createElement('p');
                const s = document.createElement('strong');
                s.textContent = naslov;
                h.appendChild(s);
                const p = document.createElement('p');
                p.className = 'pre-line';
                p.textContent = vsebina;
                podrobnostiBesedilo.append(h, p);
            };
            dodaj('Sestavine:', vrstica.dataset.sestavine);
            dodaj('Postopek:', vrstica.dataset.postopek);
            if (vrstica.dataset.avtor) dodaj('Avtor:', vrstica.dataset.avtor);

            podrobnostiNaslov.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}
