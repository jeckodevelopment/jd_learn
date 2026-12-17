# Verbale supplementare JD Learn | ricerca editoriale e cache di pagina

- Data: 17 dicembre 2026.
- Ambiente: istanza di laboratorio isolata, Joomla 6.2.2, Atum e Cassiopeia, dati sintetici.
- Build: `0.74.69-dev`, [candidata #1870](https://github.com/jeckodevelopment/jd_learn/actions/runs/50074231963/artifacts/17126876770), SHA-256 del pacchetto `7345669f8530739d01580e2f45a3c97e93d30b3ed5d48c9ef4daba48d36e2fa6`.
- Esiti supplementari: nessuna nuova accettazione. CORE-14 resta Superata; LCM-05 e PERF-06 restano Parziale.

## Archivio e ripristino nella ricerca pubblica

**CORE-14, LCM-05.** Con il corso sintetico pubblicato, promozione e contenuti impostati su Public, una voce Smart Search pubblica ha mostrato all’ospite un solo risultato per `prerequisito rimosso`. Il risultato ha aperto il corso corretto con `Sign in`; il canonical ha escluso i termini di ricerca pur mantenendo la rotta del componente. Il corso di confronto, con promozione pubblica ma accesso ai contenuti Registered, non risultava indicizzato.

Con `Archive course`, la ricerca ha mostrato subito `No Results Found`. Con `Restore course`, la presentazione è tornata Published e il risultato è riapparso senza ricostruire l’indice. Al termine sono stati ripristinati Registered per i contenuti, Unpublished per il corso sintetico e Unpublished per la voce temporanea. Nessuna prova di ammissione, ripresa o accesso alle lezioni.

Per il percorso sintetico, l’ospite ha aperto la scheda dal catalogo pubblico con canonical privo di parametri di ricerca. L’archivio ha reso lo stesso URL non disponibile con 404, indipendentemente dal corso. Da Archived si è passati a Unpublished, poi con Publish esplicito sono tornati l’URL e il passo. Stato finale Unpublished. Nessuna pretesa di indicizzazione dei percorsi: il plugin Smart Search installato tratta solo corsi.

## My Learning con cache di pagina Joomla

**PERF-06.** Attivato temporaneamente `System - Page Cache` con cache del browser disattivata. Nello stesso browser, in sessioni di login distinte sullo stesso URL di My Learning, il primo discente sintetico ha visto il suo testo storico V2 e il corso convertito da video a testo come `Not started`. Dopo logout, l’ospite ha ricevuto 401 senza visualizzare lo storico privato. Il secondo discente sintetico ha visto il proprio saluto e non la scheda `Not started` del primo.

Ripristinato il plugin a Disabled. La prova non copre CDN, intestazioni HTTP o dispositivi indipendenti.

## Cambio di stato delegato di percorsi da elenco

**CORE-04, LCM-05.** Nell’elenco amministrativo nativo, l’operatore sintetico aveva accesso all’interfaccia JD Learn e Manage pathways. Edit State era Allowed solo per la categoria di Zaffiro e Denied esplicitamente per quella di Indaco. Selezionati entrambi e premuto il normale comando Archive: 403. Tornando all’elenco, entrambi erano ancora Published, Zaffiro a revisione 6 e Indaco a revisione 1.

Selezionando solo Zaffiro, Archive ha portato il percorso ad Archived (revisione 7), Unpublish ad Unpublished (revisione 8), Publish a Published (revisione 9). Indaco è rimasto Published alla revisione 1. Al termine, l’amministratore ha rimesso entrambi in Unpublished, ripristinato Inherited per entrambe le categorie e i due permessi del componente e bloccato l’utente di prova.

Il riscontro riguarda la normale interfaccia autenticata, non richieste alterate, CSRF, tutti i ruoli o tutte le operazioni. CORE-04 e LCM-05 restano Parziale.

## Segnalazione di accessibilità nei campi aggiunti dinamicamente

Sulla stessa candidata, nel normale amministratore le righe iniziali e aggiunte del quiz esponevano `aria-describedby` senza destinazione per `revision_id` e `points`; la nuova riga del percorso mostrava lo stesso problema per `course_id` e `ordering`. I riferimenti dei suggerimenti ordinari di soglia, tentativi, tempo e attesa del quiz invece si risolvevano. Nessun record salvato e nessuna prova con lettore di schermo. Segnalato in [#1872](https://github.com/jeckodevelopment/jd_learn/issues/1872), senza cambio di stato in matrice.
