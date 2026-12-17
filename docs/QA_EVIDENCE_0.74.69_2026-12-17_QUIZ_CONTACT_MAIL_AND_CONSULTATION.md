# Verbale Joomla supplementare: quiz, contatti, anteprima e consultazione

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Dati sintetici, nessun invio. Accettazioni invariate a 120/234.

## Doppia consegna e invalidazione

**QUI-02 HTTP-04.** Corso #5, discente #13, tentativo #3 con stessa scadenza e risposta salvata in due schede ordinarie. Entrambi i Submit tornano allo storico 3/3; backend esattamente tre righe (tentativi 2 e 3 a 1/1, primo 0/1). Invalidato #3 con restituzione del posto: punteggio storico 1/1 resta, non conta, 2/3, migliore 1 e progresso 50% invariati; motivo non mostrato. Invalidato #2 senza restituzione: storico 1/1 ancora conteggiato, 2/3, migliore 0/1 e progresso 0%; completamento audio facoltativo conservato. Nuovo #4 superato a 1/1, ripristina 50% a 3/3. Nessuna valutazione esterna.

## Fallback della foto da Contatti

**CORE-11 CORE-13.** Contatto Joomla nativo pubblico, senza form, con account sintetico #152 e PNG sintetico. Il profilo docente #1 mostra la foto di fallback a 48 px senza nome o email dell’account associato. Cambiando solo il livello del contatto in Special, la foto scompare per lo stesso Registered mentre il profilo resta pubblico. Contatto di prova spubblicato.

## Anteprima senza destinatari

**MAIL-06 MAIL-07.** [#1913](https://github.com/jeckodevelopment/jd_learn/issues/1913): normale Message learners con entrambi i destinatari sintetici deselezionati e nuovo oggetto restituisce 400 generico; il form riaperto perde l’oggetto. Outbox vuota. Distinto dalla selezione divenuta obsoleta; nessun invio.

## Consultazione con documento privato

**LES-01 MAT-08 CORE-03.** Corso #6 in Consultation only, V2 pubblicata con Document facoltativo #43 e PDF privato #23 1388 byte. #155 resta su V1, iscrizione #10, e non vede la lezione nuova; #152 in V2, iscrizione #15, senza progresso, completamento o Mark. Con consegna PHP OFF restano metadati senza comandi; ON il collegamento inline rende una pagina PDF in Chrome e Download coincide con la sorgente SHA-256 f10b433d7aa2000b2a7fc303e910fd62ea4db5c2ff891e0a72f424c791a44ddd. OFF ripristinato, comandi soppressi. Bloccato il solo account sintetico #152, ricarica normale da sessione aperta: 401 con invito di accesso e nessun collegamento al file. Account lasciato bloccato. Riscontro supplementare per #1763, che resta aperta.
