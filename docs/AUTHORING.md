# Programma didattico

Dal backend aprire **JD Learn → Corsi → Programma**, oppure **Salva e apri programma** nell’editor corso. La scaletta mostra moduli espandibili e lezioni con tipo e obbligatorietà. Selezionare il titolo di una lezione per modificarla; usare **Modifica modulo** per il titolo del modulo. L’editor si apre solo su richiesta, uno alla volta; in un programma vuoto si apre il primo modulo. Salva riporta alla scaletta; Annulla chiude l’editor. Un errore di validazione conserva gli input della sessione nello stesso corso/versione/elemento.

Ogni modulo offre **Aggiungi lezione**, **Video**, **Documento**, **Audio** e, con permesso, **Nuovo quiz** con il modulo preselezionato. L’editor della lezione collega ai suoi materiali; per una lezione **Documento** usare almeno un allegato pronto, attivo e non di anteprima; per una lezione **Audio** caricare almeno un MP3 o OGG pronto e attivo (WAV non è ammesso); upload e scansione MP4 compaiono solo per la lezione locale selezionata. Le configurazioni dei provider sono in una sezione secondaria; il programma non carica player o richieste remote.

**Azioni** raccoglie duplica, sposta in un altro modulo, Su/Giù e, con permesso, elimina. Le azioni GET aprono soltanto il relativo form. Eliminare richiede conferma: il modulo deve essere vuoto e non si rimuovono implicitamente quiz, allegati o prerequisiti. Il quiz mantiene il proprio editor e i propri controlli. Lo spostamento è limitato alla stessa bozza e mantiene ID, sorgente, quiz e materiali, con nuova revisione dell’elemento.

Il trascinamento è disponibile nella scaletta chiusa, senza editor aperto: il ricaricamento non deve perdere input non salvati. Le maniglie si attivano solo con JS; senza JS restano i comandi nativi. Per riordinare trascinare la maniglia con le frecce sul fratello desiderato, sopra o sotto la metà della riga. Per le lezioni il trascinamento resta nel modulo; per cambiare modulo usare Sposta. Da tastiera scegliere Su/Giù in Azioni. Senza JS lo stesso collegamento apre un form di conferma POST. Il drag salva l’intera permutazione di fratelli con controllo di revisione; su successo ricarica tutte le revisioni server. Su errore ripristina l’ordine visivo precedente e invita a ricaricare, senza ritentare o sovrascrivere automaticamente.

Pubblicazione/stato e conteggi sono nel riepilogo laterale; versioni e duplicazione corso sono sezioni secondarie. Modifica programma prepara o riapre una bozza completa del programma pubblicato. Le modifiche restano nella bozza fino a Pubblica aggiornamento; gli iscritti già assegnati conservano lo storico. Vedere [pubblicazione](PUBLICATION.md), [editor](COURSE_EDITOR.md), [materiali](MATERIALS.md) e [video](VIDEO.md).

## Sicurezza e limiti

I comandi MVC richiedono POST, sessione/token Joomla, ACL correnti per corso, scope, checkout e revisioni. `curriculum.saveOrder` restituisce JSON: insieme esatto dei fratelli, transazione atomica, 409 su conflitto/storico immutabile, 403 su token/ACL, 404 fuori scope, 422 input invalido. `lesson.move` è un comando HTML con gli stessi controlli; i quiz richiedono anche jlms.quiz.manage. Le mutazioni bloccano corso e versione nello stesso ordine. Nessuna nuova API pubblica del catalogo e nessuna modifica dei gruppi o dei dati di apprendimento.

Limiti della scaletta:1000moduli e5000lezioni per versione. Il riordino non modifica prerequisiti, regole didattiche, timer o attestati. M01/AC-127 restano aperti: browser, mobile, accessibilità reale e i residui dell’editor restano nella [checklist](M01_ACCEPTANCE.md). Le prove JS con DOM/trasporto controllati non sono un collaudo visivo.

## Modifiche non salvate

Il modulo o la lezione aperti nel programma avvertono tramite conferma nativa del browser prima di abbandonare modifiche non salvate. La conferma usa la lingua e il testo del browser; richiede JavaScript e interazione utente, e non sostituisce il salvataggio. TinyMCE viene controllato tramite API pubblica anche quando la textarea non è sincronizzata. Gli altri editor usano il valore esposto dalla API Joomla. Salva valido prosegue; validazioni annullate mantengono la protezione. Nessun contenuto viene scritto in localStorage/sessionStorage.

