# HTTP-06 — registro delle prove e tracciabilità dei casi limite core 1.0.0

**Perimetro approvato:** `docs/RELEASE_SCOPE_MATRIX.md`. Il catalogo `specifications/Catalogo_endpoint_LMS_Joomla_1.0.csv` descrive task *proposti*: non è un elenco di API effettivamente esposte. Le route runtime, i controller e il registro strutturato [`docs/HTTP_06_EDGE_ACCEPTANCE_1.0.0.json`](HTTP_06_EDGE_ACCEPTANCE_1.0.0.json) (verificato in modo fail-closed da `tests/http-06-edge-acceptance.py`) sono i riferimenti tecnici effettivi.

## Casi limite su HTTP Joomla reale (perimetro 1.0.0)

| Caso | Area `RELEASE_SCOPE_MATRIX` | Route / task effettivo | Evidenza test CI | Aspettativa | Stato CI / Accettazione manuale |
| --- | --- | --- | --- | --- | --- |
| HTTP06-01 | Iscrizioni e roster essenziali | `enrollment.start` GET | `tests/learning-http.py` | 405 senza iscrizione | CI, accettazione manuale pendente |
| HTTP06-02 | Iscrizioni e roster essenziali | `enrollment.request` GET | `tests/learning-http.py` | 405 senza richiesta | CI, accettazione manuale pendente |
| HTTP06-03 | Lezioni, completamento e progressi | `lesson.complete` GET | `tests/learning-http.py` | 405 senza completamento | CI, accettazione manuale pendente |
| HTTP06-04 | Lezioni, completamento e progressi | `lesson.begin` GET | `tests/learning-http.py` | 405 senza sessione iniziata | CI, accettazione manuale pendente |
| HTTP06-05 | Iscrizioni e roster essenziali | `enrollment.start/request`, `lesson.complete` POST senza CSRF | `tests/learning-http.py` | 403; nessuna mutazione | CI, accettazione manuale pendente |
| HTTP06-06 | Lezioni, completamento e progressi | `lesson.begin` POST senza CSRF | `tests/learning-http.py` | 403, errore JSON applicativo | CI, accettazione manuale pendente |
| HTTP06-07 | Lezioni, completamento e progressi | `enrollment.unrecognised` e `lesson.unrecognised` | `tests/learning-http.py` | 404 fail-closed | CI, accettazione manuale pendente |
| HTTP06-08 | Provider video e materiali | `video.playback/save/renew/close` GET | `tests/video-http.py` | 405, JSON di errore, senza dati provider | CI, accettazione manuale pendente |
| HTTP06-09 | Provider video e materiali | `video.playback/save/renew/close` POST senza CSRF | `tests/video-http.py` | 403, JSON di errore | CI, accettazione manuale pendente |
| HTTP06-10 | Provider video e materiali | `video.unknown` | `tests/video-http.py` | 404 fail-closed | CI, accettazione manuale pendente |
| HTTP06-11 | Iscrizioni e roster essenziali | `enrollment.start` replay con stessa chiave e revoca gruppo | `tests/learning-http.py` | stessa iscrizione, nessun doppione; revoca blocca | CI, accettazione manuale pendente |
| HTTP06-12 | Provider video e materiali | `video.save` replay, revisione errata, limite payload, chiusura | `tests/video-http.py` | idempotenza, 409, 413, 409 dopo close | CI, accettazione manuale pendente |
| HTTP06-13 | Iscrizioni e roster essenziali | `enrollment.resume` POST | `tests/learning-http.py` | 405, nessun redirect operativo | CI, accettazione manuale pendente |
| HTTP06-14 | Lezioni, completamento e progressi | `lesson.begin` POST con payload oltre 4096 byte | `tests/learning-http.py` | 413, JSON di errore controllato | CI, accettazione manuale pendente |
| HTTP06-15 | Provider video e materiali | `video.save` POST con payload oltre 75000 byte | `tests/video-http.py` | 413, JSON di errore senza riferimento media | CI, accettazione manuale pendente |
| HTTP06-16 | Catalogo, scheda corso e area studente | Viste pubbliche catalogo / corso / docente / percorsi | `tests/http-smoke.py` | Contenuti non pubblicati/ACL filtrati; filtri attivi | CI, accettazione manuale pendente |
| HTTP06-17 | Catalogo, scheda corso e area studente | Categorie e gerarchia (`SEF=0/1`) | `tests/categories-http.py` | Target non autorizzati/404 filtrati | CI, accettazione manuale pendente |
| HTTP06-18 | Catalogo, scheda corso e area studente | Associazioni multilingua (`SEF=0/1`) | `tests/associations-http.py` | Solo associazioni pubblicate e autorizzate | CI, accettazione manuale pendente |
| HTTP06-19 | Catalogo, scheda corso e area studente | Dashboard personale, attestati e preferenze (`SEF=0/1`) | `tests/dashboard-http.py` | `no-store`/`noindex`, revoca cross-context, storico preservato | CI, accettazione manuale pendente |
| HTTP06-20 | Provider video e materiali | Download/upload materiali protetti | `tests/materials-http.py` | 403/404 su anonimo/IDOR/quarantena/CSRF; Range valido | CI, accettazione manuale pendente |
| HTTP06-21 | Provider video e materiali | `media.stream` & `videofile.upload` (HTML5) | `tests/html5-http.py` | 206/416 Range, 403/404/405/409 fail-closed | CI, accettazione manuale pendente |
| HTTP06-22 | Iscrizioni e roster essenziali | Roster amministrativo per corso (`AC-128`) | `tests/roster-http.py` | 403/400 fuori perimetro, nessuna fuga KPI/quiz | CI, accettazione manuale pendente |
| HTTP06-23 | Iscrizioni e roster essenziali | `enrollmentstate.apply` / `manualenrollment.apply` | `tests/enrollment-state-http.py` | 403/405/400/409, CSRF, finestre scadute preservate | CI, accettazione manuale pendente |
| HTTP06-24 | Iscrizioni e roster essenziali | `manualenrollment.apply` (capienza e ACL) | `tests/manual-enrollment-http.py` | 400/403/405/409 fail-closed | CI, accettazione manuale pendente |
| HTTP06-25 | Gestione e aggiornamento corsi | `curriculum.transition`, `restoreVersion`, `saveTeachingRules` | `tests/publication-impact-http.py` | 403/405/409 fail-closed, storico immutabile | CI, accettazione manuale pendente |
| HTTP06-26 | Gestione e aggiornamento corsi | `curriculum.restoreVersion` & builder | `tests/programme-restore-http.py` | 403/405/409 su checkout concorrente / ACL | CI, accettazione manuale pendente |
| HTTP06-27 | Usabilità viste backend (`AC-131`) | Banca domande e authoring quiz backend | `tests/quiz-authoring-http.py` | CSRF e ACL verificati, nessuna cancellazione fuori cestino | CI, accettazione manuale pendente |
| HTTP06-28 | Lezioni, completamento e progressi | Salvataggio e invio tentativo quiz | `tests/quiz-attempts-http.py` | Replay idempotente, 403/404 su CSRF/revoca/ownership | CI, accettazione manuale pendente |

