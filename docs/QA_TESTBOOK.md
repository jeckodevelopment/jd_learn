Warning: truncated output (original token count: 113956)
Total output lines: 3334

## CORE-11 — descrizione pubblica dei percorsi formativi (CORE-11-pathway-content)

**Collaudo manuale Joomla: In attesa.** Abilitare un content plugin di prova che formatti un marcatore sicuro e aggiunga markup attivo; aprire un percorso formativo pubblicato e accessibile e verificare che la formattazione sicura compaia, mentre script, iframe e handler restino rimossi. Ripetere con lingua/accesso/categoria non visibili e verificare che il percorso non sia esposto. Provare inoltre la descrizione SEO e l'accesso autenticato.

## CORE-11 — plugin di contenuto nel corpo della lezione in aula (PR candidata)

**Collaudo manuale Joomla: In attesa.** Abilitare un plugin `content` di prova che aggiunga una marcatura innocua e, separatamente, markup attivo. Con un account iscritto, aprire una lezione disponibile: la marcatura deve comparire una volta sola, mentre script, iframe e handler devono essere rimossi. Verificare che il plugin riceva il testo e i soli metadati editoriali, senza ID d'iscrizione o dati dello studente. Provare poi una lezione bloccata da prerequisito e una non ancora disponibile per calendario: il contenuto non deve essere inoltrato né esposto. Ripetere con un ospite e con un account senza iscrizione: l'accesso all'aula deve essere negato prima del dispatch.

## CORE-13 — breadcrumb della scheda docente (PR candidata)

**Collaudo manuale Joomla: In attesa.** Aprire un profilo docente da una scheda corso o da un elenco: il breadcrumb deve terminare con il titolo del docente. Aprire poi lo stesso profilo tramite una voce menu diretta configurata con il docente selezionato: il titolo non deve comparire due volte. Ripetere con il menu in italiano e inglese e con URL SEF attivi, quindi verificare che il profilo resti accessibile anche via URL diretto. Annotare voce menu, lingua, URL e breadcrumb risultante.

---

## CORE-11 — plugin di contenuto nella descrizione pubblica delle categorie (PR candidata)

**Collaudo manuale Joomla: In attesa.** Configurare un plugin `content` che aggiunga una marcatura innocua al testo ricevuto. Aprire una categoria pubblica da ospite e verificare che la descrizione venga elaborata una sola volta nel contesto `com_jlms.category`, mantenendo titolo e lingua corretti. Provare input con script, handler inline e iframe: nessun markup attivo deve sopravvivere. Aprire poi una categoria non pubblica come utente autorizzato e verificare che il contenuto resti visibile secondo ACL senza invocare il plugin. Verificare SEO description e layout mobile.

---

## CORE-16 — storico del profilo docente e tag nativi (PR #1091)

**Collaudo manuale Joomla: In attesa.** In un sito di test con cronologia contenuti abilitata, aprire un docente associato a un corso pubblicato. Aggiungere un tag Joomla, salvare e creare una seconda revisione rimuovendo il tag e modificando la biografia. Dal pannello Versioni ripristinare la prima revisione: il titolo/biografia e il tag devono tornare ai valori salvati; la revisione corrente deve avanzare. Verificare che la versione didattica assegnata al corso mantenga contenuto, hash e data originali. Ripetere con cronologia disabilitata e confermare che il salvataggio resti possibile senza voci Versioni. Annotare versione Joomla, ruolo, lingua, corso/versione assegnata e risultato.

**Verifica automatica:** `tests/joomla-teachers.php` controlla snapshot taggato/vuoto, ripristino tramite il modello Joomla e immutabilità della versione assegnata; la suite è eseguita dalla CI su sito disposable.

---

## CORE-20 — ordinamento del registro iscritti (PR candidata)

**Collaudo manuale Joomla: In attesa.** Aprire il registro iscritti di un corso e ordinare per studente, versione, stato, progresso e attività, verificando il verso crescente/decrescente e l’ordine stabile quando i valori coincidono. Applicare prima ricerca, stato e versione, quindi cambiare ordinamento: i filtri devono restare attivi e la lista ripartire dalla prima pagina. Verificare anche il comportamento con lista vuota e con un ordinamento non valido, che deve essere rifiutato senza mostrare risultati non filtrati.

---

## CORE-20 — filtri e ordinamento della lista Docenti (PR #1105)

**Collaudo manuale Joomla: In attesa.** In **JD Learn → Docenti**, filtrare per autore del profilo e verificare che compaiano solo i profili creati dall’utente selezionato. Ordinare il numero di corsi assegnati in entrambi i versi e verificare che i conteggi corrispondano ai corsi visibili all’operatore. Combinare autore, stato, lingua e ricerca; provare reset, paginazione e lista vuota. Con un ruolo che non gestisce tutti i docenti, verificare che le opzioni autore non rivelino profili fuori dal proprio ambito. Registrare versione Joomla, ruolo e risultati osservati.

---

## CORE-20 — ricerca e filtri dell’elenco Percorsi (PR #1088)

