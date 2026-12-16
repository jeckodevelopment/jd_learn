# JD Learn 0.74.69-dev: materiali, quiz e consultazione

16 dicembre 2026. Joomla 6.2.2, Atum e Cassiopeia, hosting di prova effimero. Installazione pulita di `d4189d5`; SHA-256 ZIP `9ac7fbea7cbce8c2b7e88398479e2db9365c3e2eb37d1f37bb929a486b9316a8`. Aggiornamento nativo in-place con la candidata locale #1833 (`b8fd709`), SHA-256 ZIP `75f14aa6122e009022b233d1e8252ed67a8e613d99d1921f8f512e65b3f48572`. Dati, documenti e account sintetici. Nessuna modifica al core, feed pubblico o produzione.

## MAT-08: materiali, permessi e override

Caso `QA-07469-LATE-MAT08-FULL`. Riferimenti AC-100, AC-93; integrazione subordinata alla CI completa della correzione #1833.

- In V3, tramite **Extra materials**, due TXT generali e un TXT in ciascuna di due lezioni distinte. I tre filtri separano 2 / 1 / 1 record. Descrizione editoriale persistita; l'ordine generale dopo salvataggio è quello aggiornato (1 prima di 9). Il secondo file di lezione conserva la transizione Unpublished → Published; rimosso dalla bozza solo un quinto collegamento sintetico temporaneo.
- **Replace file** sostituisce il TXT da 53 B con il TXT da 56 B nella prima lezione e preserva titolo, associazione ed ID del collegamento. Il download del file del corso o della lezione resta un'azione del componente, non un URL di filesystem. Il file scaricato è byte-identico al campione. Lo storage privato locale risulta inizializzato con directory e protezioni verificate in **Component diagnostics**; non configurato alcun percorso pubblico.
- La pubblicazione richiede la conferma sulla V3/V4 e lascia inalterati i risultati di chi è iscritto a una versione precedente. Il learner nuovo in V3 vede 0%; in aula vede i due materiali del corso nell'ordine salvato e il solo materiale relativo alla lezione aperta. Al passaggio alla seconda lezione cambia il gruppo di lezione, non quello del corso. In V4 pubblicata l’ospite vede e scarica solo il nuovo campione generale esplicitamente marcato come pubblico; non vede l'altro materiale generale né quelli delle lezioni. Il campione scaricato è identico (56 B).
- Verificati i CSS documentati `#jlms-course-materials`, `#jlms-classroom-course-materials`, `#jlms-lesson-resources`, `.jlms-material`, `.jlms-material__title`, `.jlms-material__meta`, `.jlms-material__action`. Un template di prova separato carica due override Joomla nativi (`course/default.php`, `classroom/default.php`) con il layout originale e un bordo da 5 px; osservato il relativo marcatore e il bordo su scheda e aula, mantenendo gruppi, ordine e link. Cassiopeia ripristinata: marcatore assente e bordo standard da 1 px. Nessun file del componente modificato tramite template.
- Operatore Joomla nel solo gruppo Manager: concessi temporaneamente Access Administration Interface sul componente e Manage materials sulla sola categoria sintetica. In V5 bozza salva la descrizione di una lezione e la ritrova dopo reload; V3 pubblicata non offre upload. Revocato il diritto sulla categoria, la riapertura dello stesso editor come operatore è negata (403), poi ripristinate le impostazioni e bloccato l’account QA.
- Difetto #1832 sul pacchetto base: con consegna PHP disattivata, il backend offre quattro link Download file ma l'azione apre un errore Joomla. In-place con #1833, opzione No preservata: 4 righe, 0 link, avviso contestuale; su Yes: 4 link, scaricato nuovamente il TXT sostituito (56 B, identico); di nuovo No: 4 righe, 0 link, funzioni editoriali disponibili. Progressi 100% in V2, prova quiz 1/1 e 0% del learner V3 restano intatti. Non attesta scanner ClamAV operativo, proxy/CDN esterni o il caso di UX upload oltre limite #1812.

