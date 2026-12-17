# Verbale Joomla supplementare: campi, iscrizioni, PDF, calendario e audio

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Dati sintetici, nessun invio; nessuna nuova accettazione, totale invariato 120/234.

## Campo corso

**CORE-10.** Campo #2 EN/Registered: None esclude il campo, categoria reale lo ripristina. Do not automatically display lo nasconde, After display content/Hide mostra solo il valore dopo Full description, Before/Show lo mostra prima di Presentation. Ripristinati All, categoria e default.

## Iscrizione obsoleta

**ISC-01 STU-01.** [#1905](https://github.com/jeckodevelopment/jd_learn/issues/1905): dopo anteprima #155, passando input a #152 la conferma resta disponibile e iscrive solo #155 Active/0%. Cancel enrollment: Cancelled con log e 0%; My courses mostra Enrollment cancelled senza CTA aula.

## Recupero PDF in due esecuzioni

**PERF-08 CORE-19.** Lavoro PDF #2 selettivo ID 1/2: task nativo #6, Manual max 1 esplicitamente avviato due volte mentre disabilitato per pianificazione. Queued 0/2 → Queued 1/2 → Completed 2/2, exit 0; hash PDF originari invariati. Task mail Disabled/Never, nessun guasto forzato.

## Revoca native del livello

**CORE-03.** Livello custom Registered+Super Users limitato a Super Users, stesso gruppo e sessione #155: storico 66%, niente Resume, catalogo/scheda pubblici. SEF ON/OFF; ripristinando Registered, stessa sessione 66% Resume. SEF e Registered sul corso ripristinati. Nessuna prova proxy/CDN.

## Catalogo secondario SEF

**CAT-01.** Search/Apply conserva alias e Itemid=108, un risultato atteso. Prova browser, non CI.

## Orario inesistente

**CORE-20.** [#1906](https://github.com/jeckodevelopment/jd_learn/issues/1906): corso #3, 28 marzo 2027 02:30 Europe/Rome normalizzato a 03:30 +02 con solo Course saved. Backend/frontend concordano sul valore normalizzato. Ripristinati calendario originale e UTC.

## Audio privato facoltativo

**LES-03 UI-11.** [#1907](https://github.com/jeckodevelopment/jd_learn/issues/1907): MP3 sintetico 24676 B/4 s, lezione facoltativa #40. V2 approvata, #8 resta V1, nuova #13 V2. OFF indisponibile, trascrizione accessibile da tastiera, nessun download. ON Space riproduce fino a 4,0 s senza completamento automatico; click manuale persiste Completed nell’indice e 0% totale per facoltativa, ma il pulsante resta dopo reload e ripristino OFF. Nessun secondo click o duplicazione attestata.

## Cache progressiva Joomla

**PERF-06 CORE-21.** Cache progressiva OFF→ON→OFF. Dopo logout lo stesso URL da ospite non mostra attestati. Un altro discente #152 vede soltanto il proprio codice. Il cambio temporaneo del titolo pubblico Guest e il suo ripristino compaiono subito. Nessuna affermazione su cache hit, proxy o CDN.

## Migrazione esplicita a zero

**AUT-04 LCM-05.** Corso #5: migrazione esplicita dell’iscrizione #8 da V1 a V2 con zero trasferimenti. Sorgente Migrated e storico V1 conservato; nuova #14 Active, In progress, 0%, senza inferenze sull’etichetta. Iscrizione indipendente #13 invariata.