**Collaudo manuale Joomla: In attesa.** Nell’amministrazione aprire JD Learn → Percorsi. Verificare ricerca per titolo, alias e ID; filtri categoria, livello di accesso, lingua e cestino; ordinamento per titolo, categoria, stato, accesso, lingua e revisione; paginazione e limite righe. Provare combinazioni di filtri, pulizia della ricerca, risultati vuoti e ritorno da una modifica o da una transizione toolbar. Con un operatore autorizzato verificare che le azioni toolbar esistenti continuino a operare sui soli elementi selezionati. Registrare versione Joomla, ruolo, lingua, combinazione e risultato osservato.

---

## DOC-03 — illustrazioni accessibili di catalogo, aula e profilo docente (PR #1082)

**Verifica automatica:** la CI esegue `tests/doc03-accessible-illustrations.py` tramite `tools/check.py`; controlla i quattro SVG, semantica immagine, titolo/descrizione ARIA, link alle guide e testi alternativi.

**Collaudo manuale Joomla: In attesa.** Su un pacchetto installato confrontare ogni illustrazione con la vista corrispondente; verificare ordine dei contenuti, etichette e comandi visibili per uno studente e un docente autenticati. Provare la lettura con screen reader o funzione equivalente e accertare che l’alternativa testuale descriva struttura e azioni. Segnalare ogni differenza, senza usare esempi fittizi come prova del comportamento runtime. Registrare build, lingua, ruolo, viewport, risultato e riferimento visivo. Le illustrazioni sono schematiche e non costituiscono screenshot di un sito reale.

---

## SECDEV-02 — Verifica formale 23 servizi Joomla e collaudi residui (26/11/2026 · PR #1057)

**Criterio tecnico con evidenza:** `SECDEV-02/criterion_04` è verificato dal registro delle 23 decisioni Joomla e dal nuovo gate `tests/secdev02-core-decision-signoff.py` con fixture negative. Non introduce nuove funzionalità nel componente e non sostituisce la revisione degli altri criteri.

**Sviluppo/CI ancora da completare:** 15 criteri CORE (`CORE-01, CORE-04` × 2, `CORE-05, CORE-06, CORE-07, CORE-09, CORE-10, CORE-11, CORE-13, CORE-15, CORE-16, CORE-19, CORE-20, CORE-21`) richiedono la verifica completa delle combinazioni descritte nel verbale `docs/SECDEV_02_IMPLEMENTATION_CLOSEOUT_2026-11-26.md`. Le regressioni integrate costituiscono evidenze parziali, non accettazione del criterio.

**Collaudo manuale Joomla: In attesa.** Per i 6 criteri esterni (`CORE-02, CORE-08, CORE-12, CORE-18, CORE-22, CORE-23`) eseguire test con MFA/IdP, policy di conservazione, provider media, SMTP, host updater/backup/restore e plugin consumer reali. Verificare inoltre sul sito ACL per-record, checkout concorrente, menu e lingua, Finder, tutte le viste private/sessioni/cache e User Actions Log. Registrare data, ambiente, versione Joomla, account/ruolo, precondizioni e risultato di ogni prova; non compilare "Eseguito" senza esito osservato.

**Decisione di rilascio:** SECDEV-02 resta Parziale. Il gate `tests/secdev02-closure-readiness.py --require-complete` deve continuare a bloccare qualsiasi promozione complessiva priva di prove.

## SECDEV-02 / CORE-01, CORE-03, CORE-07 — Gerarchie, revoche ACL e menu IT/EN (26/11/2026)

**Evidenza automatica candidata:** `tests/joomla-categories.php` crea una gerarchia pubblica di tre livelli con categorie native, controlla l'ordine degli antenati e verifica che restrizioni di accesso, stato o lingua sul genitore rendano inaccessibili anche i nipoti. Una ricollocazione nativa sotto una categoria limitata e il successivo ripristino devono rispettare immediatamente la gerarchia. Sul corso pubblicato viene esercitata la revoca/ripristino nella medesima applicazione attraverso quattro proiezioni: URL del corso, disponibilità alla didattica per iscritti, scelta categoria del catalogo e categoria discendente, senza cache di visibilità stantia. Il test verifica inoltre i record di menu Joomla per elenco categorie e dettaglio categoria in italiano e inglese, lingua, accesso, pubblicazione e destinazione esatta.

**Verifica HTTP candidata:** `tests/categories-http.py` esegue entrambe le modalità SEF con menu selezionato mediante `Itemid`. Una revoca del genitore deve rendere inaccessibili sia la voce di dettaglio sia l'URL diretto del corso, mentre il ripristino deve consentire di aprire nuovamente la voce senza cambiare sessione. Restano i test preesistenti su lingua associata, fallback e gerarchia.

**Collaudo manuale Joomla: In attesa.** Con tre livelli di categorie e una combinazione di pubblicazione, lingua, ordinamento e livelli ACL verificare catalogo, aula e link diretti, inclusi utenti già iscritti. Revocare realmente ruoli/gruppi nella stessa sessione e verificare iscrizione, area personale e aula. Collaudare le voci menu italiane e inglesi con associazioni, breadcrumb, URL SEF e non SEF, alias modificati, ruolo guest e login; annotare separatamente i casi da correggere.

