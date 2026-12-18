# Verbale Joomla 0.74.69-dev – Reset obbligatorio tramite il profilo nativo

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Reset obbligatorio e conservazione delle iscrizioni

Per un solo discente sintetico con E13 V8 a 0% ed E15 V10 a 20%, l'amministratore Joomla ha consentito temporaneamente l'accesso e impostato Require Password Reset. Dalla scheda, il normale Sign in to start apriva il form com_users. Il login con la credenziale corrente conduceva a Edit Your Profile con requisito di modifica. Tornare normalmente alla scheda prima di completarlo rimandava al profilo, senza Resume.

Salvata la nuova credenziale solo nel profilo Joomla con esito «Profile saved», l'area personale conservava 20% e 0%. Logout e nuovo login dallo stesso com_users conducevano di nuovo al corso con Resume. Verificato lato amministrativo che il flag era tornato No e che l'account sintetico fosse nuovamente bloccato; coda invariata, 19 sole righe sintetiche e zero tentativi. Nessuna credenziale nel verbale. Non è recupero via email, registrazione pubblica, MFA o IdP.

## Avvio sequenziale e guardia di pubblicazione

Corso sintetico con navigazione Sequential; A, B e D richieste, C opzionale con prerequisito esplicito A. Con tutte le attività richieste al giorno 1, preflight e pubblicazione nativa bloccavano e lasciavano corso Unpublished e V1 Draft. Impostando solo la lezione D successiva al giorno 0 (campo vuoto) e lasciando A/B al giorno 1, preflight verde e Approve and publish riuscito. Al primo accesso reale, il nuovo discente V1 restava a 0% senza lezione o Mark disponibili: A/B future, C/D bloccate dalla sequenza. Quindi un giorno 0 nominale non garantiva una prima attività obbligatoria fruibile all'avvio, come richiesto dall'aiuto dell'editor e dalla guida docente. [#2020](https://github.com/jeckodevelopment/jd_learn/issues/2020), nessuna correzione in questo verbale.

In V2 cambiata solo A a giorno 0. Un altro discente nuovamente iscritto ha potuto fare Mark su A con Invio e arrivare a 33%; B futura, C/D ancora vincolate. Il registro conserva l'altra iscrizione V1 Active / Not started 0%, nessuna migrazione automatica. Riscontro positivo di sequenza e denominatore nel caso osservato; non equivale da solo a una decisione sulla raggiungibilità a fine finestra.

## Migrazione esplicita di un completamento testuale

Un'iscrizione V1 completata al 100%, confronto nativo con V10. Un solo elemento testuale completato e No transfer di default. La scelta esplicita per stesso titolo disabilitava Confirm fino a Refresh preview, che mostrava Completions to transfer: 1. Il motivo digitato prima del refresh è stato reinserito e la conferma effettuata solo sull'anteprima fresca.

Registro da otto a nove: sorgente Migrated con 100%, Completed e data originaria invariati, nuova V10 Active 20% senza data di completamento. In My courses si vedevano l'assegnazione attiva e la storica al 100%. Resume della nuova mostrava completato il solo testo mappato e apriva il successivo; audio e Vimeo non accreditati. Nessun certificato trasferito o emesso e nessuna deduzione sui payload quiz preesistenti.

In una seconda sorgente sintetica V3, digitare Internal reason, scegliere l'equivalenza e fare Refresh preview manteneva la mappa (0→1) ma cancellava ancora il motivo. Nessuna conferma o mutazione: nove iscrizioni, la sorgente ancora Active 50%. [#2022](https://github.com/jeckodevelopment/jd_learn/issues/2022), osservazione UX senza ulteriore downgrade.

## Finestra conclusa prima del rilascio obbligatorio

Nella V3 dello stesso corso sequenziale, una sola differenza da V2: la lezione B richiesta conservava rilascio relativo al giorno 1 e aveva fine assoluta 18 dicembre alle 18:00 UTC. Pubblicazione prima di tale fine, intorno alle 15:13 UTC. Preflight solo avvisi facoltativi, revisione con una sola lezione modificata e coorti V1/V2 conservate; Publish update ha pubblicato V3. Un nuovo discente ordinario ha scelto Enroll and start: Joomla ha restituito 409 «A required lesson cannot be reached within the course availability window.» Il registro resta con due sole assegnazioni (V1 0%, V2 33%), nessuna iscrizione parziale. [#2021](https://github.com/jeckodevelopment/jd_learn/issues/2021) documenta il divario tra controllo iniziale assente e rifiuto all'iscrizione.

La guardia di pubblicazione non supera il criterio EDGE-03/criterion_07; non confondere questo con il rispetto dei prerequisiti e la sequenza già osservati. Rimangono validi e consultabili i verbali positivi precedenti di AUT-03 e EDGE-03; le accettazioni complessive passano a Parziale per le sole regressioni qui descritte. Nessuna modifica runtime.

**Controllo positivo V4.** Cambiata soltanto B: inizio assoluto 15:19 UTC, senza fine o ritardo relativo. Pubblicazione conserva entrambe le coorti. Il discente prima rifiutato si iscrive nella V4; Mark A → 33%, B indica l'ora ma è senza link. Nella stessa sessione, dopo 15:19 il reload rende B raggiungibile, ancora 33%, con C e D bloccate. Aprire B non modifica il progresso, Mark B → 66% e sblocca C/D. Mark D senza aprire C → 100% e completamento salvato; C resta Not started / Optional. Nel registro E19 V4 Completed alle 15:19:20 UTC, E16 V1 0% ed E17 V2 33% invariati. Positivo per sequenza, denominatore e sblocco temporale; non annulla #2020 o #2021.

## Nome Joomla corrente e snapshot attestato

Modificato temporaneamente soltanto il Name di un discente sintetico. La lista e il dettaglio del suo attestato emesso conservavano il nome originario nello snapshot, codice e data immutati; Completed courses without a certificate mostrava invece il nuovo nome corrente dell'account. Il PDF scaricato con nome utente modificato e dopo ripristino era identico: 1.580 B, una pagina, SHA-256 `3d5d24bbc1b14f7764139ace6ab2ef5a5bb87638d344cca4f72380c4bee12aa1`; il testo del PDF riportava il nome originario. Verificato ripristino del solo Name. Nessuna nuova emissione o promozione.

Riscontro supplementare separato: a desktop Cassiopeia, 23 nodi di testo visibili con sfondo pieno risolvibile, contrasto minimo 7,59:1. Da Hide curriculum, Tab rendeva evidente un outline 3 px entro il viewport su modulo, lezione, materiali e presentazione. Non equivale a verifica zoom, reflow, lettore di schermo o WCAG completa.
