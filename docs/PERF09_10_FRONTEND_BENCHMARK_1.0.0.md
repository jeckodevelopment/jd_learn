# PERF-09 e PERF-10 — Frontend e raccolta delle misure

## Verifiche separate

AC-75 verifica il caricamento reale nel browser, per vista e viewport. AC-36 misura
la candidata su un ambiente dichiarato. I risultati sintetici non sono collaudo.
Nessuna prova di carico in CI o nella pipeline formale di rilascio: la campagna si
svolge separatamente e solo se concordata. Non inviare traffico artificiale ai provider.

## AC-75: immagini, player e budget per vista

Le immagini delle schede e delle timeline sono differite; le copertine principali,
il ritratto di profilo e il poster della lezione non aspettano lo scroll. Tutte le
immagini dei layout riservano proporzioni esplicite; le schede ritagliano al riquadro,
le copertine di dettaglio conservano tutta l'immagine. Nessun generatore di miniature:
per ridurre i byte dei media, caricare copertine/ritratti già ottimizzati in Joomla.
La timeline mostra 20 tappe alla volta senza cambiare l'ordine o il calcolo del
progresso globale. Gli attestati personali sono paginati a 20 nel database sul solo
studente corrente. Il catalogo non monta player; restano i controlli dell'anteprima
e dell'aula, senza polling dell'intero corso o navigazione per salvare il progresso.

I budget di regressione per **soli CSS/JS JD Learn** sono 18 KiB gzip per le
viste ordinarie, 22 KiB quiz e 28 KiB aula (somma conservativa di tutte le varianti).
Il test locale ricava gli asset da WAM per tutte le 17 viste e controlla che non
compaiano nuove dipendenze; non misura compressione, HTML, immagini editoriali,
moduli del template, SDK di terzi o core Joomla attraverso la rete.

