# Collaudo Joomla: indice nativo e mutazione dopo la scadenza didattica

16 dicembre 2026, 11:15–11:23 UTC. Joomla 6.2.2, Atum/Cassiopeia, PHP 8.4.28 e MariaDB 11.4.12. JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; istanza, corsi e discente sintetici.

## Smart Search: separazione fra scheda e accesso didattico

Il plugin nativo **JD Learn - Smart Search** era attivo e non è stato modificato. Una scheda di consultazione sintetica senza file, pubblicata con promozione e fruizione Public, compare nell’indice Joomla come **Course**. Cambiato soltanto **Learning content access** a Registered, la stessa ricerca esatta in **Smart Search → Indexed Content** non trova più il corso, senza avviare un nuovo indice. La scheda promozionale (Public) resta mostrata al discente autorizzato con **Resume**. Ritirato il corso di prova e ripristinati gli override email e il filtro Finder. Nessuna prova per motori esterni, proxy, cache pubbliche o permessi edit-own.

## Aula storica dopo la finestra: esito negativo

[#1786](https://github.com/jeckodevelopment/jd_learn/issues/1786). Sul corso sintetico già completato (100%), la fine didattica è stata impostata a un istante passato e verificata alla riapertura del form. La scheda resta visibile ma **Review** è assente, come atteso. In una lezione facoltativa ancora **In progress** dell’aula storica rimane invece attivo **Mark lesson as completed**. Il normale comando cambia lo stato della lezione a **Completed**; dopo ricarica lo stato è ancora Completed. Il progresso complessivo era e rimane al 100%. Ripristinata la fine didattica originaria, nessun invio o accodamento. L'esito riguarda le nuove scritture, non la scelta di permettere la consultazione storica né l’accesso agli attestati già emessi.

**Esito:** ritiro dall’indice positivo. EDGE-01 e UI-11 restano parziali: va chiarita e applicata la sola lettura dopo la scadenza per i contenuti storici. Nessuna nuova accettazione integrale.

## Controllo comparativo del quiz dopo la fine didattica

Sulla stessa iscrizione sintetica nel corso completato, dopo il termine verificato, il quiz di pratica mostra due tentativi su tre, conserva lo storico e indica “The enrollment is outside its permitted educational window.”. Il comando **Start a new attempt** è assente pur rimanendo un tentativo disponibile secondo il conteggio. Dopo aver ripristinato la finestra, il comando torna e il conteggio è ancora 2/3. Non è stato avviato il terzo tentativo. Il difetto #1786 osservato riguarda la lezione di testo; questo controllo sul quiz non lo estende.
