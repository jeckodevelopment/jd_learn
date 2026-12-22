# ACL-DET-04 — Verbale di collaudo AC-49/AC-61 (22 dicembre 2026)

**Esito:** superata per il perimetro 1.0.0, cumulativamente. Prova di autorizzazione reale su Joomla ospitata; nessun nuovo test CI.

## Ambiente

- Clone temporaneo JInstant w4ded39aaj fornito dal titolare, Joomla 6.2.2, Atum e Cassiopeia en-GB, HTTPS. JD Learn 0.74.81-dev, [artifact della PR #2235](https://github.com/jeckodevelopment/jd_learn/actions/runs/51153438754/artifacts/17586659312), SHA-256 pacchetto installato `c1e5c75428ab9932fba7e475ad4e3116e95de065c8e203d49b770c794a82e9b9`.
- Corso sintetico #2, versione #2 (v1), edizione #1, modulo #2, lezioni #2 e #3; iscrizione #1 esplicita al Registered #646. Secondo Registered #647 senza iscrizione, Manager #645 con accesso al componente ma senza Manage materials e Super User #644. Joomla Send Mail No.
- Dal backend nativo: caricati PDF sintetico #1 (1.378 byte, SHA-256 `168bc8d1a87e072b0fb752f998edf9937a3d5fce6d2292e995d38865783a6d0d`) e MP4 sintetico della lezione #3 (1.313.823 byte, 25 s, SHA-256 `7cd82077c5934a0ba5870133626435e5f4efabb65a615863dee765acfc18a638`). Materiale privato senza anteprima pubblica; storage gestito, PHP protetto e plugin HTML5 configurato. Pubblicato il corso e registrata solo l'ammissione del discente titolare; nessuna notifica.

## Prove manuali reali (48 richieste native)

Dalla UI del titolare, catalogo → corso → Start → aula #1 (progresso 0%); aperta la sezione Course materials, identificato il link di download protetto; aperto il player HTML5 della lezione #3 e identificata la sorgente privata. Dal backend Super User, consultazione Materials e anteprima editoriale del video, identificati i due endpoint amministrativi realmente esposti.

| Ruolo / stato | PDF GET / HEAD / Range | MP4 GET / HEAD / Range | Esito |
| --- | --- | --- | --- |
| Titolare, frontend iscritto | 200 / 200 / 206 | 200 / 200 / 206 | Byte GET e primi 64 byte Range identici ai file originali; HEAD nessun corpo; Cache-Control private, no-store, no-transform |
| Altro Registered, frontend non iscritto | 404 / 404 / 404 | 404 / 404 / 404 | Nessun byte privato né Content-Range |
| Ospite frontend | 401 / 401 / 401 | 401 / 401 / 401 | Nessun byte privato né Content-Range |
| Titolare, stessa sessione autenticata prima della sospensione | 200 / 200 / 206 | 200 / 200 / 206 | Byte identici, no-store |
| Titolare sospeso, stessa sessione, stessi URL | 403 / 403 / 403 | 403 / 403 / 403 | Nessun byte privato né Content-Range |
| Titolare riattivato, stessa sessione, stessi URL | 200 / 200 / 206 | 200 / 200 / 206 | Byte identici, no-store |
| Super User, endpoint amministrativi | 200 / 200 / 206 | 200 / 200 / 206 | Byte identici, no-store |
| Manager senza Manage materials, endpoint amministrativi | 403 / 403 / 403 | 403 / 403 / 403 | Nessun byte privato né Content-Range |

Le richieste GET, HEAD e GET Range bytes=0–63 sono state eseguite su sessioni Joomla indipendenti reali, non con mock o CI. Le risposte Range autorizzate contengono Content-Range 0–63/1378 o 0–63/1313823, 64 byte identici ai file. Tutti i dinieghi restituiscono Cache-Control no-store; le risposte HTML d'errore non contengono le intestazioni private o l'inizio dei file. L'anteprima backend usa endpoint distinti da quelli discente; non si assume accesso frontend del Super User come altro discente.

Nel registro nativo del corso, la sospensione dell'iscrizione #1 è stata confermata con motivazione e anteprima (Active → Suspended), poi riattivata (Suspended → Active). Entrambe le transizioni registrate; la stessa iscrizione e la stessa versione/edizione conservano 0/2 e nessuna data di completamento. Le richieste HTTP di risorse non attribuiscono completamento. Nessuna modifica a curriculum, storage o dati del discente estraneo durante le prove.

## Riconciliazione cumulativa dei quattro criteri

- `permission_matrix`: mappatura delle capacità core e asset Joomla in [ACL_DET_04_PERMISSION_MATRIX_1.0.0.csv](ACL_DET_04_PERMISSION_MATRIX_1.0.0.csv), [RELEASE_SCOPE_MATRIX.md](RELEASE_SCOPE_MATRIX.md), [riconciliazione tecnica](ACL_DET_04_RECONCILIATION_2026-12-08.md) e `component/administrator/access.xml`; verifica effettiva pregressa AC-49 in ACL-DET-01, con operatore limitato su corso consentito/estraneo, docente non amministratore e distinzioni di capacità.
- `direct_url`: i dinieghi su editor e operazioni modificate di ACL-DET-01 (GET/POST con token valido, oggetto diverso), i dinieghi per credenziale e configurazione di ACL-DET-02, e i nuovi dinieghi di risorse effettive sopra riportati.
- `query_resources`: REP-02 `QA-REP-07441-ROSTER-CORE-FULL` con ricerca per discente, versione, stato, 100% conservato e registro altro corso 403; `QA-07469-EVENING-OUTBOX-AUDIT-GRANT` con URL coda 403 senza View audit, consultazione con View audit e destinatari mascherati. Export selettivo dei soli tre ID nella prova `QA-07469-ESPORTAZIONE-SELETTIVA-DELLE-AZIONI`; CORE-08/PRI-02 documentano export Privacy su richiesta confermata, pendente rifiutata, soggetto estraneo escluso. CERT-05/06 e HTTP-05 coprono PDF di attestati/output autorizzati e revoche. La nuova prova risorse accerta GET/HEAD/Range e conservazione dello stato.
- `cross_role`: matrice positiva/negativa ospite, Registered proprietario/estraneo/sospeso/riattivato, Super User e Manager senza capacità risorsa. Le prove precedenti su delega View audit, Manage enrolments, Edit Own, ereditarietà `QA-07469-9K-NATIVE-INHERITANCE` (Allowed figlio, Denied del padre, Not Allowed Locked), accesso negato su altro asset e revoca Edit Own completano il perimetro combinato AC-49/61.

La nuova campagna non ripete l'assegnazione temporanea Manage materials al Manager: i test amministratore/Manager escluso e i precedenti casi documentati di concessione e revoca delle capacità costituiscono l'evidenza cumulativa. La mappa dei permessi e il comportamento di negazione server-side non dipendono dalla presenza del pulsante. Le prove non costituiscono un assessment indipendente, una certificazione ASVS, un test di carico, un audit dei log hosting, né un'accettazione delle funzioni avanzate di export/report/rettifica in fase 2.

Registro: `QA-20261222-ACLDET04-JINSTANT-RESOURCE-MATRIX-FULL`.
