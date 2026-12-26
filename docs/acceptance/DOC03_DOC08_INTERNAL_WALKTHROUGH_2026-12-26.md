# DOC-03 / DOC-08 — verifica documentale interna su tst

26 dicembre 2026, 14:38–14:50 CET. Perimetro concordato: walkthrough **interno** con il titolare del progetto, non revisione indipendente; usare i collaudi funzionali già accettati, non rifare campagne né introdurre nuovi test CI. Nessun rilascio o intervento in produzione.

## Identificazione

- Joomla 6.2.2, JD Learn 0.74.87, 13/13 estensioni verificate in Gestione estensioni di tst. Interfaccia amministrativa e catalogo osservati in inglese. La versione installata è osservata dal manifest di Joomla; non è stato ricalcolato il checksum del sito.
- Pacchetto di riferimento ufficiale 0.74.87-dev: [artefatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385/artifacts/17810093071), SHA-256 `39f78819f8b59467b2a8e6e19e5236c0611af703c72479cb6c2904fcebd12d00`, ricalcolato offline. Guide del kit: commit `9b6c6c77e0f2c35f24fb67eb5653a3c9c23c1ba5`. Non equivale al dry-run 1.0.0.
- Ruoli: visitatore non autenticato, partecipante interno con account studente sintetico, operatore tecnico per sola predisposizione e riscontro. Il titolare usa macOS; non è stato attestato oggi un nuovo test mobile/assistivo o utente non sviluppatore.

## Walkthrough del manuale studente

| Caso | Verifica documentale ed esito | Traccia |
| --- | --- | --- |
| S1 catalogo/anteprima | Il partecipante conferma di essersi orientato con il manuale e di aver consultato la scheda (descrizione e programma). Nuovo corso B sintetico #13, V1 #19, lezione #37; anteprima osservata da ospite con testo di sola lettura e nessuna iscrizione/progresso/tentativo. | conferme 14:45 e 14:46 CET; catalogo e anteprima reali. |
| S1 richiesta | Il partecipante invia effettivamente la richiesta nel corso B. Roster osservato: richiesta #3, ore 13:47:25 UTC; zero iscrizioni attive. Nessuna approvazione effettuata. | conferma 14:47 CET e registro #13. |
| S1 automatico/ripresa | Corso A sintetico #14, V1 #20, edizione #16, lezione #38; il partecipante conferma iscrizione automatica, apertura e ripresa dall'area personale. Roster: una iscrizione #17, Active, In progress 0% prima del completamento. | conferma 14:48 CET e registro #14. |
| S2 completamento/attestato | Il partecipante conferma generazione e download del PDF e che la lezione resta completata riaprendola. Roster: unica iscrizione #17, Active, Completed 100%, completamento 13:48:21 UTC; registro attestati: un certificato #2 Available per il corso A. | conferme 14:48 e 14:49 CET, registri #14 e attestati. |

Le conferme e i registri sono nuovi riscontri interni, non una seconda campagna di accettazione delle funzionalità già accettate. Il nuovo profilo docente non è stato salvato; nessun gruppo/ACL modificato. Due soli corsi sintetici pubblicati per permettere la sessione.

## Correzioni al manuale

Confronto diretto con catalogo reale, pagina corso, riscontri del partecipante e stringhe IT/EN nel componente del pacchetto ufficiale:

- Il manuale non distingueva la prima iscrizione automatica da un corso già assegnato. Il comando iniziale effettivo è `COM_JLMS_COURSE_ENROLL_START`: **Iscriviti e inizia / Enroll and start**. Per un'iscrizione non iniziata è `COM_JLMS_COURSE_BEGIN`: **Inizia / Start**. Il template della scheda 0.74.87 distingue i due stati. Corrette entrambe le versioni del manuale.
- Catalogo: il sito tst dispone soltanto della voce Home, mentre la pagina si chiama **Corsi / Courses** e il controllo **Ricerca e filtri / Search and filters**. Specificato che la voce di menu può essere personalizzata o assente, e come ottenere il percorso senza inventare un menu.
- Altre diciture controllate dal pacchetto: Request enrollment/Richiedi iscrizione, My courses/I miei corsi, My certificates/I miei attestati, Show curriculum/Mostra programma, Resume/Riprendi; lato docente Edit profile/Modifica il profilo, Curriculum/Programma didattico, Save and open curriculum/Salva e apri programma, Edit curriculum/Modifica programma, Review update/Riepiloga aggiornamento, Course enrollments/Iscritti al corso.
- D1/D2: il funzionale per i ruoli distinti è già positivo nel [verbale del 19/12](../QA_EVIDENCE_2026-12-19_SUZ_LOCAL_ROLE_SCENARIOS.md). Il controllo statico delle diciture e le schermate amministrative visitate oggi non sono un nuovo walkthrough in ruolo docente.

## DOC-08: riuso e controllo del pacchetto

