# CORE-18/20/21/12 — riconciliazione del perimetro software

**Data:** 7 dicembre 2026 · **Perimetro:** JD Learn 1.0.0 · **Decisione:** sviluppo software chiuso dove il codice e le regressioni sono verificabili; collaudi esterni restano separati.

## Esito

| Requisito | Stato software | Evidenza | Collaudo ancora distinto |
|---|---|---|---|
| CORE-12/media_providers | Implementato e riconciliato dalla PR #1325. Questa PR non ripete né modifica la decisione. | Lifecycle e capability dei quattro adapter, selezione Media Manager e consegna protetta nel report [CORE-12/14/15](CORE_12_14_15_RECONCILIATION_2026-12-07.md). | AC-02/67: provider/account reali, hosting/proxy e consegna privata sul sito Joomla. |
| CORE-18/mail_templates | Template nativi, variabili documentate e coda sono implementati; i lotti MAIL-01–10 aggiungono preferenze, dispatch, retry, audit e retention software. | `component/administrator/src/Infrastructure/MailTemplateInstaller.php`, `docs/MAIL_TEMPLATES.md`, `tests/joomla-smoke.php`; PR #1291–#1293. | CORE-18/smtp resta `unverifiable` finché non si provano consegna SMTP e template personalizzati IT/EN sul sito reale. Nessuna lacuna software viene dedotta dal solo SMTP. |
| CORE-20/native_completeness | Implementato nel perimetro approvato. Le regressioni integrate coprono toolbar, filtri, ordinamento, paginazione, azioni del programma, recupero dei valori dopo errori e operazioni native sui corsi, roster, percorsi e banca domande. | Registro in `tests/secdev02-engineering-signoff.py`; test Joomla/HTTP elencati sotto e già eseguiti dalla CI candidata. | AC-53/74/126/127/132: verifica visuale e da tastiera delle toolbar, ruoli amministrativi e resa nel template Joomla effettivo. Operazioni massive avanzate differite restano fuori dal perimetro 1.0.0 approvato. |
| CORE-21/private_cache | Implementato e riconciliato dalla PR #1078, con successivi controlli di dispatch e matrice endpoint. Questa PR non cambia lo stato canonico. | `tests/secdev02-core21-private-dispatch.py`, `tests/secdev02-core21-task-matrix.py`, `tests/dashboard-http.py`; registro CORE aggiornato il 26 novembre. | AC-38/75: proxy/CDN, reverse proxy e configurazioni cache dell’hosting reale. |

## Riconciliazione CORE-20

Il riesame è limitato ai flussi amministrativi inclusi nella baseline. Le prove già presenti attraversano il runtime Joomla/HTTP: la lista corsi esercita toolbar di selezione, filtri Search Tools, paginazione e rifiuto degli input malformati; il builder del programma verifica l’azione nativa per aggiungere moduli, spostamenti e mantenimento dell’input dopo un errore; roster e banca domande verificano filtri, ordinamento, paginazione e azioni native. Le prove dei modelli controllano inoltre che un filtro malformato non allarghi l’elenco e che il reset ripristini risultati e conteggi coerenti.

La mappa vincolante di sorgenti e scenari è in `tests/secdev02-engineering-signoff.py`. Il gate richiede che ogni scenario sia presente nei test e che il workflow obbligatorio lo esegua. Il registro canonico porta `CORE-20/native_completeness` a `implemented`; di conseguenza CORE-20 risulta completato nel software. Non si dichiara che siano state provate tutte le combinazioni di browser/ruoli né le azioni massive avanzate escluse dalla baseline.

## Stato dei residui SECDEV-02

Con CORE-20 rimosso dall’inventario tecnico, restano due criteri con verifica ambientale esterna: `CORE-18/smtp` e `CORE-22/release_updates`. CORE-12 e CORE-21 sono già riconciliati nel perimetro software; CORE-18 resta aperto soltanto per SMTP reale e personalizzazioni effettive. Nessun collaudo manuale viene marcato come eseguito.

## Collaudo manuale Joomla

**Stato:** In attesa; nessun esito attribuito da questa riconciliazione.

- **CORE-18 / AC-13, AC-24, AC-57:** configurare un SMTP di test; inviare notifiche rappresentative di iscrizione, lezione, completamento e scadenza con template IT/EN personalizzati; verificare contenuti/variabili, preferenze, errore di trasporto, retry e assenza di dati sensibili nell’audit.
- **CORE-20 / AC-53, AC-74, AC-126, AC-127, AC-132:** accedere con amministratore e ruolo limitato; provare Search Tools, toolbar e azioni permesse/negate, navigazione programma, errore di validazione e conservazione dell’input; controllare tastiera e viewport mobile/desktop.
- **CORE-21 / AC-38, AC-75:** ripetere una route privata fra guest e due account attraverso il proxy/CDN effettivo; verificare `private, no-store`, noindex e assenza di contenuti dell’altro account.
- **CORE-12 / AC-02, AC-67:** seguire le prove provider/hosting riportate nel report CORE-12/14/15.

## Comportamenti da testare

- Tutti gli scenari CORE-20 elencati nel gate tecnico restano collegati a regressioni eseguite dal workflow.
- Il reset di un filtro errato ripristina risultati e totale corretti; i comandi malformati o non autorizzati non mutano lo stato.
- La CI non viene presentata come collaudo SMTP, accettazione visuale, verifica proxy/CDN o prova provider reale.
- CORE-12, CORE-20 e CORE-21 sono completati nel perimetro software; la valutazione di CORE-18 resta distinta dall’accettazione SMTP.