## Trasporto MVC e quiz, riscontro parziale

Caso `QA-07469-LATE-HTTP02-MVC`. Corso/module/lesson editor e pubblicazione dall'Atum nativo; due iscrizioni e completamenti con form POST, V1 invariata al 100%, V2 con testo 50% e quiz. Nel documento del quiz i task start/save/submit/state sono URL Joomla di JD Learn sullo stesso sito con formato JSON. Dal browser: start esplicito, risposta Alpha salvata, reload con 1/1 risposte compilate, conferma nativa e risultato Passed 1/1, aula al 100%. Consegna raw del TXT sia da comando editor, sia da link di lezione dell'iscritto, sia da campione esplicito dell'ospite; byte confrontati. Inventario gestione estensioni: package e 12 costituenti, nessun plugin Web Services di JD Learn, integrazioni User e Task native; task email nativo disabilitato. Non è verifica trasversale AC-104 di tutti i metodi, ruoli e task, né collaudo di autenticazione esterna.

## Consultazione senza avanzamento

Caso `QA-07469-LATE-CONSULTATION-FIRST-PUBLISH`. In un corso nuovo con modalità **Consultation only**, un modulo, due lezioni **Text · Optional**, nessun quiz e nessun prerequisito, il controllo preliminare non indica blocchi e la prima pubblicazione V1 riesce. Il secondo learner apre entrambe le lezioni; l’aula indica che avanzamento e completamento non si applicano e non offre il pulsante di completamento. Questo caso non riproduce #1763; non dimostra l'origine del problema già osservato in un altro ambiente.

## Preferenze e stato email

Caso `QA-07469-LATE-UI16-KEYBOARD`. Una voce Registered mostra titolo browser e intestazione configurati separatamente. La descrizione distingue comunicazioni facoltative e operative; il consenso non preselezionato è selezionabile e deselezionabile con Spazio. Provato a 1363 CSS px senza overflow. Nessuna conferma positiva che richieda invio, nessuna attestazione di persistenza del consenso. **Send Mail** No, 15 opzioni email per entrambi i corsi No, Scheduler disabilitato e mai eseguito, coda verificata **0**.


## EDGE-11: snapshot didattico e storia editoriale

Caso `QA-07469-LATE-EDGE11-VERSIONED-FIELDS`. Esito positivo per il perimetro 1.0.0, cumulando i passaggi seguenti con [CORE-16: prova di checkout, storico di corso e docente, aggiornamento tra 0.74.67 e 0.74.69](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_EDITORIAL_UPGRADE.md), [storico/autorità Joomla](QA_EVIDENCE_0.74.52_2026-12-14_EVENING_HISTORY_ACCESS.md) e i byte versionati sopra. AC-71/119/120/125.

- Dal contesto nativo Joomla **Lesson fields** creato il campo testuale pubblico sintetico QA timeline note. Assegnata la nota A alla prima lezione e pubblicata V5. Il nuovo iscritto vede A e passa al 50% dopo il testo; dopo modifica della copia e pubblicazione V6, lo stesso URL V5 mostra ancora A, 50%. Un secondo iscritto successivo apre V6 a 0% con nota B. Nessuna migrazione automatica; l'iscrizione V2 e il suo quiz superato restano distinti.
- La scheda pubblica del corso usa il campo editoriale corrente di **Custom fields** Joomla. Salvataggio esplicito porta il valore da uno a due senza cambiare versione e accessi. Da **Versions → Restore** torna il primo valore. Pubblicare o spubblicare la definizione nativa mostra o nasconde solo il campo decorativo sulla scheda; lo storico didattico V5 resta a 50% con nota A. Definizioni Joomla e valori didattici congelati non sono la stessa cosa.
- Da V1 con una lezione e senza quiz: **Recover as a new draft**, conferma esplicita, V7 Draft con 1 modulo e 1 lezione. V6 continua a essere pubblicata; il discente V6 vede ancora il quiz, 0% e la nota B. Il recupero non pubblica né modifica presentazione o iscrizioni. Le prove precedenti attestano anche conservazione di un'altra bozza e dell'associazione docente.
- A categoria spubblicata il corso non è fruibile (404); ripubblicando si riapre senza cambi di progressione. Da sessione Registered già in corso, impostare temporaneamente il livello didattico su Special fa rifiutare l'URL storico V5 (403); ripristinando Registered ritornano 50% e nota A. L'URL storico esibisce `noindex, nofollow`; lo stesso URL dopo il logout restituisce 401 senza il contenuto. Nessuna certificazione di indicizzazione effettiva da crawler esterno. Il caso non qualifica tutte le policy dei singoli campi custom (CORE-10).


