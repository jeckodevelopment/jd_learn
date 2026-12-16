# Collaudo Joomla — fine promozionale e accesso personale

16 dicembre 2026, Joomla 6.2.2, Atum/Cassiopeia, Chromium, 0.74.69-dev. Unicamente corsi e identità sintetici. Invio Joomla disabilitato, task Outbox disabilitato e mai eseguito. Le due precedenti righe sintetiche sono rimaste Pending con zero tentativi.

## QA-07469-EVENING-MYCOURSES-PROMOTION-END

1. Prima della correzione, impostando soltanto **Publication ends (excluded)** nel passato, il corso scompare dal catalogo pubblico. Due iscritti della stessa edizione, uno **Not started** e uno **In progress**, non vedono più **Start** o **Resume** in **My courses**, mentre l'aula rimane fruibile.
2. Installato il pacchetto da collaudo con entrambe le correzioni. Con la stessa sola data di fine pubblicazione il corso rimane assente dal catalogo. Nella vista personale il primo iscritto apre la prima lezione da **Start**, il secondo apre quella in corso da **Resume**.
3. Sospendendo la sola iscrizione del secondo discente scompare **Resume**, ma non lo storico. Dopo riattivazione tornano la stessa edizione e **Resume**. Le date del corso e lo stato dell'iscrizione sono stati ripristinati.
4. Su un discente con sei iscrizioni, con limite di lista temporaneo 5, cinque schede alla prima pagina e una distinta alla seconda, senza duplicati. Filtro **Completed**: un risultato con 100% e **Review**. Filtro **Not started**: messaggio senza risultati e collegamento al catalogo. Ripristinato il limite 20 e verificato il valore salvato.
5. Il collaudo storico **QA-UI-07438-UI14-FULL** in [questo verbale](QA_EVIDENCE_0.74.38_2026-12-12.md) copre immagini/docente, adattamento, azioni, attestato personale e accesso allo storico con e senza livello didattico. Il presente retest copre la regressione #1805 per la quale era stata revocata l'accettazione. Perimetro UI-14 / AC-141, non rinnovi esterni né emissione/rigenerazione attestati.

## QA-07469-EVENING-UNTIMED-PROMOTION-END

1. Sullo stesso corso e con quiz graduato senza timer, un tentativo 1/2 aveva già una risposta salvata. Prima della correzione, la sola fine promozionale non impediva l'aula ma la riapertura di **Open quiz** dava 403; togliendo la sola data promozionale riapparve la risposta.
2. Con la correzione, la sola fine promozionale non impedisce di ritrovare quel tentativo 1/2 e la risposta selezionata. Impostando invece una vera fine didattica nel passato, la riapertura dà 403. Ripristinate entrambe le date. Il controllo non richiede un nuovo tentativo o il cambio della scadenza già registrata.
3. Con l'iscrizione sospesa, un'azione ordinaria di salvataggio da schermata aperta segnala che l'accesso non è disponibile e disattiva i comandi; dopo riattivazione e riapertura resta la sola risposta già confermata. Non è un test di disconnessione o retry di rete, né di un nuovo quiz a tempo.

## QA-07469-EVENING-CONSENT-SINGLE-MAIN

