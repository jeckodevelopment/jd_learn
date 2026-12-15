# AC-153 — coerenza grafica trasversale su Joomla (0.74.67-dev)

- Data: 15 dicembre 2026.
- Joomla 6.2.2, Atum; frontend Cassiopeia e template indipendente temporaneo `tpl_jdqa_contract`, con override CSS e modalità essenziale. Chromium, dati sintetici, ospite, discente iscritto e docente titolare del profilo.
- Pacchetto 0.74.67-dev ricostruito dal sorgente 3aed6a3cfa9524e987c478e601bdd0c70b7bca10 (PR #1703), SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Nessun cambio al core, pubblicazione, comunicazione o rilascio.

## Matrice reale a 360 / 768 / 1280 px

Ogni cella indica tre navigazioni/misure di layout riuscite nel viewport effettivo di un frame browser same-origin, non una simulazione di dispositivi fisici. Il runner è un menu temporaneo Registered su template di prova; il contenuto è renderizzato da Joomla usando le rotte e le autorizzazioni normali. Misurati `innerWidth`, `clientWidth` e `scrollWidth` sul documento e sulla radice JD Learn, assenza di ID duplicati nel campione, titolo e asset del componente. Nessun overflow orizzontale nelle 162 combinazioni rilevate. Un primo tentativo dell'editor docente perdeva il parametro CSS dopo il redirect; il nuovo controllo con override attivo nello stile indipendente ha confermato il solo foglio essenziale a tutte e tre le larghezze.

| Vista | Radice attesa | Cassiopeia | Indipendente | Solo essenziale |
| --- | --- | --- | --- | --- |
| Catalogo | jlms-courses | 3/3 | 3/3 | 3/3 |
| Scheda corso | jlms-course | 3/3 | 3/3 | 3/3 |
| Elenco percorsi | jlms-pathways | 3/3 | 3/3 | 3/3 |
| Scheda percorso | jlms-pathway | 3/3 | 3/3 | 3/3 |
| Elenco categorie | jlms-categories | 3/3 | 3/3 | 3/3 |
| Scheda categoria | jlms-category | 3/3 | 3/3 | 3/3 |
| La mia formazione | jlms-dashboard | 3/3 | 3/3 | 3/3 |
| I miei corsi | jlms-dashboard | 3/3 | 3/3 | 3/3 |
| I miei attestati | jlms-my-certificates-view | 3/3 | 3/3 | 3/3 |
| Preferenze | jlms-preferences-view | 3/3 | 3/3 | 3/3 |
| Aula | jlms-classroom | 3/3 | 3/3 | 3/3 |
| Quiz e storico | jlms-quiz | 3/3 | 3/3 | 3/3 |
| Scheda docente | jlms-teacher-profile | 3/3 | 3/3 | 3/3 |
| Editor docente | jlms-teacher-profile-form | 3/3 | 3/3 | 3/3 |
| Elenco docenti | jlms-teachers | 3/3 | 3/3 | 3/3 |
| Anteprima pubblica lezione | jlms-public-lesson-preview | 3/3 | 3/3 | 3/3 |
| Revoca preferenza, link non valido | jlms-mail-consent-revoke | 3/3 | 3/3 | 3/3 |
| Corsi del docente, layout alternativo | jlms-teacher-profile | 3/3 | 3/3 | 3/3 |

## Riscontri manuali per criterio

1. **Primitive e layout.** Radici e asset coerenti nelle 17 viste e in `teacher/courses`. Componenti ripetuti (schede in catalogo, categorie e area personale; elementi lista del docente) conservano il layout semantico; area personale mostra distintamente corsi in corso, completati e con fruizione sospesa. L'override indipendente personalizza le variabili del catalogo e della scheda senza sostituire i selettori. Il test solo essenziale ha effettivamente omesso `site.css` conservando `essential.css`. Le fixture v1.0.1–1.0.3 sono strumenti di prova, non file da distribuire.
2. **Testi, azioni, gerarchia e stati.** Nomi, titoli e azioni rilevati nello stato pertinente alla vista. A 360 px, Invio apre/chiude i filtri del catalogo e l'indice dell'aula, con focus mantenuto e `aria-expanded` coerente. Dieci viste ripetute con frontend in italiano a 360 px, senza chiavi di lingua visibili o overflow, tra cui quiz, preferenze, revoca non valida ed editor docente. Il difetto di singolare nei due contatori è registrato a parte in #1717: i testi sono localizzati e il numero è corretto; non è un difetto di layout, azione o stato e non si considera risolto da questo verbale.
3. **Isolamento, DOM e ACL.** Per tutte le 18 varianti nello stile indipendente non si sono osservati asset decorativi remoti nel contenuto e nei CSS/JS del campione; nessun player remoto aperto. Il docente titolare ha aperto il form con il solo Edit Own temporaneo, poi annullato senza salvare. Ospite: anteprima testuale pubblica senza comandi di iscrizione/completamento, normali azioni di accesso sulla scheda e URL privato attestati senza radice né dati privati. Il link senza token per la revoca mostra stato non valido e ritorno alle preferenze, senza invii e senza collaudare un token valido. Ripristinati inglese, Cassiopeia e Edit Own ereditato.

**Esito:** AC-153/UI-26 superato nel perimetro di coerenza grafica della 1.0.0. Non certifica UI-27/WCAG, browser o dispositivi fisici diversi, lettore di schermo, zoom, override di terze parti, provider esterni né azioni email.
