# AC-132 — menu laterale Atum

21 dicembre 2026. Joomla 6.2.1 / Atum, PHP 8.4.28, MariaDB 11.8.9, Chromium. Clone isolato con utenti sintetici, plugin Menu Navigation attivo. Candidata di partenza 0.74.76-dev, commit `248393e68f76d03ecd459cd50aafdd2465b15184`, SHA-256 `d0eefe9cfc9c26b0e74e50cedceead3dc2e9323d6f30734c30738d56d67ea9be`. [Issue #2217](https://github.com/jeckodevelopment/jd_learn/issues/2217).

| Ruolo | Lingua / viewport | Package di partenza | Con correzione |
|---|---|---:|---:|
| Manager con Percorsi/Banca domande esclusi | en-GB / 1280 px | 5 voci | 3 voci |
| Manager con Percorsi/Banca domande esclusi | it-IT / 390 px | 5 voci | 3 voci |
| Super User | en-GB / 1280 px | 5 voci | 5 voci |
| Super User | it-IT / 390 px | 5 voci | 5 voci |

Per il Manager restano Dashboard, Corsi e Docenti. Le voci esterne a JD Learn rimangono 29 per il Manager e 57 per il Super User, prima e dopo. Riscontri dopo accesso dalla pagina di login Atum e apertura della dashboard. La correzione applica all’albero renderizzato le decisioni già calcolate dal filtro, senza modificare i permessi o il core Joomla.

Questo collaudo circoscritto non dichiara superati CORE-20 o SCR-13. Restano da verificare i rispettivi criteri completi di editor, filtri, azioni batch, gestione di errori e input, browser e ruoli.