I due manuali di amministrazione del kit sono byte per byte identici ai manuali del pacchetto .87. SHA-256 EN `9c0046821bb60bd08497400b649e84b50202f90a9119889b8b912ab00ab32573`, IT `792beee5da6ec49842e530496ea443a0f09dd05dfa22366f3f3013a2ea8689c6`. Ispezionati i 29 file di guida contestuale per ciascuna lingua: 58/58 hanno un collegamento univoco a manual.html#capitolo esistente (40 ID per manuale). È controllo di integrità, non prova di 58 schermate aperte oggi.
 
Riusare [indice 27 flussi funzionali](DOC08_FUNCTIONAL_EVIDENCE_RECONCILIATION_2026-12-25.md), [riesame del 25/12](../QA_EVIDENCE_2026-12-25_DOC03_DOC08_GUIDE_REVIEW.md), i verbali DOC-05, DOC-06, DOC-09 e ACC-01 già disponibili. Per ogni flusso distinguere prova funzionale, confronto guida/interfaccia e comprensibilità; non duplicare scenari tecnici. Il riesame di oggi aggiunge riscontri dal vero per catalogo, iscrizioni, progresso/attestato, editor corso, programma, pubblicazione, roster e catalogo. Non equiparare le prove storiche a una verifica di ogni guida corrente.


## Secondo passaggio: manuale docente e guide amministrative

Senza ripetere alcun caso funzionale, confronto delle schermate già aperte nella sessione e dei file di lingua, del layout del componente .87 e dei verbali storici:

- Docente IT/EN: precisati i comandi **Add module / Aggiungi modulo**, **Add lesson / Aggiungi lezione**, **Preliminary checks / Controllo preliminare**, **Approve and publish / Approva e pubblica**, **Execute transition / Esegui transizione**, nonché i comandi di aggiornamento e il percorso al profilo con menu personalizzato. Non si presume che un docente abbia i permessi di pubblicazione.
- Editor corso: la guida descriveva cinque schede e ometteva Attestati e Notifiche email. Le sei schede di base sono osservate su tst; la settima, Campi personalizzati, è condizionale come conferma il layout del componente. Allineati la guida sorgente e la copia amministrativa distribuita.
- Registro iscritti: la richiesta pendente è separata dal totale iscrizioni, come osservato sul corso B (#13: una richiesta pendente e zero iscrizioni). Descritto il comportamento e aggiunto lo stato Migrated nell'elenco degli stati documentati. Allineate le due copie della guida.
- Dashboard: il punto 9 contraddiceva il paragrafo precedente affermando che il filtro permessi del menu non fosse implementato. Rimossa la contraddizione, richiamato il comportamento già documentato e corretto il numero duplicato; nessun nuovo test ACL.

Questi sono interventi correttivi sui documenti, non sull'applicativo. Per la copertura DOC-08 non si attribuiscono nuovi esiti funzionali né una nuova sessione indipendente.


## Terzo passaggio: copertura dei flussi e riferimenti

Analizzate tutte le 25 guide primarie distinte referenziate dai 27 flussi DOC-08 nella revisione `9b6c6c77`. Controllati 75 collegamenti Markdown relativi e 11 riferimenti a sezioni confrontando l'indice del repository e le intestazioni effettive. Individuati un percorso errato (requisiti HTML5) e cinque riferimenti a sezioni non corrispondenti (mail: due intestazioni rinominate, due decisioni spostate nell'archivio; docenti: scenario conteggio corsi #377). Correzioni apportate nelle guide; il riferimento HTML5 e il riferimento testbook docente usano il collegamento al repository, valido anche dalla copia distribuita.

Ulteriori incongruenze operative individuate dal confronto con le regole del componente e le guide correnti: anteprime pubbliche Testo e Documento, allegati esplicitamente selezionati; per corsi di sola consultazione la mancanza di durata verificata è un avviso, mentre per video tracciati è un blocco. Corretto il riepilogo di pubblicazione che implicava conferma manuale ordinaria, e il riferimento alla migrazione esplicita già disponibile. Allineate le guide pubblicazione, editor e materiali; sincronizzate le copie distribuite. La guida HTML5 distingue i riscontri Unix/hosting da quelli Windows per i materiali; non estende l'evidenza oltre il test già eseguito. La guida docente distribuita ora contiene la medesima procedura di associazione del corso e la medesima illustrazione locale della guida sorgente, conservando anche la sezione del profilo frontend.

Tracciabilità: PR #2300 registrata per DOC-03 e DOC-08 nel CSV canonico, senza variazioni di stato, criteri, conteggi o accettazione. La presenza delle guide distribuite sotto `component/` richiede il riferimento alla PR nel CSV secondo il controllo repository; non è una modifica del comportamento. Tutte le verifiche di questo passaggio sono documentali, senza nuove prove di funzionalità Joomla.

**Limiti:** verifica documentale interna S1/S2 positiva con correzioni puntuali; D1/D2/V1, copertura bilingue reale, confronto guide approfondite/29 schermate e revisione finale DOC-08 non interamente attestati. Nessuna promozione a passed, nessun cambio dei criteri, della matrice o del gate di rilascio. REL-01 resta escluso. Non attestata indipendenza.