Per il collaudo installare la candidata su Joomla isolato, con cataloghi su più
pagine, percorso di oltre 20 corsi, uno studente con oltre 20 attestati e un
secondo studente senza accesso a quei PDF. Per le 17 viste di
[FRONTEND_DOM_CONTRACTS_1.0.0.json](FRONTEND_DOM_CONTRACTS_1.0.0.json) (incluso
l'alternativo profilo compatto), ripetere a 360 e 1440 CSS px, IT/EN e ruoli
appropriati. Da Network con cache browser disabilitata annotare byte trasferiti
per HTML, CSS/JS JD Learn, immagini e altri asset separatamente, fino a quiete
prima di scroll/azione. Poi scrollare per osservare le immagini differite e
attivare l'anteprima solo nella vista prevista. Confrontare con cache browser
riabilitata; distinguere cache, template e regione. Verificare assenza di player
e SDK prima dell'azione nel catalogo, proporzioni stabili con rete lenta, nessun
overflow e assenza di contaminazione per utente/lingua. Non salvare HAR grezzi,
password, URL firmati o identificativi. Registrare risultati e scostamenti,
non confonderli con il budget gzip locale.

## AC-36: raccolta e osservazioni

Nella campagna concordata, compilare la [scheda ambiente](PERF01_ENVIRONMENT_TEMPLATE.json)
con candidata, Joomla/PHP/database, versione e limiti di CPU, RAM, storage, PHP
worker e connessioni DB, cache/sessione, Scheduler/CRON, tipo di servizio media e
regione di server/sonda. Validarla con PERF-01; usare il dataset sintetico PERF-02.
Dichiarare come sono stati raccolti i contatori e i limiti residui della misura.

- **Cache fredda:** azzerare le cache dichiarate sul clone e misurare un intervallo
  iniziale controllato. **Cache calda:** dopo riscaldamento, misurare le due
  finestre complete del [profilo PERF-01](PERF01_LOAD_PROFILE_1.0.0.md). Conservare
  anche l'osservazione di rientro. Non servono due campagne di 70 minuti.
- In ogni finestra registrare durata, utenti registrati, picco sessioni, minimo
  di studenti attivi e picco richieste simultanee, senza confondere le grandezze.
  Annotare conteggio richieste backend valutabili ed errori tecnici; nel CSV
  [PERF-03](PERF03_RESPONSE_BUDGET_1.0.0.md) restano separati i rifiuti previsti.
- A intervallo costante dichiarato rilevare massimi di CPU normalizzata 0–100,
  RAM (MiB), worker PHP, connessioni DB, arretrato mail/PDF; dalla differenza dei
  contatori registrare lock in attesa e query lente; registrare p95 letture/scritture
  storage in ms. Acquisire valori di partenza e fine e distinguere 0 da assente.
  Non allegare query, account o registrazioni grezze.
- Il carico backend usa un provider simulato. A parte, aprire realmente i tre
  provider esterni con un solo browser e account di prova usato normalmente;
  provare consenso, avvio, progressi, revoca e messaggi. Non pilotare traffico
  artificiale verso i servizi esterni; non mescolare ritardi esterni ai budget
  backend. Se si misura MP4 locale, riportare quel risultato separatamente.
- Dopo il carico confrontare progressi, tentativi e documenti generati col dataset,
  escludere duplicazioni, perdite e accessi incrociati e registrare il rientro delle
  code. Indicare il collo di bottiglia con i contatori che lo spiegano oppure
  «non osservato entro il tetto», senza estrapolare. Ripetere dopo un cambiamento
  significativo solo se concordato; conservare verbali distinti per candidate diverse.

## Report offline

Usare la [scheda osservazioni](PERF10_OBSERVATIONS_TEMPLATE.json), la dichiarazione
ambiente, il CSV delle richieste PERF-03 e il [riscontro integrità e finestre](PERF03_EVIDENCE_TEMPLATE.json).
Impostare `source: measured` soltanto con rilevazioni effettive; i modelli vuoti
non rappresentano misure. Per le finestre calde durata, utenti attivi, richieste
ed errori devono coincidere con il CSV/verbale PERF-03. Lasciare `null` dove non
rilevato e `not_run` per il browser non eseguito. Osservazioni, dataset, CSV e
report effettivi restano in archivio riservato della campagna, non nel repository.

```sh
python3 tools/perf10_report.py --environment ambiente.json --observations osservazioni.json \
  --evidence riscontro-perf03.json --samples campioni.csv > rapporto.json
```

Il report combina ambiente, cache fredda/calda, throughput, p50/p95/p99, errori,
telemetria, integrità, riscontri browser e risorsa limitante. Esiti: 0 =
`review_required`, 1 = input non valido, 2 = budget o prova provider fallita,
3 = misure incomplete, 4 = dati sintetici. Il codice non contatta il sito,
non programma prove e non assegna accettazione Joomla né via libera alla stabile.

### Evidenza diagnostica locale (workflow manuale)

La modalità `instrumented` del workflow Performance manuale usa esclusivamente l’istanza Joomla disposable del job, con dati sintetici e il profilo PERF-01 già dichiarato. Non è un test contro hosting, provider video esterni o siti di produzione. Oltre alle osservazioni HTTP e al controllo d’integrità, conserva campionamenti aggregati delle risorse e i tempi delle letture iniziali/ripetute del catalogo. Il report specifica le lacune: risorse del container PHP+client (database sidecar separato), numero di processi PHP CLI e non occupazione FPM, probe 4 KiB sul filesystem del job e non disco DB, cache PHP iniziale/ripetuta con database potenzialmente già caldo, code osservate senza eseguire Scheduler o inviare posta. Dati mancanti non sono sostituiti da stime. Se i plateau obbligatori sono dimostrati e il limite esplorativo di 600 è raggiunto senza superare i budget di risposta, il limite è registrato come esplorato, non come saturazione misurata. Nessuna promozione automatica di accettazioni.

### Riconciliazione dell'accettazione 1.0.0 (25/12/2026)

La decisione del titolare [PERF-01/10: prodotto e infrastruttura](QA_EVIDENCE_2026-12-25_PERF_SOFTWARE_INFRASTRUCTURE_ACCEPTANCE.md) accetta il prodotto con i due rapporti effettivi, non modifica criteri di misura o budget e conserva tutte le lacune di telemetria e sizing come verifiche operative non attestate. #16 resta fuori budget per due p95 a 500; #2296 rimane aperta. Non è attribuita una risorsa limitante non rilevata.
