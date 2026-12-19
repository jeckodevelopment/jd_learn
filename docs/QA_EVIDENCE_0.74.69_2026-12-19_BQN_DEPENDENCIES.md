# Collaudo Joomla: dipendenze storiche e campi del docente

19 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, solo clone temporaneo con dati sintetici e invio e-mail disattivato. JD Learn 0.74.69-dev, pacchetto della PR #2102 (commit `51f54cc91ad4bcac7fd4c82066601876fb5285b6`). Nessuna modifica al software, all’istanza di produzione o al feed stabile.

## EDGE-14: categoria e storico

- **Superata la prova puntuale di ritiro e ripristino.** Disattivando la categoria dei due corsi di prova, il corso spariva dal catalogo pubblico e dava 404, anche nell’aula di un discente già iscritto. Ripubblicandola, lo stesso discente rientrava nella sua V1 e ritrovava il 33% di avanzamento.
- **Superata la prova puntuale di riassegnazione.** La diagnostica identificava due corsi collegati e nessun riferimento da categorie discendenti. La riassegnazione nativa spostava entrambi; il conteggio dei riferimenti alla categoria di partenza scendeva a zero. Il discente ritrovava il 33% e l’attestato restava invariato. Eseguita la riassegnazione inversa a fine prova.
- **Non coperto:** categoria fisicamente assente mentre ancora referenziata. Ritiro e riassegnazione non equivalgono a manipolare il database.

## EDGE-14: rigenerazione dell’attestato

- **Superata la prova puntuale.** Il discente completava un nuovo corso testuale al 100%, ottenendo un attestato. Dopo aver modificato intestazione e piè di pagina globali, il PDF già disponibile rimaneva invariato. Da diagnostica la rigenerazione completa, limitata a quel documento, andava a buon fine con l’attività manuale di recupero: 1/1.
- Il PDF scaricato dopo la ricostruzione era identico byte per byte all’originale (SHA-256 `c8d4559173cfd43241f2fcff5c05298e7ca220a2d18ee7014f63438a5f28c0d6`); codice e data di emissione invariati. Impostazioni ripristinate e attività disabilitata. L’attività di invio e-mail è rimasta disattivata.
- **Non coperto:** cancellazione strutturale di un modello utilizzato e passaggio a un pacchetto differente con verifica congiunta delle impostazioni e dello storico. **EDGE-14 non è dichiarato accettato.**

## CORE-10: comportamento dell’etichetta del campo docente

- **Superate le prove puntuali di visibilità.** Per un campo sintetico pubblico, `Do not automatically display` nascondeva l’intero campo. Con visualizzazione automatica abilitata e accesso limitato a Registered, il visitatore non vedeva né etichetta né valore.
- **Non superata la prova dell’etichetta.** Con campo pubblico, visualizzazione automatica e `Label: Hide`, il valore e l’etichetta comparivano ancora; l’opzione `Hide` era rimasta salvata. Bug [#2108](https://github.com/jeckodevelopment/jd_learn/issues/2108), senza correzione in questa PR. **CORE-10 non è dichiarato accettato.**

## ACL-DET-01: elenco iscritti

- **Superata la prova puntuale.** L’amministratore vedeva le due iscrizioni sintetiche. Con normale navigazione, un editor con permesso di modifica sul corso ma senza gestione iscrizioni non vedeva il relativo collegamento e all’apertura dell’URL nativo dell’elenco riceveva 403, senza contenuto dell’elenco. Restavano disponibili gli strumenti editoriali autorizzati.
- Questa è una verifica funzionale di ruoli tramite Joomla, non un collaudo di sicurezza. **ACL-DET-01 non è dichiarato accettato.**
