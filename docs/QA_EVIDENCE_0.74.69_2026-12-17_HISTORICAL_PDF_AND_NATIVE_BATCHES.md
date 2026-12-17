# Verbale supplementare: storico PDF, recupero e azioni native

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo account e dati sintetici. Nessuna email o operazione su produzione.

## Area personale e PDF storico

**DOC-03 / S2, EDGE-14, CERT-04 (supplementare).** Nell’istanza isolata, create le voci native Registered **My courses**, **My learning** e **My certificates**. Il discente #155 vede soltanto i suoi tre corsi; **Resume** per il corso #1 riapre V5, quiz e progresso al 66%. Nessun certificato nella sua lista. Il titolare #152 vede soltanto l’attestato #1 del corso #3, **Completed 100%**. **Generate PDF** avvia la generazione su richiesta e, alla ricarica, compare **Download PDF**. I due download danno lo stesso PDF 1.4, una pagina, 1595 byte, SHA-256 `55f7823289ee0c7fae59084e418feaf7430c3a6fad9e5640b154a2ccdd9048e3`. **Archive** toglie #3 dal catalogo senza cambiare l’edizione didattica V1; il PDF storico del titolare mantiene gli stessi byte. **Restore** riporta il corso a Published V1. La prova verifica l’isolamento delle liste UI, non il rifiuto di un URL diretto per un altro account.

## Recupero PDF con task manuale limitato

**PERF-08, CORE-19 (parziale).** Anteprima **Full regeneration** nell’intervallo [1,1]: un solo attestato. Accodato il solo lavoro PDF #1, 0/1. Eseguito esclusivamente il task Joomla di prova #6, manuale, massimo 1 (default osservato 5): **Completed**, 0,03 s, codice di uscita 0. Lavoro PDF **Completed 1/1**. Dopo il recupero, stesso ID, seriale e PDF byte per byte (SHA sopra). Task #6 disabilitato; task di posta #4 **Disabled**, ultima esecuzione **Never**, Outbox vuota. Nessuna prova del cron effettivo, dei guasti hosting o del backoff.

## Percorsi: rollback con diniego di categoria

**CORE-04, LCM-05 (parziale).** Al ruolo #151, accesso amministrativo al componente e **Manage pathways**. **Edit State** ereditato per la categoria del percorso #1, **Denied** esplicito nella categoria del confronto #2. Selezionati insieme, **Unpublish** restituisce 403: entrambi Published, revisioni 5/3 immutate. Su #1 solo, **Unpublish** porta a rev. 6 e **Publish** a rev. 7; #2 resta invariato. Ripristinate le deleghe temporanee e verificato il ritorno a **Inherited** per categorie/componente e il rilascio del checkout.

## Docenti: rollback con checkout di un altro operatore

**CORE-04 (parziale).** L’amministratore apre Foxtrot #7 lasciando il normale checkout; un diverso delegato con accesso al componente e **Manage teachers** lo vede in sola lettura. Selezionando Foxtrot bloccato e Delta #5 disponibile, il normale batch **Unpublish** restituisce 403: entrambi Published, revisione 1 invariata. Delta da solo passa a Unpublished rev. 2 e poi Published rev. 3. **Cancel** da amministratore rilascia Foxtrot; ripristinate le deleghe. Questo verifica il checkout, non un diniego ACL sulla singola riga docente.

Nessuna nuova accettazione: totale invariato, 120/234.
