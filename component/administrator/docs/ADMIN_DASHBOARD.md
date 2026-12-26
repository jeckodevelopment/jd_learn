# Dashboard amministrativa JD Learn

La voce radice **JD Learn** apre la dashboard amministrativa: quattro pannelli Atum (Didattica, Persone e valutazione, Comunicazioni, Configurazione e strumenti), con quick icon native Joomla e due riquadri per riga quando lo spazio lo consente. I link di creazione rapida sono visibili soltanto con i permessi della destinazione; le azioni sono comunque controllate dal controller competente. Nessun menu aggiuntivo; le azioni di navigazione delle viste di dettaglio usano la toolbar nativa.

Nel sottomenu laterale di **JD Learn**, la prima voce **Dashboard** riapre la pagina principale; **Corsi** segue subito dopo; **Percorsi formativi** è visibile solo con il permesso dedicato. Il plugin di sistema `plg_system_jlmsmenu` filtra anche il sottomenu nativo per i permessi specifici: Banca domande richiede `jlms.quiz.manage`; Categorie e Campi applicano i permessi Joomla nativi e quelli del contesto JD Learn; Plugin video richiede `core.manage` su `com_plugins`. Le altre voci JD Learn richiedono `core.manage` su `com_jlms`. I controlli d’accesso di Joomla e del componente restano attivi sugli URL diretti. Il plugin viene attivato all’installazione del pacchetto e un aggiornamento conserva l’eventuale scelta di disattivarlo.

**Campi aggiuntivi** apre il gestore Joomla sul contesto Corsi. Il selettore consente di passare a Docenti e Lezioni, ciascuno con il proprio elenco di campi. Il plugin del menu mantiene l’URL allineato al contesto scelto.

Le quick icon Plugin video, Coda email e Diagnostica del componente usano gli stati Atum success, warning e danger in base alle verifiche locali esistenti, con descrizione accessibile. I provider opzionali disattivati o assenti non sono errori. La configurazione locale pronta non certifica la connettività remota o la consegna email. **Diagnostica del componente** apre una pagina separata con stato complessivo (errore prima di avviso, avviso prima di esito positivo). La toolbar contiene il ritorno alla dashboard e, con i permessi necessari, il collegamento al gestore delle attività pianificate. Le sezioni Stato dei provider video, Attività pianificate, Verifiche di configurazione (accordion chiuso inizialmente) e Procedure sicure sono separate e in sola lettura, con ACL esistenti.

## Collaudo manuale

Su Joomla 6 di prova, con account autorizzato e account con permessi limitati:

1. Aprire **Componenti → JD Learn**. Atteso: appare la dashboard, non l'elenco corsi.
2. Verificare che i riquadri mostrino icone, etichette tradotte e destinazioni Corsi, Categorie corsi, Docenti, Banca domande, Campi aggiuntivi e Plugin video.
3. Verificare nell’ordine Corsi, Percorsi, Categorie corsi, Categorie dei percorsi, Banca domande, Docenti, Campi aggiuntivi e Plugin video. Nella pagina diagnostica accessibile da Diagnostica del componente verificare lo stato di ogni estensione: disattivare temporaneamente un provider, poi riattivarlo e verificarne la configurazione.
4. Usare un account con accesso al componente ma privo di `jlms.quiz.manage`: il riquadro Banca domande non deve apparire e l'URL diretto deve essere negato. Verificare analogamente i permessi per categorie e campi.
5. Verificare l'uso da tastiera, layout a finestra stretta e quick icon con stati Atum, accesso alla diagnostica separata e azioni rapide.
6. Cambiare lingua amministrativa fra italiano e inglese e verificare tutte le etichette.
7. Su un sito aggiornato dalla 0.41.23-dev, fare clic sulla voce radice JD Learn: deve aprire la dashboard. Verificare inoltre che i link dei riquadri si aprano senza `&amp;` letterale e che la diagnostica non mostri le precedenti frasi introduttive.
8. Nel sottomenu JD Learn verificare che **Dashboard** sia la prima voce, preceda **Corsi** e apra la dashboard.
9. Registrare separatamente le voci del sottomenu visibili all'account limitato: il plugin di sistema filtra le voci per i permessi specifici come descritto sopra.

Registrare ogni esito in `docs/QA_TESTBOOK.md`, scenario issue #113 / AC-132.

## Verifica delle azioni di navigazione amministrativa

Revisione statica dei 31 layout amministrativi dell'inventario CORE-05/20, mirata ai link di ritorno/annullamento della pagina e accesso al gestore Scheduler. Spostati in toolbar i ritorni della diagnostica, del dettaglio attestato, dell'anteprima di eliminazione definitiva (con filtro cestino), della revisione pubblicazione (con ID corso/versione) e l'accesso a Scheduler nella diagnostica e nella coda email (con ACL). Le azioni locali a un form o a una riga, incluse le modifiche contestuali del programma e la sostituzione di materiali, restano nella relativa area operativa. I link della dashboard restano quickicon. La revisione statica non sostituisce il collaudo di tutte le toolbar e combinazioni ACL in Joomla.

## Integrità dei riferimenti nativi (EDGE-14)

La diagnostica segnala corsi con categoria o livello di accesso inesistente o non valido, anche quando il corso ha già iscritti. La fruizione resta chiusa fino alla riparazione della configurazione. Il controllo è in sola lettura e non modifica riferimenti, iscrizioni o progressi.

## Conservazione dei dati (PRI-01)

Le Opzioni JD Learn consentono di configurare separatamente gli intervalli di revisione in giorni per progressi, tentativi, attestati, audit attestati e notifiche; zero significa non configurato, non un termine normativo. In Diagnostica → Anteprima conservazione, un amministratore con `core.manage`, `core.admin` e `jlms.audit.view` può consultare i conteggi oltre intervallo e i record protetti. Nessun dato personale è mostrato e nessuna riga è modificata. La scadenza per anzianità non autorizza la cancellazione di storico didattico, attestati, audit o mail attive. Le rimozioni individuali passano per Joomla Privacy; backup e conservazione legittima restano disciplinati dalla politica del titolare.

### Anteprima individuale privacy

Con i permessi di amministrazione e audit del componente, aprire Diagnostica → Revisione conservazione e inserire l'ID utente Joomla. L'anteprima elenca conteggi di record interessati e impedimenti alla rimozione senza esporre contenuti o modificare dati. Eseguire la richiesta effettiva nella gestione Privacy di Joomla; gli impedimenti vengono rivalutati nella transazione. Una soglia di revisione temporale non costituisce autorizzazione alla cancellazione automatica.