## Permessi nativi: pubblicazione, voti e cancellazione

Caso `QA-07469-LATE-ACL01-SEPARATED`, aggiuntivo ad ACL-DET-01. In sessione Manager con Access Administration Interface ma senza delega di corso, la normale pagina di revisione del tentativo restituisce 403. Con le sole deleghe Manage enrolments e Correct assessments per la categoria di prova, legge **Submitted 1/1**. Sulla normale rotta di curriculum V7 vede lo stato Draft ma nessuna transizione disponibile; come Admin la stessa bozza offre **Execute transition**. Il Manager con Manage quizzes può leggere nel cestino una copia indipendente, ma con Delete negato non vede il comando **Delete**. L’Admin elimina soltanto la copia sintetica dal cestino; domanda originale e punteggio storico 1/1 restano. Un profilo docente pubblico associato e collegato a un Registered non espone l’email né comandi amministrativi; l’account collegato rimane nel solo gruppo Registered. Ripristinate le deleghe e bloccato l’operatore. Non esercitati separatamente tutti i task diretti della matrice AC-49; non è accettazione di ogni combinazione o operazione amministrativa avanzata.

## Preflight locale del pacchetto e delle note

Caso `QA-07469-LATE-DOC10-LOCAL-PREFLIGHT`, evidenza parziale di DOC-10: ripetute localmente le fasi di preparazione della candidata su `main` `d4189d5`. Manifest allineati per package e 12 costituenti; generati su disco ZIP, deliverable delle guide, feed Joomla di staging (client Site), changelog XML e registro candidato. ZIP interno `a379636df3d21892521dbd359249633b999c81fd57280bf68e31c825e7a3b4a8`. Il gate scarta una nota estranea al changelog e accetta il testo versionato predefinito. Verifica checksum e attestazione riuscita. Test FTPS 5/5 e pin certificato 7/7 con fixture, non trasferimenti su hosting. Stato dell’evidenza: candidate_not_approved, manual_joomla_acceptance not_asserted. Nessun workflow di pubblicazione eseguito e nessuna installazione di questo ZIP di preflight, nessuna pubblicazione di tag/ZIP/feed.


## Scheduler: scadenza quiz

Caso `QA-07469-LATE-SCHEDULER-EXPIRED-ADMIN`. Configurato **JD Learn: close expired quizzes** con sola **Manual Execution**. Quiz con finestra 60 s: il discente avvia, salva una risposta corretta e vede l’orario di termine in UTC e la conferma di salvataggio. Esce dal quiz senza invio. Prima del termine, in revisione amministrativa si osserva **#1 Open —/1**. Scaduto il tempo, eseguito il task senza riaprire il player; in amministrazione, prima di aprire il quiz lato discente, **#1 Expired 1/1**. Seconda esecuzione invariata, un solo tentativo. Il discente vede Time expired e Passed 1/1; aula al 50% per il solo quiz obbligatorio completato, senza aver completato il testo. Disabilitato il task. Non provate la configurazione cron o una perdita di rete fisica.

## Scheduler: un solo attestato

