# PERF-02 — Modello di carico e dati sintetici

**Predisposizione offline; campagna AC-36 non eseguita.** Il [profilo PERF-01](PERF01_LOAD_PROFILE_1.0.0.md) definisce durata e fasi; qui si definiscono chi svolge le attività e su quali dati. Non si introduce un runner né un trigger. Il lavoro resta fuori dalla CI ordinaria e dalle pipeline di rilascio. Una campagna separata pre-stabile va concordata con Luca.

## Dati ripetibili

Il generatore crea un archivio relazionale SQLite locale, interamente sintetico e non installabile in Joomla. Non accetta indirizzi server, credenziali o connessioni a database esterni e non sovrascrive un file esistente. Il suo schema è per le fixture, non è una migrazione del prodotto. A seed uguale corrispondono gli stessi record e gli stessi attori.

| Entità | Volume / regola |
|---|---|
| Account allievo | 10.000 distinti con indirizzi sul dominio riservato `.invalid`, senza password o token. |
| Corsi | 500, distribuiti su categorie e lingue, con una risorsa video, un quiz e un materiale logici per corso. |
| Iscrizioni | 100.000 coppie distinte: dieci corsi per account, 200 iscritti per corso. |
| Storico | Iscrizioni non iniziate, in corso e completate, con progresso e tentativi preesistenti coerenti, più tentativi non superati. Non si riusano dati reali. |

```sh
python3 tools/perf02_fixture.py --output .runtime/perf02/fixture.sqlite --seed 36
```

Per AC-36 partire da un Joomla **isolato e ripristinabile**. Mappare ID logici a ID installati: account con ACL studenti, corsi/versioni pubblicate, lezioni, quiz, materiali, iscrizioni e storico. Conservare la corrispondenza nella fixture di provisioning del clone e verificare conteggi e ruoli prima di eseguire il carico. SQLite e ID logici non sono un dump MySQL/MariaDB; il generatore non importa dati in Joomla. Collegare i video a risorse locali di prova o provider simulati, senza traffico verso servizi esterni.

## Mix e comportamento

| Fase | Video | Quiz | Catalogo/materiali | Avvio/completamento/attestati |
|---|---:|---:|---:|---:|
| 300 studenti attivi | 180 | 60 | 45 | 15 |
| 500 studenti attivi | 300 | 100 | 75 | 25 |

Le quote valgono per gli **attori attivi**, non per il numero di richieste. Ogni blocco di 20 attori contiene la proporzione 12/4/3/1: i primi 300 restano nella coorte del picco, senza cambiare identità o attività. Il modello registra offset iniziali non sincronizzati e attese tra azioni (timer video, lettura, risposta al quiz e verifiche dopo il completamento). Su Joomla, usare una sessione e un cookie jar per account, acquisendo token CSRF effettivi dal modulo di quella sessione e rinnovandoli quando necessario. Mai condividere token/cookie, mai contare attori senza interazioni e mai forzare l'avanzamento con scritture dirette al database durante la prova.

- Video: apri lezione, riproduci/simula il player e registra progresso attraverso il normale flusso. Il tempo dei provider è escluso dalle misure backend.
- Quiz: avvia tentativo, leggi, salva una risposta e consegna seguendo le regole del corso. Un tentativo preesistente non è una consegna da ritentare.
- Catalogo/materiali: filtra, apri scheda e consulta un materiale il cui accesso è autorizzato per quell'account.
- Avanzamento: apri o completa un percorso consentito e consulta l'attestato solo quando ottenibile. Non classificare come errori tecnici i dinieghi attesi.

La fixture contiene due gruppi concentrati separati dalla misura del mix: apertura dello stesso corso e consegna dello stesso quiz da **account distinti** su uno stesso corso, con offset relativo comune. Per il secondo caso, aprire legittimamente un tentativo nuovo per ciascuno prima della barriera. Eseguire i picchi solo se concordati per il clone e tenerli separati dai plateau. Per ciascuna fase riportare seed, volumi effettivi, attività osservate, temporizzazioni, errori e limiti dell'ambiente. I risultati con sessioni/token reali e i tempi di risposta saranno registrati in AC-36.

Per leggere i campioni salvati separatamente dai plateau e i dati di integrità, usare il [valutatore offline PERF-03](PERF03_RESPONSE_BUDGET_1.0.0.md).
