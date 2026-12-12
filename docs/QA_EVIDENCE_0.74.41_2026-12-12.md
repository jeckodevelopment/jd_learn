# Collaudo Joomla 6.2.2, JD Learn 0.74.41-dev

ZIP della candidata locale. SHA-256 per riproduzione e ripresa: `a9a1b48374d22cac37e60b3547272198cc34711ef33f888ec31526e08c008ff1`; variante avviso: `ac1b9a37171fe78cd78ba9943ed973c583dbbd455be65e5985f01a78fc253527`.

## Lezione audio: riproduzione, ripresa e indisponibilità

**QA-AUDIO-07441-CLASSROOM — Superato per la correzione #1507; evidenza parziale per i requisiti più ampi.** Joomla 6.2.2, candidata locale 0.74.41-dev. Nel corso sintetico, versione 2 pubblicata, lezione audio obbligatoria con clip MP3 da 16.526 byte, ready e Private material; trascrizione sintetica. Nuova iscrizione di discente Registered. Con i soli bind corretti la lezione non restituiva più 500, ma restava senza player: la proiezione della lezione non trasmetteva il file risolto alla vista. Con entrambe le correzioni, player nativo con file via consegna protetta. I metadati indicano due secondi, premuto Play e visto elapsed 2.0 ed ended true; indicazione Audio position saved e ricarica con data-resume-ms 2000, corso ancora a 0%. Il completamento esplicito porta il corso al 33%. La trascrizione è visibile aprendo Audio transcript. Variante fallback: disabilitata la consegna protetta PHP (default originario), con la stessa iscrizione aula accessibile e avanzamento 33%; avviso contestuale in inglese realmente visibile e trascrizione fruibile. Il test Node prova che errore o media non pronto non inviano un salvataggio posizione a zero. Non attribuire a questa prova live una verifica di persistenza della posizione durante il guasto. Account sintetico bloccato; configurazione PHP ripristinata a No; nessuna mail inviata né accodata.

## Associazioni dei corsi pubblicati e cambio lingua Joomla

**QA-CORE-07441-PUBLISHED-LANGUAGE-ASSOCIATIONS — Verifica parziale (CORE-07, AUT-05).**

Con Joomla System - Language Filter temporaneamente abilitato e lingue contenuto en-GB e it-IT, il gestore Multilingual Associations offre Courses, Teachers e Course categories. Scegliendo Courses/English il corso QA en-GB si trova tramite id:2 e tramite il testo Alfabetico.

Il collegamento it-IT da questa lista per il corso inglese pubblicato torna alla lista con Edit not permitted. L’editor normale JD Learn è accessibile con lo stesso account; il riscontro coincide con la già aperta #1493, senza attribuzione di una nuova regressione.

Da Courses > corso inglese pubblicato > Options > Course translations, la ricerca per #3 e Disponibile mostra il corso QA italiano pubblicato. Una stringa senza corrispondenze lascia solo l’opzione di scollegamento, mostrata con la chiave testuale JNONE. Selezionato e salvato il collegamento inglese→italiano; riaprendo l’inglese la selezione persiste e nell’italiano è selezionato il corso inglese.

Dall’italiano scelta l’opzione vuota, salvato e riaperto l’inglese: l’associazione sparisce da entrambi. Ripristinato il filtro lingua disattivato. Nessuna iscrizione creata o modificata e nessun dato esterno.

Su due voci Joomla pubbliche di tipo JD Learn course catalogue, rese home delle rispettive lingue, il modulo nativo Language Switcher passa dalla home inglese (/index.php/en, lang=en-gb) a quella italiana (/index.php/it, lang=it-it) e torna alla home inglese. Entrambe mostrano il catalogo JD Learn. Prima di assegnare le home linguistiche, Joomla segnalava esplicitamente le home mancanti e il modulo non mostrava le lingue; non è un difetto JD Learn. Modulo e home di prova ripristinati come non pubblicati e Language Filter disattivato.