Caso `QA-07469-LATE-SCHEDULER-CERTIFICATE-BYTES`. Abilitata temporaneamente l’emissione prima di pubblicare il corso sintetico; al 100% compare un solo attestato, PDF pending. L’anteprima di recupero non include documenti ancora non generati (0); dalla normale voce **My certificates** il titolare genera e scarica il PDF. Ora il job selettivo per l’intervallo esplicito 1–1 termina Completed 1/1 sullo Scheduler manuale. Un job di rigenerazione completa per lo stesso singolo ID termina Completed 1/1; il secondo giro del worker non crea lavori né cambia i due avanzamenti. Il PDF riscaricato dal titolare è di una pagina e identico byte per byte, SHA-256 `3dc78c2db68bc663393c97b727b0a183742a7dc52a0234e202d1591258b7b5d3`; invariati codice, data di emissione e l’unico record. Task e impostazione di emissione ripristinati a disattivato. Nessuno SMTP, cron provider, guasto storage o benchmark; coda email 0.


## Aggiornamento locale verso candidata 1.0.0 non pubblicata

Caso `QA-LATE-UNRELEASED-PACKAGE-UPGRADE`, evidenza parziale di SECDEV-08, REL-03 e DOC-10. Solo istanza di prova: dal sorgente `b8fd709` si assembla localmente due volte lo stesso ZIP marcato 1.0.0, SHA-256 `d278115b9f84840002e3f287393a212aef8a2034e67b3328918a3c7616570714`; scansione ricorsiva pacchetto su 634 membri, zero finding. Non è un artefatto GitHub pubblicato. Installer Joomla aggiorna il package e le 12 estensioni, tutte riportano 1.0.0. Consegnare questa prova non autorizza alcuna release.
- Confermati dopo l’aggiornamento quiz V2 Submitted 1/1 ed esito del quiz a tempo Expired 1/1, V7 pubblicata, V5 al 50% con nota A, quattro materiali e consegna PHP disattivata, un solo attestato con stesso codice/data e PDF identico (digest sopra).
- Non eseguiti un nuovo ripristino a freddo, aggiornamento dal feed pubblico/hosting di destinazione o workflow di rilascio. Il controllo contenuti ZIP non è un audit generale, né un segnale di disponibilità commerciale.

## Catena di accesso Joomla

