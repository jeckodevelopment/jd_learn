# Collaudo lezioni, materiali e Joomla Scheduler — 16 dicembre 2026

Joomla 6.2.2, Atum/Cassiopeia, Chromium; JD Learn 0.74.69-dev, pacchetto della [#1759](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431), commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Dati sintetici in istanza di prova.

## LES-01 — accettazione sul candidato

| Criterio | Esito verificato |
| --- | --- |
| `lesson_fields` | L'aula mostra titolo e contenuto, obbligatorietà e prerequisiti; la facoltativa a giorno 30 non è azionabile. Apertura e download non completano la lezione. L'MP3 protetto riprodotto per 2 s resta a 66%; il completamento esplicito porta a 100%. Completamento automatico del video tracciato e tentativo quiz sono stati collaudati sullo stesso candidato, in [video](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_VIDEO_VERSION.md) e nel verbale quiz della [#1814](https://github.com/jeckodevelopment/jd_learn/pull/1814). |
| `scoped_materials` | Il PDF facoltativo si trova nel pannello materiali del corso; il TXT copiato, il PDF della lezione documento e l'MP3 appartengono a tre lezioni diverse. I due PDF hanno hash diversi e ciascun download corrisponde al suo originale. |
| `nonmandatory_files` | Il download del PDF di corso lascia il progresso allo 0%; il download del PDF di lezione lascia 33%. La visione/listening non sostituisce la conferma richiesta; i tre completamenti portano a 33/66/100%. La facoltativa resta non completata e non entra nel denominatore. |
| `versioned_full_scope` | La pubblicazione V2→V3 elenca tre lezioni e tre materiali nuovi, conservando un'assegnazione per ciascuna V1/V2. Il discente già iscritto a V2 continua a vedere la sola lezione e il TXT storico; quello nuovo riceve V3 e vede la copia del TXT con nuovo collegamento e le risorse distinte. 100% stabile dopo ricarica. |

Il perimetro è LES-01, non la matrice dei provider esterni né scanner, CDN, transcodifica, stress test o autorizzazione al rilascio. [Evidenza preesistente per finestra e audio](QA_EVIDENCE_0.74.67_2026-12-15_AUDIO_RECOVERY.md).

## SCR-06 — accettazione della fruizione e della ripresa

| Criterio | Esito verificato |
| --- | --- |
| `criterion_01` | Indice moduli, titolo, contenuto, materiali, progresso e navigazione contestuale in aula; salvataggio vero e confermato nel quiz e nell'attività. |
| `criterion_02` | Aprire la prima lezione, scaricarne i materiali o terminare l'audio non completa automaticamente l'attività. |
| `criterion_03` | Conferma manuale effettiva in Testo, Documento e Audio, con aggiornamento 33/66/100%. |
| `criterion_04` | Il video obbligatorio tracciato non è completato da un salto alla fine; la visione sufficiente porta al 50%. Nel precedente [collaudo della regola esplicita Manuale](QA_EVIDENCE_0.74.41_2026-12-13.md#ripresa-con-ultima-attivita-scaduta-e-video-manuale) il pulsante è previsto e accredita solo su conferma. |
| `criterion_05` | La lezione non azionabile espone il prerequisito e il link alla lettura da completare; completata la lettura, si attiva Successiva. |
| `criterion_06` | Nel corso separato, Resume riapre la lezione facoltativa iniziata. Dopo 17:22:48 UTC, Resume apre la prima obbligatoria ancora disponibile allo 0%; la facoltativa scaduta resta elencata ma non azionabile. |
| `criterion_07` | La sospensione della singola iscrizione toglie Resume dalla scheda; la riattivazione della stessa iscrizione ripristina il percorso, senza azzeramento. Il caso di revoca/riattivazione in aula e quiz è coperto anche dalla precedente [prova nativa](QA_EVIDENCE_0.74.69_2026-12-16_AFTERNOON_UI08_ACCEPTANCE.md). |

Non si estende alle varianti CMP/provider, alla rete interrotta o alla certificazione di accessibilità.

## Scheduler — prove circoscritte

- **Quiz:** il task manuale non chiude il tentativo prima della scadenza. La risposta confermata alle 17:12:01 UTC resta selezionata. Dopo 17:12:52 UTC, l'esecuzione mentre il browser del discente è sul catalogo porta il corso al 20% già prima di riaprire il quiz. Storico: 2/2, tentativi scaduti rispettivamente 1/1 e 0/1; nuova esecuzione non duplica progressi o risultati.
- **Pulizia:** due esecuzioni manuali riuscite. TXT privato ancora collegato e identico dopo download. Un duplicato disattivato è visibile in Diagnostica come duplicato; il solo duplicato è stato cestinato, e l'avviso è sparito. Non erano disponibili orfani oltre la soglia d'età.
- **PDF:** su un solo attestato sintetico, anteprima e conferma della coda di recupero selettivo e della rigenerazione completa. Entrambi i job completano 1/1; il PDF resta byte-identico, con codice e data invariati. [#1818](https://github.com/jeckodevelopment/jd_learn/issues/1818) documenta il valore 100 mostrato nel form contro il limite dichiarato di 5. Il collaudo ha usato il limite 5, senza oltrepassarlo.

CORE-19 e PERF-08 mantengono copertura parziale. Nessuna prova di cron, sovraccarico, recupero dopo arresto reale, errore SMTP, backoff o invio. La consegna PHP dei materiali è tornata a No. I task sintetici sono disattivati; l'outbox email è disattivata e mai eseguita: due record sintetici Pending esistenti, zero tentativi.

## Registro dei casi

- `QA-LES-07469-EVENING-MULTI-TYPE-VERSION-FULL` · LES-01 · integrale. Joomla V3: testo, PDF e audio obbligatori; facoltativa a giorno 30. Contenuto, ambiti separati e prerequisiti osservati; download identici ai sorgenti, nessun credito per download o fine audio, completamento manuale 0/33/66/100% persistente. V2 già assegnata conserva il programma e il suo TXT; V3 copia il TXT con nuovo collegamento. Copertura integrata da playback tracciato e quiz su stessa candidata; non attesta provider/CMP, scanner o nuovi hosting.
- `QA-07469-EVENING-SCHEDULER-QUIZ-EXPIRED-SAVED` · CORE-19 · parziale. Esecuzione prima della scadenza non chiude il tentativo; risposta confermata 17:12:01 UTC, scadenza 17:12:52 UTC. Il client è sul catalogo, poi lo Scheduler chiude prima della riapertura del quiz: aula 20%, quiz 1/1 ed Expired, storico 2/2 (il primo era 0/1). La seconda esecuzione non duplica né modifica risultato/progresso. Task di prova poi disabilitato.
- `QA-07469-EVENING-SCHEDULER-CLEANUP-REPLAY` · CORE-19, MAT-06 · parziale. Due avvii del task manuale con exit 0. Il TXT privato ancora collegato si scarica con SHA-256 89a78fedf716347f03cb1412cc363408696ede19ffcfb683f0d200a58750267a, identico al precedente. Un secondo task disattivato compare come Duplicate tasks; cestinando solo il duplicato, l'avviso sparisce. Nessun orfano oltre un giorno nello scenario.
- `QA-07469-EVENING-SCHEDULER-CERTIFICATE-BULK` · CORE-19, PERF-08, CERT-08 · parziale. Anteprima e conferma limitate a ID 1. Scheduler manuale: job selettivo e completo entrambi Completed 1/1. PDF disponibile e identico byte per byte dopo la rigenerazione, SHA-256 c2e1847563ac8efa53a22b5db5f4efaa0004676aa1e645906628e144beeafba5; data e codice preservati. Task ripristinato Disabled. Default form 100 contro limite testuale 5 tracciato in #1818; non provati batch multipli, lease/guasti, SMTP o cron.
- `QA-SCR-07469-EVENING-CLASSROOM-RESUME-FULL` · SCR-06 · integrale. Nella stessa candidata su Joomla: indice, titolo, materiali, progresso, avanti/indietro e stato Salvataggio verificati. Consultazione non completa; testo/PDF/audio richiedono conferma, il video tracciato accredita soltanto alla soglia e la modalità manuale esplicita è documentata nel collaudo precedente. Il blocco mostra link alla propedeutica. Resume riapre la facoltativa mentre disponibile, poi dopo 17:22:48 UTC apre l’obbligatoria disponibile allo 0% senza rendere cliccabile la scaduta. Sospensione nasconde Resume; la riattivazione della stessa iscrizione ripristina il comando. CMP, traffico e provider restano requisiti distinti.