**Criteri non promossi automaticamente:** il test di revoca dei livelli sui contenuti non dimostra ancora tutte le permutazioni della revoca gruppi Joomla o dei menu di ogni vista; SECDEV-02 rimane Parziale fino al completamento della parte implementativa e della relativa prova, con accettazione manuale distinta.

## SECDEV-02 / CORE-16 e CORE-20 — Checkout, storico e filtri admin (26/11/2026)

**Verifiche automatiche candidate:** `tests/joomla-courses-ui.php` introduce un editor concorrente che blocca il corso pubblicato mediante checkout nativo: una transizione verso il cestino deve essere respinta, senza alterare stato, revisione o puntatore della versione didattica assegnata. Si verifica inoltre che lo snapshot pubblicato (stato, hash, data) e il numero di revisioni native `#__history` non cambino. Per CORE-20 vengono esercitati sette filtri di lista amministrativa con input invalidi (pubblicazione, categoria, autore, docente, accesso, lingua, checkout); ciascun filtro deve restituire zero record e totale zero, e dopo il reset devono riapparire esattamente i tre record autorizzati. È prova di regressione sul modello nativo, non accettazione HTTP integrale.

**Collaudo manuale Joomla: In attesa.** Da due sessioni editor contemporanee provare checkout, modifica, revisione e ripristino storico su corso, lezione, docente e percorso, verificando che le versioni didattiche già assegnate non cambino. Sulle liste amministrative verificare toolbar per ruoli diversi, Search Tools e filtri combinati, paginazione, batch, messaggi d'errore, recupero dei dati dopo validazione fallita e accesso a record non autorizzati. Documentare gli esiti separatamente dalla CI.

**Test manuale aggiunto — PR #1087, CORE-20:** nella lista Corsi cercare e selezionare categoria, livello di accesso, autore e docente con i controlli Joomla; verificare filtro, combinazioni, reset e paginazione. Nel form corso cercare e assegnare due o più docenti, salvare, riaprire e verificare i valori selezionati. Controllare uso da tastiera, nome/descrizione accessibile e resa mobile/desktop. **Stato: in attesa del merge e del pacchetto CI; non eseguito.**

## SECDEV-02 / CORE-13 e CORE-15 — Router editoriali e transizioni massime (26/11/2026)

**Evidenza automatica candidata:** `tests/joomla-pathways.php` esegue direttamente il decoder nativo del router per sette viste editoriali (corso, categoria, percorso, docente, modifica docente, aula, quiz), verificando ID semplici, ID con alias, alias storici, zeri iniziali e rifiuto di segmenti non validi, con query string o troppo grandi. La stessa fixture verifica sei batch non validi di transizioni sui percorsi (vuoto, duplicato, ID stringa/zero, oltre 100 record, stato non supportato), preservando stati, revisioni e ordine delle associazioni ai corsi. Si aggiunge ai test già presenti su permessi per-record e checkout concorrente. L'esito resta da attestare sulla CI finale.

**Collaudo manuale Joomla: In attesa.** Eseguire URL diretti e breadcrumb di corso, docente e percorso con SEF attivo/disattivo, lingua IT/EN, alias modificati e menu associati. Verificare separatamente transizioni singole e massive su percorsi, lezioni e docenti con due editor e checkout/ACL distinti; un solo record negato non deve causare aggiornamenti parziali. Non confondere evidenza CI e accettazione del sito.

## CORE-09 — Tag Joomla nativi sui percorsi (PR #1081 candidata)

**Stato:** collaudo manuale In attesa; CI candidata da completare. Crea un tag Joomla pubblicato, assegnalo a un percorso, salva e ricarica la scheda. Verifica che la selezione si ripristini, che la rimozione elimini soltanto il collegamento del percorso, che il riassegnamento funzioni e che il contenuto tag/UCM sia registrato con il contesto `com_jlms.pathway`. Controlla inoltre visibilità della scheda in base a ACL e lingua prima di accettare l'accesso dalla ricerca per tag.

## SECDEV-02 / CORE-10 e CORE-11 — Campi multilingua e content plugin (26/11/2026)

**Prova automatica candidata:** `tests/joomla-course-fields.php` crea due campi `com_jlms.course` nei cataloghi di lingua `en-GB` e `it-IT` attraverso il modello nativo Joomla, richiede la preparazione dei valori per entrambe le lingue e verifica che non compaiano campi della lingua opposta. Sul content plugin verifica la sanitizzazione prima della ricezione dell'evento e dopo la modifica, impedendo script, handler inline e URL attivi. Un oggetto sorgente con ID diverso da quello autorizzato deve essere respinto prima del dispatch. Restano le prove esistenti su campi docente e contenuti pubblici; la CI deve attestare il risultato sull'HEAD.

**Collaudo manuale Joomla: In attesa.** Creare campi per corsi, docenti e lezioni con lingue, gruppi di accesso e stati diversi. Controllare guest/studente/docente, override template IT/EN, plugin editor/content installati e la mancata esposizione di lezioni o dati privati agli eventi pubblici. Verificare che nessun HTML attivo venga persistito o visualizzato. Registrare separatamente i risultati di sito, senza equipararli alla CI.

## SECDEV-02 / CORE-06 — Chiavi lingua concatenate staticamente (26/11/2026)

