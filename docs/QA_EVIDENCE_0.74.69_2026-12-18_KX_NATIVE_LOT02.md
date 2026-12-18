# Collaudo Joomla: installazione, ruoli e percorso discente

- Data: 18 dicembre 2026, 20:51–20:55 UTC.
- Joomla 6.2.2, Atum; installazione isolata; Send Mail No.
- JD Learn 0.74.69-dev, commit `e14f43728cd7559d01b430628f6b2d3cbd8c4d1e`, pacchetto della [build candidata](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218).

## Installazione pulita

L'installer Joomla ha confermato “Installation of the package was successful”; la dashboard del componente si è aperta dal menu Components. La categoria sintetica creata dal comando New course category era selezionabile nel form di un nuovo corso; Save & Close ha salvato il record nella categoria. Nessun aggiornamento dal feed, compatibilità con altri ambienti o disinstallazione verificati.

## Revisione e pubblicazione

Corso sintetico #1, versione 1: modulo con lezione di testo obbligatoria “Leggere il programma”. Send for review ha portato la versione da Draft a In review. In revisione il titolo della lezione era testo non interattivo, Add module e Add lesson non erano mostrati. Return to draft ha ripristinato gli stessi strumenti di modifica. Approve and publish ha pubblicato V1. Archive course ha archiviato la scheda lasciando V1 Published; Restore course ha riportato la scheda a Published con lo stesso programma. Prova svolta con amministratore, senza iscrizioni e con quindici notifiche del corso disattivate: non è una prova degli accessi dei ruoli delegati né dello storico del discente.

## Registro azioni

Nel registro nativo Joomla User Actions Log, una riga di JD Learn per ciascuna transizione del corso #1/versione 1: review (18), return (19), publish (21), archive (23), restore (25), con attore amministratore e orario. Non si verifica con questo campione la conservazione né il confronto con audit didattici o altri ruoli.

## Pubblicazione con revisore delegato

Per un gruppo QA figlio di Manager, Access Administration Interface, Edit State ed Execute Transition erano esplicitamente Allowed. View reports, Export reports e Correct assessments erano Not Allowed (Inherited). L'amministratore ha creato V2 e l'ha mandata in revisione mentre V1 restava corrente. Il revisore ha aperto Approve and publish, ottenuto il confronto “Current programme: version 1. Update to publish: version 2”, spuntato la conferma e pubblicato V2. La riga Courses non offriva Course enrollments. Dopo revoca della sola esecuzione del workflow, V3 In review era leggibile in una nuova sessione del revisore ma non offriva transizioni; la scheda pubblicata non è cambiata.

## Cestino e diritto di eliminazione

Oltre al corso pubblicato, provata una bozza #2 senza programma o iscrizioni. Con Delete Allowed (Inherited) l'anteprima di eliminazione era disponibile; nessuna eliminazione è stata confermata. Con Delete esplicitamente Denied e Edit State ancora Allowed, nella stessa lista filtrata Trashed il collegamento Review permanent deletion impact era assente, ma Restore attivo ha riportato #2 fuori dal cestino. Nessun test con richieste alterate e nessuna inferenza oltre la normale interfaccia.

## Anteprima della lezione in revisione

Come revisore senza transizione di pubblicazione, Editorial preview di V3 si apriva. In simulazione Public il catalogo risultava visibile ma il livello didattico non corrispondeva; aggiungendo Registered il riepilogo diventava positivo sui tre indicatori. Aprendo la lezione di testo dal programma della stessa anteprima, Joomla presentava 403 e la chiave letterale COM_JLMS_LEARNING_DENIED. La simulazione non conferisce accesso effettivo: il difetto osservato riguarda il collegamento proposto e il diniego non localizzato, già tracciati in [#2052](https://github.com/jeckodevelopment/jd_learn/issues/2052#issuecomment-7853264357).

## Dalla scheda pubblica al completamento

Il catalogo Joomla mostrava il corso #1 pubblicato e non la bozza #2. Il visitatore vedeva il programma e Sign in to start, non il testo protetto. L'accesso Joomla come Registered sintetico riportava alla stessa scheda del corso. Dopo ripristino dal cestino, con le sole ammissioni riaperte rimaneva Learning delivery is suspended for this course; dopo Resume learning delivery registrato nello storico, Enroll and start conduceva in aula V2 (lezione #2, 0%) mentre V3 era in revisione. Mark lesson as completed ha portato il corso al 100%, con il messaggio “Course completed. Your result has been saved.” Email disabilitate; nessun esito su quiz/provider o un'altra edizione.