## Endpoint differiti alla Fase 2 (fuori perimetro gate 1.0.0)

Come stabilito da `docs/RELEASE_SCOPE_MATRIX.md`, i seguenti endpoint proposti nel catalogo restano tracciati come `deferred_phase2` e non costituiscono lacune del rilascio 1.0.0:
- `HTTP06-P2-01` (`EP-051`, `EP-052`): `enrollments.importPreview` / `enrollments.importCommit` (import CSV massivo).
- `HTTP06-P2-02` (`EP-053`–`EP-056`): `report.course` / `report.export` / `jobs.get` / `job.download` (reportistica KPI ed export CSV).
- `HTTP06-P2-03` (`EP-025`): `certificate.verify` (verifica pubblica attestati).
- `HTTP06-P2-04` (`EP-050`): `enrollment.reset` (reset/rivalutazione amministrativa progressi `PRO-07`).

Le prove automatiche si eseguono nelle combinazioni Joomla/PHP/database della CI con dati usa-e-getta. Un run CI verde attesta esclusivamente le fixture controllate su quel commit e **non sostituisce** l'accettazione manuale Joomla (`AC-104`, `AC-93`) o una prova di penetrazione su hosting reale.

## Prove ulteriori necessarie

Per completare **HTTP-06/criterion_01** occorre la chiusura dell'accettazione trasversale di tutti gli endpoint, ruoli e stati. Per **HTTP-06/criterion_03**, il registro strutturato `docs/HTTP_06_EDGE_ACCEPTANCE_1.0.0.json` e il gate `tests/http-06-edge-acceptance.py` collegano i casi limite di `RELEASE_SCOPE_MATRIX.md` alle suite CI e separano i casi di fase 2; l'esecuzione manuale finale sul pacchetto candidato `1.0.0` (`AC-104`, `AC-93`) resta tracciata separatamente.

**Collaudo su sito Joomla:** verificare che le richieste negate non producano side effect nel database, stato iscrizione, progresso, code o sessioni; ripetere con anonimo, studente, docente e operatore secondo i permessi. Non includere URL del sito di prova o identificativi di persone nelle prove pubbliche.


## Correlazione degli errori JSON (HTTP-03/05)

Per `lesson.begin` e `audio.save` il payload di errore `data` espone esclusivamente `code` e `request_id`, identificativo casuale esadecimale a 16 caratteri generato dal server per la richiesta. L'identificativo non è un token di accesso; gli errori inattesi usano lo stesso valore nel log interno, senza registrare messaggi di eccezione o payload. Stato HTTP e messaggio tradotto restano invariati. `tests/learning-http.py` verifica codici 403, 405 e 413, schema ridotto e unicità degli identificativi. CI candidata in attesa; le altre superfici HTTP restano oggetto di audit.


## Lotto HTTP-01–06

HTTP06-29 collega la matrice trasversale dei task reali e degli invarianti dello stato al test Joomla HTTP. Vedere [HTTP_CORE_CONTRACTS_1.0.0.md](HTTP_CORE_CONTRACTS_1.0.0.md) per metodi, eccezioni native, copertura e limiti. CI candidata e accettazione manuale separate.
