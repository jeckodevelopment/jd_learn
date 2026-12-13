# Categorie, profili docente e anteprima privacy

Joomla 6.2.2, PHP 8.4.28, MariaDB 11.4.12, candidata 0.74.42-dev, clone usa-e-getta con dati sintetici. Nessuna email inviata.

## Ricollocazione di categorie e ritiro docente

**QA-LIFE-07442-NATIVE-CATEGORY-REASSIGNMENT-AND-TEACHER — Esito parziale (LIFE-02, CORE-01).** Joomla 6.2.2, PHP 8.4.28, MariaDB 11.4.12, candidata 0.74.42-dev, clone usa-e-getta con dati sintetici. Una categoria con un corso pubblicato viene cestinata e sparisce dal catalogo. Il comando Joomla Delete rifiuta l’eliminazione per riferimenti: categoria, corso e dati immutati. Category dependencies propone come destinazioni solo categorie corso idonee nella fixture, senza la sorgente o la categoria tecnica docenti. La conferma ricolloca un solo corso; il contatore della sorgente scende a zero, il corso torna nel catalogo e solo allora l’eliminazione della categoria vuota riesce. Nel registro restano stessi identificativi e orari di V1 al 100% e V2 allo 0%. Caso gerarchico separato: il genitore cestinato non ha riferimenti diretti, ma la figlia ha un corso. Delete del genitore è negato e conserva entrambe le categorie. Ripubblicandole, il corso torna nel catalogo. Un nuovo docente sintetico, creato senza campo categoria, è assegnato al corso pubblicato e appare nella scheda promozionale senza ripubblicare la versione. Ritirare il profilo lo toglie dal frontend, ma nel backend rimane Unpublished con un corso associato; il corso e i due progressi restano immutati. Non provati i permessi sulla destinazione, collisioni di alias, altri tipi di categoria o un attestato storico con nome docente; nessuna accettazione integrale.

## Anteprima non distruttiva di rimozione account

**QA-PRI-07442-ERASURE-PREVIEW-DOCUMENT-BOUNDARY — Esito parziale (PRI-01, PRI-02).** Joomla 6.2.2, PHP 8.4.28, MariaDB 11.4.12, candidata 0.74.42-dev, clone usa-e-getta con dati sintetici. L’anteprima amministrativa di cancellazione account per un profilo sintetico con attestato segnala un documento che impedisce la rimozione; indica una iscrizione e un soggetto. L’anteprima di controllo per un altro account sintetico senza dati mostra zero per tutte le dipendenze, senza messaggio di blocco. Nessun account o contenuto è stato rimosso; non sono stati eseguiti export, richieste privacy con replay o invio effettivo. La coda email è vuota. Esito limitato all’anteprima non distruttiva, senza accettazione integrale.

## Identità storica dopo cambio profilo e nuovo account

**QA-LIFE-07442-ACCOUNT-IDENTITY-AND-HISTORICAL-CERTIFICATE — Esito parziale (LIFE-03).** Joomla 6.2.2, PHP 8.4.28, MariaDB 11.4.12, candidata 0.74.42-dev, clone usa-e-getta con dati sintetici. Il cambio di nome e indirizzo email di un discente con corso completato non cambia ID o soggetto dell’iscrizione. Dopo un nuovo login il profilo mostra il nuovo nome, mentre lo stesso codice attestato e il PDF originale restano invariati (SHA-256 identico). Un secondo discente ha una propria iscrizione V2 e ha completato una lezione facoltativa; dopo il logout è eliminato il solo account Joomla e ne viene ricreato uno con lo stesso nome utente e la stessa email, ma nuovo ID. L’account nuovo non vede attestati né il pulsante Resume. Le ammissioni, rimaste chiuse dopo ripristino e riattivazione, sono riaperte esplicitamente; Enroll and start crea un’iscrizione con ID distinto, entrambe le lezioni Not started e avanzamento 0%. Il registro conserva le due righe originarie e mostra la nuova. Non esercitati anonimizzazione, cancellazione guidata privacy, permessi delegati o altri flussi di trasferimento identità; EDGE-13 non cambia.

## Ricollocazione nativa di percorsi e domande

**QA-LIFE-07443-PATHWAY-QUESTION-CATEGORY-REASSIGNMENT — Esito parziale (LIFE-02).** In Joomla 6.2.2, candidata 0.74.43-dev, l’eliminazione nativa di una categoria percorsi cestinata è bloccata quando ospita un percorso sintetico. Lo strumento propone come destinazione solo un’altra categoria percorsi e ricolloca un elemento; la categoria d’origine vuota viene quindi eliminata e il percorso conserva lo stesso ID nella destinazione. Nella banca domande lo strumento propone una categoria domande, con un riferimento all’origine prima e zero dopo; stessa domanda e ID nella destinazione. Non verificati l’eliminazione nativa della categoria domande, la sua revisione, le collisioni di alias e i permessi delegati.

