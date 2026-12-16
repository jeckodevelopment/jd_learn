# Collaudo Joomla — gestione quiz dalla versione pubblicata

16 dicembre 2026. Joomla 6.2.2, Atum, Chromium, 0.74.69-dev su istanza eliminabile. Dati e identità sintetici; nessuna rettifica amministrativa di durata, risultati, definizione del quiz o regole del corso. Nessun invio o accodamento in questa prova.

## QA-07469-EVENING-PUBLISHED-QUIZ-LINKS

Stato: Eseguito

Risultato: Superato il retest di #1779; evidenza parziale di DOC-02. Non è un nuovo collaudo funzionale di assegnazione o proroga, annullamento o esiti del quiz.

- Dalla normale lista **Courses** si apre **Curriculum**, quindi **Teaching versions → v2 · Published**. Sotto il quiz della versione selezionata i nuovi collegamenti **Quiz extra time** e **Quiz attempt review** aprono le rispettive viste amministrative, con corso e lezione corretti e solo gli iscritti alla stessa versione. Il titolo pubblicato resta testo non modificabile; non vi sono comandi di editing del quiz nel programma pubblicato.
- Un discente sintetico avvia e consegna dalla V2 il primo tentativo. **Passed: 3/3** nell’aula; in revisione del medesimo iscritto si legge **#1 Submitted 3/3 Yes**. Nessuna correzione o cancellazione amministrativa.
- Tornando a **v3 · Draft**, il titolo è ancora il collegamento al normale editor del quiz, mentre i due comandi operativi non ci sono. In italiano ripetuto dalla V2 pubblicata con **Tempo aggiuntivo quiz** e **Gestione tentativi quiz**.
- Da **Aiuto** nella schermata italiana di gestione tentativi, aperta la guida installata e raggiunto con Invio il capitolo del manuale che documenta il nuovo percorso. La versione inglese del capitolo indica gli stessi passaggi. L’account admin è tornato alla lingua predefinita.
- La visibilità dei link usa gli stessi requisiti Joomla dell’azione già esistente (gestione componente, iscritti e correzioni sul corso). Nessuna nuova azione o variazione dei permessi. Il retest browser non costituisce un nuovo audit della matrice dei ruoli.

Pacchetto locale della prova con sorgenti della candidata: ZIP interno SHA-256 `11d626aabf8bd4e83cdf9e81dc2231b1f54989762c884e5adf41356b54c6422c`. [PR #1831](https://github.com/jeckodevelopment/jd_learn/pull/1831).

## QA-07469-EVENING-DOC02-ALL-VIEWS

Stato: Eseguito

Risultato: Superato il perimetro documentale DOC-02 1.0.0. L’esito unisce controlli delle 29 schermate Joomla per ciascuna lingua, verifica dei capitoli trasversali e rimozione dell’ostacolo #1779. Non certifica la disponibilità o l’esecuzione di SMTP, provider esterni o backup sull’hosting di destinazione.

- **Corsi, versioni, programma, iscritti.** I [riscontri precedenti](QA_EVIDENCE_0.74.69_2026-12-16_ADMIN_MANUAL.md#guide-installate-confrontate-con-la-ui) confrontano le 29 viste Joomla EN; l'[altra sessione](QA_EVIDENCE_0.74.69_2026-12-16_AFTERNOON_GUIDES_AND_HTML5_PREREQUISITES.md#venti-punti-di-accesso-italiani-allaiuto-contestuale) apre diciannove file contestuali IT da Joomla. Qui si completano le dieci mancanti: `publicationreview`, `courseannouncement`, `courseoperations`, `manualenrollment`, `enrollmentstate`, `enrollmentmigration`, `quizextend`, `quiztime`, `quizreview`, `coursemessage`. Ogni finestra di Aiuto nativa ha titolo e link al proprio capitolo italiano. Il comando di pubblicazione su V3 di un corso con V2 attiva apre un riepilogo distinto con conferma; **Annulla** lascia V3 Bozza. Iscrizione manuale, stato e migrazione aperti solo per confronto con le procedure, senza confermare transazioni.
- **Provider, email, attestati.** La [verifica sul pacchetto Joomla](QA_EVIDENCE_0.74.69_2026-12-16_AFTERNOON_MANUALS_UPDATE.md#guide-installate-e-campi-condizionali) include entrambe le versioni installate del manuale, 58 guide e 39 ancore per lingua. Qui aperte le guide Contestuali di Annuncio e Comunicazioni senza invio. La proroga mostra coerentemente il divieto sul tentativo Beta aperto senza timer; nessuna scadenza alterata. Il [riscontro precedente](QA_EVIDENCE_0.74.69_2026-12-16_ADMIN_MANUAL.md#guide-installate-confrontate-con-la-ui) copre proroga con timer e flusso PDF nel contesto autorizzato.
- **ACL, privacy e manutenzione.** Capitoli IT/EN presenti e aperti nel [collaudo del manuale installato](QA_EVIDENCE_0.74.69_2026-12-16_AFTERNOON_MANUALS_UPDATE.md), e percorsi D1/D2 e S1/S2 verificati con docente delegato e discenti. Condizioni di accesso, cautele e spiegazione dei servizi esterni sono verificate come documentazione, non come collaudo operativo di ogni servizio. In questo lotto nessuna configurazione di produzione, invio SMTP, backup o variazione ACL. Lingua amministrativa ripristinata.
