# Collaudo categorie, azioni ripetute e diagnosi — 16 dicembre 2026

Due build distinte, entrambe 0.74.69-dev, su Joomla 6.2.2 di prova. Il registro e le sezioni indicano il pacchetto pertinente a ciascun caso.

## CORE-01 — riaccettazione dopo #1809

Il pacchetto della [#1820](https://github.com/jeckodevelopment/jd_learn/pull/1820) è stato costruito dal commit `7e2c078190123356c3d8c9c39efeb531d3c8f610` con lo script del progetto. Il file installato è stato confrontato byte per byte con il [pacchetto che ha superato la CI](https://github.com/jeckodevelopment/jd_learn/actions/runs/49862012609/artifacts/17030183848): SHA-256 `1b41478647e94cb755091d800b8d58e6da567caaf960def17e5bc33945b22467`, identico. Joomla 6.2.2, Atum; build di sviluppo, non rilascio.

| Criterio | Evidenza |
| --- | --- |
| `native_categories` | Aperte le categorie corsi e percorsi nelle rispettive viste Joomla native; gerarchie padre/figlio salvate e visibili, senza categoria docente in scheda/modifica del docente come da perimetro precedente. La nuova build corregge il pannello nativo vuoto. |
| `all_hierarchy` | Ripetuto salvataggio Modifica/Edit per un gruppo sintetico vuoto sul padre e verifica alla riapertura; il figlio eredita senza cambiare Registered né Create. Verificate etichette IT/EN e i due ulteriori ambiti nativi banca domande e contenitore tecnico docenti. Risultato riconciliato con [gerarchie, lingua, ordinamento, upgrade e conservazione anteriori alla regressione](QA_EVIDENCE_0.74.67_2026-12-15_PM_NATIVE_MULTILINGUAL_CATEGORIES.md); impostazioni di prova ripristinate. |

Il collaudo non concede autorizzazioni ad account reali, non riesamina tutti i ruoli di CORE-04 e non modifica il core di Joomla. #1809 chiusa dopo ricollaudo nativo e sette controlli CI.

## Riscontri aggiuntivi sulla candidata precedente

I casi di doppia azione, Privacy, materiali, consultazione e cache sono stati fatti **prima** dell’aggiornamento #1820 sulla candidata `0.74.69-dev` della [#1759](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431), commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Tutti i dati, anche i destinatari mai contattati, sono sintetici.

- Un solo risultato di iscrizione e un solo credito via interfaccia. Non è un replay HTTP costruito né un benchmark.
- Privacy in sola anteprima: il blocco dipende dai record protetti. Nessuna cancellazione o esportazione.
- Due check materiali rifiutati; il problema riguarda il ritorno al form, non l’efficacia dei controlli. La configurazione HTML5 ripristinata.
- Due prime pubblicazioni in consultazione riuscite; [#1763](https://github.com/jeckodevelopment/jd_learn/issues/1763#issuecomment-7779634417) resta aperta in assenza di una spiegazione del caso originario.
- Cache conservativa Joomla ripristinata a OFF; [#1821](https://github.com/jeckodevelopment/jd_learn/issues/1821) riguarda il testo mostrato nel 401, non la protezione dei dati.

Nessuna nuova email inviata o accodata; due record sintetici Pending precedenti, zero tentativi, Scheduler mail mai eseguito.

## Registro dei casi

- `QA-CORE-07469-EVENING-NATIVE-CATEGORY-RETEST-FULL` · CORE-01 · integrale. Nella stessa istanza: tabella azioni vuota prima; dopo aggiornamento #1820 azioni presenti nei quattro contesti. Padre e figlio corsi/percorsi: Edit consentito e persistito, figlio ereditato consentito, Registered e altre azioni invariati. Etichette IT/EN; valori originali ripristinati. Gerarchie e ordinamento riconciliati con l’evidenza integrale storica QA-CORE-07467-PM-NATIVE-CATEGORY-FULL. CORE-04 resta parziale.
- `QA-07469-EVENING-CATEGORY-ACL-GROUP-BOUNDARY` · CORE-04 · parziale. Un gruppo sintetico senza utenti riceve Edit sul padre; il figlio nello stesso ramo lo eredita. Prima della modifica al ramo percorsi, la concessione del ramo corsi non si propaga ai percorsi. Registered e Create restano ereditati non consentiti. Entrambe le regole sono state ripristinate. Non è prova di tutte le azioni delegate o di un audit di sicurezza.
- `QA-07469-EVENING-TWO-TAB-ENROLMENT-COMPLETION` · HTTP-04 · parziale. Stesso utente sintetico, due schede pronte con lo stesso corso: azioni normali quasi simultanee. Entrambe aprono la stessa iscrizione iniziale a 0%; il doppio completamento della prima di tre lezioni produce 33% in entrambe, una sola riga attiva V3 e niente email aggiuntive. Non verificati ritentativi in assenza di rete, indipendenza a livello DB o copertura completa degli endpoint.
- `QA-07469-EVENING-RETENTION-AND-ERASURE-PREVIEW` · CORE-08, PRI-02, LIFE-09 · parziale. Per il discente con due attestati e un record mail attivo la rimozione è bloccata. Per altro account senza dipendenze protette la sola anteprima mostra soggetti e iscrizioni da scollegare. Cinque soglie a 30 giorni verificano zero record vecchi e vengono riportate tutte a 0. Nessuna rimozione, esportazione, email o cancellazione per età.
- `QA-07469-EVENING-INVALID-MATERIAL-AND-MP4-PREFLIGHT` · DAT-04, MAT-03 · parziale. PDF di prova contenente solo testo e testo con suffisso non ammesso rifiutati, 4 record invariati, nessun pubblico aggiunto. Entrambi mostrano pagina d’errore Joomla invece di ritornare al form (#1812). Nel video HTML5 l’editor richiede radice privata e ffprobe; al controllo finale la V4 rimane bozza, V3 resta pubblicata. HTML5 nuovamente disattivato. Non è stato eseguito upload MP4 o scanner reale.
- `QA-07469-EVENING-CONSULTATION-FIRST-PUBLISH` · AUT-03 · parziale. Corso nuovo con due testi facoltativi non vuoti e zero prerequisiti: V1 pubblicata; navigazione fra entrambi, nessun progresso o completamento. In seconda bozza il prerequisito effettivamente salvato è segnalato; rimosso e salvato, V1 pubblicata. #1763 non riprodotta in questi due riscontri, resta aperta, senza correzione di codice.
- `QA-07469-EVENING-CONSERVATIVE-CACHE-LOGOUT` · PERF-06, CORE-21, CFG-03 · parziale. Stesso corso: Delta vede 33%, Gamma vede il proprio 100% dopo cambio di sessione, l’ospite riceve 401 senza dati personali. Dashboard 401 mostra chiave non tradotta anche con cache OFF; My Courses mostra il testo inglese, #1821. Cache originale OFF ripristinata. Nessun proxy o CDN verificato.
