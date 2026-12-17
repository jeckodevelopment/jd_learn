# Verbale Joomla supplementare: contrasto, quiz, lingua e iscritti

17 dicembre 2026. Joomla 6.2.2, Atum e Cassiopeia su istanza temporanea; JD Learn 0.74.69-dev, [artefatto candidato #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Dati sintetici; riscontri limitati ai casi riportati. Nessuna nuova accettazione.

## Contrasto del filtro attivo

In **My courses**, con Cassiopeia standard e discente sintetico #257, il filtro superiore attivo **All courses** (`aria-current=page`, testo da 16 px) aveva testo RGB 34,38,42 su fondo RGB 17,40,85: rapporto misurato 1,06:1. Passando a **In progress**, il difetto seguiva il filtro attivo. Il collegamento inferiore **All courses** verso il catalogo è distinto e non riproduceva il problema. Ripristinata la vista **All courses**. Difetto registrato in [#1943](https://github.com/jeckodevelopment/jd_learn/issues/1943); nessuna correzione, nessun giudizio complessivo su WCAG, hover o focus in questa vista.

## Contrasto e focus in aula

Sulla seconda lezione del corso A, V6, con Cassiopeia standard, rapporto misurato per **Mark lesson as completed** 14,4:1, **Course materials** 15,23:1 e **Previous/Next** 7,59:1. Da **Mark lesson as completed**, un Tab ha focalizzato **Course materials**, con `:focus-visible` e contorno solido da 3 px RGB 17,40,85. Nessun invio del form; progresso al 66% invariato. Nessun riscontro esteso ad altri template, lettori di schermo o livelli di zoom.

## Quiz in due schede e miglior risultato

Stesso discente sintetico #257, stesso quiz di A V6: due tentativi già consumati, miglior risultato 1/1. Due schede hanno attivato quasi insieme il comando ordinario **Start a new attempt**; entrambe hanno aperto il terzo tentativo, stesso ID #5 e stessa scadenza, senza un secondo tentativo. Prima scheda: scelta **Quattro**, **Save answers** confermato. Seconda scheda: scelta divergente **Tre**; il salvataggio ha restituito “The attempt changed in another tab. Reload before continuing.” Dopo il ricaricamento, la risposta confermata era **Quattro** e la scadenza era immutata. Con normale conferma di consegna: terzo tentativo **Submitted 0/1**, secondo **Submitted 1/1**, primo **Expired**; migliore 1/1, consumo 3/3 e progresso 66%, nessun nuovo avvio. Non sono stati usati un altro dispositivo, rete interrotta o richieste non ordinarie.

## Override nativo del catalogo

In Joomla **Languages: Overrides** è stato scelto **English (United Kingdom) – Site**, inizialmente senza override. Creata la sola voce `COM_JLMS_CATALOG_FILTERS_HEADING` con testo sintetico **QA 9K filters marker**, lasciando disattivato **For Both Locations**. La pagina catalogo ha mostrato il nuovo nome accessibile del filtro. Eliminato soltanto questo override dalla schermata nativa: lista vuota e nome **Search and filters** nuovamente visibile al ricaricamento. Nessun file Joomla modificato, nessuna prova su altre lingue o mail.

## Quattro filtri del registro iscritti

Nel registro del corso A, con sette iscrizioni sintetiche, **Apply filters** via Invio: V6 (ID 8) + discente #253 + **Active** + **Completed** ha mostrato soltanto l’iscrizione #9 al 100%. V3 (ID 3) + stesso discente + **Migrated** + **In progress** ha mostrato soltanto l’iscrizione storica #3 al 50%. Passando unicamente **Learning progress** a **Completed**, nessuna riga: lo stato della nuova iscrizione non è stato attribuito alla storica. Ripristinati i quattro filtri su **All**: sette righe, con entrambe le iscrizioni distinte. Nessuna modifica ai record, nessuna conclusione su altri ruoli o azioni.
