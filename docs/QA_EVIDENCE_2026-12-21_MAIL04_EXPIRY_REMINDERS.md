# MAIL-04 — promemoria operativo di scadenza

**Esito: superato nel perimetro 1.0.0 (`reminder`, `threshold`).** Prova del 21 dicembre 2026 su clone isolato Joomla 6.2.1 / JD Learn 0.74.70-dev, con Scheduler nativo e ricevitore SMTP reale su loopback, limitato a indirizzi sintetici non instradabili. I file installati del servizio scadenze, della coda e del plugin Scheduler coincidono con quelli su main. Il riscontro complementare su Joomla 6.2.2, Scheduler e SMTP con effettivo recapito Roundcube è nel [verbale NOT-01](QA_EVIDENCE_2026-12-20_NOT01_OPERATIONAL_DELIVERY.md), riga «Promemoria di scadenza»: una sola email e nessun duplicato alla seconda esecuzione.

| Prova | Risultato osservato |
| --- | --- |
| Impostazione di fabbrica; soglie | Promemoria disattivato di default; controllo numerico 1–30 giorni, default 3. Con scadenze predisposte a 23, 48, 96, 600 e 744 ore, ricevuti rispettivamente 1, 2 e 4 messaggi alle soglie di 1, 3 e 30 giorni. A 744 ore nessun invio. |
| Precedenza e destinatari | Scadenza individuale usata anche con edizione più lontana; in assenza della prima vale la scadenza d’edizione. Nessun avviso senza entrambe le date, a scadenza passata, per iscrizione sospesa/completata o utente bloccato. |
| Preferenze | Default globale OFF + ereditarietà: 0 invii; OFF + override ON: 1; ON + override OFF: 0; ON + ereditarietà: 1. |
| Invio e localizzazione | Task Joomla eseguito esplicitamente; una riga `sent` e un tentativo per messaggio. In un unico batch ricevuti i template IT/EN con oggetto localizzato, corso, data UTC e collegamento all’area personale. Nessun nuovo messaggio alla ripetizione del task. |
| Cambio di stato dopo l’accodamento, prima di SMTP | Tre promemoria già accodati, poi rispettivamente proroga oltre finestra, sospensione e completamento. Tre righe `skipped`, contenuti personali e indirizzi rimossi, zero invii. Riportata la scadenza prorogata dentro soglia, un solo nuovo avviso; nessun duplicato. |
| Batch unitario | Tre passaggi accodano uno studente per volta e il quarto zero; i già accodati non bloccano i successivi. Il task recapita esattamente i tre promemoria. |

Le scadenze e le transizioni tra accodamento e invio sono state predisposte sul database del clone, per controllare i tempi senza modificare dati o SMTP di produzione. La selezione, i template, la coda, lo Scheduler e il recapito sono quelli reali, non simulazioni della logica. Il test non estende l’accettazione ad altri eventi, comunicazioni commerciali o campagne.
