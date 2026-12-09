# PERF-04 — Query, indici e regressioni database

L'elenco dei corsi dello studente e il roster sono paginati e filtrati via database. Nella dashboard la proiezione delle schede ora accorpa i docenti per lingua e insieme di ID visibili: non interroga il database per ogni versione del corso e non carica immagini Contatti che non vengono usate dalle schede. L’ordine e il titolo sono sempre quelli dello snapshot; l’ACL dello snapshot si applica per versione e quella corrente viene rivalutata. I contatori leggono soltanto le iscrizioni dello studente, senza unire le tabelle di presentazione. Non ci sono variazioni allo schema o alla scrittura dei progressi.

## Controlli automatici esistenti

- [Test Joomla dashboard](../tests/joomla-dashboard.php): confronta il numero di statement emessi dal driver su una e venti versioni nella stessa lingua con gli stessi docenti; verifica etichetta congelata, esclusione dei profili non pubblicati e degli snapshot non accessibili o malformati, e rivalutazione dopo la revoca. Non è un benchmark HTTP.
- [Test Joomla roster](../tests/joomla-roster.php): protegge il perimetro del corso, filtri e paginazione. La ricerca per sottostringa nel nome non equivale a una ricerca indicizzata per prefisso.
- [Scala JOO-05](../tests/joo05-scale.php): verifica SQL su MySQL/MariaDB di prova con 10.000 soggetti, 500 corsi e 100.000 iscrizioni, in una transazione annullata. I piani di lettura campione controllano un indice eleggibile e nessuna scansione completa sulle iscrizioni: `ix_dashboard` per proprietario e `ix_reports` per corso/versione/stato. Non è uno stress test, non simula studenti concorrenti e non rappresenta il piano dell’hosting reale.

## Come leggere i piani della candidata

Alla campagna [PERF-01 / AC-36](PERF01_LOAD_PROFILE_1.0.0.md) concordata, acquisire SQL e classi di richieste da un **clone isolato** popolato con dati sintetici. Dichiarare commit, versione DB, indici, distribuzione delle iscrizioni e stato cache. Non raccogliere nomi reali, token o risposte quiz. Limitarsi a `EXPLAIN` delle SELECT registrate, non `EXPLAIN ANALYZE` su produzione.

1. Per dashboard misurare query e righe di una pagina e di pagine più ricche, mantenendo lingua e gruppo di docenti comparabili. Annotare lookup accorpati e crescita con gruppi/lingue distinti, separando query di autorizzazione dalla proiezione. Confermare che i contatori non leggano la presentazione o gli eventi storici.
2. Per roster confrontare un corso tipico e uno molto frequentato: pagina iniziale/successiva, filtro versione/stato e ricerca per sottostringa. Registrare `possible_keys`, chiave scelta, tipo, righe stimate e ordinamento; non forzare l’indice per far coincidere i due motori. Valutare la selettività prima di proporre un nuovo indice.
3. Per progressi e tentativi confrontare lettura della riga corrente e aggiornamento/idempotenza con storico ampio. Cercare query ripetute per riga, scansioni non attese e lock lunghi; verificare stato finale e permessi come in AC-36. Le misure di contesa e query lente sul clone restano da eseguire.

Nessun benchmark aggiunto alle pipeline CI o di rilascio, nessuna campagna avviata.