Con la coppia pubblicata riassociata, il modulo nativo nella scheda italiana puntava direttamente alla scheda inglese; il clic ha aperto il corso corretto con lang en-gb. La scheda inglese esponeva il collegamento reciproco alla scheda italiana; seguendone l’URL si sono verificati titolo e lang it-it. Come ospite la scheda italiana offriva il login, non l’aula. Dopo aver rimosso l’associazione, sulla stessa scheda italiana la destinazione inglese è tornata alla home di lingua. Le fixture sono state nuovamente disattivate.

Restano categorie associate, combinazioni di visibilità e destinazioni non applicabili, e conservazione di versioni, iscrizioni e progressi con studenti già iscritti. L’editor affiancato nativo dei corsi pubblicati resta tracciato in #1493.

## Diagnostica Joomla e salute operativa in sola lettura

**QA-SCR-07441-DIAGNOSTICS-READ-ONLY — Verifica parziale (SCR-16).**

Nel pannello della dashboard, il collegamento Component diagnostics segnalava Problem detected. Configuration checks, Operations health e Bulk certificate recovery erano chiusi all'apertura; Configuration checks e Bulk certificate recovery si aprivano da tastiera.

Configuration checks distingueva OK (riferimenti categorie e livelli presenti), Needs attention (provider installati ma disattivati, consegna PHP disabilitata) ed Error (istanze Scheduler non ancora configurate), con indicazioni operative pertinenti. I task mail e quiz risultavano disattivati e il pannello distingueva la data dell'ultima esecuzione del quiz da Never per la mail.

Operations health mostrava dati aggregati: le due voci mail sintetiche preesistenti erano pronte ma nessuna era in elaborazione, differita, incerta o fallita nelle ultime 24 ore; coda recupero attestati a zero, nessun lease scaduto, verifiche locali di directory e protezioni. I collegamenti dei quattro task puntavano al riepilogo di Scheduler senza eseguirli.

Recupero massivo proponeva modalità selettiva e completa, due estremi ID, motivazione e una distinta azione di anteprima; nessun avvio, nessun invio o accodamento. Le sezioni sono state richiuse.

Anomalia #1523: Configuration checks mostrava Error / Default templates missing, mentre System → Mail Templates filtrato su JD Learn esponeva tutti i 17 ID attesi e l’editor in en-GB e it-IT. Nessun modello modificato e nessuna mail inviata o accodata.

Restano passaggi di stato dei task e della coda, controlli con provider reali, correlazione completa con Mail Templates, verifiche operative dell’hosting e dei ruoli autorizzati. Non costituisce accettazione integrale.

## Guide contestuali nelle viste amministrative

**QA-DOC-07441-CONTEXTUAL-HELP-27-VIEWS — Verifica parziale (DOC-05).** Per 27 viste effettive, il comando Aiuto/Help punta al file locale della lingua attiva e ogni file apre il capitolo ancorato corretto del manuale, con titolo e impostazione linguistica coerenti, in italiano e inglese. Apertura effettiva da tastiera confermata per il pannello principale e i materiali (inglese), con clic sul capitolo per i materiali. Le altre destinazioni sono state osservate dal comando reale e aperte nel browser. Editor chiusi senza modifiche e preferenza amministrativa ripristinata a Usa predefinito. Nessuna email inviata o accodata. Le viste secondarie sono state aperte dai collegamenti del corso, registro iscritti, banca domande e attestati; verificati anche anteprima di annuncio e compositore di messaggi senza conferma o invio. Editor quiz collaudato su una bozza sintetica di lavoro, lasciata non pubblicata; la versione pubblicata e le iscrizioni non sono state modificate. Verificati anche la guida dei tempi aggiuntivi e il riepilogo dei tentativi di un quiz pubblicato, senza variare durate o tentativi. Viste: dashboard, courses, pathways, teachers, questionbank, certificates, mailqueue, mailvariables, categoryreassignment, course, curriculum, enrollments, pathway, teacher, materials, manualenrollment, enrollmentstate, enrollmentmigration, coursepreview, certificate, question, courseannouncement, courseoperations, coursemessage, quiz, quiztime, quizreview. Restano publicationreview e quizextend, il test da tastiera con un operatore delegato, lettore di schermo, viewport mobile e verifica dopo upgrade.

