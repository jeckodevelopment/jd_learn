# JD Learn — Collaudo Scheduler della 0.74.18-dev

**Data:** 11 dicembre 2026. Joomla 6.2.2, interfaccia inglese, installazione pulita. Candidata `b8870b68c2bbaa6df7c7eabf4391081ac03338dd`; SHA-256 del pacchetto `4095421f894e8384a687b67423f904c87b62bb9d0949436107fea78d527bff9c`. Installazione confermata da Joomla.

| Scenario | Esito | Verifica |
| --- | --- | --- |
| QA-SCHED-07418-DISCOVERY · Registrazione attività | **Superato, parziale per JOO-04** | In **System → Scheduled Tasks** è presente la voce preinstallata per l'invio della coda email, disabilitata. In **New** si vedono i quattro tipi JD Learn: email, chiusura quiz scaduti, pulizia allegati orfani e recupero attestati. |
| QA-SCHED-07418-EXPIRE-SAVE · Configurazione della scadenza quiz | **Fallito, [#1392](https://github.com/jeckodevelopment/jd_learn/issues/1392)** | Per **JD Learn: close expired quizzes**, con **Interval, Minutes** pari a **5** e stato **Disabled**, Joomla risponde **Invalid field: Interval in Minutes**. Il campo era valido prima dell'invio. Un nuovo task nativo **Global Check-in** con le stesse impostazioni è stato salvato e lasciato disabilitato. |

Nessun task eseguito. Non verificati la chiusura effettiva di un tentativo scaduto, l'invio di email, operazioni di pulizia, recupero PDF o diagnostica a seguito di esecuzione. Il collaudo di estrazione dei tipi e il difetto di configurazione non chiudono JOO-04.

## Percorsi formativi, categorie native, riservatezza e progressi

| Scenario | Esito | Verifica |
| --- | --- | --- |
| QA-PATH-07418-EDITOR · Categoria, pubblicazione e ordine | **Superato nel perimetro osservato** | Create in Joomla categorie distinte per corsi e percorsi. Salvato un percorso pubblico con due corsi pubblicati. Il corso inserito per secondo e con priorità numerica più bassa risulta primo dopo riapertura, con categoria e stato conservati. |
| QA-PATH-07418-GUEST · Lista e dettaglio come ospite | **Superato nel perimetro osservato** | La voce Joomla **Learning pathways** pubblicata mostra il percorso e la sua categoria. La lista conta un solo corso visibile. Nel dettaglio tramite URL SEF, allo step 1 c’è un segnaposto senza titolo, identificativo o link del corso riservato. Il corso pubblico mantiene il numero 2; nessun progresso personale è mostrato all'ospite. |
| QA-PATH-07418-LEARNER · Accesso registrato e aggiornamento selettivo | **Superato nel perimetro osservato** | Come studente soltanto **Registered**, entrambi i corsi compaiono nell’ordine editoriale, inizialmente **Not enrolled**. È possibile iscriversi al corso allo step 2 e completarlo senza aver iniziato lo step 1. Dopo il ritorno al dettaglio, solo lo step 2 mostra **Completed** con **100%**. |
| QA-PATH-07418-PUBLICATION · Ritiro e ripubblicazione | **Superato nel perimetro osservato** | **Unpublish** rimuove il percorso dalla lista, che mostra lo stato vuoto. **Publish** lo ripristina; ordine, associazioni e stati didattici osservati ritornano invariati. |

Non eseguiti: copertina, filtri e paginazione con molti record, categoria con ACL propria, endpoint del percorso non pubblicato, URL non SEF, secondo discente, sospensione e archivio corsi, IT e test responsive/accessibilità. L'ordine editoriale non è un vincolo didattico; la percentuale osservata appartiene al singolo corso, non al percorso intero.

## Quiz valutato e banca domande

| Scenario | Esito | Verifica |
| --- | --- | --- |
| QA-QUIZ-07418-BANK · Creazione, categoria e duplicazione in banca domande | **Superato nel perimetro osservato** | Categoria Joomla dedicata; domanda a scelta singola con due opzioni e spiegazione, pubblicata e ritrovata in elenco. Duplicate crea un record distinto in bozza senza mutare l’originale collegato al quiz. Cancellazione non eseguita. |
| QA-QUIZ-07418-PUBLICATION · Pubblicazione di un quiz in una nuova versione del programma | **Superato nel perimetro osservato** | Quiz obbligatorio con introduzione e revisione v1 della domanda. La versione di lavoro passa da V2 Draft a V2 Published previa schermata di impatto e conferma; il nuovo iscritto apre la versione con il quiz. Non verificata la conservazione di tentativi di iscritti preesistenti in questo caso. |
| QA-QUIZ-07418-SAVE-RESUME · Salvataggio confermato, ricarica e tentativo invariato | **Superato nel perimetro osservato** | La pagina introduttiva mostra 0/3 senza consumare un tentativo. Dopo Start a new attempt appare 1/3; Save answers conferma il salvataggio. La ricarica ripristina la risposta nello stesso tentativo e conserva lo stesso istante di scadenza UTC. Non provati errore di rete o cambio di fuso. |
| QA-QUIZ-07418-FAIL · Risposta errata, feedback differito e progresso non concluso | **Superato nel perimetro osservato** | Il primo tentativo dà Not passed: 0/1, feedback non disponibile e un nuovo tentativo è consentito. Tornando all’aula, il progresso resta al 50%. |
| QA-QUIZ-07418-TIMED-PASS · Chiusura a scadenza e feedback dopo il superamento | **Superato nel perimetro osservato** | Secondo tentativo: salvata la risposta corretta. Senza consegna manuale, alla scadenza risulta superato con 1/1; la correzione è disponibile e il corso arriva al 100%. Prova con la pagina aperta; non attesta l’elaborazione del task Scheduler. |

Non eseguiti: cancellazione della domanda, tentativi simultanei, perdita di rete o accesso, cambio di fuso, limite esaurito, proroga, scadenza con browser chiuso o lavoro dello Scheduler.

## Accettazione CAT-03 nel perimetro 1.0.0

| Criterio inventario | Esito manuale | Evidenza |
| --- | --- | --- |
| ordered | Superato | In backend due corsi salvati e riaperti in ordine editoriale; lo stesso ordine è mantenuto sul frontend. |
| progress | Superato | Nessuna iscrizione automatica. Con un solo corso completato e l'altro non iscritto non compare un 100% del percorso. Con due iscrizioni al 100%, l'aggregato mostra 100%; con un secondo utente Registered partito senza storico e poi iscritto ai due corsi al 50% e 0%, mostra 25%. Ogni corso conserva il proprio progresso. |
| visibility | Superato | Ospite: il corso fuori livello non espone titolo, identificativo o link; il corso visibile rimane allo step 2. Registered: entrambi visibili; nessun accesso o iscrizione aggiunti dal percorso. |
| frontend | Superato | Catalogo e scheda tramite voce nativa e URL SEF; lo stato vuoto compare dopo ritiro e i dati ritornano dopo ripubblicazione. |

Tutti i quattro criteri CAT-03 previsti per la 1.0.0 risultano superati; il controllo sul denominatore del percorso riguarda la parte percorso di AC-79. Sblocco sequenziale fra corsi e attestato di percorso sono fuori dal perimetro 1.0.0. Non si estende il risultato a responsive, ACL di categoria, cambio lingua, routing non SEF, né alla parte di AC-79 sul rilascio futuro delle lezioni, coperti da requisiti distinti.

## Iscrizione: sospensione e riattivazione

| Scenario | Esito | Verifica |
| --- | --- | --- |
| QA-ENROL-07418-STALE · Anteprima obsoleta | **Superato nel perimetro osservato** | Dopo l'apertura dell’anteprima di sospensione, lo studente ha ripreso l’aula. La conferma della vecchia anteprima è respinta con 409; nel registro l'iscrizione resta **Active**, completata al 100%. |
| QA-ENROL-07418-STATE · Sospensione e ripristino | **Superato nel perimetro osservato** | Una nuova anteprima consente la sospensione. La scheda non offre **Review** e l’URL diretto dell’aula restituisce 403. Il risultato del quiz del secondo corso rimane disponibile. Dopo riattivazione l’aula torna accessibile al 100% con data di completamento invariata. Lo storico amministrativo registra le due transizioni. |

Non eseguiti: sospensione con quiz aperto, scadenze o cambi di gruppo, duplicazione delle notifiche, operatore con privilegi limitati, nuova ammissione e migrazione didattica.

## QUI-02: esiti aggiuntivi di revisione ed eliminazione

La copia indipendente parte non pubblicata. Il form respinge la copia senza risposta corretta con HTTP 422 e non modifica il dato salvato; una modifica valida crea una nuova revisione. Nel cestino, la copia può essere ripristinata in bozza ed eliminata definitivamente dopo nuova cestinazione. La domanda in uso può essere cestinata e ripristinata, ma l’azione **Delete** è disabilitata. Dopo modifica e cestinazione dell’originale, un tentativo già concluso mostra ancora il testo, la spiegazione e il punteggio della revisione originaria. Al termine è stata ripubblicata la domanda in uso.

**Resta da provare:** azione di eliminazione con operatore amministrativo dotato di accesso alla banca ma privo di `core.delete`. In inglese due etichette del cestino mostrano chiavi non tradotte: [#1395](https://github.com/jeckodevelopment/jd_learn/issues/1395). QUI-02 resta parziale.

## Accettazione ISC-08 nel perimetro 1.0.0

| Criterio inventario | Esito manuale | Evidenza |
| --- | --- | --- |
| single_access | Superato | Un solo livello Joomla **Registered** governa l'accesso didattico, separato dalla scheda pubblica. L'ospite vede **Sign in to start** ma non entra nell'aula; l’account Registered può iscriversi esplicitamente. |
| lesson_scope | Superato | L’anteprima è abilitata per la versione e per una sola lezione testuale: ospite e utente Registered non iscritto vedono esclusivamente l’anteprima in sola lettura; elenco iscrizioni vuoto e nessuna azione didattica. Dopo iscrizione l’aula parte da 0%. Una seconda lezione obbligatoria con apertura un giorno dopo l’iscrizione resta bloccata. Completata la prima, il registro mostra **In progress · 50%**, senza completamento anticipato. L’URL dell’aula, riaperto da ospite, risponde 401. |
| mixed_pathways | Superato | Nel percorso ad accesso misto già collaudato, l’ospite vede un segnaposto senza titolo o link del corso riservato. L’utente Registered vede i corsi consentiti, ma l'associazione al percorso non lo iscrive né concede ulteriore accesso. |

Esiti AC-60/79 applicati al perimetro di ISC-08. Nessuna prova di rilascio temporale oltre il primo giorno, riapertura di finestre o accesso a materiali di altri provider. Il denominatore con lezione futura costituisce un’evidenza puntuale anche per PRO-02, non una sua accettazione integrale.

## QUI-02: esecuzione del caso ACL con operatore limitato

L’amministratore vede **Delete** attivo per una domanda di prova non collegata, già nel cestino. Per un gruppo dedicato sotto **Manager** sono impostati **Access Administration Interface: Allowed**, **Manage quizzes: Allowed** e **Delete: Denied**. Dopo il salvataggio, i primi due valori restano visualizzati come **Allowed**, ma il permesso effettivo è **Not Allowed (Locked)**. L’utente sintetico è autenticato nel backend sotto la propria identità; l’apertura di **Question bank** restituisce **403**, prima di raggiungere la riga della domanda.

Il caso ACL è **bloccato** ([#1397](https://github.com/jeckodevelopment/jd_learn/issues/1397)), non superato: non è stato possibile verificare un ruolo che entri in banca senza diritto di eliminazione. Non sono state tentate richieste non esposte dall’interfaccia. La sessione amministratore è stata ripristinata.

## Accettazione PRO-02 nel perimetro 1.0.0

| Criterio inventario | Esito manuale | Evidenza |
| --- | --- | --- |
| required_denominator | Superato | La V1 ha due lezioni obbligatorie. Una completata e l'altra con apertura futura danno 50%. Un secondo iscritto in V2 ha lo stesso 50%; dopo migrazione esplicita, in V3 rimane al 50% con la lettura facoltativa aggiunta. Completare anche la facoltativa non cambia la percentuale. Il discente rimasto in V1 non vede la lettura facoltativa della nuova versione. |
| no_early_100 | Superato | Con una obbligatoria ancora bloccata il corso resta a 50% e non ha data di completamento. Nel corso con quiz obbligatorio la prima consegna insufficiente non produce 100%; quando il quiz viene effettivamente superato, aula e registro conservano il 100%. |
| no_empty_certificate | Superato | Una fixture con una lezione facoltativa e zero obbligatorie non si pubblica in modalità didattica. Passando a **Consultation only**, si pubblica anche con l'opzione attestati per corso **Yes**. L'utente apre il contenuto, ma il frontend non mostra progresso o azione di completamento, il registro iscrizioni non riporta data di completamento e la ricerca del corso nel registro attestati dà **No Matching Results**. |

Il collaudo circoscrive PRO-02 al denominatore e alle condizioni sopra. Non prova reportistica REP-04, scenari di upgrade o tutte le condizioni di emissione dei certificati. Valore globale attestati non modificato.

## Migrazione esplicita senza quiz

**QA-ENROL-07418-MIGRATE — superato nel perimetro osservato.** Per una sola iscrizione sintetica, da V2 a V3, la mappatura è inizialmente vuota; selezionata l'equivalenza sulla lezione testuale già completata, **Refresh preview** indica un unico completamento da trasferire. Dopo motivazione e conferma, il registro conserva la V2 come **Migrated** al 50% e mostra la nuova V3 **Active** al 50%; il discente torna nell'aula della V3 con la nuova lettura facoltativa disponibile. L'altra iscrizione del corso resta in V1. Il Registro azioni utente di Joomla riporta l’operatore, l’iscrizione di origine e quella nuova, la versione di destinazione e un completamento trasferito. Non provati tentativi aperti, anteprima di migrazione non aggiornata, replay, notifiche o operatore senza autorizzazione.

## Accettazione ISC-05 nel perimetro 1.0.0

| Criterio inventario | Esito manuale | Evidenza |
| --- | --- | --- |
| reactivation | Superato | Nell’iscrizione sospesa, l’azione amministrativa **Confirm reactivation** riapre l’accesso e registra la transizione. In una seconda prova, la rimozione del gruppo dal livello Joomla blocca la stessa aula con 403 nella sessione studente già aperta; il ripristino del gruppo riapre il medesimo URL senza un nuovo login. |
| existing_progress | Superato | Sospensione e riattivazione lasciano invariato il 100% e la data di completamento. Nella prova di revoca e ripristino Joomla, il 50% e le lezioni già completate restano invariati al ritorno in aula. |
| new_edition | Superato | Il ripristino del gruppo mantiene la stessa iscrizione attiva e la stessa edizione V3. L’edizione precedente V2 rimane nello storico come **Migrated** al 50%, prodotta dalla distinta procedura amministrativa con anteprima e mappatura. |

Eseguito **AC-26** con backend amministrativo e frontend studente in sessioni parallele, su un gruppo/livello dedicati e un solo discente sintetico. Al termine sono stati ripristinati il livello **Registered** del corso e la composizione originaria dei gruppi del discente. La revoca durante video, quiz e download protetti non è stata provata: l’evidenza relativa a ISC-07 resta parziale.

## Accettazione PRO-01 nel perimetro 1.0.0

| Criterio inventario | Esito manuale | Evidenza |
| --- | --- | --- |
| lesson_states | Superato | Con una nuova iscrizione, l'aula mostra la lezione di testo aperta **In progress** senza credito (0%) e il quiz ancora **Not started**. **Mark lesson as completed** porta il testo a **Completed** e la percentuale al 50%, senza alterare la seconda attività. |
| quiz_states | Superato | Aprire la pagina del quiz non consuma tentativi (0/3). Avvio e consegna errata producono un tentativo **Submitted · 0/1**: tornando in aula, il quiz resta **In progress**, il testo **Completed**, il corso al 50%. Un secondo tentativo concluso correttamente mostra **Passed: 1/1** e conserva entrambe le consegne nello storico. Dopo ricarica, entrambe le attività risultano **Completed** e il progresso è 100%. |

Confermati gli stati didattici core e la separazione da tentativi ed esiti. La prova non attesta l’intero scenario trasversale AC-89 su audio, PDF e allegati, le funzionalità avanzate dei compiti o invii email.

## Accettazione UI-19 nel perimetro 1.0.0

| Criterio inventario | Esito manuale | Evidenza |
| --- | --- | --- |
| visual_01 | Superato | La scheda mostra titolo, categoria, ritorno al catalogo, introduzione salvata e copertina locale caricata con testo alternativo. La copertina è resa intera con `object-fit: contain`. |
| visual_02 | Superato | Le due schede sono impilate in verticale, nell’ordine configurato. Il discente vede **Review** per il corso completato e **Explore the course** per quello a cui non è iscritto. L’ospite conserva la posizione 1 senza titolo o link del corso riservato; la seconda scheda pubblica è ancora disponibile. |
| visual_03 | Superato | Il discente vede il 100% del singolo corso completato senza un 100% aggregato se non è iscritto all’altro. Nessun progresso personale in vista ospite. Il precedente collaudo CAT-03 sulla stessa candidata conferma l’aggregato al 25% con 50% e 0%, e al 100% con entrambi completati. La pagina distingue esplicitamente l’ordine editoriale dai prerequisiti; il primo corso è stato fruito senza iscriversi all’altro. |

Non estendere il risultato alle griglie del catalogo, agli altri layout o a tutte le risoluzioni.

## Verifiche parziali: area didattica, preferenze e catalogo percorsi

| Requisito | Scenario | Esito osservato e limiti |
| --- | --- | --- |
| UI-14 | QA-UI-07418-COURSE-FILTERS | **Superato nel perimetro osservato.** Il filtro In progress non mostra il corso completato e propone il catalogo. Con Completed, il corso riappare con 100% e Review. Non verificati ordinamento a più righe, paginazione, attestati, vista con accesso revocato o adattamento a più viewport. |
| UI-16 | QA-UI-07418-PREFERENCES-READ | **Superato nel perimetro osservato.** La pagina usa il titolo della voce di menu. Un solo controllo etichettato espone gli annunci come facoltativi e separati dagli avvisi operativi. Spuntare e ricaricare senza usare Request subscription non salva il consenso. Con il controllo non selezionato, il browser blocca la richiesta e indica il campo da selezionare. Il flusso di conferma via email non è stato attivato. |
| UI-18 | QA-UI-07418-PATHWAY-EMPTY | **Superato nel perimetro osservato.** Titolo dalla voce di menu, copertina locale, categoria, sintesi e un corso visibile su due per l’ospite. Il link apre la scheda. Ritirando l’unica fixture, No learning pathways are available; dopo ripubblicazione la scheda torna accessibile. Non verificata la griglia alle tre larghezze. |

## Provider video: attivazione nativa

**QA-PVD-07418-NATIVE-TOGGLES — esito parziale PVD-01.** Nella lista nativa **System → Plugins** sono presenti YouTube, Vimeo, Cloudflare Stream e HTML5, tutti nel gruppo `jlmsvideo`; **Extensions: Manage** li elenca come estensioni 0.74.18 dello stesso pacchetto. Per ciascuno, attivato singolarmente, **Component diagnostics** passa da **Disabled** a **Playback not yet available**, con il provider registrato ma senza prerequisiti locali; gli altri restano disabilitati. Disattivati dopo il controllo, tutti e quattro tornano **Disabled**. Nessuna credenziale o configurazione di produzione usata; riproduzione, aggiornamento conservativo e quinto provider non verificati.

## Struttura didattica: copia, riordino e cicli

**QA-DAT-07418-STRUCTURE-ISOLATION — esito parziale DAT-02.** Da un corso pubblicato con iscrizioni e quiz già svolti è stata creata una bozza autonoma. Il corso, la versione, il modulo e le due attività hanno nuovi identificativi. Il registro della copia non contiene iscrizioni; l’originale conserva le righe attive e i progressi. Nella bozza, il riordino porta il quiz sopra il testo e poi ripristina l’ordine originario senza perdere attività dopo ricarica. Una dipendenza del quiz dal testo rimane selezionata dopo salvataggio; aggiungere l’inversa mostra **Prerequisites cannot contain cycles**. Duplicare la singola lezione e poi il modulo crea due moduli e sei attività con identificativi distinti, inclusa la copia del quiz.

La bozza non è stata pubblicata. Non verificati eventuali privilegi espliciti del corso sorgente, copia di attestati esistenti, tentativi interrogabili nella bozza o tutti i casi di valori limite e appartenenza fra versioni (AC-80/AC-96).

## Accettazione UI-12 nel perimetro 1.0.0

| Criterio inventario | Esito manuale | Evidenza |
| --- | --- | --- |
| visual_01 | Superato | Anteprima testuale con titolo della lezione, riferimento al corso, avviso neutro di sola lettura e profilo docente pubblico. Il collegamento apre profilo e biografia. Senza una durata della lezione, la pagina non la inventa. |
| visual_02 | Superato | Il testo autorizzato è visibile col corpo lezione condiviso. La pagina non introduce player, iframe o controlli del consenso per provider in questo tipo di anteprima; nessun contenuto audio/video reso pubblico. |
| visual_03 | Superato | Al discente non iscritto e all’ospite compare solo l’allegato della lezione autorizzato esplicitamente. Quello riservato resta assente; un altro allegato pubblico di corso compare soltanto nella scheda del corso. Il download ospite del file autorizzato riesce con consegna PHP abilitata. Non compaiono form, tracciamento visuale o azioni di completamento. Il registro resta vuoto e il collegamento di ritorno apre la scheda. |

Collaudo su corso sintetico, con verifica dell’errore di configurazione 503 a consegna PHP disabilitata e successiva prova positiva. L’impostazione iniziale è stata ripristinata. Non attesta riproduzione pubblica di audio/video o tutti gli scenari dei proxy di produzione.

## Materiali riservati: download e progresso

| Scenario | Requisiti | Esito osservato e limiti |
| --- | --- | --- |
| QA-MAT-07418-PROTECTED-DELIVERY | MAT-04, MAT-05, ISC-07 | **Superato nel perimetro osservato.** Con consegna PHP attiva, il file riservato della lezione è scaricabile per l’iscritto. Lo stesso link, dopo logout, dà 401. Nella stessa sessione autenticata, sospensione del solo discente: 403; riattivazione: lo stesso link scarica di nuovo, senza nuovo login. Ripristinata la configurazione PHP iniziale. Non copre Range, intestazioni, file grandi, tutte le combinazioni di prerequisiti, né revoca in video o quiz. |
| QA-MAT-07418-NO-IMPLICIT-CREDIT | MAT-07 | **Superato nel perimetro osservato.** I download del materiale della lezione non cambiano la percentuale, 0% anche dopo ricarica. Solo Mark lesson as completed porta al 50%; l’altra lezione obbligatoria ancora non disponibile resta bloccata. Non provati comportamento della lezione di tipo documento e retention dei log. |


## Accettazione PBASE-01 nel perimetro 1.0.0

| Criterio inventario | Esito manuale e riscontro sul pacchetto |
| --- | --- |
| criterion_01 | Ricostruito lo ZIP base della candidata esatta: SHA-256 identico a quello registrato per l’installazione pulita. |
| criterion_02 | Manifest e archivio contengono componente, YouTube, Vimeo, Cloudflare Stream e HTML5 locale, come estensioni 0.74.18. |
| criterion_03 | Le quattro estensioni compaiono separatamente nel gestore nativo Joomla sotto lo stesso pacchetto installato. Nessun download o installazione separata dei plugin. |
| criterion_04 | In **Extensions: Manage** sono presenti componente, pacchetto e tutti e quattro i plugin video in versione 0.74.18. |
| criterion_05 | Tutti i provider partono disabilitati. Nei manifest il playback parte spento; non ci sono valori iniziali per token, account, dominio o profilo di storage. La configurazione Joomla del provider esterno è vuota e la diagnostica non dichiara playback disponibile alla sola attivazione. Il pacchetto non aggiunge corsi, percorsi o lezioni dimostrativi. |

Coperto AC-109 (un solo ZIP, nessuna attivazione o esposizione automatica). Upgrade, riproduzione effettiva dei provider e provider aggiuntivi restano distinti.


## Accettazione STA-01 nel perimetro 1.0.0

| Criterio inventario | Esito manuale |
| --- | --- |
| uniform_time | L’istante della scadenza del tentativo resta identico dopo salvataggio, ricarica e cambi del fuso del discente. Anche le date del calendario del corso mostrano il rispettivo offset. |
| server_clock | Dopo aver salvato una risposta, il discente lascia la pagina del quiz prima della scadenza, senza consegnare. Rientrando dopo l’istante UTC stabilito, ritrova lo stesso tentativo **Expired · 1/1**: nessun azzeramento del timer o nuovo tentativo, valutata la risposta già salvata. |
| timezone_display | Scadenza del quiz indicata esplicitamente in UTC; il calendario indica il fuso del corso e l’offset delle date. Verifica sulla UI inglese. |
| dst | Cambio del profilo Joomla a Tokyo con tentativo aperto: scadenza e risposta invariate. Dopo la scadenza, cambio del profilo a New York: esito e scadenza restano identici e non ricompare l’azione di consegna. Ripristinato il fuso predefinito. |

La prova manuale copre AC-06 con uscita dalla pagina e rientro e la parte di AC-51 relativa al timer. Non attesta una transizione reale all’ora legale, l’esecuzione dello Scheduler né i rami separati di revoca o proroga.


## Accettazione EDGE-02 nel perimetro 1.0.0

| Criterio inventario | Riscontro manuale |
| --- | --- |
| criterion_01 | Verificate sia l’anteprima pubblica sia la fruizione in modalità di sola consultazione, distinte dall’iscrizione didattica tracciata. |
| criterion_02 | La lezione di testo e quella documento, esplicitamente marcate in un programma con anteprime abilitate, presentano **Open preview**. Le altre lezioni pubblicate non lo mostrano. Il salvataggio di audio e video marcati come anteprima è respinto; il quiz non offre quel controllo. |
| criterion_03 | Ospite e utente registrato ma non iscritto vedono l’anteprima in sola lettura, senza azioni didattiche, tentativi o attestati; l’accesso didattico richiede un’iscrizione esplicita. |
| criterion_04 | Per il documento, l’anteprima presenta solo l’allegato esplicitamente pubblico. Il documento didattico riservato resta assente dall’anteprima e viene mostrato in aula dopo iscrizione. L’evidenza UI-12 conferma anche la separazione fra file della lezione e file pubblico del corso. |
| criterion_05 | Dopo le visite in anteprima, la successiva iscrizione esplicita parte da 0%; il documento non viene completato né dalla visita né dal download. |
| criterion_06 | Nella prova PRO-02, la modalità dichiarata **Consultation only** con zero attività obbligatorie consente la lettura; non mostra progresso o azioni di completamento, né emette attestati. |
| criterion_07 | Nella prova PRO-02, lo stesso corso senza attività obbligatorie non viene pubblicato in modalità didattica ordinaria. |

Coperto AC-78 per le anteprime testo/documento e la consultazione core. Il rilascio temporale dei materiali e le autorizzazioni per i download riservati in tutti gli scenari sono trattati separatamente.

## Documento obbligatorio e conferma esplicita

**QA-MAT-07418-REQUIRED-DOCUMENT — esito parziale MAT-07.** La lezione documento con il solo allegato pubblico di anteprima non supera la verifica di pubblicazione. Dopo aver aggiunto un documento didattico riservato e pronto, la versione è pubblicata. Il nuovo iscritto scarica il file riservato in aula senza variazione dal suo 0%; **Mark lesson as completed** porta il progresso al 33% (una obbligatoria su tre). La consegna PHP è stata attivata solo per il collaudo, poi ripristinata. Restano distinti conservazione e controlli dei log del titolare e del web server.


## Accettazione STU-04 nel perimetro 1.0.0

| Criterio inventario | Riscontro manuale |
| --- | --- |
| sequencing | Collaudate la modalità libera nelle prove precedenti e la modalità **Sequential** nella nuova versione. Il documento con dipendenza dalla prima lezione è bloccato allo 0% e si apre al 33% dopo la conferma della prima obbligatoria. L’editor propone l’obbligatoria precedente al momento della creazione. |
| optional | Una facoltativa collocata prima del documento resta non completata e non impedisce l’apertura del documento. Un’altra facoltativa con dipendenza esplicita dal documento resta bloccata al 33% e diventa disponibile al 66%. Completarla non modifica la percentuale. |
| availability_dates | La terza obbligatoria, differita di un giorno, non espone un collegamento anticipato, mostra la data di rilascio e mantiene il denominatore a tre. La bozza con chiusura della lezione precedente alla finestra del corso non è pubblicabile; rimosso il limite errato, la nuova versione è pubblicata. Il ciclo tra attività è già stato rifiutato nella prova DAT-02. |

Collaudati il blocco prima dell’apertura, il calcolo della data e l’impossibilità di una pubblicazione irraggiungibile (AC-43 e parte didattica di AC-79); non atteso il giorno successivo. La modalità sequenziale aggiunge inoltre l’attesa delle attività obbligatorie precedenti, anche quando una lezione ha già un prerequisito esplicito soddisfatto: rilevato nella versione precedente, da riconciliare separatamente con EDGE-03. I gruppi originali dell’account sintetico sono stati ripristinati.

## Sequenza: dipendenze dichiarate e blocco aggiuntivo

**QA-EDGE-07418-SEQUENCE-DIVERGENCE — divergenza da chiarire (EDGE-03).** Una lettura facoltativa in modalità sequenziale dichiara come prerequisito il documento già completato. Rimane tuttavia bloccata se preceduta da un’obbligatoria futura non indicata tra le dipendenze esplicite; spostata prima dell’obbligatoria futura, la stessa regola esplicita porta allo sblocco atteso. L’interfaccia descrive il controllo sulle precedenti obbligatorie, la specifica parla di dipendenze dichiarate. Il caso non viene promosso come collaudo superato per EDGE-03.

## Disponibilità corso e coerenza delle azioni

| Scenario | Requisiti | Esito osservato e limiti |
| --- | --- | --- |
| QA-EDGE-07418-COURSE-OPERATIONS | EDGE-09 | **Superato nel perimetro osservato.** Chiudere le ammissioni richiede motivo e conferma; gli iscritti mantengono l’aula e il progresso. Il backend respinge nuove iscrizioni senza creare righe. Sospendere la didattica è distinto: scheda pubblica ancora visibile, aula già aperta respinta con 403. Alla riattivazione l’iscritto ritrova il 100% senza nuovo login; ripristinate le impostazioni. Non attesta archiviazione, cestino e dipendenze esterne. |
| QA-EDGE-07418-CLOSED-ADMISSION-CTA | CAT-02, UI-10 | **Fallito.** Utente Registered non iscritto vede ancora Enroll and start. L’azione restituisce pagina Joomla 409 New admissions are closed for this course. Il registro conserva le due righe precedenti e non aggiunge una nuova iscrizione. Atteso: scheda visibile ma CTA coerente con le ammissioni chiuse. |
| QA-UI-07418-SUSPENDED-REVIEW-CTA | UI-14 | **Fallito.** Lo storico conserva il 100%, ma in My courses la riga mostra Classroom available e Review. Seguendo Review si ottiene 403 Learning delivery is suspended for this course. La scheda pubblica mostra invece correttamente l’aula indisponibile. Atteso: storico conservato senza azione non utilizzabile. |


## Accettazione UI-17 nel perimetro 1.0.0

| Criterio inventario | Riscontro manuale |
| --- | --- |
| visual_01 | La pagina pre-quiz espone condizioni, durata e numero reale di tentativi; aprirla non consuma un tentativo. Il tentativo avviato si riapre senza incrementare il contatore. |
| visual_02 | Le risposte sono radio native con etichette leggibili, selezionabili anche da tastiera; navigazione e riepilogo indicano risposta mancante o presente. Si mostra la scadenza UTC fornita dal server, non azzerata su ricarica. |
| visual_03 | In prova standard, salvataggio con conferma e consegna esplicita. Durante sospensione, modificare una risposta dalla pagina già aperta non ottiene conferma del server; anche tentando la consegna, alla riattivazione il tentativo è lo stesso e mantiene risposta salvata e scadenza originaria. |
| visual_04 | Prima del feedback autorizzato l’esito insufficiente non svela la correzione. A tentativo concluso e feedback autorizzato, vengono resi esito, punti e correzione; testo, indicatore di stato e icona non affidano il risultato al solo colore. Lo storico mostra i tre tentativi con stati e punteggi distinti. |

Il collaudo usa il quiz valutato a scelta singola previsto dalla fixture. Non implica nuovi tipi di domanda, collaudo di tutti i browser o invio di notifiche.

## Quiz aperto durante la sospensione dell’erogazione

**QA-EDGE-07418-OPEN-QUIZ-PAUSE — superato nel perimetro osservato.** Con il quiz già aperto, la sospensione dell’erogazione respinge la modifica dalla pagina già aperta; non si perde la risposta già salvata. Primo ripristino prima del termine: stesso tentativo e scadenza UTC. Seconda sospensione fino oltre la scadenza: dopo ripristino il tentativo è Expired, 1/1 sull’ultima risposta confermata. I tentativi precedenti restano nello storico. Non provati tentativi senza timer, revoca del gruppo Joomla durante video o combinazioni con terze parti.

## Ciclo di vita e assegnazioni docente

| Scenario | Requisiti | Esito osservato e limiti |
| --- | --- | --- |
| QA-LCM-07418-TEACHER-REFERENCES | LCM-04 | **Superato nel perimetro osservato.** Il profilo assegnato, cestinato, non è più visibile sul frontend. La cancellazione è rifiutata con due corsi collegati e nuovamente rifiutata con zero assegnazioni correnti dopo sostituzione temporanea, mantenendo le versioni storiche. Dopo Restore il profilo resta non pubblicato e non raggiungibile; con Publish riappaiono le stesse due associazioni. Un altro profilo sintetico senza dipendenze viene eliminato dal cestino. Nessun account Joomla eliminato; audit delle estensioni esterne e ruoli limitati non attestato. |
| QA-TEACHER-07418-LAST-ASSIGNMENT | CORE-20 | **Fallito.** In una scheda con un solo docente, Remove item toglie la selezione sul form. Save & Close conferma Course saved. Riaprendo, il medesimo docente è ancora selezionato. Sostituire con un altro docente e salvare funziona. Ripristinate entrambe le assegnazioni originali. |

## Smart Search Joomla: indice e prima pubblicazione

| Scenario | Requisito | Esito osservato e limiti |
| --- | --- | --- |
| QA-CORE-07418-FINDER-ACCESS | CORE-14 | **Superato nel perimetro osservato.** Dopo aver svuotato la data iniziale, il corso pubblico compare con titolo e descrizione e il link apre la scheda come ospite. Impostando Learning content access su Registered, sparisce dall’indice e dalla ricerca ospite; tornando a Public ricompare. La ricerca conferma la stessa rimozione e il ripristino dopo la sospensione e ripubblicazione della categoria. Rimossa soltanto la riga sintetica dall’indice, l’indicizzatore Joomla la ricrea. Il corso rimane ricercabile dopo il passaggio da All a English; l’isolamento fra due lingue non è stato provato. |
| QA-CORE-07418-FINDER-FIRST-PUBLICATION | CORE-14 | **Fallito.** Un corso con catalogo e contenuto pubblici, categoria pubblicata e senza date inserite riceve un valore Publication starts alla prima pubblicazione. Non compare nell’indice anche dopo l’indicizzazione nativa. Svuotando il valore e salvando, compare nell’indice e nella ricerca ospite. Atteso: la pubblicazione immediata di una scheda interamente pubblica deve renderla ricercabile, senza inserimento di date da parte dell’operatore. Non si propone di includere indiscriminatamente corsi con finestre future o scadute. |

## Workflow e cronologia editoriale

| Scenario | Requisito | Esito osservato e limiti |
| --- | --- | --- |
| QA-CORE-07418-EDITORIAL-REVIEW | CORE-15 | **Superato nel perimetro osservato.** Una copia di lavoro passa da Draft a In review. Non espone i controlli di modifica; anche un editor lezione già aperto non salva dopo il cambio di stato: Check the submitted values, titolo precedente invariato. Return to draft consente nuovamente di aprire l’editor. Approve and publish apre il confronto tra V1 e V2 (una lezione modificata) e richiede conferma esplicita; dopo conferma risulta Published. Non provati distinti ruoli editoriali o workflow di percorsi e docenti. |
| QA-AUT-07418-HISTORY-RESTORE | AUT-04 | **Fallito.** Un cambio del titolo promozionale aggiorna la scheda pubblicata senza toccare la versione didattica. Versions registra la nota e Compare mostra i due titoli. Con la sola versione precedente selezionata, Restore restituisce la pagina Joomla 500 Layout default not found. Riaprendo l’editor e la ricerca ospite, il titolo modificato permane e il corso è ancora pubblicato. Il confronto è riuscito, il ripristino non è dimostrato e non viene segnato superato. |

## Singola categoria: sezioni e visibilità

| Scenario | Requisito | Esito osservato e limiti |
| --- | --- | --- |
| QA-UI-07418-CATEGORY-SECTIONS | UI-21 | **Superato nel perimetro osservato.** Nel template standard, la voce Course category mostra il titolo della categoria, la descrizione solo quando presente, la sottocategoria e la card del corso. Disattivare alternativamente Show subcategories e Show courses nasconde solo la sezione scelta. Aprendo una sottocategoria vuota compare No categories or courses are available in this section. Impostando la sottocategoria su Registered, sparisce per l’ospite senza rimuovere i corsi pubblici della categoria padre. Cover, più pagine, secondo template e altre viewport non attestati. |

## Ciclo di vita del corso: archivio e cestino

| Scenario | Requisito | Esito osservato e limiti |
| --- | --- | --- |
| QA-LCM-07418-COURSE-ARCHIVE | LCM-01 | **Superato nel perimetro osservato.** Dopo Archive course, la scheda e il collegamento già aperto dell’aula restituiscono 404. Restore course ripristina la scheda pubblica ma l’aula resta sospesa e dà 403; anche le ammissioni restano chiuse. Nel registro persistono versione, edizione, due iscrizioni e il completamento al 100%. Solo Resume course, con motivazione e conferma, riapre l’aula dello stesso discente con progresso invariato; Open admissions è un’operazione distinta. Non provati attestati esistenti, ruoli ridotti o una scheda video già aperta. |
| QA-LCM-07418-COURSE-TRASH | LCM-02 | **Superato nel perimetro osservato.** La toolbar Trash toglie il corso sintetico dall’elenco ordinario e il suo URL aula dà 404. Il filtro Trashed mostra l’elemento. Review permanent deletion impact elenca fra l’altro due iscrizioni e un collegamento da un percorso; vieta la cancellazione senza renderne disponibile la conferma. La toolbar di ripristino lo riporta nella lista normale come Unpublished. Nell’iscrizione preesistente rimangono versione ed esito Completed · 100%; l’aula non si riapre. Non provati utenti con permessi ridotti, selezioni massive miste o cancellazione di un corso privo di dipendenze. |
| QA-LCM-07418-COURSE-RESTORE-UI | LCM-02 | **Fallito.** Dopo il ripristino dal cestino, la toolbar mostra la chiave JTOOLBAR_RESTORE anziché una stringa localizzata. Il programma indica simultaneamente il corso Unpublished e la stessa Version 1 · Published, ma offre solo Unpublish e Edit curriculum. Nel form del corso Status è disabilitato e rimanda alle transizioni del programma. Non è stato osservato un percorso per ripubblicare direttamente la stessa versione, senza creare una nuova copia. La fixture resta non pubblicata. |

## Attestato PDF: download e storico in archivio

| Scenario | Requisiti | Esito osservato e limiti |
| --- | --- | --- |
| QA-CERT-07418-PDF-OWNERSHIP | CERT-05 | **Superato nel perimetro osservato.** Il titolare completa il corso, vede un solo attestato in My certificates, usa Generate PDF e poi Download PDF. I due file hanno SHA-256 identico senza un secondo attestato. Lo stesso link legittimo in assenza di login dà 401. Con un diverso discente autenticato, l’elenco non mostra attestati e il link dà 404. Non attestati HEAD, header di cache o asset separati. |
| QA-LCM-07418-ARCHIVED-CERTIFICATE | LCM-01, CERT-05 | **Superato nel perimetro osservato.** Archiviato il corso dopo l’emissione dell’attestato. My certificates continua a mostrare l’unico documento emesso; il terzo download, effettuato con il corso ancora archiviato, dà lo stesso SHA-256 già misurato prima. Il ripristino successivo non ha riaperto automaticamente le attività. La prova non include ruoli amministrativi ridotti o accesso a video/quiz aperti. |

I tre PDF scaricati dalla fixture sintetica sono identici byte per byte; non si allegano documenti nominativi. Le notifiche di iscrizione, completamento e disponibilità del PDF sono disabilitate per questa fixture e non si esegue il task di invio.

## Registro azioni nativo Joomla

**QA-CORE-07418-JOOMLA-ACTION-LOG — Superato nel perimetro osservato (CORE-17).** Con JD Learn - Action Log attivo, User Actions Log filtrato per estensione mostra pubblicazione, invio in revisione, ritorno a bozza, archivio e ripristino. Le righe di transizione riportano corso, versione, workflow, autore amministrativo e data, senza contenuti didattici, risposte o dati del discente. Disabilitato solo il plugin JD Learn, una coppia archivio/ripristino riesce e dopo riattivazione il filtro mostra ancora le otto righe precedenti per la fixture, senza recupero retroattivo. Con plugin riattivato, un’altra coppia aggiunge esattamente due righe, una per transizione. Non attestati upgrade, traduzione italiana, ACL ridotte o l’intera correlazione con l’audit transazionale.

## Tag nativi: docenti, percorsi e editor corso

| Scenario | Requisito | Esito osservato e limiti |
| --- | --- | --- |
| QA-CORE-07418-NATIVE-TAG-MAPPING | CORE-09 | **Superato nel perimetro osservato.** Due tag Joomla permangono dopo salvataggio nei form docente e percorso. Una voce Tagged Items per il tag pubblico mostra entrambe le schede e i link aprono i rispettivi dettagli. La rinomina del tag conserva entrambe le associazioni. Dopo la rimozione del tag da un solo percorso, il risultato del docente rimane e quello del percorso scompare. Variando il livello del tag, la voce menu mantenuta Public continua a mostrare le due entità già pubbliche; il collaudo non attesta che una voce pubblica erediti automaticamente il livello del tag. Non provata eliminazione permanente. |
| QA-CORE-07418-COURSE-TAGS-EDITOR | CORE-09 | **Fallito.** Sono disponibili tag nativi pubblicati e selezionabili in docente e percorso, ma nelle schede dell’editor di un corso pubblicato non compare un selettore Tags. Il form XML dichiara il campo, ma il layout della candidata non lo espone. Atteso: l’autore può assegnare e rimuovere tag nativi da un corso, senza dover usare operazioni fuori dal suo editor. |

## Campi personalizzati: contenuti e versione didattica

| Scenario | Requisito | Esito osservato e limiti |
| --- | --- | --- |
| QA-CORE-07418-NATIVE-FIELDS | CORE-10 | **Superato nel perimetro osservato.** Il gestore nativo espone i tre contesti. Il campo testo corso è assegnato alla sua categoria, resta nell’editor dopo salvataggio e compare nella scheda. Cambiandolo a Registered il valore scompare per l’ospite e resta visibile al discente autenticato. Il campo testo del docente è salvato e reso nella sua scheda. Un valore di lezione aggiunto nella V4 è visibile al nuovo iscritto a 0%; il primo discente mantiene V3 al 100% e non vede il valore nuovo. |
| QA-CORE-07418-LESSON-FIELD-ACCESS-SNAPSHOT | CORE-10 | **Da chiarire: non accettato.** Per il campo della lezione V4, cambiare nel gestore Joomla l’accesso da Public a Special non modifica la resa della versione già assegnata al discente Registered. Il livello Special è confermato nel gestore. La candidata conserva i metadati didattici della versione pubblicata: chiarire se la ridefinizione dell’accesso al campo debba valere immediatamente oppure per una nuova pubblicazione. Ripristinata la configurazione iniziale. Non provati ruoli di authoring ridotti, due lingue effettive, rimozione di gruppi dal discente o diversi tipi di campo. |

## Metadati SEO pubblici e route canonical

| Scenario | Requisiti | Esito osservato e limiti |
| --- | --- | --- |
| QA-CAT-07418-SEO-METADATA | CAT-04 | **Superato nel perimetro osservato.** Una scheda con visibilità e contenuto pubblici emette canonical, titolo browser personalizzato, descrizione, og:title, og:description e og:image con immagine locale. Con contenuto limitato a Registered ma promozione pubblica non emette canonical né Open Graph e presenta noindex, nofollow. Aula e My certificates, aperte come discente, hanno lo stesso robots e non espongono metadata di condivisione. Verificato HTML, non tutte le intestazioni HTTP o le lingue. |
| QA-CAT-07418-SEO-CANONICAL-ROUTES | CAT-04 | **Fallito.** Accesso alla stessa scheda pubblica da una voce Course Catalog e da una voce Course category. Entrambe mostrano titolo e scheda corretti, ma la canonical segue il rispettivo Itemid producendo due URL canonici distinti. Da verificare un’unica destinazione canonica coerente, senza alterare identità e breadcrumb delle voci. |
| QA-CORE-07418-FINDER-RESTORED-SCHEDULE | CORE-14 | **Fallito.** Dopo il ripristino dall’archivio il corso torna pubblicato e accessibile, ma la ricerca nativa non lo trova. Il form Joomla mostra un inizio pubblicazione generato dopo l’operazione, benché fosse precedentemente vuoto. Questo conferma il rilievo sulla data iniziale anche per il percorso di ripristino; non rende automaticamente indicizzabili le finestre future o scadute. |

## Contenuto editoriale preparato da Joomla

**QA-CORE-07418-CONTENT-PREPARE — Superato nel perimetro osservato (CORE-11).** Un modulo Custom sintetico inserito con il plugin nativo Load Modules è reso come testo nelle descrizioni del corso, della categoria e del percorso e nel corpo di una lezione pubblicata. Nell’ultima prova il marcatore è confermato nel testo salvato prima della pubblicazione; un nuovo iscritto apre la versione e vede il contenuto del modulo. L’ospite che apre il medesimo URL aula riceve 401, senza testo della lezione né del modulo. Restano distinti l’anteprima pubblica, la biografia docente e i campi Editor/trascrizioni, ruoli e altri plugin.

## Categoria: copertina e stile alternativo

**QA-UI-07418-CATEGORY-COVER-STYLE — Superato nel perimetro osservato (UI-21).** Copertina locale scelta nel Media Manager, con testo alternativo esplicito. L’immagine si carica e usa object-fit: contain sia in Cassiopeia standard sia con lo stile derivato Cassiopeia Extended. Quest’ultimo mantiene intestazione, descrizione preparata e card dei corsi. Ripristinato il template predefinito della sola voce sintetica. Non si tratta di un template indipendente; paginazione su più pagine e altre viewport non attestate.

## Elenco e profilo docenti su nuova installazione

Nuova installazione Joomla 6.2.2, interfaccia inglese, stesso ZIP 0.74.18-dev verificato via SHA-256. Fixture esclusivamente sintetiche, invio email disattivato.

**QA-UI-07418-TEACHERS-DIRECTORY — Superato nel perimetro osservato (UI-22).** Joomla 6.2.2, 0.74.18-dev, template Cassiopeia, desktop con viewport 1363 px. Il titolo viene dalla voce di menu; due profili pubblici sono ordinati per nome e mostrano iniziali, sintesi, conteggio e CTA. Il profilo pubblicato riservato e la bozza non compaiono come ospite; la ricerca Bruno restituisce il solo profilo pertinente, Clara e un termine inesistente restituiscono lo stato vuoto. Il conteggio passa da 1 a 0 quando il corso associato diventa Registered e torna a 1 quando ridiventa Public. Disattivare foto/iniziali, conteggio, ricerca e sintesi nella voce menu li rimuove lasciando i link profilo; poi i quattro controlli vengono ripristinati. Aggiungendo una foto locale al primo profilo, viene caricata con alt; il secondo continua a mostrare le iniziali. Da provare separazione per lingue, paginazione oltre la prima pagina e altre larghezze/template.

**QA-UI-07418-TEACHER-COURSES — Superato nel perimetro osservato (UI-23).** Il link della directory apre il profilo con nome e biografia. Senza corsi pubblicati mostra No courses available. Con un corso pubblico la card mostra il corso e il co-docente pubblico ma non ripete il docente corrente. Quando la scheda promozionale del corso è Registered non compare come ospite; torna visibile ripristinando Public. La voce Courses by teacher apre intestazione compatta e scheda con il co-docente; la ricerca senza corrispondenze mostra lo stato vuoto. La foto locale caricata per il docente appare anche nel profilo con alt. Da provare campi nativi con accessi differenziati, altre larghezze e template, override e paginazione reale.

**QA-UI-07418-CATEGORY-DIRECTORY — Superato nel perimetro osservato (UI-20).** La voce Course categories usa il titolo configurato e mostra la categoria pubblica radice, senza immagine, con un corso visibile. Dalla card si raggiunge la scheda della categoria con il corso e la sottocategoria pubblica; la seconda sottocategoria, pubblicata ma Registered, non compare nel ramo ospite. Una seconda categoria radice senza corsi mostra una PNG locale caricata con alt, accanto alla prima senza immagine; i conteggi sono rispettivamente 0 e 1. Da provare immagine non valida, variazione del conteggio con un corso non accessibile, lingua e larghezze/template ulteriori.

## Accettazione dei percorsi e conflitto delle regole di aggregazione

Joomla 6.2.2, candidata 0.74.18-dev, template standard e interfaccia inglese. Fixture sintetiche, nessun invio di email.

**QA-PATH-07418-SCR04-FULL — Superato integralmente (SCR-04).** Con due corsi in ordine editoriale, sono visibili stato e azione per ciascun corso. A 100% sul primo e senza iscrizione sul secondo non compare un aggregato. Iscritto al secondo, 100% e 0% mostrano 50%. Revocando l’accesso al primo in questa stessa sessione, resta il segnaposto senza titolo o link e non compare un 100% basato solo sul corso visibile. Ripristinando i livelli originali torna 50%. Completato anche il secondo, il percorso mostra 100% e My certificates mostra 0 attestati. Rimuovendo il secondo corso dal percorso, le due registrazioni conservano esattamente iscrizione, versione, stato, percentuale e date: nessuna migrazione automatica. Riscontro concorde con QA-PATH-07418-CAT03-FULL per ordine e rispetto degli accessi.

**QA-PATH-07418-EDGE04-AGGREGATE — Fallito nel perimetro osservato (EDGE-04).** Il tentativo di salvare un nuovo percorso pubblico senza corsi è respinto con errore generico; non è stata provata la relativa vista. Con due iscrizioni e progressi 100% e 0%, il percorso mostra 50%. Se manca la seconda iscrizione o si revoca la visibilità e fruizione sul primo corso, non c’è un aggregato numerico: il corso revocato mostra solo un segnaposto. EDGE-04 prescrive il contributo a zero, mentre SCR-04 espone la percentuale solo con tutte le iscrizioni e una base valida. Il comportamento osservato corrisponde a SCR-04. Non attribuire un’accettazione integrale a EDGE-04 senza riconciliare il significato della regola e il caso del percorso senza corsi.

**QA-PRO-07418-PRO03-FULL — Superato integralmente (PRO-03).** Un nuovo iscritto apre la prima lezione e parte a 0%. Completata la prima di due lezioni obbligatorie, la scheda iscrizione resta In progress al 50% senza data di completamento. Aprire l’attività facoltativa senza completarla lascia il 50%. Completare la seconda obbligatoria porta a Completed al 100%, benché la facoltativa non sia completata; il backend Joomla registra il timestamp UTC. Dopo ricarica e nuovo clic su Mark lesson as completed il 100% permane e la data di completamento non cambia. Perimetro core non quiz; non estendere il risultato ad approvazioni o soglie quiz differite.

**QA-LCM-07418-PATHWAY-ARCHIVE-RESTORE — Superato nel perimetro osservato (LCM-03).** Archive sposta il percorso sintetico in Archived e lo stesso URL restituisce 404. Le due iscrizioni storiche dei corsi rimangono identiche; Publish rende di nuovo accessibile il percorso. Trash lo porta in Trashed e l’URL torna 404. Il ripristino, il cui pulsante è visualizzato come JTOOLBAR_RESTORE, riporta il percorso in Unpublished; occorre Publish esplicito, dopo il quale il progresso è 100% e le iscrizioni dei due corsi restano identiche. Non provati azioni massive miste, rollback, ruoli ridotti, purga o riferimenti di altre estensioni.

**QA-ISC-07418-MANUAL-SINGLE — Superato nel perimetro osservato (ISC-01).** Con account sintetico Registered e corso con livello Registered, l’anteprima indica identità, versione ed edizione. Il salvataggio richiede motivazione e conferma esplicita senza concessione di gruppi; registra una sola iscrizione Active, Not started e senza data di completamento. La seconda anteprima mostra la stessa iscrizione attiva e avvisa che stato e progresso sono conservati. Il registro conta una sola riga per il discente. Quando l’account era solo Public, l’ammissione ordinaria restituiva 403 senza creare iscrizioni. Invio email disattivato.

**QA-ISC-07418-PREASSIGNMENT — Fallito nel perimetro osservato (ISC-01).** Con account sintetico Registered e corso pubblicato che richiede Special, Check and preview con Allow preassignment without current access selezionato restituisce 403 e non crea una riga di iscrizione. Il controllo positivo dopo ripristino del livello Registered consente anteprima e conferma dell’ammissione ordinaria. Il 403 è distinto dal normale blocco di fruizione: il form promette una preassegnazione esplicita senza assegnare il livello. Da analizzare senza attenuare il controllo del livello durante lo studio.

**QA-DAT-07418-COPY-ISOLATION — Superato nel perimetro osservato (DAT-02).** Duplicando un corso pubblicato con un discente al 100%, risultano una nuova bozza, un nuovo corso, una nuova versione e una nuova lezione, con il modulo e il testo originali. Dopo pubblicazione il discente risulta Not enrolled per la copia, vede Enroll and start e inizia al 0% soltanto dopo l’iscrizione. La versione e il progresso del corso di origine restano distinti. Non coinvolti quiz, attestati preesistenti, riordinamento, dipendenze in conflitto, associazioni incoerenti e vincoli di struttura.

## Catalogo paginato e filtri del registro iscrizioni

Nuova installazione Joomla 6.2.2, candidata 0.74.18-dev, interfaccia inglese. Nessuna notifica inviata.

**QA-SCR-07418-CATALOG-PAGINATION — Superato nel perimetro osservato (SCR-01).** Joomla 6.2.2, candidata 0.74.18-dev, template Cassiopeia, profilo Registered. Ricerca, categoria, docente e vista elenco compaiono nell’URL, persistono dopo ricarica e riportano al giusto stato con indietro/avanti. Con 13 corsi sintetici, sono visibili 12 schede nella prima pagina e una nella seconda, con start=12. Cambiando filtro dalla pagina due la richiesta non include start e restituisce il risultato dalla prima. Clear filters ripristina le 12 schede e il link alla seconda pagina. L’ordinamento per titolo produce una sequenza alfabetica distinta; editoriale e data di pubblicazione sono selezionabili e coincidono per queste copie, senza prova su date indipendenti. Il livello promozionale Special toglie la scheda dai risultati del discente Registered; ripristinando Public torna visibile. Non eseguiti errore recuperabile, lingua, menu multilingua e viewport ulteriori.

**QA-SCR-07418-CATALOG-DURATION-SAVED — Fallito nel perimetro osservato (SCR-01).** Con due corsi già pubblicati senza una durata visibile, si salva in editor una stima di 20 e una di 90 minuti senza ripubblicare il programma. Il filtro Under 30 include il primo, ma la sua card non mostra alcuna durata. Il filtro 61 to 120 include il secondo, che non mostra i 90 minuti. Una nuova versione pubblicata in seguito con stima 20 compare nello stesso gruppo e mostra 20 minutes (estimate). Il filtro usa il dato editoriale aggiornato; card e ordinamento usano la versione pubblicata. Il comportamento non è coerente tra filtro e scheda; non segnare l’accettazione integrale.

**QA-AUT-07418-PUBLICATION-VERSUS-LEARNING — Superato nel perimetro osservato (AUT-02).** Con il solo termine di pubblicazione impostato nel passato, il titolo della fixture pubblicata sparisce dal catalogo Registered. Svuotandolo, la scheda torna visibile. Impostare solo il termine didattico dal form editoriale su un corso già pubblicato non modifica la finestra dell’edizione esistente: il discente apre l’aula, come indicato da docs/CALENDAR.md. In una nuova bozza, salvando prima della pubblicazione la finestra didattica 16:00–16:10 UTC e pubblicando dopo la fine, la scheda resta visibile con le date e non mostra Enroll and start. Non collaudati l’istante al confine, i casi DST in questa prova, i ruoli ridotti o i quiz già aperti.

**QA-REP-07418-ROSTER-CORE-DATES — Superato nel perimetro osservato (REP-02).** Lo stesso corso comprende due iscrizioni attive: una a 0% con date di attività e completamento vuote, l’altra a 100% con prima attività, ultima attività e completamento UTC. I filtri Completed e Not started selezionano una diversa riga; la combinazione tra ricerca per nome utente e progresso incompatibile restituisce 0, messaggio esplicito, persistente dopo ricarica. Non attestati operatore limitato, accesso a risultati e attestati o paginazione con più record.

**QA-SCR-07418-ROSTER-FILTERS — Superato nel perimetro osservato (SCR-14).** Registro di un corso con due iscrizioni attive, una Not started · 0% e l’altra Completed · 100%. Il filtro per avanzamento distingue i risultati; incrociarlo con la ricerca per username incompatibile restituisce 0 e l’esito permane dopo ricarica. I link di sospensione sono visibili al super utente e l’annullamento è offerto solo sulla fixture non iniziata. Permessi di operatori ridotti, copertura di altri stati e azioni non attestati da questo caso.

## Scadenza della finestra didattica con iscrizione in corso

**QA-STA-07418-EDITION-END-ACTIVE — Superato nel perimetro osservato (ISC-04, STA-03).** Su Joomla 6.2.2, candidata 0.74.18-dev, un corso sintetico viene pubblicato con termine didattico 16:42:00 UTC e pubblicazione ancora attiva. Prima del termine, il discente si iscrive, completa una delle due lezioni obbligatorie e raggiunge il 50%. Dopo il termine, ricaricando lo stesso URL aula si riceve 403 con il dettaglio The enrollment is outside its permitted educational window. La scheda promozionale resta visibile con la data UTC e non offre Resume. Il registro amministrativo conserva la stessa iscrizione attiva, versione, edizione, orari e progresso In progress al 50%, senza data di completamento. Le colonne delle date proprie dell’iscrizione rimangono vuote: la scadenza proviene dall’edizione. Non provati nello stesso scenario quiz aperti, account bloccati, proroghe o confine al singolo secondo.

## Tempo minimo del quiz e proroga del tentativo

**QA-STA-07418-QUIZ-MINIMUM-START — Superato nel perimetro osservato (STA-02).** In Joomla 6.2.2, candidata 0.74.18-dev, lo stesso quiz sintetico da 60 minuti è stato pubblicato su due corsi. Nell’edizione con circa 30 minuti residui, la pagina dichiara 3600 secondi richiesti e 1779 disponibili, non offre avvio e dopo ricarica mantiene 0/3 tentativi. Nell’edizione senza limite didattico restrittivo, il discente avvia il tentativo 1/3 alle 16:52:06 UTC; timer e pagina riportano deadline 17:52:06 UTC. Non provati l’istante esatto del confine 60/60, la variante di troncamento esplicita, locale italiano e secondi browser.

**QA-STA-07418-QUIZ-EXTENSION — Superato nel perimetro osservato (STA-02, CFG-01).** Con il tentativo 1 già aperto, cinque minuti preventivi salvati per i tentativi futuri lasciano invariati 3600 secondi e deadline 17:52:06 UTC dello stesso tentativo. Dalla revisione, Extend attempt deadline mostra l’anteprima; l’amministratore inserisce motivo e conferma cinque minuti di proroga del tentativo corrente. L’audit registra vecchia e nuova deadline, motivo e autore. Alla ricarica il discente vede 1/3 tentativi, 300 secondi di proroga corrente e deadline 17:57:06 UTC; può ancora salvare la risposta nello stesso tentativo. Non provati operatori limitati, passaggio oltre la deadline originaria, concorrenza, nuova partenza dopo il completamento o tutta la gerarchia di configurazione.

## Consegna di un quiz aperto dopo la fine della finestra didattica

**QA-STA-07418-OPEN-TIMED-QUIZ-AFTER-WINDOW — Superato nel perimetro osservato (STA-03, STA-02).** Joomla 6.2.2, candidata 0.74.18-dev, discente sintetico. La nuova edizione pubblicata chiude la finestra didattica alle 17:05:38 UTC. Il quiz da 120 secondi viene aperto prima del termine, con deadline originaria 17:03:52 UTC. Una proroga operativa di cinque minuti porta la deadline del tentativo a 17:08:52 UTC; la risposta è salvata prima della fine della finestra. Dopo la scadenza originaria la ricarica mantiene lo stesso tentativo aperto con risposta salvata. Dopo le 17:05:38, e prima delle 17:08:52, la consegna con conferma è accettata: risultato Passed 1/1, storico amministrativo Submitted 1/1, un solo tentativo conteggiato. Nuovi avvii non offerti e URL aula già legittimamente usato restituisce 403 con il dettaglio della finestra didattica. Non estendere questo esito alla revoca di account o livello, alla modalità senza timer o al worker di chiusura.

## Quiz senza timer al termine della finestra didattica

**QA-STA-07418-OPEN-UNTIMED-QUIZ-AFTER-WINDOW — Superato nel perimetro osservato (STA-02, STA-03).** Joomla 6.2.2, candidata 0.74.18-dev, discente sintetico. Quiz senza timer (0 secondi). Il discente apre il primo tentativo (1/3), seleziona 4 e riceve conferma di salvataggio alle 18:48:16 UTC; non consegna. L’edizione termina alle 18:49:43 UTC. Ricaricando la pagina già usata alle 18:49:48 UTC, la UI mostra 403 con il dettaglio The enrollment is outside its permitted educational window; nessun controllo di consegna disponibile. Nel backend lo stesso tentativo #1 resta Open, senza punteggio e conteggiato nel limite; la UI amministrativa non ha mostrato il dettaglio della risposta salvata. Non provati worker, revoca, o invio da scheda lasciata aperta.

## Issue di seguito ai collaudi

| Ambito | Issue |
| --- | --- |
| Iscrizioni e aula | [#1388](https://github.com/jeckodevelopment/jd_learn/issues/1388) · [#1422](https://github.com/jeckodevelopment/jd_learn/issues/1422) · [#1423](https://github.com/jeckodevelopment/jd_learn/issues/1423) · [#1431](https://github.com/jeckodevelopment/jd_learn/issues/1431) |
| Scheduler e ACL | [#1392](https://github.com/jeckodevelopment/jd_learn/issues/1392) · [#1397](https://github.com/jeckodevelopment/jd_learn/issues/1397) |
| Lingue | [#1395](https://github.com/jeckodevelopment/jd_learn/issues/1395) · [#1427](https://github.com/jeckodevelopment/jd_learn/issues/1427) · [#1435](https://github.com/jeckodevelopment/jd_learn/issues/1435) |
| Editor, versioni e ripristino | [#1421](https://github.com/jeckodevelopment/jd_learn/issues/1421) · [#1424](https://github.com/jeckodevelopment/jd_learn/issues/1424) · [#1426](https://github.com/jeckodevelopment/jd_learn/issues/1426) · [#1428](https://github.com/jeckodevelopment/jd_learn/issues/1428) · [#1430](https://github.com/jeckodevelopment/jd_learn/issues/1430) |
| Ricerca, catalogo e SEO | [#1425](https://github.com/jeckodevelopment/jd_learn/issues/1425) · [#1429](https://github.com/jeckodevelopment/jd_learn/issues/1429) · [#1432](https://github.com/jeckodevelopment/jd_learn/issues/1432) |
| Specifiche da chiarire | [#1433](https://github.com/jeckodevelopment/jd_learn/issues/1433) · [#1434](https://github.com/jeckodevelopment/jd_learn/issues/1434) |

## Quiz obbligatorio nei corsi con approvazione

**QA-PRO-07418-APPROVAL-QUIZ — Superato (PRO-03, criterio combinato).** Nel corso sintetico con Request with approval, la richiesta in attesa non espone Start né l’aula o il quiz. Dopo l’approvazione il registro mostra una sola iscrizione attiva allo 0% e compare Start. Con entrambe le lezioni obbligatorie concluse, il primo quiz consegnato a 0/1 lascia l’iscrizione In progress al 66% e senza data di completamento. Il secondo tentativo, 1/1, porta la stessa iscrizione a Completed 100%, con data server 18:56:41 UTC. Il quiz è obbligatorio, la lezione facoltativa non è svolta. Per un secondo discente, il rifiuto della richiesta non crea un’iscrizione né offre accesso all’aula o al quiz; il pulsante Request enrollment ricompare (difetto già aperto in #1388, non riprodotto il submit duplicato in questo lotto). Il ramo senza approvazione è già documentato nei casi di quiz e completamento precedenti.

**QA-STA-07418-UNTIMED-CONTROL — Superato nel perimetro osservato (STA-02).** Su una copia distinta senza termine didattico, il quiz da 0 secondi conserva la risposta 4 dopo Save answers e ricarica completa, con 1/3 tentativi. Annullando la conferma di consegna non si chiude il tentativo; confermando si ottiene Passed 1/1 e nel backend #1 Submitted 1/1, conteggiato una sola volta. Nel diverso caso con termine didattico già registrato, la vista amministrativa Extend attempt deadline mostrava che una prova senza timer non necessita di proroga e non offriva la conferma. La vista amministrativa di revisione non esponeva le singole risposte del tentativo aperto scaduto; la ricarica positiva è del corso di controllo e non prova la lettura post-scadenza del tentativo originale.

## Video locale senza prerequisiti di hosting

**QA-VID-07418-HTML5-PRIVATE-STORAGE-GATE — Superato nel perimetro osservato (LES-03, VID-02).** Joomla 6.2.2, candidata 0.74.18-dev. I quattro provider base sono presenti e inizialmente disabilitati. Il riferimento alla credenziale Cloudflare è vuoto e il playback non è attivo. Nelle opzioni Protected local video: directory privata e ffprobe non configurati, consegna Disabled. Attivando il solo HTML5, la diagnostica indica Playback not yet available. Una lezione in bozza permette di selezionare un campione MP4/H.264 sintetico da tre secondi, senza dati reali. Con JUPLOAD, Joomla risponde 503 Protected storage is unavailable or file integrity cannot be verified. Configure a valid private directory. Riaprendo, la versione è ancora Draft e No video file is attached yet. Non è stato impostato alcun percorso e il plugin è stato riportato a Disabled. Non provati streaming, decoder, sottotitoli o tutte le topologie hosting. Non è un errore nel rifiuto lato server; l’esperienza di caricamento è tracciata in #1438.

[Issue #1438](https://github.com/jeckodevelopment/jd_learn/issues/1438).

## Campione di accessibilità: identificativi e tastiera

**QA-REL-07418-ACCESSIBILITY-SAMPLE — Superato nel perimetro osservato (REL-02).** Chrome su Joomla 6.2.2, candidata 0.74.18-dev. Nessun identificativo HTML duplicato nel catalogo (43 ID), scheda corso (45), registro iscrizioni (51) e diagnostica componente (43); un elemento main per pagina. Nel catalogo il riepilogo Search and filters si apre con Invio; Tab porta a Category, Maiusc+Tab torna al riepilogo, il campo Search courses accetta testo da tastiera e Invio filtra al solo corso di prova. Il campione non sostituisce la verifica completa di contrasto, lettori di schermo, dispositivi mobili, altre viste o accessibilità della candidata stabile.

## Iscrizione esclusivamente amministrativa

**QA-REL-07418-EXPLICIT-ADMISSION — Superato nel perimetro osservato (REL-01, ISC-01).** Su Joomla 6.2.2 un account Registered non ancora iscritto apre la scheda del corso pubblicato in modalità Explicit enrolment. La scheda conferma il livello Joomla e dichiara che l’iscrizione automatica non è disponibile; non offre Start né Request enrolment. L’amministratore seleziona il discente in Manual enrollment, controlla il riepilogo di versione ed edizione, compila la motivazione e conferma senza concedere gruppi. Il backend conferma Manual enrollment recorded. Ricaricata la stessa scheda, il discente vede Start, entra in aula allo 0% e completa la lezione di testo; al reload il 100% persiste. Lo storico mostra una sola iscrizione Active per il discente, Completed 100%, con date di avvio e completamento. Invio email disattivato. È un campione di REL-01/criterion_06, non il collaudo di tutte le opzioni disattivate né l’accettazione integrale di REL-01 o ISC-01.

## Modello email nativo modificabile

**QA-MAIL-07418-NATIVE-TEMPLATE — Superato nel perimetro osservato (CORE-18, MAIL-01).** Su Joomla 6.2.2, System → Mail Templates elenca i modelli JD Learn. Enrollment confirmed (en-GB) mostra soggetto, corpo e cinque tag (USER_FULLNAME, COURSE_TITLE, SITE_NAME, COURSE_URL, ENROLLMENT_DATE). Un prefisso sintetico aggiunto al soggetto e salvato resta dopo il reload; il comando Reset To Default Subject seguito dal salvataggio ripristina il testo iniziale, verificato dopo un altro reload. Nessun invio, nessuna prova SMTP, aggiornamento o lingua italiana.

## Anteprima email senza invio

**QA-MAIL-07418-PARTIAL-PREVIEW — Superato nel perimetro osservato (MAIL-06, MAIL-08).** Su Joomla 6.2.2, Message learners carica il modello com_jlms.course.message dal sistema Joomla e propone due discenti sintetici con iscrizione Active nel corso. Deselezionando il secondo, Preview and confirmation conta un solo destinatario, risolve COURSE_TITLE nel soggetto e rende il corpo con un destinatario di esempio. La conferma è inizialmente deselezionata; non sono stati premuti i pulsanti di test o di accodamento. Non valutati destinatari fuori corso o sospesi, concorrenza, invio o SMTP.

## Area personale, filtri e stato vuoto

**QA-SCR-07418-MY-COURSES — Superato nel perimetro osservato (SCR-05).** Su Joomla 6.2.2 la dashboard del discente completato conta un corso Completed e zero negli altri stati. My courses mostra Completed, Classroom available e 100%. Il filtro In progress non mostra righe, il filtro Completed fa riapparire il corso e Review apre l’aula conservando il 100%. Un altro discente iscritto vede lo stesso corso al proprio 0% con Not started e Start, non il progresso del primo. Dopo Start, senza completare la lezione, la riga diventa In progress allo 0% e Resume apre la lezione già avviata. Un terzo account Registered senza iscrizioni vede lo stato vuoto di My courses senza filtri restrittivi e il collegamento All courses apre il catalogo autorizzato. Non provati paginazione su più pagine, attestati o storico con aula indisponibile; sul caso di didattica sospesa resta aperta la #1422, non ripetuta in questo lotto.

## Categorie, sottocategorie e visibilità

**QA-SCR-07418-CATEGORY-HIERARCHY — Superato nel perimetro osservato (SCR-02).** Su Joomla 6.2.2 la vista categoria raggiunta dal catalogo mostra titolo, descrizione e il corso collegato. Con due sottocategorie pubblicate, una Public e una Special, il discente Registered vede solo il titolo e link della prima e nessun totale delle sottocategorie nascoste. Portando temporaneamente quella Special a Public, il secondo link compare nella stessa sessione; tornando a Special sparisce di nuovo. Spostando la figlia pubblica al livello radice, esce dall’elenco del genitore; ripristinando il genitore riappare. Non provati eliminazione o riassegnazione di una categoria con corsi, paginazione delle sottocategorie, percorso multilingua o versioni di corso.

## Scheda corso, programma e profilo docente

**QA-SCR-07418-COURSE-PRESENTATION — Superato nel perimetro osservato (SCR-03).** Su Joomla 6.2.2 un Registered senza iscrizione apre la scheda pubblicata e vede presentazione, obiettivi, destinatari, prerequisito dichiarato, livello intermedio e durata editoriale di 47 minuti. Nel programma vede modulo e titolo della lezione di testo obbligatoria, senza link alla lezione né corpo. La scheda espone le regole di completamento e segnala che l’edizione non prevede attestato, senza azioni di rilascio. Il link al docente Public apre il profilo con biografia. Impostando temporaneamente il docente a Special, nome e link scompaiono per il Registered mentre la scheda del corso resta visibile; al ripristino Public il link ricompare. Non provati attestato abilitato, media o allegati riservati, né tutte le modalità d’iscrizione. L’evidenza è parziale.

## Spostamento e dipendenze tra moduli

**QA-DAT-07418-CROSS-MODULE — Superato nel perimetro osservato (DAT-02).** Su Joomla 6.2.2, nella bozza sintetica ottenuta per duplicazione, Move to another module propone soltanto i due moduli della bozza. Lo spostamento toglie la lezione dal primo modulo e la inserisce una sola volta nel secondo mantenendo il medesimo identificativo; stato verificato dopo ricarica. Una nuova lezione nel primo modulo può selezionare la lezione del secondo come prerequisito; dopo salvataggio e riapertura rimane selezionata la lezione del duplicato, non l’omonima dell’originale. Il corso sorgente resta pubblicato con un modulo e la sua lezione originaria. Questo esito integra il precedente collaudo di riordino e cicli; DAT-02 resta parziale perché mancano riscontri sulla mancata copia di attestati, tentativi e diritti espliciti da un sorgente che li contiene.

## Accettazione DAT-02 nel perimetro 1.0.0

| Criterio inventario | Esito manuale | Evidenza |
| --- | --- | --- |
| criterion_01 | Superato | Le prove QA-DAT-07418-STRUCTURE-ISOLATION e QA-DAT-07418-CROSS-MODULE verificano riordino, rifiuto del ciclo, ID invariato dopo lo spostamento e selettori limitati alla bozza. Pubblicato il corso di prova, la lezione dipendente fra due moduli è bloccata e rimanda al prerequisito; completandolo, diventa apribile senza perdere attività. |
| criterion_02 | Superato | Le precedenti prove di duplicazione attestano i nuovi ID. La sorgente pubblicata ha un discente al 100%, un tentativo Submitted 1/1, un attestato e una regola locale Edit Allowed per un gruppo dedicato. Il duplicato è Draft, versione nuova, tre attività in due moduli, zero iscrizioni e regola Edit Inherited. Dopo la sua pubblicazione, lo stesso discente con una nuova iscrizione parte dallo 0% e il quiz mostra 0/3. L’unico attestato resta quello della sorgente; il risultato originale rimane Passed 1/1. |

Evidenze riunite su Joomla 6.2.2, candidata 0.74.18-dev: nuovo ID in bozza, riordino senza perdite, ciclo rifiutato, scelta limitata ai moduli della bozza, spostamento con ID invariato e dipendenza tra moduli che blocca la lezione fino al completamento del prerequisito. Il corso sorgente di prova aveva iscrizione al 100%, tentativo Submitted 1/1, un attestato e il permesso Edit Allowed per un gruppo sintetico. La copia nasce Draft con versione e struttura indipendenti, registro a zero e Edit Inherited. Dopo pubblicazione e nuova iscrizione dello stesso discente, copia allo 0% e quiz con 0/3 tentativi; l’elenco attestati mostra solo quello della sorgente, dove il tentativo originale resta Passed 1/1. Nessuna email inviata. La prova non estende l’accettazione ad ACL globali, provider o migrazioni.

## Archiviazione di un corso con quiz aperto

**QA-LCM-07418-ARCHIVE-OPEN-QUIZ — Superato nel perimetro osservato (LCM-01).** Su Joomla 6.2.2, candidata 0.74.18-dev, un discente sintetico con corso completato, un tentativo Submitted 1/1 e un attestato apre il secondo tentativo senza timer. Archiviato il corso, ricaricare il quiz già aperto restituisce 404 e l’elenco attestati conserva lo stesso documento. Restore course riporta il corso a Published ma il quiz restituisce ancora 403, Learning delivery is suspended for this course. L’anteprima di Resume course indica un tentativo aperto preservato. Dopo la conferma esplicita, il discente ritrova il tentativo n. 2 Open e il precedente Submitted 1/1. Open admissions richiede un’azione separata e ripristina le impostazioni iniziali; il registro conserva una sola iscrizione, completamento al 100% e data originaria. Non attestati persistenza della risposta in quella prova, riproduzione video durante l’archiviazione e operatore a permessi ridotti. LCM-01 rimane parziale.

## Operatore Manager e accesso a JD Learn

**QA-LCM-07418-MANAGER-BASELINE — Bloccato (LCM-01).** Su Joomla 6.2.2 un account sintetico con il solo gruppo nativo Manager è riuscito ad accedere al backend, ma nel menu Components non aveva la voce JD Learn. Non è stato quindi possibile stabilire una base di accesso per provare la sola transizione Archive con permessi ridotti. Nessuna modifica ai permessi del componente o del gruppo; l’account sintetico è stato bloccato al termine e Joomla mostra Unblock. Il caso è bloccato dalla configurazione del ruolo di prova, non dimostra un difetto o una corretta negazione specifica di Archive. In una verifica distinta, un gruppo sintetico derivato da Manager è rimasto privo di utenti: dopo il salvataggio dei permessi in JD Learn, selettori lasciati su Inherited risultavano Denied, anche sul gruppo genitore; Access Administration Interface era selezionato Allowed ma calcolato Not Allowed (Locked). Riscontro collegato a [#1397](https://github.com/jeckodevelopment/jd_learn/issues/1397#issuecomment-7636096986). Non è stata eseguita la transizione Archive con l’operatore limitato.

## Sospensione di un’iscrizione completata con quiz aperto

**QA-ENROL-07418-COMPLETED-SUSPENSION — Superato nel perimetro osservato (ISC-02).** Su Joomla 6.2.2, candidata 0.74.18-dev, un’iscrizione sintetica Active e Completed al 100% aveva un quiz senza timer ancora aperto. L’anteprima di sospensione mostra un tentativo aperto e 3/3 lezioni conservate. Dopo conferma il registro mostra Suspended e Completed al 100%, con stessi ID di iscrizione, versione ed edizione e stessa data di completamento. La riattivazione esplicita riporta la stessa iscrizione a Active, sempre Completed al 100%; lo storico registra una transizione per ciascuna azione. Non ripetuta la verifica dell’accesso dello studente già nel caso QA-ENROL-07418-STATE; non provati annullamento, scadenza, persistenza delle risposte o replay della conferma.

## Accettazione ISC-02 nel perimetro 1.0.0

**QA-ENROL-07418-ISC02-FULL — Superato integralmente nel perimetro 1.0.0 (ISC-02).** Il perimetro 1.0.0 già approvato in RELEASE_SCOPE_MATRIX.md è attiva/sospesa, riattivazione e fruizione corrente. Nel caso QA-ENROL-07418-STATE, la sospensione rimuove Review e nega l’aula (403); la riattivazione ripristina la fruizione al 100% sulla stessa iscrizione. QA-ENROL-07418-STALE conferma che un’anteprima obsoleta non modifica lo stato. QA-ENROL-07418-COMPLETED-SUSPENSION osserva esplicitamente Suspended e Completed al 100% in contemporanea, con stessa versione, edizione e data originale; il ritorno ad Active conserva i valori. Il completamento è quindi distinto dallo stato di accesso anche con un tentativo aperto. Non è accettazione del criterio più ampio state_combinations (scadenza, annullamento e combinazioni del ciclo) né di replay, gruppi delegati o recapito email.

## Catalogo percorsi: tre schede senza copertina

**QA-UI-07418-PATHWAY-FALLBACK-GRID — Superato nel perimetro osservato (UI-18).** Su Joomla 6.2.2, candidata 0.74.18-dev, una categoria nativa dei percorsi e una voce di menu Learning pathways mostrano tre percorsi pubblicati con una scheda ciascuno, categoria e titolo menu. Nessuna immagine caricata: tutte e tre le schede rendono il segnaposto grafico neutro, senza immagini rotte. Su Cassiopeia con le due sezioni laterali standard nella stessa colonna, viewport 1348 px, due schede sono affiancate e la terza va a capo; allineamento e larghezze verificati. La CTA Explore the pathway apre il dettaglio; il corso sottostante, promosso pubblicamente ma con accesso allo studio Registered, offre all’ospite Sign in to start, non accesso o iscrizione. Il tipo di menu non espone parametri per i filtri. Non verificate le configurazioni a tre e una colonna; UI-18 resta parziale.

## Preflight consultazione: lezione facoltativa e durata video

**QA-AUT-07418-CONSULTATION-PREFLIGHT — Superato nel perimetro osservato (AUT-03).** Su Joomla 6.2.2, candidata 0.74.18-dev, una bozza con presentazione, un modulo e una lezione di testo facoltativa non ha blocchi strutturali in Consultation only. Passando la stessa bozza a Learning with completion, il preflight chiede almeno una lezione obbligatoria. Ripristinata la consultazione, il blocco scompare. In una seconda verifica è aggiunto un video facoltativo con il plugin YouTube temporaneamente abilitato. In Detect automatically, senza durata verificata, il preflight mostra un avviso distinto nei messaggi facoltativi. Salvando Manual fallback con 120 secondi, il valore è persistito e l’avviso di durata scompare; resta un blocco separato sulla configurazione del provider oltre agli avvisi editoriali sulle trascrizioni e le tracce. Il plugin torna disabilitato. Nessuna pubblicazione o riproduzione effettiva, nessuna email inviata; non verificati risorse mancanti e preflight di quiz o dipendenze in questo lotto.

## Editor quiz: estrazione maggiore del pool

**QA-AUT-07418-QUIZ-POOL-REJECTED — Superato nel perimetro osservato (AUT-03).** Su Joomla 6.2.2, candidata 0.74.18-dev, in una bozza separata da corsi attivi l’editor propone una domanda nel pool. Richiedere l’estrazione casuale di due domande e salvare viene respinto con la pagina Joomla 400 Check the submitted values. Tornando al programma, il quiz non esiste, le due attività precedenti rimangono e la versione resta Draft. Il rifiuto impedisce una configurazione incompatibile, ma l’errore non indica il campo e non riapre il form: [#1450](https://github.com/jeckodevelopment/jd_learn/issues/1450). Non eseguita pubblicazione del quiz, non provati pool vuoti o altre configurazioni.

## Eliminazione docente e conservazione dell’account Joomla

**QA-LCM-07418-TEACHER-ACCOUNT-UNLINK — Superato nel perimetro osservato (LCM-04).** Su Joomla 6.2.2, candidata 0.74.18-dev, un profilo docente sintetico non pubblicato, con zero assegnazioni e account Registered collegato, è cestinato. La conferma di eliminazione risponde 403 e il profilo resta nel cestino. Il messaggio cita soltanto corsi/versioni, anche se il blocco dipende dal collegamento vivo a un utente. Un controllo sintetico separato senza account né corsi viene eliminato. Sul primo profilo, Select User → No User e salvataggio permettono di eliminare lo stesso profilo dal cestino. Il record utente Joomla rimane attivo, con stesso ID e gruppo Registered, nel registro nativo. Il messaggio fuorviante è tracciato nella [#1452](https://github.com/jeckodevelopment/jd_learn/issues/1452). Non provati audit di riferimenti da estensioni esterne né operatore con privilegi ridotti; LCM-04 resta parziale.

## Ricollocazione nativa e dipendenze delle categorie

**QA-SCR-07418-CATEGORY-REASSIGN — Superato nel perimetro osservato (SCR-02).** Su Joomla 6.2.2, candidata 0.74.18-dev, una categoria Joomla sintetica ha un solo corso in bozza. Category dependency cleanup mostra Courses 1, con zero discendenti. Il cestinamento è consentito, ma il Delete nativo respinge la rimozione perché esistono riferimenti JD Learn; la categoria rimane nel cestino. La ricollocazione nella seconda categoria sintetica aggiorna il conteggio a zero. Il corso mantiene Unpublished, Version 1 Draft, un modulo e due lezioni, con la nuova categoria selezionata. Il successivo Delete rimuove la categoria sorgente vuota. In una seconda verifica, spostando il corso in una categoria figlia, il riepilogo del genitore mostra zero corsi diretti e un corso discendente, avvisando che i contenuti delle sottocategorie non vengono spostati da quella azione. Non provato l’operatore delegato; SCR-02 resta parziale.

## Blocco account e ripresa del quiz senza timer

**QA-EDGE-07418-UNTIMED-ACCOUNT-REVOKE — Superato nel perimetro osservato (EDGE-05).** Su Joomla 6.2.2, candidata 0.74.18-dev, un discente sintetico Registered ha un tentativo non temporizzato già aperto (Attempt 2, 2/3). Il blocco del suo solo account in Joomla rende la ricarica dell’URL già usato non autorizzata (401); i controlli del quiz non sono più mostrati. Ripristinato lo stesso account, dopo nuovo login il medesimo tentativo 2 è ancora aperto, con 2/3 tentativi e il precedente tentativo 1 ancora nello storico. Non sono state salvate o consegnate risposte durante la revoca; non verificati timer, persistenza delle risposte o invio da una scheda conservata senza ricarica. EDGE-05 resta parziale.

## Quiz con timer e salvataggio negato dopo blocco account

**QA-EDGE-07418-TIMED-ACCOUNT-REVOKE — Superato nel perimetro osservato (EDGE-05).** Su Joomla 6.2.2, candidata 0.74.18-dev, un discente sintetico apre un quiz di 120 secondi e riceve Answers saved per la risposta 4. Il timer indica scadenza UTC 23:08:23. Dopo il blocco del solo account in Joomla, dalla stessa scheda ancora aperta prova a salvare la risposta 5 con Save answers: la UI mostra Quiz access is unavailable e disabilita radio e salvataggio, senza confermare la modifica. Dopo la scadenza originale e il ripristino dell’account, un nuovo login e la riapertura dello stesso tentativo mostrano Expired, Passed 1/1, risposta salvata 4 e contatore invariato 1/3. Nessuna consegna manuale e nessuna proroga. L’outbox prima della scadenza non contiene notifiche per il corso sintetico; gli invii erano disattivati. Non si attesta esecuzione dello Scheduler a sessione chiusa.

## Accettazione EDGE-05 nel perimetro 1.0.0

**QA-EDGE-07418-EDGE05-FULL — Superato integralmente nel perimetro 1.0.0 (EDGE-05).** AC-59 consente di esercitare la revoca tramite perdita del livello oppure blocco account. Si è usato il blocco dell’account Joomla per entrambe le configurazioni. QA-EDGE-07418-TIMED-ACCOUNT-REVOKE copre avviso esplicito, rifiuto di un salvataggio dalla scheda già aperta, disabilitazione dell’input, esclusione della risposta non confermata, conservazione della risposta già salvata e valutazione nello stesso tentativo alla scadenza originale, osservata dopo nuovo accesso. QA-EDGE-07418-UNTIMED-ACCOUNT-REVOKE conferma che il quiz senza timer non è accessibile (401) durante la revoca, ma riapre lo stesso tentativo dopo il ripristino. QA-STA-07418-OPEN-TIMED-QUIZ-AFTER-WINDOW e QA-STA-07418-OPEN-UNTIMED-QUIZ-AFTER-WINDOW attestano la distinzione dalla sola fine della finestra didattica: può restare utilizzabile il timer del quiz già iniziato; senza timer non si può continuare fuori finestra. QA-EDGE-07418-VIEWING-LEVEL-REVOKE conferma anche la revoca del solo gruppo, senza logout: salvataggio invariato respinto da scheda aperta, 403 a ricarica, stesso tentativo e risposta dopo ripristino. Non attestate l’esecuzione Scheduler senza ricarica o il recapito email.

## Revoca del livello Joomla durante il quiz

**QA-EDGE-07418-VIEWING-LEVEL-REVOKE — Superato (EDGE-05, ulteriore scenario AC-59).** Su Joomla 6.2.2, candidata 0.74.18-dev, un corso sintetico richiede un livello Joomla associato a un solo gruppo di prova; il discente resta anche Registered. In un secondo tentativo a tempo, Save answers conferma la risposta 4. Rimosso soltanto il gruppo di prova, con lo stesso account ancora attivo, premere Save answers senza modificare la risposta dalla scheda già aperta mostra Quiz access is unavailable, e disabilita radio, salvataggio e consegna. A ricarica l’URL del quiz dà 403. Ripristinato il gruppo, ricaricare senza nuovo login riapre Attempt 2, 2/3, con risposta 4 già selezionata. A fine prova il corso torna al livello Registered e il gruppo temporaneo viene rimosso dal discente. Nessun altro account o permesso globale modificato.

## Sospensione del corso con quiz temporizzato aperto

**QA-STA-07418-TIMED-DELIVERY-SUSPENSION — Superato nel perimetro osservato (STA-03).** Su Joomla 6.2.2, candidata 0.74.18-dev, il discente sintetico apre il tentativo n. 3 con scadenza UTC 23:14:59. L’anteprima di Suspend learning delivery indica una iscrizione e un quiz aperto da conservare. Dopo la conferma il quiz già aperto, ricaricato, dà 403 Learning delivery is suspended for this course, distinto dal messaggio della revoca personale e da Time expired. Il ripristino esplicito Resume learning delivery riapre nella stessa sessione il tentativo n. 3, con 3/3 tentativi e la stessa scadenza UTC 23:14:59. Nessuna risposta inviata in questo caso e nessuna proroga. Non provate tutte le finestre AC-51 né entrambe le lingue; STA-03 resta parziale.

## Fine pubblicazione e continuazione dell’accesso per l’iscritto

**QA-STA-07418-PROMOTION-END-EXISTING-LEARNER — Superato nel perimetro osservato (STA-03).** Su Joomla 6.2.2, candidata 0.74.18-dev, un corso sintetico pubblicato con un discente iscritto ha inizialmente una scheda in catalogo e un quiz a tempo. Nel backend si salva per la sola pubblicazione un istante passato; il valore persiste e il corso sparisce dal catalogo. Nella stessa sessione dell’iscritto il quiz già aperto continua a esporre la scadenza originale e poi mostra il suo esito Time expired senza introdurre nuovi tentativi. Back to the lesson apre ancora la lezione legittimamente assegnata. Rimuovendo la data di fine pubblicazione, il corso riappare nel catalogo. Non equiparare questo caso alla scadenza didattica: non è stata dimostrata l’applicazione di una nuova finestra didattica ad un’edizione già pubblicata.