Per gli override vedere il [contratto CSS](FRONTEND_CSS.md). Le prove e i collaudi residui sono riepilogati nello [stato attuale](IMPLEMENTATION_STATUS.md).

## Recuperare un programma storico

Dal Programma → Versioni selezionare una versione storica e usare **Recupera come nuova bozza**. Le altre bozze, la scheda e la pubblicazione corrente e i dati studente restano invariati. La nuova pubblicazione richiede il normale riepilogo/conferma e i controlli dei provider. Contratto, permessi e procedura nella [guida editor](COURSE_EDITOR.md#recuperare-un-programma-storico).

## Regole del programma

Dal Programma → Regole didattiche si modifica la soglia video nella bozza. Le regole pubblicate rimangono leggibili e immutabili; il normale riepilogo/conferma governa la nuova pubblicazione. La scheda corso offre anche il salvataggio prima dell’apertura dell’editor. Procedura e limiti nella [guida editor](COURSE_EDITOR.md#regole-didattiche-e-soglia-video).


## Verifica dei livelli di accesso nella preview

Dalla preview editoriale del programma, **Verifica dei livelli di accesso** consente a un editor autorizzato di simulare uno o più viewing access level Joomla. Il risultato distingue visibilità nel catalogo (corso, categoria e antenati) e corrispondenza del livello didattico; l’esito combinato passa solo quando entrambe le condizioni sono soddisfatte. La corrispondenza non garantisce la fruizione: pubblicazione, erogazione, iscrizione e disponibilità della singola lezione restano condizioni distinte. La simulazione non impersona un utente e non modifica gruppi, iscrizioni, versioni, progressi o tentativi. L’anteprima editoriale core mostra testo, player video, materiali corso disponibili e contenuti documento/audio in sola lettura; non crea iscrizioni, sessioni, tentativi o progressi. Le interazioni quiz restano escluse. Verificare il collaudo Joomla nel [testbook IMP-03](QA_TESTBOOK.md#imp-03--preview-video-in-sola-lettura-04146-dev).

## Preparazione dei contenuti pubblici

Le descrizioni pubbliche dei corsi, dei percorsi formativi e delle categorie, le biografie dei docenti e il testo delle lezioni con anteprima pubblica esplicita passano dagli eventi Joomla `onContentPrepare`. Anche il corpo della lezione nell'aula passa dall'evento, ma solo dopo che il modello ha autorizzato l'iscrizione e la lezione risulta disponibile, senza prerequisiti bloccanti. Le trascrizioni audio e video visibili per quella lezione usano lo stesso contesto e la stessa allowlist dopo i medesimi controlli. Il plugin riceve testo già filtrato e metadati editoriali essenziali, senza identificativi d'iscrizione o altri dati dello studente; i contenuti di lezioni bloccate non vengono inoltrati. L'HTML viene filtrato di nuovo dopo il plugin. Per i percorsi il dispatcher viene invocato solo dopo i controlli correnti di pubblicazione, livello di accesso, lingua e visibilità della categoria. Per l'anteprima pubblica restano necessari corso pubblico, versione corrente pubblicata, flag di anteprima e finestra valida. La mappa dei contesti CORE-11 è completa: descrizioni e campi Editor pubblici di corsi/docenti, categorie e percorsi, anteprima pubblica delle lezioni e corpo, trascrizioni e campi Editor delle lezioni in aula. Test Joomla separati attraversano ciascun modello/vista e la CI verifica ordine dei controlli, allowlist e rifiuto delle lezioni bloccate. L’accettazione manuale con plugin e installazioni reali resta nel testbook.

### Proposta e conferma dei prerequisiti (EDGE-03)

In modalità sequenziale, aggiungendo una lezione o un quiz in coda a un modulo, il selettore nativo propone l’ultima attività obbligatoria del modulo o, se assente, dei moduli precedenti. Le attività facoltative non interrompono la ricerca. Cambiando modulo, la proposta si aggiorna finché l’autore non modifica il selettore. L’autore può modificarla o rimuoverla; senza JavaScript la proposta iniziale è già disponibile nel form. In modalità libera nessuna selezione automatica. Le lezioni e i quiz esistenti mostrano i collegamenti espliciti persistiti; il salvataggio verifica atomicamente che tutti gli ID appartengano alla bozza e che non si creino cicli. La pubblicazione continua ad applicare e validare la sequenza didattica prevista dalle regole: togliere una selezione esplicita non disattiva la modalità sequenziale.
