# Collaudo Joomla — gerarchia, gruppi e materiali protetti

15 dicembre 2026, installazione isolata Joomla 6.2.2, Atum/Cassiopeia, PHP 8.4.28 x86_64, MariaDB 11.4.12, Chromium. Candidata 0.74.67-dev dal commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10` (#1703); ZIP SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Dati e file sintetici, Send Mail No; nessuna modifica al core, alla produzione o al feed.

## CORE-01 — categoria figlia, accesso dell'antenata e ricollocazione

- In **Course categories**, creata una figlia pubblicata/Public sotto la categoria corsi esistente usando **Parent**. Un corso pubblicato può essere spostato nella figlia e la scheda della figlia mostra quel corso.
- Con la sola categoria genitrice a Special, lo stesso Registered non vede né la figlia né il corso: i normali collegamenti già raccolti restituiscono 404, senza titoli o contenuti. La figlia e il corso recuperano la visibilità ripristinando Public sull'antenata.
- Una nuova iscrizione raggiunge il 50%; spostando il corso dalla figlia al padre, il link categoria cambia ma **Resume** riapre la stessa edizione con il 50%. Nessuna cancellazione o riscrittura dello storico.
- Esito parziale: non ripetuti integralmente upgrade delle categorie tecniche, ACL delegata, lingua e ordinamento in tutti i contesti.

## CORE-03 — livello Joomla, revoca nella sessione e Smart Search

- Creato un gruppo Joomla figlio di Registered, associato a un viewing access level dedicato. Il corso mantiene la promozione Public ma richiede il nuovo livello per l'aula. Il Registered proprietario di un'iscrizione non vede Resume e il vecchio collegamento all'aula restituisce 403.
- Aggiungendo **solo** il gruppo sintetico all'utente Joomla, lo stesso browser riottiene Resume e il 50%. Togliendo il gruppo, la richiesta successiva all'aula restituisce 403 senza nuovo login; dopo logout/login il livello richiesto rimane effettivo. Ripristinando il livello Registered sul corso si ritrova il progresso al 50%. Nessuna estensione commerciale o pagamento.
- **Smart Search** nativo, adapter JD Learn già abilitato. Inizialmente i corsi ad accesso riservato non compaiono nell'indice. Rendendo il corso sintetico interamente pubblico, appare una riga di tipo Course. Ripristinando il livello dedicato per l'aula, la riga scompare e la scheda promozionale continua a essere visibile. Infine il corso è stato riportato al suo livello Registered.
- Un secondo discente, con il gruppo assegnato manualmente, può scaricare un allegato privato della nuova V3. Dopo revoca, **una nuova richiesta** tramite il medesimo link di download è negata con 403 nella stessa sessione. Nessuna affermazione sull'interruzione di stream già aperti o sul rinnovo dei token di provider esterni.
- Esito parziale: restano rinnovi video per provider reali, infrastruttura cache/proxy del sito di destinazione e ulteriori superfici previste da AC-22/25/38.

## MAT-04 — file riservati, anteprima esplicita e prerequisito

- Con PHP delivery temporaneamente attiva, allegato corso V3 `qa-20261215-pm-material.txt` Ready, Private, 65 byte. L'ospite non lo vede nella scheda. L'avente diritto lo scarica da Course materials; SHA-256 pari all'origine `bdec1ee125a96c04e68c7e3bad512624ccabaabf8b723ad085acf7b3cf87ddef`. Ripubblicazione V3 e aggiunta del materiale non migrano la precedente iscrizione V2 al 50%.
- Nella V4, inseriti due oggetti distinti. La scheda ospite mostra **solo** l'anteprima pubblica esplicita da 55 byte, non il file corso riservato né quello di lezione. **Open or download preview** consegna come ospite gli stessi byte SHA-256 `0fd5d4230ad9475a69fc6f85a1e61cc7788fc697a25272b861d9ba44bf648dc4`.
- Il nuovo discente V4 vede il prerequisito e non il materiale della seconda lezione prima del completamento. Dopo la prima lezione (50%) **Next lesson** apre la seconda, offre il materiale di lezione (77 byte) e **Download file** consegna gli stessi byte SHA-256 `74315531a76c4e7e61fdd74f0deb499aa541ad7c17cf3401cca97fcdb7c8f259`. Le assegnazioni V2 e V3 erano rimaste distinte alla pubblicazione.
- Ripristinata l'opzione PHP delivery No; la scheda continua ad aprirsi ma non offre più il download dell'anteprima pubblica. Nessun antivirus dichiarato. Esito parziale: non attestati tutti i vincoli sui collegamenti di lezione già noti, HEAD/Range, scanner o ambienti di storage. La prova del cutoff via data di corso non è contata: l'edizione/CTA osservata non confermava un cutoff operativo del materiale.
