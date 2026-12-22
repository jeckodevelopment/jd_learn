# HTTP-01, HTTP-03, SECDEV-04 — metodi, ACL e oggetti su Joomla ospitata

22 dicembre 2026, installazione disposable JInstant fornita dal maintainer; Joomla 6.2.2, Atum/Cassiopeia, JD Learn 0.74.81-dev, [artefatto CI #2235](https://github.com/jeckodevelopment/jd_learn/actions/runs/51153438754/artifacts/17586659312), commit `d35c60c44af275e11d01d3ecbfffa31fca547cc0`, SHA-256 dello ZIP interno `c1e5c75428ab9932fba7e475ad4e3116e95de065c8e203d49b770c794a82e9b9`. Dati, account e credenziali esclusivamente sintetici. Mail invio disattivato; nessun servizio esterno contattato dalle azioni di collaudo. Nessuna modifica runtime, al core Joomla, alla CI o al sito di produzione.

## AC-104 — inventario e metodo

Dal package effettivamente installato sono state confrontate le allowlist dei controller con il catalogo HTTP: 127 task distribuiti (33 site / 94 administrator) in 37 famiglie, più le due Display native; 101 POST, 14 letture, 1 doppio metodo e 11 azioni native Joomla. Le operazioni didattiche `lesson.begin` e `lesson.complete` ereditano il gate Enrollment senza duplicare i task. È stato esercitato il dominio ospitato, non il sito loopback della CI. Sessioni distinte create con i normali form Joomla, richieste dirette ai task effettivi dell'estensione, senza modifica di codice o disattivazione delle protezioni. I probe, sequenziali per sessione e non destinati a misurare capacità, hanno restituito:

| Verifica | Risultato |
| --- | ---: |
| 101 mutazioni via GET e 14 letture via POST, più PUT su quiz.state | 116/116 HTTP 405 |
| 101 mutazioni senza CSRF e POST quiz.state senza CSRF | 102/102 HTTP 403 |
| Task sconosciuti nelle 37 famiglie | 37/37 HTTP 404 |
| **Totale** | **255/255** |
| Risposte JSON negative: codice applicativo e identificativo server distinto, schema ridotto | 26/26 |
| Cache-Control no-store nelle risposte del lotto | 255/255 |

| Client | Controller | POST | Letture / doppio metodo / nativi | Prove metodo/token/task ignoto | ACL Manager negato |
| --- | --- | --- | --- | ---: | ---: |
| site | `attachment` | — | read: `publicpreview`, `publiclessonpreview`, `preview`, `audio`, `download`, `inline` | 7/7 | — |
| site | `audio` | `save` | — | 3/3 | — |
| site | `certificate` | — | read: `download` | 2/2 | — |
| site | `coursemessage` | `preview`, `test`, `queue` | — | 7/7 | — |
| site | `enrollment` | `start`, `request` | read: `resume` | 6/6 | — |
| site | `lesson` | `begin`, `complete` | — | 5/5 | — |
| site | `mailconsent` | `request`, `revoke`, `revokelink` | read: `confirm` | 8/8 | — |
| site | `media` | — | read: `stream` | 2/2 | — |
| site | `quiz` | `start`, `save`, `submit` | dual: `state` | 9/9 | — |
| site | `teacher` | `save`, `apply`, `cancel` | native: `edit` | 7/7 | — |
| site | `video` | `playback`, `renew`, `save`, `close` | — | 9/9 | — |
| administrator | `categoryreassignment` | `reassign` | — | 3/3 | 1/1 |
| administrator | `certificate` | `regenerate`, `recoverhistorical`, `recovermissing`, `previewbulk`, `queuebulk` | read: `download` | 12/12 | 6/6 |
| administrator | `cloudflarecredential` | `replace`, `remove` | — | 5/5 | 2/2 |
| administrator | `course` | `apply`, `save`, `cancel`, `programme`, `programmerules`, `trash`, `restore`, `purge` | native: `add`, `edit`, `loadhistory` | 17/17 | 11/11 |
| administrator | `courseannouncement` | `notify` | — | 3/3 | 1/1 |
| administrator | `coursemessage` | `preview`, `test`, `queue` | — | 7/7 | 3/3 |
| administrator | `courseoperations` | `apply` | — | 3/3 | 1/1 |
| administrator | `coursepreview` | `playback` | read: `stream` | 4/4 | 2/2 |
| administrator | `courses` | `programme` | — | 3/3 | 1/1 |
| administrator | `curriculum` | `createversion`, `restoreversion`, `saveteachingrules`, `transition`, `duplicatecourse`, `saveorder` | — | 13/13 | 6/6 |
| administrator | `enrollmentapproval` | `decide` | — | 3/3 | 1/1 |
| administrator | `enrollmentmigration` | `apply` | — | 3/3 | 1/1 |
| administrator | `enrollmentstate` | `apply` | — | 3/3 | 1/1 |
| administrator | `lesson` | `metadata`, `save`, `delete`, `reorder`, `duplicate`, `move` | — | 13/13 | 6/6 |
| administrator | `mailqueue` | `reconcile` | native: `display` | 3/3 | 2/2 |
| administrator | `manualenrollment` | `apply` | — | 3/3 | 1/1 |
| administrator | `material` | `upload`, `reuse`, `save`, `delete`, `scan` | read: `download`, `preview` | 13/13 | 7/7 |
| administrator | `module` | `save`, `delete`, `reorder`, `duplicate` | — | 9/9 | 4/4 |
| administrator | `pathway` | `apply`, `save`, `cancel`, `trash`, `restore`, `archive`, `publish`, `unpublish`, `purge` | native: `add`, `edit`, `loadhistory` | 19/19 | 12/12 |
| administrator | `questionbank` | `save`, `checkout`, `checkin`, `duplicate`, `delete`, `trash`, `restore` | — | 15/15 | 7/7 |
| administrator | `quiz` | `save`, `delete` | — | 5/5 | 2/2 |
| administrator | `quizextend` | `apply` | — | 3/3 | 1/1 |
| administrator | `quizreview` | `cancel` | — | 3/3 | 1/1 |
| administrator | `quiztime` | `save` | — | 3/3 | 1/1 |
| administrator | `teacher` | `apply`, `save`, `cancel`, `trash`, `restore`, `publish`, `unpublish`, `purge` | native: `add`, `edit`, `loadhistory` | 17/17 | 11/11 |
| administrator | `videofile` | `upload`, `scan` | — | 5/5 | 2/2 |

Le azioni native di add/edit/history/display conservano la semantica MVC Joomla (checkout editoriale e Content History non sono modifiche didattiche GET). Verifica supplementare dei tre task nativi course/teacher/pathway.loadhistory con Super User: POST con token valido 3/3 HTTP 405; GET senza token 3/3 HTTP 403, tutti no-store. Questo completa le guardie specifiche per Content History oltre alle 255 prove di inventario. Il link `mailconsent.confirm` monouso costituisce l'eccezione documentata per la conferma del consenso; non muta iscrizioni o voti. Conferma e revoca con token di link sintetico non valido hanno ricondotto a una destinazione locale HTTP 303, no-store; nessun messaggio aggiunto alla coda. La prova non introduce una nuova API o gateway.

## AC-104 / AC-113 — sessione, ruoli e controllo degli oggetti

- Con Manager autorizzato al backend Joomla ma con Access Administration Interface di JD Learn temporaneamente Denied da Options → Permissions, il login Joomla è valido, il dashboard del componente 403. Con CSRF nativo del backend e ruolo privo di accesso, inviate le 80 azioni POST e le 14 letture/azioni native del catalogo amministrativo: 94/94 HTTP 403 e no-store; nessuna azione è stata autorizzata dal solo token. Ripristinata l'impostazione originaria Allowed, la nuova sessione dello stesso Manager apre di nuovo il dashboard JD Learn HTTP 200. I permessi specifici per pubblicazione, gestione materiali, credenziali e ruoli delegati sono completati dai verbali ACL-DET-02, ACL-DET-04 e CORE-20.
- Site: con i token nativi indipendenti di ospite e Registered estraneo all'iscrizione #1, i task lesson, audio, quiz, video e resume non hanno restituito risultati protetti (401 per ospite; 404 per Registered estraneo). Le richieste ai compositori sono state dapprima rifiutate per template mancante (6 HTTP 422, validazione prima dell'ACL); ripetute con oggetto e HTML fittizi validi hanno dato 3/3 HTTP 401 guest e 3/3 HTTP 403 discente. I tentativi guest di iscrizione, richiesta di approvazione, opt-in e revoca personale sono tutti HTTP 401. I task di lettura attachment, media e certificate hanno negato il guest/estraneo (401/403/404 secondo il contratto); le due rotte per campioni pubblici non hanno consentito di trasformare il materiale riservato #1 in campione. In totale 60 risposte di questa sezione, tutte no-store, comprese le 6 convalide 422 ripetute con payload completo. Non si presume l'esistenza di un asset audio o attestato su questo singolo corso; consegna positiva e titolarità con asset reali sono già state verificate nei verbali MAT-04/05, CERT-05/06 e ACL-DET-04.
- Prima della matrice erano presenti due corsi, tre domande (#1 v1, #2 v1, #3 v3) e una sola iscrizione #1, versione #2 v1/edizione #1, Active al 0%. Dopo i rifiuti, interfacce native Courses, Question bank e Course enrollments riportavano stessi record, revisioni, stato, percentuale e ultima attività (20:45:46.771 UTC); nessuna data completamento. Outbox: le sole tre righe preesistenti di iscrizione/sospensione/riattivazione, Pending/0 con date antecedenti ai probe, task invio disabilitato. Non è stato eseguito un dump del database ospitato e non si afferma un hash globale del DB. Le risposte JSON di diniego contenevano soltanto l'errore; l'assenza byte/range privati per PDF e MP4 effettivi è stata verificata nel verbale ACL-DET-04.
- Per la superficie nativa teacher, creato dal backend il profilo pubblico sintetico #1, v1, collegato al Manager. Il docente collegato apre il form nativo HTTP 200 dopo il 303. Per ospite e Registered estraneo, ciascuno con il proprio CSRF: edit/save/apply reindirizzano alla scheda pubblica senza editor; cancel reindirizza alla vista edit, negata HTTP 403. Otto verifiche di ruolo, nessuna autorizzazione. Il docente collegato può riaprire l'editor dopo i tentativi e uscire dal normale cancel. Il registro amministrativo conserva titolo, stato Published, account collegato e revisione 1: non persiste il titolo di prova non autorizzato.

## AC-104 — lettura quiz e chiusura solo con POST

Creato il corso sintetico #3, versione #3 v1/edizione #2, quiz obbligatorio #4 con una domanda pubblicata della banca e timer di un minuto. Pubblicato dal normale programma. Dal form nativo Start, il discente autorizzato entra nell'iscrizione #2. Il GET `quiz.state` prima dell'avvio restituisce 200, nessun tentativo e zero domande; il GET `quiz.start` 405 e il POST con token di una diversa sessione Joomla 403. Il POST normale avvia il tentativo #1 revisione 1, con una domanda; il backend mostra Open, senza voto. Sulla medesima iscrizione, le cinque azioni GET state/POST start/state/save/submit con identità guest sono 401, e con Registered estraneo 404 (nessuna domanda o tentativo nel payload). Tutte le risposte hanno no-store. Il GET autorizzato mantiene revisione 1. Alla scadenza reale dichiarata dal server (22:12:26 UTC) due GET consecutivi dello stato restituiscono 200, sempre tentativo #1 e revisione 1. Solo il POST `quiz.state` con il token nativo restituisce revisione 2; la pagina Quiz attempt review del backend ora mostra l'unico tentativo #1 Expired, 0/1, con conteggio valido. Nessun secondo tentativo o voto da GET. Questo scenario non presume il salvataggio di risposte o il superamento del quiz.

## Esito e riconciliazione cumulativa

- **HTTP-01 — superato (3/3 criteri 1.0.0):** task effettivi e contratti inventariati, richiesta diretta sul Joomla installato, autenticazione, accesso e trasporto. Le prove positive dei servizi e del ciclo MVC sono nei verbali [HTTP-02](QA_EVIDENCE_2026-12-21_HTTP02_NATIVE_TRANSPORT.md), [HTTP-04](QA_EVIDENCE_2026-12-21_HTTP04_CONCURRENT_MVC.md), [HTTP-05](QA_EVIDENCE_2026-12-21_HTTP05_NATIVE_JOB_OUTPUT.md), oltre ai flussi nativi di oggi.
- **HTTP-03 — superato (6/6):** metodi, CSRF, sessione Joomla, ruoli, proprietà dell'iscrizione, impossibilità di modificare voti/iscrizioni/completamenti via GET, correlazioni e risposte no-store. Le prove dirette sul clone si aggiungono a [CFG-03](QA_EVIDENCE_2026-12-21_CFG03_NATIVE_ERROR_TAXONOMY.md), [ACL-DET-04](QA_EVIDENCE_2026-12-22_ACLDET04_JINSTANT_RESOURCES.md) e HTTP-05 (consegna protetta attraverso Nginx cache-capable); non si afferma la certificazione di qualunque reverse proxy/CDN.
- **SECDEV-04 — superato (5/5):** AC-113 verificato cumulativamente. Token autentico ma ACL negata, controllo dell'identità e dei record; [HTTP-04](QA_EVIDENCE_2026-12-21_HTTP04_CONCURRENT_MVC.md) documenta anche concorrenza, idempotenza e revoca in sessione. La [prova MAIL-07](QA_EVIDENCE_2026-12-21_MAIL07_DELEGATED_DISPATCH.md) verifica l'esecuzione di un job dopo revoca del docente: controllo corrente, errore controllato, nessuna nuova riga outbox o consegna SMTP, quindi il worker non acquisisce un privilegio amministrativo implicito. HTTP-05 verifica separatamente Scheduler e output protetti. Inventario dei plugin/task e limiti di servizio documentati nel [contratto SECDEV-04/05](SECDEV_04_05_RECONCILIATION_2026-12-08.md). Revisione indipendente, penetration test e gate SEC-P5, altri provider e capacità dell'hosting restano separati.

HTTP-06 richiede anche AC-93, non eseguito da questo lotto: nessuna promozione. Funzioni di fase 2 escluse. Nessun cambiamento a implementazione software o CI.
