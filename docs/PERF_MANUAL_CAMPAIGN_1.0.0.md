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
2. **campaign**: previa decisione esplicita, usa 300 studenti attivi per 60
   minuti e 500 per 10, più le salite e il rientro del piano PERF-01. Questa
   versione non esegue il tratto esplorativo da 600. Il numero di studenti
   attivi non è il numero di richieste simultanee.
3. Per costo/tempo, una campagna completa per stabile secondo l'accordo; non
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

## Risultati e limiti

L'artefatto del workflow contiene il commit, il checksum dello ZIP, il CSV delle
richieste, gli utenti minimi osservati per finestra e il rapporto PERF-03 con
p50/p95/p99, errori e riscontri di persistenza. Le credenziali, gli identificativi
dei singoli studenti, la configurazione Joomla e i log grezzi restano fuori
dall'artefatto. Il riscontro controlla gli esiti dichiarati dagli attori rispetto
al database, i duplicati degli attestati osservati e almeno una separazione
fra account; non certifica l'integrità di tutte le combinazioni.

**GitHub misura il clone sul suo runner** (otto worker PHP CLI, database
container e sonda sullo stesso job). Non dimostra la capacità dell'hosting
Apache/LiteSpeed, la CDN o l'effettiva integrazione browser con i provider.
La cache Joomla è disattivata nel clone per avere lo stesso punto di partenza;
i riscontri su cache fredda/calda in produzione, restore, browser reali,
saturazione oltre soglia e rapporto PERF-10 completo restano separati.
La raccolta dei contatori DB al termine non è telemetria storica del server.
Un esito sintetico o incompleto non è accettazione. Nessuna prova viene
inserita nelle pipeline ordinarie o formali di rilascio.
