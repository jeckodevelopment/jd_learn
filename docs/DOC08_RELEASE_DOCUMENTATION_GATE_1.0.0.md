# DOC-08 — Matrice di copertura e gate documentale 1.0.0

La [matrice](CORE_FLOW_DOCUMENTATION_1.0.0.json) collega 27 flussi di base a requisiti effettivi del perimetro 1.0.0 e a guide non vuote. Include l’uso essenziale delle verifiche, senza promuovere gli extra differiti. Il gate ricava le viste amministrative dal sorgente e verifica che ognuna abbia un capitolo nei due manuali offline IT/EN. Il [controllo DOC-05](../tests/contextual-help-doc05.py) copre anche comandi Guida e link vista-capitolo. “Mapped” non equivale a walkthrough eseguito.

## Controlli automatici

- `python3 tools/doc08_gate.py` verifica inventario, perimetro, guide, capitoli bilingui e coerenza degli stati; consente accettazioni pendenti durante lo sviluppo.
- `python3 tests/doc08-gate.py` prova inventario incompleto, guida assente, capitolo mancante, requisito fuori perimetro, evidenza mancante o non valida e passaggio con rapporti sintetici isolati. Le fixture non attestano un collaudo del progetto.
- `python3 tools/doc08_gate.py --release` blocca la pubblicazione **1.0.0 stabile** se ci sono flussi o schermate pending/failed o se mancano le evidenze. Il workflow lo esegue nel job protetto prima della creazione della release e dopo la verifica della candidata e dell’approvazione SEC-P5. Non blocca la preparazione senza pubblicazione e non esegue benchmark o collaudi reali.

## Come registrare un walkthrough

1. Eseguire i casi con profili di prova e guide IT/EN sulla candidata: verificare i flussi e le schermate, inclusi upgrade, tastiera, mobile e lettura assistita nei casi applicabili. Usare [QA Testbook](QA_TESTBOOK.md).
2. Includere in un rapporto Markdown sotto `docs/acceptance/` versione e SHA del candidato collaudato, ambiente, ruolo e lingua, passaggi, esito positivo/negativo ed evidenza redatta. Non inserire segreti o dati personali. Se una prova fallisce, segnare `failed` e lasciare il riferimento alla prova positiva a `null`.
3. Solo dopo revisione del rapporto, impostare `manual_acceptance=passed` e `evidence` per i flussi e la copertura delle schermate; inserire il rapporto di sintesi in `release_evidence` con `release_acceptance=passed`. La revisione DOC-P5 deve controllare contenuto, aderenza alla build e localizzazione effettiva, non soltanto l’esistenza dei rapporti.
4. L’approvazione SEC-P5 rimane distinta e vincolata al commit/ZIP da pubblicare. Se la candidata cambia, verificare che le prove restino applicabili o ripeterle prima della nuova approvazione. Il gate documentale controlla stati e tracciabilità dei file, non autentica osservazioni umane.

Per estendere il perimetro aggiornare insieme `REQUIRED`, la mappa, le guide e i casi di accettazione. Lo stato attuale del gate pre-release è **in attesa**.

## Ricognizione delle evidenze già disponibili

L'[indice del 25/12/2026](acceptance/DOC08_FUNCTIONAL_EVIDENCE_RECONCILIATION_2026-12-25.md) collega i 27 flussi ai rispettivi verbali funzionali registrati. È un supporto alla revisione, non promuove automaticamente gli esiti DOC-P5 né modifica il gate di rilascio.
