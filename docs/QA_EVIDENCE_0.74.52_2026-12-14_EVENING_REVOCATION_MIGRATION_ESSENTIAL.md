# Revoca e ripristino di un allegato nella stessa sessione · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici.

- Discente Registered, già iscritto alla V3 di un corso sintetico, alla lezione Documento con progresso 50%. Attivata temporaneamente la consegna PHP autorizzata; il download del solo TXT privato dalla lezione riesce.
- Portato temporaneamente Learning content access da Registered a Special sul solo corso. Nella stessa sessione, il link normale di download già acquisito restituisce 403 e non un file, senza informazioni sul documento.
- Ripristinato Registered; nuova visita della stessa aula e della stessa risorsa senza nuovo login o iscrizione. Download riuscito e avanzamento resta 50%. SHA-256 prima/dopo identico: 441265333f87f7b98ca7322681414ebf7c47b463dfa7b2fe69812018e14ddc6b.
- Consegna PHP riportata a No e verificata alla riapertura delle opzioni. Outbox 0, disattivata, Never. Non collaudati scanner, HTTP Range, CDN, tipi diversi o policy hosting.

---

# Anteprima di migrazione con edizione di destinazione non disponibile · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo iscrizione e dati sintetici.

- Dal registro del corso Quiz Bench, il discente V4 è Active, Completed 100%, corso con sei iscrizioni. Anteprima V4 → V5: unica equivalenza proposta per la lezione di orientamento, zero trasferimenti iniziali. Tentativi, risposte, copertura video e attestati esplicitamente esclusi.
- Selezionata la corrispondenza della lezione di orientamento e usato Refresh preview: il contatore sale a 1 ma la destinazione resta non disponibile e non è offerta la conferma. Nessuna migrazione eseguita.
- Riaperto il registro: sempre sei iscrizioni, la stessa iscrizione V4 mantiene 100% e la data di completamento. Prova circoscritta a anteprima, esclusione dei quiz e assenza di scritture; non collauda conferma consentita o cambiamenti tra anteprima e invio.

---

# Stile essenziale nel catalogo reale Joomla · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo menu, template e corsi sintetici.

- Il catalogo con lo stile predefinito carica gli asset JD Learn essential.css e site.css e mostra tre schede. Creato il figlio nativo Cassiopeia_qa14essential; generato l'override Joomla della sola vista courses. Nel solo layout figlio è stato applicato l'opt-out documentato del foglio com_jlms.site, senza modifiche al codice, ai controlli di accesso, agli script o al template predefinito.
- Assegnato il figlio soltanto alla voce catalogo sintetica: il DOM carica essential.css e non site.css, con lo stesso H1 e tre schede. Da tastiera il riepilogo Search and filters riceve focus con contorno solido; Enter apre i filtri. Cercando Guided Sequence resta una sola scheda. Clear filters da tastiera ripristina le tre.
- Conservato l'asset essenziale anche nella stessa vista in frame 390 px, area utile 375 px, contenitore 343 px, scrollWidth 375 px; le tre card restano leggibili in colonna.
- Riportato il menu catalogo a Use Default e verificato il ritorno di entrambi gli asset, con le stesse schede. Wrapper ritirato; il template figlio resta non assegnato nell'istanza. Nessun file del pacchetto modificato.
- UI-04 parziale. UI-05, CORE-05 e UI-27 solo integrativi: non un tema indipendente, non testato l'opt-out su altre viste, video, contrasto completo o lettori di schermo.
