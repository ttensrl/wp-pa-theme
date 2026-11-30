# WP Digital Italia - Comuni (child theme)

Child theme di `wp-pa-theme` per il profilo **comune**, allineato al modello Comuni di Designers Italia ([pagine statiche](https://italia.github.io/design-comuni-pagine-statiche/), pagina `sito/homepage`). Sono realizzati **header, footer e home**; le pagine interne usano i template del parent con la palette del profilo.

## Struttura
- `style.css`: intestazione del tema (la versione fa da cache-buster per il CSS).
- `functions.php`: carica `assets/css/comune.css`, varianti header/footer, enti di appartenenza, "Accedi all'area personale", helper (`comune_page_url`, `comune_topics`, `comune_thematic_sites`).
- `template-parts/header/site-comune.php`: fascia scura con ente, lingua e accesso; testata verde con stemma, nome, social e ricerca; menu principale con argomenti a destra.
- `template-parts/footer/site-comune.php`: valutazione della pagina, "Contatta il comune" e footer scuro (amministrazione, categorie di servizio, novità, vivere il comune, contatti, social).
- `page-templates/page-home.php`: notizia in evidenza con foto, card "Organi di governo" sovrapposte, calendario eventi, argomenti in evidenza, siti tematici, ricerca e link utili.
- `assets/css/comune.css`, `assets/images/logo-comune.svg` (stemma segnaposto; se si carica un logo dal Personalizza ha la precedenza).

## Dati usati dalla home
- **In evidenza:** l'articolo piu' recente. **Eventi:** gli ultimi articoli della categoria `eventi` (in mancanza, tutte le notizie) raggruppati per giorno di pubblicazione.
- **Argomenti in evidenza:** le tre categorie piu' usate con i loro ultimi articoli; le altre diventano "altri argomenti". Gli argomenti nel menu sono le due categorie piu' usate.
- **Organi di governo:** la persona con ruolo "Sindaco" e le pagine `organigramma`, `statuto-regolamenti`, `amministrazione-trasparente` se esistono (filtro `comune_gov_cards`).
- **Siti tematici:** in una rete multisite, gli altri siti (musei, scuole); filtro `comune_thematic_sites`. **Link utili:** i primi servizi.
- Il modello ha 4 voci principali (Amministrazione, Novità, Servizi, Vivere il Comune): il menu della demo ne ha 7 e va impostato dal profilo demo.

## Note
- Nei template del parent non usare variabili globali di WordPress (`$posts`, `$post`, `$wp_query`): `load_template()` le dichiara globali e sovrascriverle rompe la query principale.
- Contenuti demo: `demo-content/profiles/comuni.json` e `demo-content/import-all.php comuni`.
