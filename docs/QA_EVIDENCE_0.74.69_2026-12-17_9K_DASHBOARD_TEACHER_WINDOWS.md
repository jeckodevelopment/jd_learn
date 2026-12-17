# Verbale Joomla supplementare: dashboard, docente e finestre di erogazione

17 dicembre 2026. Joomla 6.2.2 su istanza temporanea, JD Learn 0.74.69-dev, [artefatto candidato #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Dati sintetici. Riscontri parziali; nessuna nuova accettazione.

## Dashboard personale e ripresa

Con voce menu Joomla **My learning** #125 per Registered, il discente sintetico #257 vedeva il titolo configurato, **In progress 1**, **Not started 0**, **Completed 1** e zero attestati. **Continue learning** proponeva il corso A al 33%, non il B completato più di recente. La scorciatoia **Completed** mostrava solo B al 100%. **Resume** apriva la stessa lezione del corso A, con 33% e completamento già acquisito, senza nuova iscrizione. Nessuna conclusione su tutte le combinazioni di voci o lingue.

## Voce menu del docente e fallback

Con una voce Joomla pubblica dedicata al docente sintetico pubblicato #1, il collegamento da card del catalogo, scheda corso e **My courses** usava lo stesso alias dedicato e apriva il profilo atteso, con H1 e corso assegnato. Dopo aver tolto dalla pubblicazione la sola voce sintetica #126, la scheda corso usava nuovamente la rotta di catalogo con suffisso `/teacher/1`. Il test riguarda link SEF ordinari; niente siti esterni, altri stati di visibilità, lingue o rotte non-SEF.

## Fine didattica e storico del completato

Sul B, senza fine di pubblicazione, impostata temporaneamente fine didattica alle 22:33 UTC, dopo il completamento di #257 alle 22:32:26. B rimaneva nel catalogo. Lo stesso discente al 100% poteva aprire il testo storico con **Review**, in sola lettura, senza comando di completamento. Un secondo discente sintetico #251, senza iscrizione a B, leggeva la scheda e la data finale, senza **Enroll and start**. Dopo il ripristino della fine didattica vuota, il pulsante era nuovamente offerto allo stesso #251; non è stato premuto. Il caso non riguarda discenti già iscritti e ancora in corso sul B.

## Finestra chiusa e tempo residuo insufficiente

Sul corso A, #257 V6 era in corso al 33%, con la prima lezione completata. Dopo fine didattica senza fine di pubblicazione, la lista personale manteneva **Resume** e 33%; la seconda lezione si apriva in sola lettura con l’avviso che non poteva essere marcata fuori finestra e senza il relativo comando. Il quiz mostrava lo storico **Expired 0/1**, consumo 1/3 e avviso di finestra chiusa, senza comando per avviare un nuovo tentativo. Ripristinato il termine vuoto: stesso storico, nuovo avvio nuovamente disponibile.

In un secondo campione il termine del corso era alle 22:41:29 UTC e alla riapertura del quiz alle 22:40:50 la UI indicava 40 secondi rimasti a fronte dei 60 richiesti: nessun avvio offerto, timer non accorciato e consumo 1/3 invariato. Ripristinato il termine vuoto: stesso **Expired 0/1**, consumo 1/3 e opzione di avvio nuovamente visibile, senza premerla in questa verifica.

## Tentativo aperto prima della fine didattica

Nuovo campione sullo stesso #257 A V6: tentativo 2 iniziato con corso aperto alle 22:41:16 UTC, scadenza originaria del quiz alle 22:42:16. Dopo l’avvio, salvata la sola fine didattica alle 22:41:32 e verificata sulla scheda pubblica. Alla fine didattica il tentativo già avviato rimaneva aperto, con timer originale e **Submit** disponibile. Scelta **Tre**, consegnata e confermata alle 22:41:35, dopo la scadenza didattica ma prima di quella del tentativo: **Passed 1/1**, **Submitted**, storico del tentativo 1 ancora **Expired 0/1**, consumo 2/3. Registro alle 22:41:39: 33%→66%, seconda lezione ancora incompleta, nessun completamento del corso. Ripristinata subito la fine didattica vuota. Nessuna revoca di accesso, richiesta diretta o prova su sessioni/dispositivi indipendenti.
