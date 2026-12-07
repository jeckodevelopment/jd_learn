# Riconciliazione implementativa CORE-12, CORE-14 e CORE-15

**Data:** 7 dicembre 2026 · **PR candidata:** #1325 · **Milestone:** 1.0.0  
**Perimetro:** chiusura del software verificabile; l’accettazione manuale Joomla e ambientale resta distinta.

## Esito

| Requisito | Criterio 1.0.0 | Esito software | Evidenza automatica | Accettazione pendente |
|---|---|---|---|---|
| CORE-12 | `media_providers` | Implementato: contratti/capacità provider, lifecycle dei quattro adapter, copertina pubblica da Media Manager, consegna privata via controller protetto; l’aula non espone riferimenti provider o URL di storage. | `tests/run.php`; `tests/joomla-provider-lifecycle.php`; `tests/joomla-course-presentation.php`; `tests/joomla-video.php`; `tests/materials-http.py`; `tests/html5-http.py`; `tests/video-http.py`. | AC-02/67: account/provider reali, selettore interattivo, proxy/hosting, revoca e assenza di fuga. |
| CORE-14 | `index_acl` | Implementato: eventi Finder su corsi/categorie aggiornano i link persistiti; revoca per ACL, lingua, stato o rimozione rimuove i risultati non più autorizzati; ripristino li ricrea. | `tests/joomla-categories.php` controlla i record persistiti in `#__finder_links`; gate `tests/secdev02-engineering-signoff.py`. | AC-41/69: Smart Search, plugin e template effettivi sul sito Joomla. Residui SEO restano in CAT-04. |
| CORE-15 | `native_workflow` | Implementato: workflow/stati nativi sui corsi, blocco senza mutazioni delle scritture al programma durante la revisione, transizioni autorizzate per percorsi e docenti, stati nativi delle categorie. | `tests/joomla-publication.php`; `tests/joomla-pathways.php`; `tests/joomla-teachers.php`; `tests/joomla-categories.php`; gate `tests/secdev02-engineering-signoff.py`. | AC-23/70: toolbar, ruoli e configurazioni Workflow effettive su Joomla. |

## Verifica delle prove

La copertura è ricondotta al codice già presente nel ramo base. Per CORE-12 si verificano l’isolamento delle capacità dei provider, il lifecycle Joomla, la consegna protetta e l’assenza di riferimenti non pubblici nell’aula. Per CORE-14 i test attraversano eventi nativi e controllano l’effettiva persistenza/rimozione degli indici. Per CORE-15 i test verificano transizioni lecite/illecite, rifiuto delle scritture al programma in revisione senza mutazioni e conservazione delle relazioni ACL.

Il gate `tests/secdev02-engineering-signoff.py` mantiene un’evidenza sorgente e scenari eseguibili per ciascuno dei tre criteri riconciliati. La matrice funzionale porta i criteri CORE-12 e CORE-15 da `unverifiable` a `implemented`; CORE-14 era già `implemented` e la riga della matrice requisito viene riallineata a `Completata`. Non si dichiara eseguita l’accettazione manuale.

## Collaudo manuale da registrare

- **AC-02/67 — CORE-12:** su Joomla configurare i provider e un account di test; selezionare un asset pubblico dal Media Manager; provare consegna privata autorizzata e negata, accesso diretto anonimo GET/HEAD/Range, revoca e ripristino; verificare il comportamento con proxy/hosting effettivi e l’assenza di fuga di file o metadati.
- **AC-41/69 — CORE-14:** attivare Smart Search e il plugin Finder JD Learn; indicizzare un corso pubblico; revocare/ripristinare ACL e pubblicazione, cambiare lingua/categoria, rimuovere e ricostruire l’indice; verificare che risultato e snippet privati spariscano e ricompaiano solo nella lingua corretta.
- **AC-23/70 — CORE-15:** con ruoli distinti provare le transizioni di workflow e la toolbar; durante la revisione tentare di salvare lezione e modulo, verificando il rifiuto senza variazioni di contenuti/revisioni; provare transizioni di percorsi e docenti e la configurazione Workflow del sito.

**Stato di accettazione per i tre requisiti: Non eseguita / In attesa.** Registrare ambiente, versione Joomla, ruoli, precondizioni, esito e data nel testbook dopo l’esecuzione. La CI non vale come accettazione del sito reale.
