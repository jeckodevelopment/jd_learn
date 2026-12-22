# SCR-13 — accettazione cumulativa

22 dicembre 2026. Perimetro 1.0.0, editor amministrativo e programma. Esito Superata. CI della PR #2240, run 51159647789, superata e merge `003965cf620f1389fb6c18cd92474cb75529f2c0`. Le prove manuali pregresse sono integrate dal collaudo odierno e dalle verifiche Joomla isolate. Configurazione attestati e nuovi flussi didattici quiz restano in fase 2.

## Criterio 01 — viste native e flussi amministrativi

Su Joomla 6.2.2 Atum, JD Learn 0.74.78 (versione manifest), su corso sintetico #9, Salva e apri programma ha aperto la bozza. Sono stati verificati editor responsive a 390 px, salvataggio e riapertura, programma e navigazione. Il corso è stato lasciato non pubblicato.

- AC-129: campo corso e lezione e accesso ai campi nativi con ruolo delegato e revoca nel verbale QA-07469-NATIVE-COURSE-LESSON-FIELDS-AC129 e nelle prove HTTP native.
- AC-130/133: [elenco Docenti](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_LIST_AND_COURSE_COPY.md) con ricerca, filtri, ordinamento, pagine 5+2, operatore delegato, conteggio e collegamento ai corsi filtrati. Sul sito di test il docente sintetico associato mostrava 1 corso, il link apriva il solo corso; associazione rimossa e docente ritirato.
- AC-131: [banca domande](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_CONTACT_BANK_ROSTER_AND_OPTIONS.md), ricerca combinata, duplicazione indipendente, protezione della revisione in uso, cestino e ripristino.
- AC-132: [sidebar Atum](QA_EVIDENCE_2026-12-21_ADMIN_SIDEBAR.md), Super User e Manager, IT/EN, 390/1280 px.
- AC-134: [Opzioni IT/EN](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_CONTACT_BANK_ROSTER_AND_OPTIONS.md), etichette e valore 12→6→12 persistente.

## Criterio 02 — salvataggio, navigazione e input

Titolo di soli spazi rifiutato, input mantenuto e correzione salvata. Due schede sullo stesso elemento hanno prodotto un salvataggio valido e un rifiuto della scheda obsoleta con input conservato. Con titolo e corpo modificati, Teaching rules, Editorial preview e Back to course hanno chiesto conferma. Annullando, l'input è rimasto nel form. Riferimenti pregressi QA-07469-DEC18-CURRICULUM-UNSAVED e QA-07469-LESSON-EDITOR-STALE-SAVE-TWO-TABS. Il test Chromium controllato copre desktop e mobile.

## Criterio 03 — copie, ordine e storia

Copiati e spostati elementi della bozza tra moduli, verificato l'ordine dopo riapertura. Il collegamento nativo Change order ha consentito il riordino senza trascinamento. V1 pubblicata è rimasta invariata mentre V2 è stata modificata e pubblicata dopo conferma. Non sono state create iscrizioni. Le prove pregresse comprendono trascinamento reale, tastiera, copia corso con tentativi e indipendenza delle copie, nel [verbale del 17 dicembre](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_LIST_AND_COURSE_COPY.md).

## Criterio 04 — autorizzazione lato server

Il diniego storico #2052 riguardava l'anteprima della lezione per il redattore delegato. La [PR #2240](https://github.com/jeckodevelopment/jd_learn/pull/2240) aggiunge il test HTTP con Joomla isolato, permesso assegnato al solo corso sintetico autorizzato, apertura del testo e 403 sull'altro corso. La prova delegata è automatica su Joomla installato, distinta dalle operazioni amministratore sul sito di test. Le prove native coprono anche ACL di campo, token e scritture circoscritte alla bozza.

## Tracciabilità

Scenari AC-53/86/119–121/126–127/129–134 nel [testbook](QA_TESTBOOK.md). Le prove circoscritte e i fallimenti storici restano nel registro; la chiusura si basa sui riscontri successivi e sulle verifiche native della CI. Nessuna modifica al core Joomla. I dati sintetici sono stati ritirati o lasciati non pubblicati.