- Con il pacchetto precedente, il pannello di avviso di revoca in Cassiopeia ha due `main`: quello del template e quello di JD Learn.
- Installato in-place il pacchetto di retest. Il pannello con collegamento assente o non disponibile ora espone un solo `main`, di proprietà del template. La sezione del componente conserva il proprio nome accessibile, il titolo **Email preference**, l’avviso e i collegamenti **JD Learn preferences** e **Back to courses**.
- Con un template Joomla indipendente, attivato solo per il collaudo, rilevato un solo `main`, lo stesso titolo e la stessa regione nominata; a 1363 CSS px non compare overflow. L’avviso è stato verificato anche con lingua Site it-IT, mantenendo un solo landmark. Ripristinati en-GB e **Cassiopeia - Default**.
- Il contenitore modificato racchiude allo stesso modo i tre stati. Il [verbale precedente](QA_EVIDENCE_0.74.69_2026-12-16_CHECKOUT_AND_REVOCATION.md#revoca-36-rese-reali-ui-25-resta-parziale) copre conferma, successo e avviso con token reali della fixture sintetica, IT/EN, due temi e tre viewport; lì il solo blocco UI-25 era il `main` annidato, rimosso e ricollaudato qui. Nessuna attivazione opt-in o email ripetuta nel retest.

## QA-07469-EVENING-TEACHER-BIDIRECTIONAL-CHECKOUT

1. Il docente sintetico collegato entra da **Edit profile**. Con il pacchetto di partenza, il secondo operatore vede l’errore di check-out ma trova Title e **Save & Close** attivi. Non viene tentata alcuna scrittura.
2. Con la correzione, l’amministratore vede titolo, avviso e **Close**, senza form, pulsanti di salvataggio o Versions. Chiudendo e riaprendo, il blocco permane. Con **Cancel** della sessione titolare, il backend torna modificabile.
3. In direzione opposta, l’editor backend aperto nega **Edit profile** al docente. Dopo **Cancel** dell’amministratore, il docente riapre e può salvare. I due editor sono stati chiusi senza modifiche durante il check-out. La delega temporanea **Registered → Edit Own** è tornata a **Inherited**; il comando frontend scompare.

## QA-07469-EVENING-TEACHER-RELATION-REINSTALL

Pubblicata V2 solo per nuove iscrizioni, con un docente sintetico associato. Il registro conserva le due iscrizioni V1; un discente nuovo resta in V2 al 20% dopo aver completato una lezione. Dopo l’installazione in-place di una build successiva con lo stesso numero 0.74.69-dev, le tre assegnazioni restano distinte e con gli stessi progressi; il profilo mantiene valore del campo pubblico, stato, associazione, account collegato e tre revisioni. Ripristinando la revisione precedente, il campo torna da B ad A anche sul profilo pubblico. Una nuova iscrizione entra in V2 allo 0%: i gruppi Joomla restano Registered, senza migrazioni o nuovi privilegi. Cambiando temporaneamente il nome pubblico del docente, il profilo mostra il nuovo nome, mentre **My courses** sulla V2 conserva il nome congelato; il titolo del profilo viene ripristinato.

Sul corso pubblicato, due descrizioni editoriali vengono salvate con i normali comandi senza ritirarlo. **Versions → Restore** da B ad A conserva docente e V2 pubblicata (2 moduli, 5 lezioni); la descrizione iniziale viene riportata al valore precedente. Da V1 in sola lettura, **Recover as a new draft** crea V3 Draft senza pubblicare: quattro iscrizioni restano nelle medesime edizioni, con 20%, 0%, 0%, 0%.

L’installazione tra due build con uguale versione non dimostra l’esecuzione di una migrazione di schema da una versione precedente. CORE-16 resta parziale.

## QA-07469-EVENING-DASHBOARD-LOGIN-LOCALE

Prima della correzione, la dashboard personale (diversa dalla lista My Courses) mostra una chiave grezza nella pagina di errore 401. Dopo l’installazione della candidata #1823, da ospite e dopo logout restituisce 401 senza dati personali e mostra una richiesta di accesso tradotta in inglese e in italiano. Da utente autenticato torna a mostrare la propria dashboard. Il pacchetto CI e quello collaudato sono identici byte per byte. La lingua predefinita è stata ripristinata a en-GB. CFG-03 resta parziale.

## Identificazione delle build

- [#1823](https://github.com/jeckodevelopment/jd_learn/pull/1823), codice `85e692aac3c1ea5a4e2adb9141c4e8514c688c01`, SHA-256 `22793f8b3c4ce7951ccf47dad31dee6d6183f290334eed7e26ab943b866255e4`. [Artefatto CI](https://github.com/jeckodevelopment/jd_learn/actions/runs/49867871389/artifacts/17032969020).
- [#1825](https://github.com/jeckodevelopment/jd_learn/pull/1825), codice `e8e5add37ba8b2e8e9096b7d7edf395c865fda02`, SHA-256 `44776090be52cbb67300114b18cb0449c41ea217d18b5c45f6071795978bdf93`. [Artefatto CI](https://github.com/jeckodevelopment/jd_learn/actions/runs/49871915022/artifacts/17034677230).
- [#1826](https://github.com/jeckodevelopment/jd_learn/pull/1826), codice `a6188d284d3974fcaa3437eb094fea23116035b7`, SHA-256 `5fe2cfd373a5dbc0dd4d0025f01299a79daf4875800611114d3c47bb3d526600`. Compilazione locale con i sorgenti della candidata.
