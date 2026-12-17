# Verbale Joomla del 17 dicembre 2026: campi docente e anteprima comunicazione

Joomla 6.2.2, Atum e Cassiopeia, istanza di prova con dati esclusivamente sintetici. JD Learn 0.74.69-dev dal [pacchetto CI #1864](https://github.com/jeckodevelopment/jd_learn/actions/runs/50060571013/artifacts/17120067265), SHA-256 `cf2c032473ef90932e5d200385e183e672f9ae115d9635e9c83530739d412641`. Invio Joomla disabilitato.

## AC-122: visibilità dei campi docente

- Sul profilo pubblico, l’URL nel gruppo compare sia da ospite sia come Registered. Il campo testuale con accesso **Registered** compare solo dopo l’autenticazione. Per un campo pubblico senza valore non compaiono né etichetta né contenitore in nessuna delle due sessioni.
- Non compare in nessuna delle due sessioni l’indirizzo privato dell’account Joomla collegato al docente.
- Nell’installazione osservata, il selettore nativo non offre un tipo Email e il campo Text non offre un filtro Email. Non verificati qui la gestione di un valore Email nativo, lo stato non pubblicato e le combinazioni di lingua.

## AC-123: modifica delegata di un solo campo

- Utente sintetico di segreteria nel gruppo figlio di Manager, con accesso amministrativo al solo componente e **Manage teachers** concessi temporaneamente; **Edit** già ereditato. Nel form nativo il salvataggio della biografia riesce, ma i quattro valori di campo sono disabilitati e restano invariati.
- Concesso **Edit Custom Field Value** a livello del solo campo di controllo testuale. Dopo un nuovo login, quel solo campo è modificabile e il salvataggio si riflette sul profilo pubblico; l’URL fratello e la nota Registered non cambiano.
- Ripristinati biografia e valore, poi il permesso del campo e le due deleghe del componente su **Inherited**. Separatamente, usato il **Global Check-in** nativo sulla sola tabella dei docenti: liberata una sola riga sintetica rimasta in checkout, senza alterare i dati.

CORE-10 resta **Parziale**: riscontri circoscritti ai contesti/ruoli osservati, non una verifica di tutti i campi.

## MAIL-07: anteprima con destinatari cambiati

- Docente assegnato Registered, **Manage enrolments** concesso temporaneamente sul solo corso e override comunicazioni del corso acceso per la sola anteprima. I tre iscritti attivi sintetici compaiono senza indirizzi visibili. Invio Joomla disabilitato e nessuna opzione di invio o test selezionata.
- Dopo l’apertura del form, sospesa da amministratore l’iscrizione sintetica V1. Dal form già aperto, la normale **Preview** e relativa conferma rifiutano la selezione non più valida con la pagina generica **409 The active recipient list changed. Refresh the preview.** Anomalia di presentazione [#1866](https://github.com/jeckodevelopment/jd_learn/issues/1866).
- Riaperto il form, sparisce solo la riga sospesa. Selezionato un solo discente V2 tra gli attivi: anteprima resa correttamente, senza indirizzi. Riattivando V1 la riga torna, con progresso invariato.
- Ripristinato **Manage enrolments: Inherited**: **Message learners** sparisce nella stessa sessione. Override corso riportato a **Use site setting**, con valore del sito No. Outbox a zero righe; task e plugin disabilitati, ultima esecuzione **Never**.

Nessun invio, prova di invio, accodamento o richiesta costruita a mano. MAIL-07 resta **Parziale**: l’autorizzazione all’invio/dispatch non è inclusa nel campione. Nessuna nuova accettazione.
