# JD Learn — Verbale LES-04 (22 dicembre 2026)

**Esito:** parziale positivo. Tre prove native superate; il requisito integrale non è accettato.
**Ambiente:** clone Joomla 6 isolato, PHP 8.4.28, MariaDB 11.8.9, pacchetto ufficiale [0.74.81-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/51024335590/artifacts/17533057530) (PR #2233, SHA-256 `c1e5c75428ab9932fba7e475ad4e3116e95de065c8e203d49b770c794a82e9b9`). Nessuna modifica a tst o alla produzione, invio mail disattivato.
**Ambito:** upload MP4 locale da curriculum Joomla tramite modulo nativo; file sintetici; limite JD Learn configurato sul clone; PHP di laboratorio predisposto per accettare file fino a 8 MiB.

| Caso | Atteso | Osservato | Esito |
|---|---|---|---|
| QA-LES04-20261222-A: MP4 da 113815 byte, limite 1 MiB | Accettazione | HTTP 200; asset 2, revisione sorgente 2; 113815 byte salvati | Superato |
| QA-LES04-20261222-B: MP4 da 5840792 byte, limite 1 MiB | Rifiuto e nessuna modifica al video già caricato | HTTP 413 con avviso dimensione; stesso asset 2, stessa revisione e dati della lezione/versione; identico conteggio asset e contenuto file | Superato |
| QA-LES04-20261222-C: stesso MP4, limite 6 MiB | Upload consentito | HTTP 200; asset 3, revisione sorgente 3; SHA-256 del file originale e dei byte memorizzati coincidenti | Superato |

Il file memorizzato corrisponde ai byte originali; nessuna transcodifica osservata. Il rifiuto non perde il video precedente. La prova non introduce modifiche alla configurazione PHP dell'hosting.

**Residuo:** AC-36/AC-91 (dimensionamento concorrente, hosting e provider reali); non si attribuiscono al laboratorio prestazioni o capacità del sito tst. Le accettazioni complete restano 178/234. Il precedente tentativo di accesso del browser cloud a tst è terminato per timeout della verifica automatica, senza attribuzione di guasti al sito.
