# HTTP-01–06 — contratti MVC del rilascio 1.0.0

## Inventario effettivo e confine

Il catalogo proposto nella specifica non è un'API distribuita. Il registro eseguibile `tests/http-core-contracts.py` classifica tutti i 127 task delle allowlist delle 37 famiglie (33 site, 94 administrator), compresi quelli delle funzionalità opzionali già distribuite; le due viste Display mantengono allowlist separate. La classificazione coincide esattamente con il gate SEC-P1. Non è introdotto alcun nuovo endpoint REST, account, gateway pagamento o cron pubblico. Gli utenti, sessioni, menu, campi, categorie, tag, privacy, modelli email e Scheduler rimangono nel core Joomla. I servizi applicativi registrati dal provider DI sono classi in-process, non microservizi.

| Famiglia | Metodo e autorizzazione | Prova |
| --- | --- | --- |
| 101 task di azione | POST, token Joomla e controllo distinto di identità/oggetto nel modello/servizio | GET 405, POST senza token 403 nella matrice HTTP |
| 14 task di sola lettura/link | GET; GET/HEAD per consegna materiali e documenti; conferma consenso monouso come eccezione documentata | POST 405; prove funzionali dedicate |
| 1 task a doppio metodo (`quiz.state`) | GET senza mutazioni; POST con CSRF per chiusura alla scadenza | PUT 405, POST senza token 403, regressione con clock controllato |
| 11 task nativi Joomla | add/edit, loadhistory, display: mantengono il ciclo editoriale, checkout e autorizzazioni core | regressioni form, Content History, ACL e viste |
| Dispatch sconosciuto | rifiuto 404 prima della logica applicativa | un task sconosciuto per ciascuna delle 37 famiglie |

`mailconsent.confirm` è il link di conferma opzionale one-use, non una sessione o un'autenticazione tramite query. Non modifica iscrizioni, voti o progressi; preserva no-store/no-referrer/noindex. La revoca via link richiede POST con CSRF. Il checkout editoriale e il ripristino Content History tramite Joomla non sono mutazioni didattiche GET.

## Matrice automatica e invarianti

La CI esegue `tests/http-smoke.py` sul Joomla installato; questo richiama `run_probes` in `tests/http-core-contracts.py`. Nella PR #1256, i 242 probe negativi superati su ciascun database usano una sessione operatore per il backend e una sessione ospite per il site, verificano stato HTTP e no-store; per JSON verificano anche schema, codice controllato e identificativo di correlazione distinto. Il confronto delle impronte dello stato persistito delle tabelle JD Learn prima e dopo l'intera sequenza rifiutata rileva mutazioni accidentali senza stampare contenuti. Questo non è un test positivo di ogni singola azione né una matrice esaustiva ruolo × oggetto × hosting.

Il gate strutturale confronta le allowlist di dispatch, il censimento dei metodi e i collegamenti alle suite Joomla realmente eseguite dal workflow. Le prove positive, i permessi record-specific, la revoca durante la sessione e l'isolamento tra account sono forniti dalle suite funzionali indipendenti riportate nel registro FAMILIES e dal threat model SEC-P1. Le prove native dei modelli, delle viste e dei servizi non sono spacciate per richieste HTTP positive di ogni singolo task.

## Errori, cache e protezione

I sette handler JSON (audio, avvio lezione, video, quiz, metadati lezione, anteprima corso e ordine programma) mantengono la convenzione Joomla JsonResponse: su errore, data contiene code e request_id generato dal server, non un token. I log interni degli errori inattesi usano la correlazione senza eccezioni raw o payload. Le risposte HTML/redirect e i file raw mantengono la convenzione Joomla/HTTP del rispettivo trasporto. Le chiavi di traduzione degli errori email ammettono solo identificatori interi controllati. Dispatch amministrativi e site impostano private, no-store prima del rifiuto del task o del rendering; le risposte raw inviano gli header prima del corpo.

## Concorrenza, retry e consistenza

Il test Joomla learning avvia due processi indipendenti sulla prima iscrizione con chiavi diverse: entrambi devono restituire lo stesso ID e lasciare una sola iscrizione. Le prove già presenti su completamento concorrente, collisione di chiave e rollback, revoca sul replay, CAS del video e tentativi quiz, operazioni roster ed emissione attestato sono complementari. Le azioni ritentabili applicano idempotenza o conflitto/revisione secondo il contratto; nessuna garanzia exactly-once viene attribuita a SMTP o servizi esterni.

## Riconciliazione software e accettazione

Il perimetro è la baseline 1.0.0 e le azioni effettivamente distribuite, non gli endpoint REST/fase 2 non approvati. La CI standard 4/4 della PR #1256 (run [47456759168](https://github.com/jeckodevelopment/jd_learn/actions/runs/47456759168), merge `e39bb19fcd982871352918f71bca0623f6ae829a`) ha superato 242/242 probe su ciascun database, oltre alle suite funzionali complete e Chromium. L'esito delle suite reali è distinto dal censimento. Le configurazioni del sito, il reverse proxy, i provider/SMTP reali, i ruoli personalizzati, il test di penetrazione e gli scenari AC-93, AC-104, AC-105, AC-106, AC-108 restano collaudo separato; nessun esito manuale è attribuito.

- HTTP-01/02: servizi DI e inventario dei task, Joomla MVC, separazione autenticazione e autorizzazione, assenza di gateway/cron/account paralleli.
- HTTP-03: metodo, CSRF, policy di oggetto, invarianti delle richieste negate, errori JSON, cache.
- HTTP-04: prima iscrizione concorrente, completamento concorrente, retry/CAS, conflitti, revoca e consistenza.
- HTTP-05: proiezione dati, autorizzazioni e protezione dei file, errori controllati e gestori nativi.
- HTTP-06: inventario verificabile e prove negative trasversali unite alle regressioni positive e negative dei singoli flussi.

La lettura GET di `quiz.state` non modifica voti, progressi o attestati. Alla scadenza il player invia POST con CSRF e identificativo del tentativo, senza nuove risposte; la chiusura è idempotente e rispetta proroghe già registrate.

## Collaudo reale del 22 dicembre 2026

[Verbale AC-104 / AC-113](QA_EVIDENCE_2026-12-22_HTTP_AC104_JINSTANT.md): i 127 task della .81 sono stati verificati sul clone Joomla ospitato con 255/255 dinieghi metodo/CSRF/dispatch, 6/6 guardie History, 94/94 ACL backend revocata con token valido; confermate protezione degli oggetti, risposte no-store e lettura quiz senza mutazioni. HTTP-01 e HTTP-03 accettati cumulativamente, insieme a SECDEV-04; HTTP-06/AC-93 e gate indipendenti restano separati. Nessun incremento CI.

## Accettazione HTTP-06 del 23 dicembre 2026

**Superata** nel perimetro 1.0.0: [verbale dei 29 casi](QA_EVIDENCE_2026-12-23_HTTP06_JINSTANT.md) e [registro HTTP06](HTTP_06_EDGE_ACCEPTANCE_1.0.0.json) aggiornato con esiti e riferimenti manuali cumulativi. Il clone Joomla .81 conferma inoltre replay, rifiuto limiti, scadenza reale edizione e riattivazione senza proroga, filtri/ruoli e 22 guide installate. Nessuna estensione al gate di rilascio AC-93 generale, a SEC-P5 e ai casi Phase 2 differiti.
