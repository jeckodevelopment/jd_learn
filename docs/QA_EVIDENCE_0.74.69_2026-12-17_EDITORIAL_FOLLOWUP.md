# Verbale Joomla del 17 dicembre 2026: docenti, programma e pubblicazione

Joomla 6.2.2, Atum e Cassiopeia, dati sintetici su istanza isolata. Candidata 0.74.69-dev: [artefatto #1845](https://github.com/jeckodevelopment/jd_learn/actions/runs/50001132000/artifacts/17092011303) per CORE-10; [artefatto #1846](https://github.com/jeckodevelopment/jd_learn/actions/runs/50021369678/artifacts/17101685147) per i casi successivi. Entrambi installati dal pacchetto Joomla dopo confronto SHA-256 interno.

## CORE-10: campi docente e permessi

- AC-122: profilo assegnato alla scheda del corso e collegamento reciproco; provati ospite e Registered non proprietario. Il gruppo di campi mostrava URL pubblico con etichetta nativa impostata ed email esplicitamente pubblica (campo testo, non tipo email). L’indirizzo distinto dell’account Joomla collegato non compariva sul corso o sul profilo. Il campo Registered era visibile solo da autenticato; i campi vuoti non comparivano e sospensione/ripubblicazione rimuovevano/ripristinavano il valore it-IT. Riscontri IT/EN nel verbale precedente.
- AC-123: al proprietario sintetico assegnato il solo permesso **Modifica elementi propri**. Dal profilo ha salvato la biografia ma il campo nativo è rimasto disabilitato e invariato. Ripristinato il permesso ereditato: ricaricando nella stessa sessione sparisce il collegamento di modifica; biografia e valore salvato restano.
- La scheda **Permessi** dei campi JD Learn (corso, lezione, docente) non mostra azioni per il gruppo di prova; il form nativo Articoli, aperto per confronto senza salvataggio, mostra la modifica del valore del campo. Anomalia [#1849](https://github.com/jeckodevelopment/jd_learn/issues/1849). CORE-10 resta parziale.

## MAIL-07: anteprima comunicazione

- Dopo installazione della build #1846, il docente autorizzato al solo **Manage enrolments** sul corso assegnato, senza diritto generale di amministrazione, apre **Message learners** dalla scheda corso. Vede i tre iscritti attivi sintetici, ne seleziona uno e usa solo **Preview**. L’anteprima mostra il risultato della sostituzione del segnaposto. Non selezionata l’opzione di invio.
- Ripristinato il permesso ereditato: il collegamento non si vede più al reload nello stesso browser. Il filtro outbox `com_jlms.course.message` non restituisce righe. Nessun invio, né prova SMTP o consegna.
- Supplemento 10:56–11:01 CET: stesso docente Registered collegato, senza diritto generale di amministrazione. Con **Manage enrolments** sul corso assegnato, l’azione rimane visibile; sul corso non assegnato resta assente anche abilitando temporaneamente il solo permesso sul corso. Sospendendo il profilo docente, l’azione sparisce anche sul corso assegnato pur lasciando il permesso; ripubblicando il profilo l’azione torna nella stessa sessione. Ripristinati entrambi i permessi a **Inherited** e lasciato il profilo pubblicato. Nessuna azione di invio o accodamento eseguita nel supplemento.
- Le precedenti azioni ordinarie avevano creato cinque eventi in attesa per soli indirizzi sintetici; tutti a zero tentativi. Joomla Send Mail No, task e plugin di invio disabilitati, ultima esecuzione Never. Le opzioni operative JD Learn di notifica sono state successivamente disabilitate sulla sola istanza. MAIL-07 resta parziale; correzione [#1790](https://github.com/jeckodevelopment/jd_learn/issues/1790) verificata per l’anteprima.

## AUT-01 e SCR-13: ordinamento e copia nella bozza

- Creata una seconda unità vuota nella sola bozza V4. Trascinata prima dell’unità originale, l’ordine rimane dopo ricarica; **Actions → Move down** ripristina l’ordine. Trascinato il quiz prima del testo con la maniglia, ricaricata la pagina e ripristinato l’ordine con **Move down**.
- Duplicato il testo obbligatorio nella V4, con sorgente conservata: prima unità da 2 a 3 attività. Spostata la copia nella seconda unità dopo conferma: conteggi finali 2 e 1. Il valore nativo All/Registered rimane disponibile nell’editor della copia.
- Discente V3: ripresa e ricarica mostrano solo l’unità originale e 0%, senza la copia. V4 non pubblicata. Non verificati funzionamento senza JavaScript, matrice ruoli o tutte le condizioni dei requisiti; AUT-01 e SCR-13 restano parziali.

## AUT-03: prima pubblicazione in sola consultazione

- Secondo corso sintetico, un modulo e due testi salvati. B inizialmente dipende da A; il preflight in sola consultazione segnala il prerequisito. Rimosso il prerequisito, entrambi impostati facoltativi e riaperta B: nessuna dipendenza e testo presente (A 90 caratteri, B 106).
- Modalità **Consultation only** persistita; preflight verde, quindi **Approve and publish** conclude la prima pubblicazione V1. Il discente Registered legge A e B senza azione di completamento o progresso. Nessuna nuova riga outbox dopo la disattivazione delle opzioni operative.
- Riscontro supplementare su un nuovo corso: il caso originale [#1763](https://github.com/jeckodevelopment/jd_learn/issues/1763) non è riprodotto e resta aperto. Nessuna attribuzione di causa, correzione generale o modifica allo stato di accettazione già registrato.
