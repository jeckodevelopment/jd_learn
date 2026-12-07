# CORE-18/20/21/12 — riconciliazione del perimetro software

**Data:** 7 dicembre 2026 · **Perimetro:** JD Learn 1.0.0 · **Decisione:** lo stato implementativo segue le lacune software; l’accettazione ambientale/manuale resta su un asse distinto.

## Esito

| Requisito | Stato software | Evidenza | Collaudo ancora distinto |
|---|---|---|---|
| CORE-12/media_providers | Implementato e riconciliato dalla PR #1325. Questa riconciliazione non riapre il lotto. | Lifecycle e capability dei quattro adapter, selezione Media Manager e consegna protetta nel report [CORE-12/14/15](CORE_12_14_15_RECONCILIATION_2026-12-07.md). | AC-02/67: provider/account reali, hosting/proxy e consegna privata sul sito Joomla. |
| CORE-18/mail_templates | **Completato nel software.** Tutti gli eventi e le preferenze MAIL approvati, template nativi, dispatch Joomla, retry, audit e retention sono implementati. | MailTemplateInstaller/MailQueue, suite Joomla sui template installati e MAIL-10; dettagli nel report [CORE-18/21/22](CORE_18_21_22_RECONCILIATION_2026-12-07.md). | AC-13/24/57: SMTP reale, template personalizzati IT/EN, Scheduler e policy del sito. |
| CORE-20/native_completeness | Implementato nel perimetro approvato. Le regressioni integrate coprono toolbar, filtri, ordinamento, paginazione, programma, azioni native e ripristino dei valori dopo errori. | Mappa di test in `tests/secdev02-engineering-signoff.py`; test Joomla/HTTP sono eseguiti dalla CI candidata. | AC-53/74/126/127/132: verifica visuale/da tastiera, ruoli e template Joomla effettivo. Operazioni massive avanzate differite fuori dalla baseline. |
| CORE-21/private_cache | **Completato nel software.** Web Asset Manager e policy cache privata/no-store sulle viste personali e sui task protetti sono implementati e coperti. La cache metadata/invalidation multilivello non compare nei criteri approvati CORE-21. | `tests/secdev02-core21-private-dispatch.py`, `tests/secdev02-core21-task-matrix.py`, `tests/dashboard-http.py`; codice in `DisplayController.php`. | AC-38/75: proxy/CDN, reverse proxy, cache dell’hosting e isolamento fra sessioni reali. |
| CORE-22/release_updates | **Completato nel software.** Package, manifest/migrazioni, update server, builder, feed con SHA-256, pipeline FTPS e runbook di recovery sono presenti. | `tests/install-package.php`, `tests/release-workflow.py`, `tools/release_feed.py`, `docs/RELEASE_PROCEDURE.md`. La firma crittografica Joomla non è requisito adottato; checksum e firma restano distinti. | AC-14/76: updater nativo, preservazione dei dati e backup/restore su Joomla/hosting di destinazione. |

## Riconciliazione CORE-18

Il registro dei template e la coda coprono tutti gli eventi approvati, incluse richieste/decisioni di iscrizione, sospensione/riattivazione/annullamento, completamento, attestato, docente assegnato, lezione disponibile, aggiornamento didattico, annuncio e comunicazione operativa. Preferenze globali/per corso, deduplicazione, retry limitato, audit e retention sono implementati nei lotti MAIL già integrati. Test Joomla verificano il catalogo dei template e le variabili in IT/EN, mentre le regressioni dei producer e del dispatch esercitano eventi e controlli locali.

Non resta codice da sviluppare per la baseline CORE-18. Le prove su un server SMTP e su template effettivamente personalizzati sono accettazione sul sito; rimangono in attesa e non riducono lo stato implementativo.

## Riconciliazione CORE-21

I criteri approvati sono Web Asset Manager, sessione/token e cache privata o disabilitata sulle viste personali. Il manifest delle route, il dispatch fail-closed e i test HTTP owner/secondo account/guest coprono tali comportamenti. “Cache metadati e invalidazione multilivello dei flussi core” era un residuo copiato nel CSV, non un criterio approvato CORE-21: viene rimosso, senza introdurre nuova funzionalità.

Il proxy/CDN e la configurazione cache dell’hosting sono accettazione manuale AC-38/75, da svolgere sul sito candidato.

## Riconciliazione CORE-22

Il package installabile e le migrazioni Joomla sono distribuiti; il workflow prepara candidato stabile, feed, checksum, release controllata e publish FTPS. Le procedure descrivono backup e recovery senza presentare il feed o il checksum come prova di un aggiornamento Joomla reale. La firma Joomla è soltanto un’opzione da valutare, non un requisito adottato per la 1.0.0.

Nessuna lacuna software è confermata. AC-14/76 richiede ancora l’update con dati persistenti, casi di errore e ripristino su installazione/hosting di destinazione; questi scenari rimangono nel testbook.

## Riconciliazione CORE-20

Il riesame resta limitato ai flussi amministrativi inclusi nella baseline. Le prove Joomla/HTTP attraversano toolbar di selezione, filtri Search Tools, paginazione, validazione e conservazione dell’input. La mappa vincolante in `tests/secdev02-engineering-signoff.py` collega le regressioni al workflow CI.

## Stato dei residui SECDEV-02

Il residuo di sviluppo CORE è **zero**. CORE-18 e CORE-22 non sono più criteri software non implementati: le relative verifiche SMTP e update/recovery sono elencate separatamente come accettazione esterna. CORE-12, CORE-20 e CORE-21 sono completati nel perimetro software. Nessun test manuale viene marcato come eseguito.

## Collaudo manuale Joomla

**Stato:** In attesa; nessun esito attribuito da questa riconciliazione.

- **CORE-18 / AC-13, AC-24, AC-57:** configurare SMTP di test e modelli IT/EN personalizzati; provare gli eventi approvati, preferenze, errori/retry, Scheduler e audit.
- **CORE-20 / AC-53, AC-74, AC-126, AC-127, AC-132:** provare con amministratore e ruolo limitato toolbar, Search Tools, programma, errore di validazione e conservazione dell’input; controllare tastiera e viewport.
- **CORE-21 / AC-38, AC-75:** provare viste private tra guest e due account attraverso il proxy/CDN effettivo; verificare `private, no-store`, noindex e isolamento.
- **CORE-22 / AC-14, AC-76:** installare una release precedente in Joomla disposable; verificare update nativo dell’intero package con dati persistenti, casi feed/ZIP/compatibilità, backup e ripristino.
- **CORE-12 / AC-02, AC-67:** seguire le prove provider/hosting riportate nel report CORE-12/14/15.

## Comportamenti da testare

- I criteri software di CORE-18, CORE-20, CORE-21 e CORE-22 risultano implementati e collegati a prove automatiche nel perimetro dichiarato.
- I residui software CORE-21 su cache multilivello sono rimossi perché fuori dai criteri approvati.
- I filtri malformati non ampliano le liste; il reset ripristina risultati e conteggi coerenti; le operazioni riservate sono negate.
- La CI non viene presentata come collaudo SMTP, accettazione visuale, verifica proxy/CDN o update/restore su hosting reale.
- La percentuale di accettazione manuale rimane invariata finché non registri gli esiti AC nel testbook.