## Lezione alternativa con video bloccato

**QA-PRI-07443-VIDEO-BLOCKED-ALTERNATIVE — Esito parziale (SCR-08, PRI-03).** In Joomla 6.2.2, candidata 0.74.43-dev, con policy Blocked e plugin disattivato il DOM dell’aula V2 non contiene iframe o script remoti del player. Il link alternativo apre la lezione testuale, che si può completare senza attribuire completamento al video. Il messaggio Video consent is required suggerisce un consenso non previsto in questa configurazione; tracciato in #1586. Non sono stati verificati il traffico di rete, l’integrazione con una piattaforma di consenso o l’invio di email.

## Separazione delle funzioni amministrative

**QA-ACL-07444-DELEGATED-MANAGER-SCOPE — Esito parziale (ACL-DET-01, ACL-DET-02, ISC-01).** Joomla 6.2.2, candidata 0.74.44-dev, dati sintetici. Il gruppo figlio di Manager ha accesso al backend e Manage enrolments Allowed, ma Manage certificates, Edit State e Delete Denied. L’utente, senza Registered, vede il menu JD Learn, il registro con progresso e Manual enrollment; non vede le opzioni e la scorciatoia attestati. Il Curriculum V4 indica You do not have permission to change this course state e non offre la transizione. Logout e blocco dell’account. Nessun invio, export, richieste dirette o controllo delle credenziali dei provider effettuato.

## Nessun completamento manuale del video tracciato bloccato

**QA-VIDEO-07444-TRACKED-BLOCKED-NO-MANUAL-CREDIT — Esito parziale (SCR-08, PRO-05).** Joomla 6.2.2, candidata 0.74.44-dev, dati sintetici. Una nuova iscrizione V4 parte allo 0% con policy Blocked e plugin disattivato. Nel DOM non sono presenti iframe o script remoti del player e non compare un comando di completamento manuale per il video tracciato. La lezione testuale alternativa si apre e non accredita il video. Il testo inappropriato della richiesta di consenso resta separatamente tracciato in #1586. Non sono stati verificati il traffico di rete, l’integrazione con una piattaforma di consenso o la visione oltre soglia.

## Cronologia Joomla dopo tre candidate

**QA-CORE-07444-USER-ACTIONS-LOG-PRESERVATION — Esito parziale (CORE-17).** Joomla 6.2.2, candidate 0.74.42-dev, 0.74.43-dev e 0.74.44-dev, dati sintetici. Dopo gli aggiornamenti, User Actions Log filtrato per JD Learn conserva le pubblicazioni V1/V2/V3/V4, l’archiviazione e il ripristino della V2 e due cambi di disponibilità. Le righe osservate mostrano attore, data, ID, versione e operazione; non espongono dati dei discenti. Non è un audit completo dei log né una prova di esportazione o conservazione a lungo termine.

## Ripristino della revisione docente ancora non riuscito

**QA-CORE-07444-TEACHER-REVISION-RESTORE-500-RETEST — Verifica parziale fallita (CORE-16).** Joomla 6.2.2, candidata 0.74.44-dev, profilo docente sintetico. Nuovo retest della revisione docente: Restore restituisce HTTP 500 Layout default not found e la biografia precedente non è ripristinata. Difetto ancora aperto [#1567](https://github.com/jeckodevelopment/jd_learn/issues/1567#issuecomment-7679961962), distinto dalla prova sulla 0.74.41-dev. Non ripetuti in questo caso il ripristino di corsi o percorsi; CORE-16 resta parziale.

## Nuova iscrizione dopo la fine didattica

**QA-STA-07444-ENROLMENT-AFTER-LEARNING-END — Verifica parziale fallita (STA-03, JOO-04, EDGE-01).** Joomla 6.2.2, candidata 0.74.44-dev, corso e discente sintetici. Learning ends (excluded) viene salvato e visualizzato alle 20:40 UTC mentre pubblicazione e ammissioni restano aperte. Alle 20:43:07 UTC un discente nuovo usa Enroll and start: il backend registra una nuova iscrizione V4 e l’utente accede all’aula allo 0%. Segnalato in [#1588](https://github.com/jeckodevelopment/jd_learn/issues/1588), distinto dal comando Review su un’iscrizione preesistente (#1571). Le attività JD Learn non sono state eseguite nella prova: una attività manuale di prova era disabilitata e la seconda cestinata; non si formula alcuna conclusione sul cron dell’hosting. Ripristinata la data finale vuota.
