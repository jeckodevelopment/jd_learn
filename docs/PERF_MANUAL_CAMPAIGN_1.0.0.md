# Prova di carico JD Learn — Programma separato

Il programma gira in un'installazione Joomla effimera nel job GitHub stesso.
Non accetta un indirizzo di destinazione: ascolta e invia richieste solo su
`127.0.0.1:8093`. In caso di redirect esterno rifiuta la navigazione, ignora i
proxy e non carica iframe, SDK o servizi video. Non riusa un database, un
account, un segreto o un sito esistente. La posta viene disattivata nel clone.

## Avvio soltanto manuale

Workflow: **JD Learn performance (manual, disposable)**. Non parte su push,
pull request, calendario o rilascio. Selezionare `main`, inserire lo SHA esatto
della build da provare e la conferma `RUN DISPOSABLE JD LEARN LOAD`. Il job
rifiuta uno SHA che non corrisponde al checkout.

1. **smoke**: quattro account, uno per flusso. Verifica provisioning, login,
   lettura/materiali, telemetria video, salvataggio/consegna quiz e
   completamento/attestato. Non è un benchmark e non va usato nel verbale AC-36.
   Se fallisce, correggere e riprovare lo smoke prima di qualunque campagna.
2. **diagnostic**: avvio manuale concordato, stessa fixture e stessi 300/500
   utenti, ma con finestre di soli due minuti ciascuna e un minuto di rientro
   (circa 15 minuti di traffico incluse le salite). Verifica se il carico
   richiesto è raggiunto e mantenuto nel breve; non è accettazione AC-36.
3. **campaign**: previa decisione esplicita, usa 300 studenti attivi per 60
   minuti e 500 per 10, più le salite e il rientro del piano PERF-01. Questa
   versione non esegue il tratto esplorativo da 600. Il numero di studenti
   attivi non è il numero di richieste simultanee.
4. Per costo/tempo, una campagna completa per stabile secondo l'accordo; non
   rilanciare automaticamente. Fissare SHA e versione prima del collaudo.

## Dati e traffico

Il seed usa le coorti PERF-02 e crea 10.000 identità sintetiche, 500 corsi,
100.000 iscrizioni effettive e storico rappresentativo di avanzamento nel
clone. La fixture di lavoro non pretende di riprodurre lo storico completo
delle risposte o degli attestati: i tentativi e documenti misurati sono prodotti
dalle azioni del runner. I risultati restano separati da un'installazione
esistente o da un clone del sito reale.

Joomla gestisce il login e la sessione individuale. Il traffico è ripartito in
60% video (descrittore e salvataggio telemetria simulata), 20% quiz (salvataggio
e invio), 15% catalogo e materiali protetti, 5% completamento e attestato.
Si usano gli endpoint del pacchetto della candidata, con pause e sessioni per
utente, non una raffica di sole richieste alla homepage. Un circuito di arresto
interrompe il carico se la finestra degli errori supera il limite di sicurezza.
Il generatore ha un tetto di richieste simultanee e il rapporto registra il
picco osservato indipendentemente dal numero di utenti.

Nei profili `diagnostic` e `campaign`, un errore temporaneo di trasporto, timeout o HTTP 5xx
resta registrato. L'attore può iniziare un nuovo ciclo dopo una breve attesa
(con al massimo tre recuperi consecutivi); il runner non reinvia direttamente
la richiesta fallita. Un attore in recupero non è contato come attivo fino al
primo ciclo riuscito. Errori di autorizzazione o di contratto non vengono
ritentati; una violazione di isolamento arresta il carico. Lo smoke resta
rigoroso e non ritenta.


## Risultati e limiti

L'artefatto del workflow contiene il commit, il checksum dello ZIP, il CSV delle
richieste, gli utenti minimi/massimi e all'inizio/fine di ogni finestra, gli
eventi aggregati di ingresso, errore, recupero e uscita (per fase, flusso,
passaggio e categoria), e il rapporto PERF-03 con
p50/p95/p99, errori e riscontri di persistenza. Le credenziali, gli identificativi
dei singoli studenti, la configurazione Joomla e i log grezzi restano fuori
dall'artefatto. Una finestra sotto il minimo richiesto resta incompleta anche se i tempi
rilevati sono buoni. Per indagare, confrontare utenti iniziali e finali con
gli eventi aggregati: pochi ingressi suggeriscono una salita o login lenti;
le uscite separano errori HTTP, timeout e risposte inattese. Il riscontro
controlla gli esiti dichiarati dagli attori rispetto
al database, i duplicati degli attestati osservati e almeno una separazione
fra account; non certifica l'integrità di tutte le combinazioni.

Per gli HTTP 5xx, `http-5xx-diagnostics.json` collega l'ID del campione del CSV
alla rotta JD Learn, allo stato, al tipo di eccezione consentito e alla riga
quando il log nativo del componente ha lo stesso riferimento. Il laboratorio
abilita il log Joomla solo per la categoria `com_jlms`, in una cartella
privata fuori dal sito e dall'artefatto. Il report espone anche i casi senza
riferimento, senza log corrispondente o ambigui: non li attribuisce a PHP,
al database o al componente per ipotesi. Il riferimento interno, i log, gli
URL, i corpi HTTP, i messaggi d'eccezione e le query non vengono pubblicati.

**GitHub misura il clone sul suo runner** (otto worker PHP CLI, database
container e sonda sullo stesso job). Non dimostra la capacità dell'hosting
Apache/LiteSpeed, la CDN o l'effettiva integrazione browser con i provider.
La cache Joomla è disattivata nel clone per avere lo stesso punto di partenza;
i riscontri su cache fredda/calda in produzione, restore, browser reali,
saturazione oltre soglia e rapporto PERF-10 completo restano separati.
La raccolta dei contatori DB al termine non è telemetria storica del server.
Un esito sintetico o incompleto non è accettazione. Nessuna prova viene
inserita nelle pipeline ordinarie o formali di rilascio.