**Verifica automatica candidata:** `tests/secdev02-core06-runtime-keys.py` riconosce anche le chiavi Joomla `Text::_`/`sprintf`/`plural`/`script` costruite esclusivamente concatenando frammenti PHP letterali, e le verifica contro i cataloghi IT/EN del client corretto. Fixture negative provano una chiave composta assente e una concatenazione dipendente da variabile che non deve essere presentata come copertura statica. Gli usi realmente dinamici restano esplicitamente fuori dalla certificazione. L'esito va acquisito sul commit finale della CI.

**Collaudo manuale Joomla: In attesa.** Verificare IT/EN con override di lingua, messaggi di errore e notifiche nei ruoli guest/docente/amministratore; controllare anche modelli email personalizzati e provider reali. Non promuovere il criterio per la sola copertura statica.

## SECDEV-02 / CORE-04 — Tentativi di modifica forgiata del docente (26/11/2026)

**Verifica automatica candidata:** `tests/joomla-teachers.php` prova separatamente la modifica illecita di account collegato, categoria, pubblicazione, livello d'accesso, lingua e tag con un utente autenticato privo dei privilegi editoriali. Per ciascun tentativo l'intero stato persistito del docente e la mappa nativa Joomla dei tag devono restare identici; il modello viene poi riportato all'utente editor autorizzato. Questo amplia la regressione sull'identità corrente senza attestare l'accettazione di CORE-04.

**Collaudo manuale Joomla: In attesa.** Con due account reali (docente collegato al proprio profilo e operatore delegato), verificare che la modifica dei campi consentiti sia possibile e che richieste modificate per account collegato, categoria, pubblicazione, accesso, lingua e tag non producano modifiche involontarie. Provare anche checkout e storicizzazione, senza attribuire alla CI il collaudo del sito.

## SECDEV-02 / CORE-04 — Limiti delle operazioni massive docenti (26/11/2026)

**Evidenza automatica candidata:** `tests/joomla-teachers.php` estende il test nativo Joomla con selezione vuota, ID duplicati, ID in formato stringa, ID zero, batch di 101 elementi e transizione non ammessa. Ogni rifiuto deve conservare stato e revisione di entrambi i docenti. La suite verifica già separatamente checkout concorrente, utente non autorizzato, record assente e rollback. Il test è da confermare nella CI del commit finale.

**Collaudo manuale Joomla: In attesa.** Selezionare due docenti con stati differenti e ripetere le operazioni massive con ruoli delegati e checkout concorrente. Verificare che le richieste alterate o fuori limite non cambino alcun record, le relazioni con corsi o gli storici. Non considerare il controllo automatico un'accettazione manuale di CORE-04.

## LCM-03 — Cancellazione dei percorsi con riferimenti di estensioni terze dichiarati (PR #956)

