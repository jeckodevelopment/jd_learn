# Collaudo JD Learn 0.74.69-dev — Lotto serale 17

18 dicembre 2026, 20:00–20:11 UTC. Joomla 6.2.2 Atum/Cassiopeia, candidato e14f437, clone e identità sintetiche. Nessuna modifica al prodotto o invio di e-mail.

## Finestra reale di due allegati di controllo

V2 del corso #4, materiali corso pubblicabili in anteprima #19 (TXT 59 B con finestra UTC 20:04:00 inclusa–20:05:15 esclusa) e #20 (TXT 57 B sempre disponibile). Alle 20:03:54 il visitatore vede un solo link, quello di controllo, e il download corrisponde al fixture. Alle 20:04:02 compaiono entrambi i link; scaricato #19 alle 20:04:07, SHA-256 9354baae8d77cc5f7ff42665271f5e6a085bb06677a4cc23c4f2e663e1ac68c1, identico al fixture. Ancora visibile alle 20:05:07; alle 20:05:16 una nuova visione mostra solo il controllo. Alle 20:05:20 un'altra scheda lasciata aperta nella finestra usa il precedente normale link: risposta 404, senza consegna del file. La scheda resta accessibile e l'allegato di controllo permane. La configurazione PHP delivery è stata ripristinata a No. Nessuna prova proxy/CDN.

## Anteprima di rimozione in sola lettura

Diagnostica: #612 con un attestato e tre consegne di posta attive è bloccato; #614 e #615, senza attestati, sono bloccati per rispettivamente due e una consegna attiva. #619 indica cinque consegne attive, tre iscrizioni e due payload di risposta da redigere; l'anteprima non esegue operazioni. Il dashboard Privacy Joomla espone Mail Sending Disabled, zero richieste. L'outbox mostra 19 eventi sintetici mascherati, tutti Pending e 0 tentativi. Nessuna rimozione, esportazione, modifica dei record o validazione SMTP.

## Ricollocazione valida

Categoria corso #13 con un solo riferimento (corso redazionale #6), destinazione #9. Il bottone Save del selettore sorgente apre solo l'anteprima. Senza destinazione il focus va al selettore obbligatorio. Con destinazione esplicita, Reassign references cambia l'unico riferimento e mostra Direct category references reassigned: sorgente zero, ID e alias del corso invariati, stato Unpublished e zero iscrizioni. Nessun altro ambito o sottocategoria viene coinvolto.

## Anteprima di ricollocazione superata

Dopo aver riportato #6 a #13, la scheda A calcola un riferimento; la scheda B salva #6 normalmente in #9. La conferma ordinaria in A risponde con pagina autonoma 409: “Category references have changed since the review or during this operation. Nothing was reassigned; reload and review the dependencies again.” La modifica di B resta valida, il corso resta Unpublished e la sorgente, ricalcolata, è vuota. La protezione previene modifiche collaterali; l'interfaccia non riapre il riepilogo aggiornato: riscontro in [#1990](https://github.com/jeckodevelopment/jd_learn/issues/1990#issuecomment-7852011870).

## Titoli separati per categorie e percorsi

Voce #123, Joomla Page Display con Browser Page Title e Page Heading diversi. Course categories e Learning pathways usano Page Heading per H1 e titolo browser, ignorando il titolo browser salvato. Anche con Show Page Heading = Hide la vista categorie conserva l'H1 personalizzato; svuotando Page Heading torna il nome della voce anche nel titolo browser. Valori verificati al rientro nel backend. Riportata #123 al catalogo, titoli vuoti, Use Global e non pubblicata. Estensione del riscontro [#2030](https://github.com/jeckodevelopment/jd_learn/issues/2030#issuecomment-7852057675).

Prove puntuali; nessun requisito promosso ad accettazione integrale.