## Ripristino conservativo di un percorso sintetico

**QA-LCM-07441-PATHWAY-CONSERVATIVE-RESTORE — Verifica parziale (LCM-03).** Su Joomla 6.2.2/JD Learn 0.74.41-dev, creato dal pannello un nuovo percorso sintetico senza corsi, non pubblicato. Cestinato da selezione singola, reso visibile dal filtro Cestinati e ripristinato a Non pubblicato. Poi associato un corso sintetico esistente, archiviato, cestinato e ripristinato: lo stato torna Non pubblicato e l’associazione è ancora selezionata nell’editor. Rimossa la sola relazione aggiunta per la prova: il percorso resta vuoto e non pubblicato. Nell’elenco corsi 34 righe prima e dopo, con i primi cinque record identici. Nessuna cancellazione definitiva eseguita: la conferma del comando indica che opera sul percorso selezionato e vuoto, ma non riepiloga titolo o dipendenze. Da collaudare: purga singola effettiva di un percorso vuoto, blocco su dipendenze dichiarate, ruoli e annullamento atomico su selezioni miste, integrità dopo upgrade. Il controllo finale è un campione di elenco, non una verifica completa dello storico o dei permessi.

## Metadati, ordine e collegamento dei materiali in bozza

**QA-MAT-07441-DRAFT-METADATA-AND-SCOPE — Verifica parziale (MAT-02, MAT-08).**

Su Joomla 6.2.2/JD Learn 0.74.41-dev, caricati nella versione di lavoro due TXT sintetici (91 e 97 B; MIME text/plain, stato Ready, riservati). Titolo, descrizione e finestre UTC sono rimasti salvati. Spostando il secondo a ordine 0 passa davanti al primo, di ordine 1; stato Non pubblicato e nuova descrizione si conservano dopo il salvataggio, con date e file invariati. Il primo file, collegato anche a una lezione mediante Link existing material, è apparso in quella sola lista filtrata con un diverso ID di collegamento; la relazione al corso è rimasta. Rimossi solo i tre collegamenti sintetici creati per la prova: resta il materiale precedente nella bozza e nella versione pubblicata. Nessuna pubblicazione o modifica della versione storica.

Finestra con fine anteriore all’inizio: l’upload è rifiutato, non compare alcuna nuova riga e con date valide si salva. Il rifiuto apre però una pagina di errore fuori dall’editor, senza conservare il form per correggerlo (#1527). L’antivirus non è configurato e non viene dichiarata alcuna scansione.

Da collaudare: scanner effettivo, pubblicazione e disponibilità in frontend con finestre attive/scadute e sostituzione di file sotto gli altri ruoli, override CSS e ambiente hosting. Evidenza parziale; #1527 da correggere e ricollaudare.

## Gruppo campi Joomla e conservazione del valore

**QA-CORE-07441-NATIVE-FIELD-GROUP — Verifica parziale (CORE-10).** Su Joomla 6.2.2/JD Learn 0.74.41-dev, creato un gruppo nativo di com_fields nel contesto Corsi e un campo Area di testo con livello Registered. In un corso sintetico non pubblicato, il campo compare nel gruppo previsto nella scheda Campi aggiuntivi. Salvate due righe, la riapertura restituisce il testo identico. Disattivando soltanto il gruppo, il gruppo e il campo scompaiono dall’editor. Salvato il corso con il campo nascosto e riattivato il gruppo, il valore torna invariato, inclusa l’interruzione di riga. A fine prova il corso, il campo e il gruppo risultano non pubblicati; non modificati corsi preesistenti o versioni pubblicate. Da collaudare: gruppi con ruoli delegati e altri tipi di campo, combinazioni IT/EN, ACL in frontend, snapshot delle lezioni e ripristino delle varie entità. Il livello Registered è stato configurato, non verificato come restrizione frontend in questo caso.