**Evidenza automatica:** [CI #45065520029](https://github.com/jeckodevelopment/jd_learn/actions/runs/45065520029), 4/4 superati su PHP 8.3/MySQL 8.4, PHP 8.4/MariaDB 10.6 e Chromium; test `tests/joomla-pathways.php` con una tabella esterna collegata mediante FK `ON DELETE CASCADE`. La cancellazione di un percorso cestinato con un record esterno deve fallire, conservando percorso e record. Una volta rimossa la dipendenza, è consentita soltanto la purga del percorso vuoto e autorizzato.

**Collaudo manuale: Non eseguita.** Verificare su Joomla di prova ACL, CSRF, checkout e ripristino, utilizzo di un corso da più percorsi, estensioni che dichiarano una FK e integrità degli storici. Le integrazioni senza FK, con relazioni opache o fuori database richiedono audit dedicato e non sono automaticamente coperte. Non confondere il risultato della CI con l'accettazione funzionale.

**CAT-02 — calendario malformato dell'anteprima (collaudo Joomla manuale pendente):** verificare che l'anteprima testuale consentita si apra per lezione disponibile; con dati di disponibilità storici non validi la richiesta diretta deve restituire 404 senza dettagli tecnici né contenuto, mentre il programma pubblico non offre il collegamento; ripristinata una pianificazione valida, l'anteprima torna accessibile. Eseguire con ospite e account autorizzato; test automatico Joomla in `tests/joomla-publication.php`.

**CAT-02 — anteprime pubbliche nella scheda corso (PR #893, collaudo manuale pendente):** su corso pubblicato con anteprime abilitate, verificare che una lezione testuale disponibile e marcata `preview` mostri il collegamento e sia apribile; una lezione video/audio marcata `preview` non mostri il collegamento e che l'URL diretto venga negato; nessun collegamento per flag o opzione disabilitati. Controllare guest, utenti autenticati e regressioni iscrizione/ripresa. Verifica automatica contrattuale: `python3 tests/cat02-public-preview-contract.py` nella CI. Questo intervento non completa CAT-02 né modifica l'accettazione Joomla.

## LES-02 — filtro HTML dei campi pubblici percorso e docente (21/11/2026)

**Automatico:** `tests/joomla-pathways.php` e `tests/joomla-teachers.php` salvano descrizioni/biografie con `<script>`, `<iframe>`, attr…103956 tokens truncated…enza di token nei log e nei Referer di terze parti.
3. **Override:** installare override delle 17 viste frontend e delle 29 amministrative in template Joomla di prova, dove pertinente, inclusi `edit.php` per corso/percorso/docente; controllare mobile/desktop, toolbar, menu, ACL, testi lunghi e script WAM. Eventuali differenze con i 46 punti d'ingresso nativi vanno documentate.
4. **Sessioni:** ripetere la pagina bearer con guest e due account distinti, cache browser/proxy e query-string alterate; nessun dato del primo utente deve comparire al secondo.

Registrare sempre ambiente, versioni, passi e risultati separatamente dalla CI. Non pubblicare token di consenso o altri dati personali in issue/PR/log.

### SECDEV-02 — prove CORE-04/05/06/07/09/14/20 successive al lotto nativo

**Stato: NON ESEGUITO.** Non sostituire con l'esito dei test automatici.

- Su Joomla 6.2.1 provare aggiunta, modifica e rimozione dei tag di docente e corso in un form reale, anche con due editor e ruolo che può modificare soltanto il proprio profilo; tag di terzi non modificabili.
- Installare override Joomla per ciascuna tipologia di vista presente nell'inventario `docs/SECDEV_02_CORE05_LAYOUT_INVENTORY_1.0.0.json`, sui template desktop e mobile previsti; verificare CSS isolato, hook e accessibilità.
- In Smart Search ricostruire il vero indice prima/dopo variazione di categoria, permessi, lingua e pubblicazione del corso; verificare la sparizione dei risultati non più accessibili e i tempi su catalogo grande.
- Verificare IT/EN e override di lingua nei messaggi dinamici, nelle viste, nei controlli di errore e nei modelli di notifica.

Registrare ambiente, ruoli, versione, selettori/URL anonimizzati, risultati attesi e riscontrati. I collaudi restano distinti dalle prove CI e dall'eventuale chiusura dei criteri implementativi.


### SECDEV-02 / CORE-22 — confine ZIP installabile dopo PR #1058

**Test automatici:** `python3 tests/secdev02-package-core-boundary.py --self-test` e controllo sul package costruito in CI. Bloccano costituenti e file estranei, manifest incoerenti, percorsi non sicuri, ZIP con membri duplicati e percorsi esterni ai namespace dell'estensione. Il risultato non equivale a un'installazione Joomla di produzione.

**Collaudo manuale Joomla: NON ESEGUITO.** Su installazione di test Joomla 6.2.1, estrarre il ZIP effettivo dall'artefatto CI, installare o aggiornare JD Learn dalla versione precedentemente distribuita. Verificare Gestione estensioni (component, library, provider, Task/Privacy/System/Finder/User/Actionlog), integrità degli aggiornamenti, assenza di file estranei nel core Joomla e funzionamento delle funzioni già pubblicate. Ripetere su ambiente omologo a quello di destinazione; registrare versione PHP/DB, esito e rollback, senza esporre credenziali.


### SECDEV-02 — accettazione successiva al signoff implementativo #1059

**Stato del collaudo manuale: NON ESEGUITO.** Il gate `tests/secdev02-engineering-signoff.py` riconcilia 17 ambiti tecnici già coperti da test automatici obbligatori: non marca alcun test sul sito come superato.

Per l'accettazione preparare due editor con privilegi diversi, due studenti in sessioni separate, categoria padre/figlio, corsi e lezioni pubblicati/archiviati, docente con tag/campi e menu IT/EN. Verificare revoche a sessione aperta, batch misti e rollback, gerarchie e riordino, workflow/storico, filtri invalidi e ripristino, plugin Content, language override, navigazione SEF, cronologia, route dirette e cache browser/proxy. Registrare per ogni prova il risultato osservato e le versioni PHP/Joomla/database.

I sei ambiti **esterni** rimangono separati: CORE-02 (MFA/provider account), CORE-08 (policy di retention e Privacy), CORE-12 (provider media e proxy), CORE-18 (SMTP e mail template reali), CORE-22 (upgrade e restore su hosting target), CORE-23 (plugin/consumer terzi). Un fallimento di collaudo va aperto come issue riproducibile e corretto a livello di implementazione, senza travasare una verifica ambientale su una funzione Joomla duplicata.

Non dichiarare concluso SECDEV-02 nel registro canonico fino ai collaudi richiesti e alla verifica completa delle evidenze.


## LES-01–04 — collaudo post chiusura implementativa (26/11/2026)

**Stato: NON ESEGUITO.** Il lotto di sicurezza LES-02 copre con CI la sanificazione di lezioni, trascrizioni, anteprime pubbliche storiche e href esterni; non sostituisce il collaudo effettivo dei plugin Joomla installati.

1. Con un **Super User** e un **Editor**, incollare in un corso, una scheda percorso, una biografia docente, il corpo di una lezione e una trascrizione audio/video: un paragrafo con grassetto, un iframe, uno script, un'immagine di tracciamento con evento \`onerror\` e un link legittimo. Salvare e ricaricare. Atteso: paragrafo e link sicuri disponibili, script/iframe/eventi/immagini esterne attive assenti dalla resa pubblica e dall'aula.
2. Tentare link con \`?accessToken=...\`, \`#clientSecret=...\`, \`https://utente:password@host\`, \`javascript:\`, e attributi \`href\`/\`rel\` senza virgolette; aprire presentazione corso, percorso, docente, aula e anteprima. Atteso: destinazioni pericolose rimosse, senza perdere il testo del link; \`rel=noreferrer noopener\` sui link pubblici consentiti.
3. Preparare una **lezione pubblicata prima dell'aggiornamento** con body HTML precedentemente memorizzato; verificare che aula e anteprima pubblica autorizzata filtrino il contenuto anche in lettura. Non pubblicare mai veri token nel test.
4. Usare i **quattro provider** video supportati e i materiali HTML5 protetti; verificare le sorgenti autorizzate senza regressioni di playback, range/download e permessi.
5. Su **hosting e proxy reali**, tentare GET/HEAD/Range diretto ai blob managed, accesso attraverso alias e CDN, e misurare limiti di storage/streaming e carichi concorrenti: riguarda LES-03/public_storage e LES-04/capacity_policy, ancora non verificati a livello ambientale.

Per ogni caso annotare configurazione Joomla/PHP, ruolo, URL della pagina (senza segreti), esito e bug riproducibile. La sola CI non aggiorna le accettazioni manuali.


## SCR — collaudi manuali dopo il lotto 26 novembre 2026

**Stato: NON ESEGUITI.** I test automatici del lotto verificano isolamento di risultati, conteggi del ramo e feedback di invio; il collaudo del sito rimane indipendente.

1. **SCR-01 — catalogo e privacy.** Predisporre un corso visibile, un corso in una categoria nascosta, uno non pubblicato e uno di lingua diversa. Da ospite e studente, provare griglia/lista, ricerca per titolo noto del corso nascosto, filtri, categoria, ordinamento, navigazione avanti/indietro e paginazione. Nessun titolo, numero di risultati o metadato privato deve emergere.
2. **SCR-02 — ricollocazione con figli.** Su una categoria A con un corso diretto e un secondo corso nella figlia A1, aprire JD Learn → Gestione dipendenze categorie. Attesi 1 riferimento diretto e 1 nelle sottocategorie, oltre all’avviso sul numero di figli. Ricollocare il corso diretto nella categoria B: quello di A1 deve rimanere invariato. Verificare ACL, checkout, annullamento, Finder e impossibilità di eliminare A finché restano dipendenze native/figli. Ripetere con categoria cestinata e altri tipi di riferimento.
3. **SCR-06 — aula e salvataggio.** In un corso con lezioni testo, documento, audio e video, aprire l’aula da studente. Verificare indice, materiali, avanzamento, precedente/successiva, blocchi e prerequisiti. Su «Segna come completata» deve comparire «Salvataggio…» fino al redirect di risposta e un doppio clic non deve creare due invii. Rientrando dalla cronologia il pulsante torna utilizzabile senza mostrare un falso stato salvato. Ripetere con rete interrotta e sessione scaduta: non attribuire mai credito non confermato.
4. **SCR-06/video e SCR-08.** Provare player remoto senza consenso o con provider disabilitato; nessun URL alternativo deve eludere il blocco. Per video richiesto, il pulsante manuale non sostituisce il raggiungimento della soglia. Una diversa attività alternativa può essere offerta soltanto se configurata editorialmente e autorizzata. Verificare quattro provider e policy Joomla reali.
5. **SCR-13 — editor Joomla.** Collaudare AC-129–AC-134: Salva/Salva e chiudi, programma contestuale, riordino e duplicazione, conferme di modifica versione, campi/ACL/checkout, dati non confermati prima di navigare, due editor concorrenti, desktop/mobile e browser di destinazione. Registrare anomalie riproducibili, mantenendo separato il lavoro implementativo.

Versione target: Joomla 6.2.1; registrare PHP, database, ruoli, lingue, template, dispositivo ed esito osservato. I test manuali non sono parte delle percentuali CI.


## SCR-06 — Completamento manuale video: conferma editoriale esplicita (26/11/2026)

**Stato: NON ESEGUITO (collaudo manuale).** Non considerare i test CI come esecuzione dei casi su un sito reale.

- **SCR06-V01 / default e soglia:** creare una lezione video obbligatoria senza cambiare la nuova voce *Regola di completamento del video*. Pubblicare con un provider funzionante. Aprire da studente: deve comparire il player, **non** il pulsante *Segna come completata*. Un invio forzato di `lesson.complete` deve essere respinto dal server; il video si completa soltanto al raggiungimento della soglia di copertura.
- **SCR06-V02 / manuale esplicito:** nell'editor selezionare *Conferma manuale dello studente* su un video richiesto. Salvare, ricaricare l'editor, pubblicare e iscriversi. Nell'aula verificare che il player si apra e il pulsante sia disponibile; fino al POST di conferma non si attribuiscono crediti neanche dopo visione completa. Dopo conferma verificare stato/percentuale/ripresa e assenza di doppio credito su ripetizione del POST.
- **SCR06-V03 / autorizzazioni e consenso:** da ospite, altro studente, iscrizione revocata, lezione chiusa o prerequisito bloccato provare `lesson.complete`, playback e refresh. Nessun credito né contenuto privato. Verificare che un video remoto manuale non carichi SDK/iframe senza policy e consenso validi.
- **SCR06-V04 / tipi e consultazione:** le lezioni testo/documento/audio non devono accettare una regola video contraffatta. Una lezione video manuale in corso di sola consultazione non deve attribuire progresso; il player può restare utilizzabile con consenso.
- **SCR06-V05 / compatibilità editor e versioni:** duplicare, spostare e modificare una bozza; la scelta deve restare associata alla lezione. Nelle versioni pubblicate/storiche il valore non deve cambiare automaticamente. Ripetere sul frontend mobile e con PHP/DB di destinazione.

Raccogliere esito, versione pacchetto, PHP, database, provider, politica di consenso, configurazione, ruoli e screenshot/log degli eventuali KO. Gli interventi implementativi successivi dipendono da difetti riproducibili.


## SCR-08 / SCR-01 / SCR-02 / SCR-06 / SCR-13 — collaudi successivi al lotto alternative (26/11/2026)

**Stato: NON ESEGUITI.** Le verifiche CI su Joomla effimero non costituiscono collaudo umano sull'istanza di destinazione.

- **SCR08-ALT-01 (configurazione):** nella bozza inserire un video e almeno una lezione testo, documento o audio. Verificare che il selettore dell'alternativa parta da *Nessuna*, elenchi solo lezioni locali della stessa versione e non proponga altri video, la stessa lezione o collegamenti esterni. Salvare, ricaricare il form, modificare una bozza e verificare la scelta.
- **SCR08-ALT-02 (validazione):** tentare tramite POST contraffatto di usare come alternativa il video stesso, una lezione di un'altra versione, un ID mancante o un valore non numerico. La scrittura deve fallire senza incrementare la revisione e senza effetti collaterali. Verificare che la pubblicazione rifiuti riferimenti diventati obsoleti dopo eliminazione.
- **SCR08-ALT-03 (disponibilità):** da studente iscritto verificare il collegamento a una lezione interna già disponibile. Ripetere dopo avere programmato la lezione nel futuro, bloccato un prerequisito, impostato una sequenza che non la rende accessibile e revocato l'iscrizione. Nessun titolo/link alternativo deve essere mostrato se il target non è disponibile.
- **SCR08-ALT-04 (consenso e credito):** con provider esterno in modalità `site_consent`, negare il consenso, aprire la lezione alternativa, tornare al video e verificare che non sia stato caricato alcun SDK/iframe esterno senza permesso. La lezione alternativa non completa il video richiesto, né tramite telemetria né tramite mutazione manuale non abilitata. Provare anche un errore temporaneo del player.
- **SCR13-ALT-05 (copie e versioni):** duplicare il modulo che contiene video e lezione alternativa: il riferimento deve puntare alla copia. Duplicare la versione e confermare la rimappatura dei riferimenti, senza cambiare la versione già assegnata a uno studente. Verificare Salva, Salva e chiudi, editor mobile e stato non salvato.
- **SCR01/02/06 (regressioni):** cercare dal catalogo il titolo di una lezione o corso con ACL negata; verificarne l'assenza in ogni filtro e vista. Spostare una categoria con sottocategorie e verificare i riepiloghi diretti e annidati. Provare la disponibilità e l'indice dell'aula, il salvataggio manuale di testo/audio/video con regola manuale e la ripresa senza crediti non confermati.

Annotare versione Joomla, PHP, database, lingua, ruolo, template, consenso, data, passaggi, risultato atteso/osservato e bug riproducibili. Questo verbale non modifica automaticamente lo stato canonico dei criteri `unverifiable`.


## CORE-03 — revoca dei livelli di accesso tra i contesti studente (PR #1097 integrata)

**Implementazione:** il criterio è implementato nel perimetro dei principali contesti core. La [PR #1097](https://github.com/jeckodevelopment/jd_learn/pull/1097), merge `93b241a98e400a4bbe7fd03ff8946eafd8623de2`, verifica revoca indipendente del viewing access level Joomla mantenendo il gruppo: aula/completamento/replay iscrizione nel test servizio e storico/ripresa/classroom/scheda/catalogo via HTTP, con ripristino nella stessa sessione. CI [#4939](https://github.com/jeckodevelopment/jd_learn/actions/runs/46072672529) 4/4 verde; gate CSV [#2297](https://github.com/jeckodevelopment/jd_learn/actions/runs/46072672532) superato. Pacchetto [JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46072672529/artifacts/15234490645), SHA-256 interno `5bdd680bc3b2cfee32dc1feaa643936fbccece17b41011d5c0414dc7daa09500` (estrarre il contenitore Actions una volta).

**Accettazione manuale:** in attesa; non eseguita.

1. Con un utente iscritto, revocare il gruppo Joomla che concede accesso didattico senza chiudere la sessione; ripetere revocando il viewing access level mantenendo il gruppo assegnato.
2. Verificare che la cronologia personale resti disponibile, senza pulsante di ripresa.
3. Aprire la classroom tramite link diretto e tramite ripresa: l'accesso deve essere negato.
4. Aprire catalogo e scheda corso: restano disponibili i soli metadati pubblici e non compare il corpo privato delle lezioni.
5. Ripristinare il gruppo nella stessa sessione: ripresa di nuovo disponibile, storico invariato.
6. Ripetere con i ruoli Joomla previsti dalla matrice ACL e con SEF attivo/disattivo.

Le combinazioni di ruoli ulteriori, URL SEF e installazione Joomla di destinazione restano da provare manualmente. Registrare versione Joomla/PHP/database, ruolo, lingua, SEF, schermate e risultato osservato; la prova CI non equivale ad accettazione manuale.


## CORE-14 — aggiornamento dell’indice Finder (PR candidata)

**Implementazione:** la matrice automatica verifica i link reali in `#__finder_links` dopo eventi Joomla di salvataggio, cambio stato e rimozione per i corsi e dopo salvataggio ACL/lingua e cambio stato delle categorie native. La revoca rimuove i link, il ripristino li ricrea; le prove includono filtro su antenati e lingua effettiva.

**Accettazione manuale Joomla: In attesa.**

1. Abilitare Smart Search e il plugin Finder JD Learn sul sito di test.
2. Indicizzare un corso pubblico e verificare la presenza del risultato.
3. Revocare accesso o pubblicazione del corso/categoria, cambiare lingua e ritirare il corso: il risultato e lo snippet devono sparire.
4. Ripristinare i valori e ricostruire l’indice: deve apparire solo la scheda pubblica nella lingua corretta.
5. Ripetere con il template e i plugin di ricerca realmente attivi, registrando ambiente ed esito.

## MAIL-G — equità dei batch per avvisi ai responsabili

**Automatico:** la query `EnrollmentManagerNotice::enqueueDue()` esclude gli eventi responsabile già accodati prima del limite Scheduler; `tests/secdev02-core19-mail-batch-bound.py` protegge il predicato e la sua posizione tramite fixture negative. La CI della PR deve eseguire il gate e le matrici Joomla.

**Collaudo Joomla manuale: In attesa.** Creare più di un batch di richieste `pending` con responsabili autorizzati e verificare su esecuzioni Scheduler successive che le richieste successive avanzino senza duplicare gli avvisi. Provare anche preferenza OFF, cambio/blocco del responsabile e richiesta chiusa prima dell'invio. Registrare il risultato SMTP separatamente dalla CI.


## CORE-16 — storico nativo percorsi formativi (PR #1083)

**Automatico:** `tests/joomla-pathways.php` salva un percorso e verifica la revisione in `#__history`; modifica titolo, descrizione, tag e associazioni, poi ripristina la revisione e confronta campi, tag e ordine dei corsi. La copertura automatica non sostituisce il controllo con due editor e non promuove l'intero criterio CORE-16.

**Collaudo Joomla manuale: In attesa.** In un sito di prova disposable, crea un percorso con almeno due corsi in ordine definito e tag; salva, modifica descrizione e associazioni, poi ripristina la revisione precedente. Conferma titolo, descrizione, tag e ordine. Ripeti il ripristino con il percorso in checkout da un altro editor e verifica che venga negato. Controlla che stato dei corsi, versioni didattiche assegnate, iscrizioni e progressi restino invariati.


## CORE-16 — accesso allo storico dei percorsi (PR #1084)

**Automatico:** il gate dei contratti CORE controlla che la vista amministrativa di un percorso esistente esponga la toolbar Joomla Versioni e che PathwayModel implementi il contratto versionabile. La regressione del modello e del ripristino è coperta separatamente dalla PR #1083.

**Collaudo Joomla manuale: In attesa.** Aprire un percorso con revisioni, accedere allo storico dalla toolbar, confrontare revisioni e ripristinare. Verificare permessi di modifica e integrità dei tag, ordine dei corsi e stato didattico assegnato.


## STU-01 — motivazione di blocco e prossima azione per lo studente (PR #1085)

**Copertura automatica:** `DashboardService::cards` restituisce un'azione localizzata per ciascun blocco: lingua, corso non disponibile, livello Joomla, iscrizione sospesa/annullata/in attesa, finestra scaduta o non ancora aperta. La fixture Joomla controlla la mappatura completa, la presenza delle traduzioni IT/EN e che un'iscrizione disponibile non mostri guida di blocco; il test HTTP verifica la resa di scadenza, sospensione, annullamento, attesa, finestra futura, revoca ACL, corso ritirato e lingua non disponibile, oltre alla CTA presente solo quando l'accesso è consentito.

**Collaudo manuale Joomla: In attesa.** Con un account studente, provare ogni stato elencato nella guida [`LEARNER_DASHBOARD.md`](LEARNER_DASHBOARD.md): lingua non disponibile, corso ritirato/non disponibile, livello insufficiente, sospensione, finestra scaduta, iscrizione annullata, richiesta pending e finestra futura. Verificare che motivo e suggerimento corrispondano alla causa reale, siano in IT/EN e non mostrino dati didattici protetti. Confermare che Riprendi/Rivedi sia presente solo con accesso disponibile e che la revoca/ripresa nella stessa sessione aggiorni motivo, suggerimento e azione.
