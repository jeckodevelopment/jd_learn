# Verbale Joomla del 17 dicembre 2026: catalogo, percorso pubblico e Smart Search

Joomla 6.2.2, Atum e Cassiopeia, dati sintetici su istanza isolata. Candidata 0.74.69-dev, [artefatto CI #1846](https://github.com/jeckodevelopment/jd_learn/actions/runs/50021369678/artifacts/17101685147), installato dopo confronto SHA-256 interno.

## Catalogo nativo e ricerca da tastiera

- Come discente V3 Registered, aperti il menu nativo pubblico del catalogo e i filtri con Invio. Cercato Fondamenti, applicato con Invio: l’unico risultato è il corso atteso, non il secondo corso di prova.
- Premuto Invio sul risultato: la scheda mostra intestazione e descrizione corrette, programma con testo e quiz obbligatori e comando **Resume**.
- Disconnessa dall’amministrazione la sola sessione sintetica V3, riscontro verificato nell’audit. Ricaricata la stessa scheda come ospite: stessa intestazione pubblica, **Sign in to start**, nessun **Resume**.
- CAT-01 già accettato; il campione non copre anteprime o iscrizioni da ospite, italiano, mobile o revisione indipendente. Il walkthrough DOC-08 resta incompleto e il relativo stato non cambia.

## Dettaglio pubblico del percorso da ospite

- Come ospite, dal menu nativo pubblico **Percorsi** e poi **Explore**, il dettaglio mostra il passo 1 in sola consultazione e il passo 2 Fondamenti.
- Non compaiono **Resume**, progresso personale o identità. È un riscontro aggiuntivo LCM-05, che resta parziale; nessuna prova di indicizzazione dei percorsi.

## Smart Search e metadati del corso

| Variante | Indice nativo e scheda pubblica |
|---|---|
| Prima del cambio, **Learning content access = Registered** | Indice Smart Search con solo tre righe di categoria Joomla; nessuna riga di corso JD Learn pur con catalogo promozionale Public. Plugin JD Learn Smart Search attivo. |
| Modifica del solo Fondamenti: accesso didattico **Public** | Corso sempre **Published**, accesso promozionale sempre **Public**, nessuna fine pubblicazione. Al salvataggio, senza ricostruzione manuale, compare una sola riga **Course** con l’URL del corso atteso e restano le stesse tre categorie; il secondo corso Registered non compare. La scheda ospite ha canonical e Open Graph, nessuna direttiva robots di esclusione e **Sign in to start**. Non aperti contenuti didattici. |
| Ripristino del solo Fondamenti: accesso didattico **Registered** | Al salvataggio, la riga del corso sparisce automaticamente e restano le tre categorie. Stessa scheda ospite con **Sign in to start** ma `noindex,nofollow`, senza canonical né Open Graph. |

Dopo il ripristino, l’elenco iscritti nativo mostra ancora le sole tre iscrizioni sintetiche: V1 attiva e completata al 100%, V2 e V3 attive allo 0%. Controllo outbox distinto, eseguito alle 11:24 prima della variazione Finder: stessi cinque eventi precedenti in attesa, zero tentativi, task mai eseguito; non è un controllo post-modifica.

Ricollaudo CAT-04 del perimetro di indicizzazione e dei metadati del corso. Nessun crawler esterno, proxy condiviso o indice percorsi; il plugin verificato tratta i corsi. Nessun nuovo stato di accettazione.
