# JD Learn — Verbale di collaudo della 0.74.18-dev

Registro di evidenze per il [QA Testbook](QA_TESTBOOK.md) e la [matrice requisiti](REQUIREMENTS_STATUS.csv).

## Collaudo funzionale manuale — 0.74.18-dev, 10 dicembre 2026

**Candidata:** `b8870b68c2bbaa6df7c7eabf4391081ac03338dd`. Evidenze dichiarate dal collaudatore su un Joomla pulito e temporaneo con interfaccia inglese, salvo dove indicato. Gli esiti valgono per i casi osservati, senza attestare l’accettazione integrale dei requisiti.

| Caso | Esito osservato | Tracciabilità |
| --- | --- | --- |
| L1.1–L1.3 | Installazione pulita riuscita; le estensioni mostrano 0.74.18; la dashboard si apre; una voce JD Learn attiva punta all’Update Server previsto. Verificata la registrazione, non l’aggiornamento. | JOO-01/03, CORE-22; AC-14/76 parziali |
| L2.0–L2.7 | Categoria, bozza, modulo e lezione testuale obbligatoria salvati. Senza descrizione completa la pubblicazione è bloccata; aggiunta la descrizione, il corso si pubblica. Il catalogo pubblico mostra scheda e programma, l’aula resta riservata. | AUT-01/02/03, CAT-01/02, ISC-04 |
| L3.2–L3.5 | Uno studente Registrato si iscrive da frontend e apre la lezione; il completamento manuale conclude la lezione e il corso senza quiz. Entrambi gli stati persistono dopo ricarica. | ISC-01/04, PRO-01/02/03; DOC-03 S1/S2 parziali |
| L2.8–L2.11 | Una bozza V2 non cambia l’aula in V1. Dopo la pubblicazione, il primo studente mantiene titolo e completamento V1; il secondo, nuovo iscritto, riceve V2 e non eredita progressi. | AUT-04; DOC-03 D2 parziale |
| Richiesta, approvazione e rifiuto | La richiesta in attesa resta tale dopo ricarica e non apre l’aula. L’approvazione apre l’aula; il rifiuto non crea un’iscrizione. Dopo il rifiuto, **Request enrolment** ricompare; il clic produce `409 A decision has already been made on this request.` | ISC-01/02/04, difetto [#1388](https://github.com/jeckodevelopment/jd_learn/issues/1388) |
| Seconda installazione Joomla di staging, ambiente distinto | Catalogo e scheda pubblica, voce menu docente da entrambe le viste, accesso anonimo all’aula negato; il collaudatore conferma ripresa, quiz e download del PDF. Non attesta l’isolamento degli attestati fra due account. | CAT-02, CORE-13, ISC-04, STU-01 e certificato: evidenze parziali |

**In pausa.** Restano separati: permessi del docente delegato, percorso guidato completo DOC-03 e controlli IT/EN/mobile/accessibilità, isolamento degli attestati, provider e operatività. Backup/restore e aggiornamento nativo con changelog si provano su un clone persistente, non sull’istanza temporanea. Nessuna evidenza di upgrade o restore attribuita a questo lotto.

## Ripresa del collaudo — attestati, permessi docente e quiz

Stessa candidata 0.74.18-dev. I risultati sotto riguardano singoli scenari, non l'accettazione integrale dei requisiti.

| Scenario | Esito | Evidenza e limiti |
| --- | --- | --- |
| DOC-03 S2 · Emissione e download di un nuovo attestato | **Superato manualmente, perimetro parziale** | Con un nuovo utente Registered, nessun attestato prima del completamento; completata la lezione obbligatoria e raggiunto il 100%, compare un solo attestato in stato **PDF pending**. **Generate PDF** produce un PDF e lo stato passa ad **Available**. Un successivo **Download PDF** restituisce gli stessi byte; resta un solo record. Non provati resa grafica, logo, isolamento tra utenti e recupero massivo. |
| DOC-03 S2.2 · Abilitazione degli attestati per corso | **Difetto riprodotto** | Il selettore **Enable completion certificates** compare in **Certificates** e **Email notifications**. Impostando **Yes** nella prima scheda, il salvataggio riporta a **Use global**; impostandolo nella seconda, **Yes** persiste. Due selettori inviano lo stesso campo. L'espediente ha permesso il test S2 senza modificare opzioni globali. |
| DOC-03 D1 · Profilo e autorizzazioni del docente | **Parziale; D1.4 bloccato** | Creati gruppo dedicato, account e profilo collegato. Dopo aver salvato **Allowed** per **Edit Own**, la schermata mostra **Not Allowed (Locked)** come permesso effettivo; **JACTION_EDIT_OWN** e **JACTION_EDIT_STATE** appaiono non tradotte. Causa della mancata applicazione non confermata dal collaudo; il flusso del docente delegato non è convalidato. |
| Quiz · Controlli automatici | **Superati** | 60 controlli locali sulla candidata: trasporto 16, adattatore della vista 18, avvisi 7, scadenze 19. Coperti salvataggio e reinvio delle risposte, avvisi e timer con simulazioni. I passaggi di integrazione quiz risultano riusciti in tutte e quattro le combinazioni PHP 8.3/8.4 × MySQL 8.4/MariaDB 10.6 nel [run CI](https://github.com/jeckodevelopment/jd_learn/actions/runs/48615147126); il commit CI ha lo stesso albero Git della candidata. |
| Quiz · Percorso dello studente nell'istanza Joomla | **Non eseguito in questo lotto** | La sessione non è stata riaperta per indisponibilità del browser. Da verificare nell'istanza: salvataggio, ripresa dopo ricarica, consegna alla scadenza e revisione. Le verifiche automatiche non sostituiscono questo passaggio. |

La sessione termina qui; nessun ulteriore collaudo avviato. Gli esiti manuali osservati sono stati associati a casi puntuali nel [registro strutturato](MANUAL_QA_EVIDENCE.json) e recepiti come **Parziale** nella [matrice](REQUIREMENTS_STATUS.csv). I difetti e i blocchi mantengono il proprio esito a livello di scenario. Il collaudo quiz non eseguito e la CI non contribuiscono alla percentuale manuale.

## Campagna prestazionale AC-36 — collaudo isolato, 10 dicembre 2026

[GitHub Actions #48639529106](https://github.com/jeckodevelopment/jd_learn/actions/runs/48639529106) · [Artefatto sanitizzato](https://github.com/jeckodevelopment/jd_learn/actions/runs/48639529106/artifacts/16461435379) (conservazione 7 giorni). Modalità manuale `campaign`, esito GitHub `success`; report `within_budgets`, senza misure incomplete. Candidata `b8870b68c2bbaa6df7c7eabf4391081ac03338dd`, SHA-256 del pacchetto Joomla `4095421f894e8384a687b67423f904c87b62bb9d0949436107fea78d527bff9c`. Durata del run 1 h 27 min 50 s; scenario 85 min, inclusi due incrementi e il rientro. Dataset: 10.000 studenti e 100.000 iscrizioni sintetiche.

| Finestra | Durata | Min–max studenti attivi | Richieste valide | Errori o timeout |
| --- | ---: | ---: | ---: | ---: |
| Continuativa | 3.600 s | 300–300 | 191.966 | 0 |
| Picco | 600 s | 500–500 | 53.360 | 0 |

| Operazione | P95 a 300 | P95 a 500 | Limite P95 |
| --- | ---: | ---: | ---: |
| Pagine | 56 ms | 82 ms | 1.500 ms |
| Salvataggio progressi | 41 ms | 57 ms | 800 ms |
| Salvataggio risposte | 32 ms | 66 ms | 800 ms |
| Consegna quiz | 37 ms | 73 ms | 2.000 ms |

291.905 richieste al backend nell’intera campagna; nessuna risposta 5xx. Nelle finestre misurate, 0 errori o timeout su 245.326 richieste valide. Nessuna perdita su 425 verifiche, nessuna duplicazione su 25, nessuna esposizione rilevata nell’unica sonda di isolamento. Picco di richieste contemporaneamente in volo 13/19 nelle due finestre: il target è di studenti attivi, non lo stesso numero di richieste simultanee.

**Conclusione:** AC-36 nei limiti del benchmark isolato su Joomla locale al runner, PHP 8.4 CLI e MySQL 8.4. Sonda e applicazione sullo stesso runner, provider video simulati; saturazione non cercata. Non certifica la capacità di un hosting reale né il collaudo manuale Joomla e non introduce benchmark nelle pipeline CI o di rilascio.

### Esito di collaudo recepito nella matrice

| Evidenza | Esito e perimetro |
| --- | --- |
| PERF-01 · Profilo di concorrenza | **Superato in laboratorio**: 300/500 attivi mantenuti nei due plateau. Saturazione oltre il tetto non cercata. |
| PERF-02 · Mix e attori distinti | **Superato nel profilo di laboratorio**: 300 attori video, 100 quiz, 75 navigazione, 25 avanzamento nella coorte a 500. Picchi concentrati separati non attestati. |
| PERF-03 · Budget backend e integrità | **Superato in laboratorio** nelle finestre misurate. Rendering, provider reali e saturazione restano separati. |
| PERF-10 · Risultati misurati | **Acquisiti e validati per AC-36 in laboratorio**, con commit, ambiente, durata, percentili, errori e integrità. Profilazione completa dell’hosting, cache fredda/calda e saturazione non coperte. |
| JOO-05 / REL-02 · Prova di carico | **Parte AC-36 di laboratorio superata**. Nessuna accettazione aggregata attribuita. |

Gli stessi dati supportano l’analisi DB e dei salvataggi (PERF-04/05), senza chiudere piani di esecuzione, browser o provider. PERF-07 e PERF-11 mantengono le prove di consegna reale e diagnostica operativa. La colonna `Accettazione Joomla` resta distinta: l’artefatto dichiara `manual_acceptance=not_asserted` e questa registrazione non altera gli esiti manuali o le relative percentuali.
