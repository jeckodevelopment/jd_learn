# 25 dicembre — accettazione del componente e verifiche operative di infrastruttura

Decisione del titolare, 25/12/2026 16:29 CET: verifiche dell'infrastruttura di collaudo/installazione e delle relative versioni non devono impedire l'accettazione del software quando il comportamento è verificato su uno stack supportato. Non è un'esenzione da prove funzionali né un'autorizzazione al rilascio o alla messa in esercizio di un ambiente vulnerabile/non supportato.

## Riesame di prove già eseguite

| Requisito | Esito prodotto | Base verificata | Verifica operativa distinta, non attestata |
| --- | --- | --- | --- |
| CORE-22 | Superata | [Feed HTTPS e changelog nativi .82](QA_EVIDENCE_2026-12-23_TST_082_HOSTED_UPDATE.md), [checksum errato, retry, installazione e recovery coordinato .82](QA_EVIDENCE_2026-12-23_SECDEV08_TST_082_RECOVERY.md), [ciclo nativo .87](QA_EVIDENCE_2026-12-25_PBASE04_NATIVE_LIFECYCLE.md). | Backup/restore del singolo provider e distribuzione stabile. |
| LES-04 | Superata | [Limiti MP4 .84 su hosting reale](QA_EVIDENCE_2026-12-24_MP4_POST_LIMIT.md): 31 MiB accettati, 33 MiB rifiutati esplicitamente con sorgente conservata, playback fino a 25 s; [guida HTML5](HTML5_VIDEO.md) e [provider](VIDEO.md). | `capacity_policy` resta non misurato nel ledger di audit: quote/capacità e dimensionamento specifici, CDN/throughput. Non si dichiara erogazione illimitata. |
| SEC-P3 | Superata nel perimetro del componente | [Export, retention, consensi e rimozione/restore .83](QA_EVIDENCE_2026-12-24_TST_PRIVACY_CMP.md), cumulativo con PRI-01/02, LIFE-09 e SEC-P4 integralmente accettati. | Policy legale del titolare, retention approvata, backup e ripristino del singolo gestore. Non è attestazione GDPR. |

Non sono nuove esecuzioni: le versioni e gli ambienti degli esiti restano quelli dei verbali originali; nessun esito viene attribuito alla .87 senza evidenza. Il registro conserva l'intero audit dei criteri, inclusi i gate operativi pendenti. Il valore Superata indica accettazione del comportamento del software nel perimetro concordato, non certificazione del deployment.

## Confine per gli altri requisiti

- SEC-P2/SECDEV-07/SEC-P5: versione, patch/backport e configurazioni gestite dal fornitore si documentano separatamente; non si rimuove l'obbligo di esaminare la candidata e gli eventuali finding pertinenti del prodotto, né il gate di sicurezza e GO/NO-GO per il rilascio.
- PERF: la campagna conclusiva già partita è su ambiente Joomla isolato dichiarato. Non si promettono capacità o SLA di un piano hosting; budget funzionali e misure effettivamente richieste restano da verificare. Nessuna ulteriore campagna avviata.
- REL-01/02/03, CFG-06, DOC-03/08 e PBASE-04: non promossi da questa decisione; resta da completare quanto effettivamente richiesto dal prodotto, dai manuali o dalla consegna.
- #1575 resta tracciamento del ripristino specifico del sito e distribuzione; nessuna operazione distruttiva su tst o produzione.

Esito di riconciliazione: 217/234 integrali (92,74%), 8 parziali, 9 non eseguiti, 0 falliti, copertura 225/234 (96,15%). Sviluppo invariato al 100%. Nessuna modifica runtime, CI, requisito baseline o protezione di pubblicazione.