Caso `QA-LATE-EDGE01-ACCESS-CHAIN`: prova su 1.0.0 locale non pubblicata, cumulata con [catena, account e disponibilità](QA_EVIDENCE_0.74.41_2026-12-13.md#catena-di-accesso-categoria-antenata-account-bloccato-e-disponibilita), [prerequisiti e ammissioni](QA_EVIDENCE_0.74.69_2026-12-16_AFTERNOON_PREREQUISITES_ADMISSIONS_CONTACT.md), [ripristino e calendario](QA_EVIDENCE_0.74.52_2026-12-14_EVENING_ACCESS_CALENDAR_PRIVACY.md) e [ricollaudo #1786 alla fine didattica](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_CLASSROOM_REVIEW.md). Perimetro EDGE-01, AC-60/61; non esteso ad audit trasversale dei task, del proxy o dei provider terzi.
- Corso e categoria figlia pubblici sotto un antenato Special: il Registered con iscrizione non vede il corso nel catalogo; la normale scheda e l’aula storica restituiscono 404. Antenato Public: scheda e aula riappaiono con il 50% e nota A. Con corso pubblicabile in Smart Search nativo, la ricerca per titolo restituisce un risultato; tornando con l’antenato a Special non restituisce il risultato e il link diretto dà 404. Ripristinando Public torna un risultato, senza reindicizzazione manuale. Ripristinati antenato, categoria e accesso didattico iniziali.
- Limitare **Promotional page access** a Special nasconde la scheda (404), ma lascia aperta l’aula storica dell’iscritto al 50% con la nota originaria. In **Display in Menu → No** la voce non si vede sulla home, ma l’URL didattico autorizzato funziona. Invece un **Learning content access** Special ritorna 403 e senza sessione si ottiene 401 (prove EDGE-11 sopra). Ripristinate opzioni e gruppi. Le categorie e i menu non concedono iscrizioni né sostituiscono il controllo di lezione/prerequisiti.
- Docente sintetico collegato: Edit Own Allowed permette il proprio salvataggio. Si riapre il normale modulo, si passa a Denied nel backend mentre il form resta aperto, si usa il pulsante Save originario senza alterare pagina o richiesta: la biografia valida precedente rimane e il profilo non espone più la modifica. Ripristinato Inherited.
- Dopo il blocco dell’account titolare in Joomla, il collegamento PDF acquisito prima del blocco restituisce 401 senza documento. Sbloccato l’account e rifatto il login, torna il medesimo attestato Available. Il comportamento non attesta la revoca di copie PDF già scaricate.


## Cinque viste responsive e preferenze

Caso `QA-LATE-MOBILE-VIEWPORT-REGRESSION`, evidenza parziale UI-16 e UI-27. Template sintetico locale con iframe per un solo discente; cinque viste realmente caricate (intestazioni attese): preferenze, attestati vuoti, catalogo, scheda corso e docente. Per ognuna verifica a 320/390/768 px nominali (fino a 15 px sottratti dalla scrollbar verticale), nessuno scroll orizzontale né ID duplicato nel main del campione. A 320 px la checkbox del consenso ha etichetta nativa e focus visibile; Spazio cambia lo stato volontariamente e Tab raggiunge Request subscription. Nessuna conferma inviata o prova di persistenza, niente lettore di schermo o zoom 200%. Cassiopeia ripristinata.

## Percorso: stato, permessi misti e PDF

Caso `QA-LATE-PATHWAY-LIFECYCLE-ACL`, evidenza parziale LCM-05 e CORE-04.
- Percorso a due corsi in ordine 1 e 9: il discente al 50% e 100% nei due corsi risulta al 75% complessivo. Archiviato e poi cestinato: URL 404. La ripubblicazione diretta da Trashed è rifiutata, ma l’errore parla genericamente di campi del form: [#1835](https://github.com/jeckodevelopment/jd_learn/issues/1835). A Unpublished l’URL resta 404. Dopo la pubblicazione esplicita, ordine e 75% tornano intatti. Il percorso non compariva in Smart Search nemmeno prima: non attribuito alcun ritiro dall’indice al cambio stato. Il PDF del corso rimane byte-identico.
- Due percorsi in categorie diverse, Edit State Allowed sulla prima e Denied sulla seconda per lo stesso Manager, con accesso al componente e gestione percorsi. **Trash** dalla normale lista con selezione mista restituisce 403: entrambi ancora Published, revisioni invariate. Selezionando solo il primo, cestino e **Restore** riescono; il primo torna Unpublished, il secondo è sempre Published. Ripubblicazione separata come Admin; categorie e componente riportati a Inherited, operatore sintetico bloccato. Non esercitati tutti i task diretti, casi CSRF, ruoli e combinazioni del requisito.

## Ricollaudo in italiano

Caso `QA-LATE-ITALIAN-HELP-AND-MAIL`, evidenza parziale DOC-06, CORE-06 e MAIL-01. Language pack Joomla it-IT 6.2.2.1, lingua provata sul solo account backend. Ricontrollati aiuti del corso per formati/limite/alt della copertina, date inclusive/esclusive e differenza promozione/fruizione, materiali privati con messaggio contestuale di consegna disattivata e limite 20 MiB, Gestione tentativi quiz con riga Consegnato 1/1 e descrizione di annullamento senza email. Il modello nativo it-IT `com_jlms.course.updated` mostra **Aggiornamento significativo del corso - it-IT**, oggetto **Aggiornamento del corso: {COURSE_TITLE}** e corpo riferito al corso, ricollaudo di #1766. Nessun invio né modifica del modello. Lingua backend riportata a predefinita e pagina JD Learn inglese verificata. Non attesta tutti i campi, screen reader o trasporto SMTP.


## Gruppi Joomla senza estensione commerciale

Caso `QA-LATE-SUBSCRIPTION-BOUNDARY`. Assegnazione esplicita, fuori dal componente, di un gruppo sintetico figlio di Registered abilitato in un livello di visualizzazione Joomla dedicato. Con il corso ristretto a quel livello, lo stesso discente già iscritto a V5 riceve 403 prima dell’assegnazione. Aggiunto il gruppo dal normale gestore utenti, nella stessa sessione riapre V5, nota A e 50%. Tolto il gruppo: 403, senza profili, iscrizioni o sessioni parallele. Ripristinato il livello didattico originario e confermati ancora il 50% e la nota A. Simulata soltanto la decisione di accesso; nessuna estensione abbonamenti, vendita o addebito e nessun provider esterno.

## Limiti e ripresa del caricamento

Caso `QA-LATE-UPLOAD-WINDOW-RETRY`. Su V8 bozza, limite applicativo 1 MiB e TXT sintetico da 1.620.000 B: Joomla restituisce la pagina 413 con Return to Dashboard, il file non si registra (0 materiali), conferma [#1812](https://github.com/jeckodevelopment/jd_learn/issues/1812). Limite originale 20 MiB ripristinato. Poi, con TXT innocuo nei limiti e finestra invertita, il componente torna al form mantenendo titolo e dettagli; avviso che l’estremo finale deve seguire l’iniziale e il file va riselezionato. Nessun allegato prima della correzione. Corretto l’estremo e riselezionato il file: un solo allegato nella bozza. Consegna PHP ancora No.

## Anteprima annuncio senza invio

Caso `QA-LATE-ANNOUNCEMENT-PREVIEW`. Corso sintetico temporaneamente idoneo; **Preview announcement email** con 0 destinatari aventi consenso. L’anteprima HTML contiene il corso giusto, non contiene i segnaposto letterali della descrizione, durata, data e contatto; il collegamento Discover the course appartiene al frontend dello stesso sito, verificati #1659 e #1761 nella sola anteprima. Ripristinato il livello didattico originale. Outbox 0 e task mai eseguito; nessuna consegna reale, nessun invio o accodamento.


## Ricollaudi delle correzioni in bozza

Build Joomla locale non pubblicata marcata 1.0.0, runtime della #1833 più le patch sorgente precise delle bozze #1836 e #1837. SHA-256 ZIP `3c62a766094ba96457797b4912c768035f8bb8e1478b322e443603310cc3cc46`; non è l’artefatto CI di nessuna delle tre PR, né un’autorizzazione al merge. Scansione pacchetto: 635 membri, zero finding del controllo.

- #1836 / #1835: nel form del secondo percorso sintetico cestinato, Published è rifiutato con **To restore this pathway from Trash, first set its status to Unpublished and save**. Ripetuto in italiano sullo stesso caso: **Per ripristinare il percorso dal cestino, imposta prima lo stato su Non pubblicato e salva.** Ripristino separato Unpublished → Published riuscito. Lingua dell’account ripristinata. Nessuna transizione illegittima ammessa.
- #1837 / #1812: sullo stesso sito, al limite applicativo 1 MiB e con lo stesso TXT da 1.620.000 B, il form resta in Extra materials con avviso di riselezionare il file. Conserva titolo e descrizione e non aggiunge una riga (1 prima e 1 dopo). Dopo riselezione di un TXT di 53 B l’invio crea esattamente una nuova riga (totale 2) con quei metadati. Ripristinato il limite originale 20 MiB. Il caso non simula un 413 emesso dal web server a monte.

Coda email verificata 0, task email disabilitato e mai avviato. Nessuna release, aggiornamento del feed pubblico o modifica al core Joomla. CI completa e merge delle PR restano distinti da questi esiti nativi.
