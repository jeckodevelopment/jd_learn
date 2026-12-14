# Dashboard e calendario corrente del corso · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev, Cassiopeia en-GB, due discenti sintetici.

- In My courses il corso Quiz Bench di un discente era Completed 100%, con Review. Impostando una data futura Learning starts (17:20 UTC, verificata a riapertura), l'iscrizione storica completata mantiene il 100% e la consultazione dall'aula. È una prova del calendario editoriale su un'iscrizione preesistente, non di una finestra di iscrizione futura.
- Rimosso l'inizio, impostata la sola fine erogazione nel passato (16:20 UTC); valore verificato al rientro. Per il discente completato, la scheda corso non mostra più Review, My courses lo mantiene e apre l'aula storica. Aprendo il quiz storico, l'esito è consultabile, non compare avvio di un nuovo tentativo e compare il messaggio di finestra chiusa. Nessun nuovo tentativo creato.
- Per un altro discente già al 50%, senza completamento, My courses e scheda corso mantengono Resume. La CTA restituisce l'aula già assegnata, senza assegnazioni ulteriori. Il singolo quiz del suo programma storico era già oltre il proprio termine; non attribuiamo il blocco unicamente alla scadenza del corso.
- Ripristinata la fine erogazione vuota. La scheda del corso torna a offrire Review al discente completato. Non collaudati motivo di finestra individuale, lingua indisponibile o traduzione dei nuovi casi; nessuna accettazione piena.
- Richiesta pendente: impostato Request with approval sul solo corso sintetico Applied Learning. #108 invia la richiesta; la scheda conferma ricezione e attesa, il registro amministrativo mostra la richiesta senza una nuova iscrizione. My courses con All courses selezionato mostra l'altro corso completato, ma non il corso richiesto né il messaggio di attesa. [#1651](https://github.com/jeckodevelopment/jd_learn/issues/1651); distinto dalla #1595 sulla scheda e sul cambio modalità. Richiesta di prova rifiutata, nessuna iscrizione risultante, modo automatico nativo ripristinato.
- Annullamento: iscrizione sintetica #11 di un altro discente (#107), V4 al 0% e nessun quiz aperto. Anteprima Active → Cancelled e audit singolo confermato. In My courses il corso resta a 0% con «Enrollment cancelled» e suggerimento di consultare il catalogo per un’eventuale nuova richiesta; nessun Resume per quel corso e motivazione interna non visibile. L'altro corso dello stesso discente resta Completed al 100% con Review.

---

# Collaudo dei passi di un percorso · 14 dicembre 2026

JD Learn 0.74.52-dev, Joomla 6.2.2, Atum/Cassiopeia en-GB. Percorso e corsi sintetici.

- Categoria nativa e percorso pubblico con due corsi. Dopo il salvataggio, il backend mostra «Course saved.» pur trattandosi di un percorso; ricollaudo di [#1608](https://github.com/jeckodevelopment/jd_learn/issues/1608), nessuna nuova issue per la stessa etichetta.
- Con la pubblicazione del secondo corso scaduta, lista percorsi e dettaglio mostrano un solo corso visibile. Tolte le due scadenze di prova ormai trascorse del secondo corso, appaiono entrambi. Nel profilo #107, primo passo In progress 0% con Resume, secondo Completed 100%; percorso 50%. Modificato l'ordine e ricaricato: i due passi si invertono, percentuale 50% invariata.
- Reso Special solo il livello promozionale del secondo corso: il discente Registered non vede quel passo, vede l’altro, e l’aggregato non espone una percentuale parziale. Ripristinando Public, il passo ricompare e l’aggregato ritorna a 50%.
- Con il discente sintetico #108, già al 100% nel secondo corso ma senza iscrizione nel primo, il percorso mostra Completed per il secondo e Not enrolled per il primo. La consultazione non crea alcuna iscrizione: registro del primo corso ancora con cinque righe e senza #108.
