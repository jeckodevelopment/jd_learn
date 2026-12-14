# Categorie native per contesto — CORE-01 / 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev, UI inglese, installazione di prova con dati sintetici.

- In Course categories, creata una figlia selezionando la categoria corsi esistente come Parent. La nuova riga è indentata e mostra l'alias generato automaticamente; padre e figlia rimangono distinti.
- Selezionata solo la figlia: Actions → Trash mostra «Category trashed», la figlia scompare dalla lista ordinaria e il padre resta pubblicato con il corso esistente. Filter Options → Status → Trashed mostra la stessa figlia con il comando Publish Item. Ripubblicazione confermata da «Category published» e dal filtro Published, che mostra la figlia ancora indentata sotto il padre.
- In Pathway categories, la selezione del genitore propone la categoria percorsi, non quella dei corsi. Creata una figlia omonima con lo stesso alias, sotto il proprio padre. Le due categorie native hanno ID distinti.
- Dalla banca domande, Categories apre un contesto nativo inizialmente vuoto, senza categorie dei corsi o dei percorsi. Add a category consente di salvare la categoria sintetica delle domande.
- Esito supplementare parziale: non copre lingua, riordinamento fra sorelle, ruoli delegati, continuità dopo aggiornamento o l'intero insieme di scenari AC-19/60/121/125. Nessuna nuova accettazione integrale.

## Filtri gerarchici con elementi associati

- In Courses → Filter Options → Category il padre mostra il corso direttamente associato. Creata dall'editor una bozza assegnata alla figlia indentata. Con il padre selezionato compaiono anche i discendenti; selezionando la figlia rimane la sola bozza, non il corso del padre.
- In Learning pathways, salvata una bozza en-GB nella categoria figlia del contesto percorsi, con un corso sintetico associato. Il filtro sulla categoria padre include la bozza figlia; la lingua en-GB è visibile e il filtro English (en-GB) include la riga. L'etichetta di conferma «Course saved.» corrisponde a #1608, già tracciata.
- Queste prove aggiungono evidenza per i filtri di backend, non per l'accettazione integrale.
