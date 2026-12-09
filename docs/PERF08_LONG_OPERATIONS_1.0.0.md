# PERF-08 — Operazioni lunghe

## Operazioni incluse

| Flusso | Limite e ripresa |
| --- | --- |
| Email | Outbox persistente, idempotenza e consegna differita tramite `jlms.mail.dispatch`; limite del task applicato a scoperta, accodamento e invio. Il timeout SMTP incerto non implica un nuovo invio alla cieca. |
| Recupero massivo PDF | In Diagnostica: anteprima, conferma esatta e job con avanzamento. Un job attivo; massimo 5 documenti per esecuzione e budget indicativo di 15 s prima di iniziare un altro documento. Lease di 5 minuti, verifica del richiedente e della revisione, checkpoint e audit del cambio asset. |
| Primo PDF dopo il completamento | Il completamento salva una sola emissione con snapshot e stato `pending_render`, senza generare il PDF nel flusso didattico. Il primo download autorizzato rende il PDF dopo aver chiuso il lock della sessione Joomla. Il download successivo riusa il file privato. |
| Roster core | Paginato e con permessi correnti. Report pesanti ed export massivi non sono funzioni della 1.0.0 (vedere `RELEASE_SCOPE_MATRIX.md`). |

Il recupero selettivo non rende di nuovo un PDF sano per la sola verifica. Su errore temporaneo, lo stesso documento resta nel job con ritardo minimo di 30 s, poi 60 s; dopo tre tentativi è registrato come non riuscito. Uno snapshot non renderizzabile è classificato senza retry automatico. Il limite di 15 s non interrompe un PDF già in elaborazione; il task successivo riparte dal checkpoint. In installazioni con maggiore richiesta usare, se configurato, lo Scheduler nativo tramite CLI/cron; non è richiesto un worker esterno. Non installare più job periodici equivalenti: Scheduler non dimensiona la capacità.

## Collaudo da registrare

- AC-39: in Joomla di prova completare più iscrizioni con attestati abilitati; verificare una sola emissione ciascuna e stati `pending_render`/pronto, e controllare aula e quiz in una seconda scheda della stessa sessione mentre viene generato il primo PDF.
- AC-73: accodare un recupero con più documenti del limite, rilevare contatori e stati dopo ogni esecuzione, interrompere un worker e riprendere dopo scadenza del lease. Verificare che un blocco temporaneo dello storage ritardi il retry, che il PDF successivamente sia integro e che seriale/revisione non vengano duplicati.
- Provare CLI/cron, timeout e latenza sull’hosting effettivo se usati. Queste prove sono separate dalla CI. Nessun benchmark nelle pipeline ordinarie o di rilascio; concordare la campagna pre-stabile prima di eseguirla.

Stato: collaudo AC-39/73 non eseguito. Le regressioni automatiche simulano guasti e verificano la ripresa, non la capacità sotto carico.
