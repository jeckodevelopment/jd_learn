# Riferimento a un livello di visibilità rimosso · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev, Atum e Cassiopeia en-GB. Solo corso e account di prova.

- Creato il livello Joomla personalizzato QA Temporary Viewing Level, con il solo gruppo Registered. Assegnato al campo Promotional page access del corso di prova, senza modificare Learning content access. L'account Registered vede la scheda in catalogo.
- Eliminato solo il livello temporaneo dalla gestione nativa Joomla. Il corso scompare dal catalogo del discente, mentre l'altro corso resta visibile. Il normale URL acquisito in precedenza risponde 404, senza titolo né contenuto. Configuration checks mostra «Course categories and viewing levels» Error: «Invalid course references detected», con istruzioni di sostituzione esplicita.
- Il form Access and publication presenta «Public» selezionato senza spiegare che il livello configurato manca: non rispecchia lo stato effettivo. Tracciato in [#1654](https://github.com/jeckodevelopment/jd_learn/issues/1654). Non si inferisce l'effetto di un salvataggio involontario.
- Ripristinato esplicitamente Public sul corso sintetico, che torna nel catalogo; la diagnostica torna «OK – Course references present». Il livello temporaneo non esiste più. Nessun altro livello, gruppo, corso o sito modificato.
- EDGE-14 parziale. Mancano categoria assente, provider disabilitato come influenza sul corso e dopo upgrade, altre viste e personalizzazioni.

## Categoria nativa con dipendenza

- Creata una sola categoria sintetica, assegnato al corso di prova e confermato il totale 1 nella categoria. Il cestinamento nativo riesce, ma il corso collegato scompare dal catalogo; l'altro corso resta. La rimozione definitiva della sola categoria cestinata viene rifiutata con «The category or one of its subcategories has JD Learn references. Explicitly reassign the content before deleting it.» La categoria resta nel cestino con il conto 1.
- Ripubblicata la categoria e riassegnato il corso alla sua categoria originaria. Il catalogo riporta entrambi i corsi, il registro amministrativo mostra la categoria ripristinata. Cestinata ed eliminata soltanto la categoria sintetica ora con conteggi tutti zero; esito «Category deleted.».
- Non simulata una categoria mancante nel database. È una prova della protezione amministrativa nativa e dell'inaccessibilità quando lo stato della categoria non permette la pubblicazione.

## Immutabilità della lezione con provider disattivato

- Plugin YouTube distribuito inizialmente disabilitato. Abilitato temporaneamente come estensione per salvare un riferimento YouTube sintetico in una lezione Video Optional della sola bozza V5; SDK ufficiale e autoplay sempre No. V4 rimane pubblicata con le lezioni precedenti. Nessuna pubblicazione della bozza.
- Disabilitato di nuovo il plugin e verificato lo stato disabilitato. L'editor riapre la stessa lezione con riferimento normalizzato persistente, tipo Video, campo provider senza opzioni attive e «Watched coverage threshold (default)» ancora selezionato, non «Manual learner confirmation».
- Nell'anteprima editoriale della singola lezione compare il blocco dei video esterni, coerente con la policy del sito. Nessun bottone di completamento, né iframe/script/immagine YouTube rilevato nel DOM dell'anteprima. Non è una misura del traffico, non isola il blocco della policy da quello del provider e non prova un completamento o una riproduzione nell'aula reale.

---

# Filtri incrociati nel registro iscrizioni · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Sei iscrizioni sintetiche su cinque versioni.

- Con Active e In progress, Apply filters da tastiera restituisce solo un'iscrizione V2 al 50%.
- Aggiungendo V5 al filtro, il registro restituisce zero e «No enrollments match these filters.».
- Sostituendo In progress con Completed lasciando Active e V5, compare solo l'iscrizione V5 completata al 100%. Lo stato Active resta distinto dall'esito Completed.
- Nessuna modifica alle iscrizioni. Controllo integrativo della lista amministrativa, non un nuovo collaudo di ACL o di paginazione.

---

# Blocco account Joomla e riaccesso allo storico · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Un solo discente sintetico.

- Con sessione frontend attiva, My courses mostra un corso annullato e uno completato al 100% con Review.
- Da Joomla Users → Manage, Block sul solo discente. Ricaricata la pagina My courses preesistente: Joomla restituisce 404 e non mostra iscrizioni, percentuali o azioni personali.
- Unblock in Joomla, poi accesso frontend con le credenziali sintetiche già note. My courses torna visibile con gli stessi corso annullato e corso completato 100%/Review. Nessuna modifica alle iscrizioni, ai gruppi o alla posta.
- Prova parziale CORE-02/EDGE-01. Non sono stati verificati registrazione, recupero, MFA, SSO, attestati o altri servizi.
