# PERF-01 — Profilo di carico pre-stabile

**Stato: profilo definito e collaudato sul componente;** [decisione del 25/12/2026](QA_EVIDENCE_2026-12-25_PERF_SOFTWARE_INFRASTRUCTURE_ACCEPTANCE.md) separa l'accettazione prodotto dalle verifiche operative di saturazione e dimensionamento. I report #14 e #16 conservano i rispettivi esiti, incluse due latenze fuori soglia in #16. I numeri sono obiettivi di collaudo, non capacità garantita o dimensionamento consigliato per qualsiasi hosting.

Il piano fa parte di AC-36. Si svolge normalmente una sola campagna separata prima di ogni stabile, sulla candidata, in un momento concordato con Luca. Niente benchmark nelle pipeline CI ordinarie, nelle pipeline formali di rilascio o come gate automatico. Questo piano non è un runner e non autorizza alcuna esecuzione. Il [programma separato](PERF_MANUAL_CAMPAIGN_1.0.0.md) richiede uno SHA esatto e avvio manuale; il profilo non ne autorizza l'esecuzione.

## Le quattro grandezze

| Grandezza | Conteggio |
|---|---|
| Utenti registrati | Account unici nel dataset, anche se non accedono alla prova. |
| Sessioni aperte | Sessioni autenticate non scadute, anche se inattive. |
| Studenti attivi | Account sintetici distinti che eseguono il flusso assegnato nella fase, con interazioni e attese realistiche. Una sessione inattiva o più tab dello stesso account non aumentano il conteggio. |
| Richieste simultanee | Richieste HTTP backend in volo nello stesso istante, da rilevare indipendentemente da utenti attivi, sessioni o richieste/s. |

Registrare i quattro conteggi separatamente per fase. Per la parte attiva registrare account schedulati e osservati: non contare come raggiunta una fase se ci si è limitati ad aprire sessioni. [PERF-02](PERF02_WORKLOAD_1.0.0.md) definisce il mix e il dataset; [PERF-03](PERF03_RESPONSE_BUDGET_1.0.0.md) i budget. La fixture deve essere rappresentativa ma **sintetica**, senza utenti o dati reali. Modalità video locale e provider esterni vanno tenute separate; non inviare carico ai provider.

## Fasi ripetibili

La [definizione](PERF01_PROFILE_1.0.0.json) conserva configurazioni e durate in secondi. La fase di oltre soglia è esplorativa, usa l'ambiente isolato e si abilita nella futura campagna solo con il tetto concordato e se le fasi previste sono sane.

| Ordine | Fase | Studenti attivi | Durata |
|---|---|---:|---:|
| 1 | Salita graduale | 0 → 300 | 5 min |
| 2 | Continuativo | 300 | 60 min interi |
| 3 | Salita al picco | 300 → 500 | 5 min |
| 4 | Picco | 500 | 10 min interi |
| 5 | Salita esplorativa | 500 → massimo 600 come proposta | 5 min |
| 6 | Oltre soglia | massimo 600 come proposta | fino a 5 min |
| 7 | Rientro | carico raggiunto → 0 | 5 min |

Il blocco di tenuta è di 70 minuti, al netto di salite, rientro, fase esplorativa, preparazione e recupero. Il limite di 600 non è un nuovo obiettivo del prodotto né un via libera: confermarlo o ridurlo prima della prova; un tetto diverso va registrato nel verbale. In caso di interruzione saltare le fasi future e non recuperare i minuti mancanti nello stesso run fingendo continuità.

Partire solo con clone di prova isolato, account e asset sintetici, email verso un trasporto di test, monitoraggio già attivo, possibilità di fermare il carico e ripristino provato. Prima di salire oltre 500 verificare budget PERF-03, integrità e risorse; fermare il carico a perdita/duplicazione dati, esposizione, instabilità sostenuta, saturazione o limite operativo concordato. Distinguere il collo di bottiglia di Joomla/DB/storage da quello della sonda o della rete. Se non si trova la saturazione entro il limite, scrivere `non osservata entro il tetto`, non stimarla oltre i dati.

## Dichiarazione dell'ambiente

Compilare una scheda locale a partire dal [modello](PERF01_ENVIRONMENT_TEMPLATE.json) dopo la scelta dell'hosting. Descrivere i limiti **effettivi** di CPU, RAM e storage, PHP/workers, Joomla/PHP/database, cache/sessioni, Scheduler e sonda; includere candidata e regione. Nessuna risorsa dichiarata dal modello rappresenta l'hosting reale. Non inserire endpoint, credenziali, dati personali o percorsi privati.

Il comando seguente valida il profilo e la scheda su file e rende il piano JSON. Non apre connessioni, non genera richieste, non pianifica né avvia un test.

```sh
python3 tools/perf01_plan.py --environment ./scheda-ambiente-prova.json
```

Senza scheda, il comando emette solo il profilo non eseguibile e identifica la dichiarazione ambiente come mancante. Anche con scheda valida, la campagna resta da concordare e da eseguire separatamente. Il verbale AC-36 deve riportare build esatta, ambiente reale, numerosità osservate, tempi/errori, integrità e saturazione osservata. Dati di prova e risultati non sono prodotti da questo comando.
