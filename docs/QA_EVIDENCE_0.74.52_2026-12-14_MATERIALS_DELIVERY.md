# Collaudo Joomla: anteprima pubblica e allegato riservato

14 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.52-dev. Istanza isolata. Invio globale disabilitato, tutti i 15 toggle del corso di prova verificati su No prima di pubblicare.

1. Caricare un TXT sintetico di 57 byte come anteprima pubblica del corso e un PDF di 1.378 byte come materiale privato della sola prima lezione. Entrambi risultano ready, con MIME appropriato. Lo scanner non è configurato (nessuna verifica antivirus dichiarata).
2. Pubblicare la sola copia sintetica. Come discente non iscritto, la scheda mostra soltanto il TXT e **Enroll and start**, non il PDF. Con **Enable PHP material delivery = No** (default), il primo download mostra HTTP 503 con spiegazione che la consegna PHP dev'essere abilitata. Attivare temporaneamente l'impostazione di consegna documentata; l'anteprima viene scaricata senza iscrizione e il comando Enroll and start resta presente.
3. Iscrivere poi volutamente lo stesso discente sintetico. Nella prima lezione compare il PDF con **View in browser** e **Download file**. Dopo il download e il reload l'aula rimane a 0% ed è ancora possibile completare esplicitamente la lezione.
4. I file scaricati sono identici byte per byte agli originali caricati, verificati con `cmp`. SHA-256 TXT `ad058cd6cca119eaa524efde46f6b07475665b664d59c76057cb94dbbb96e39f`, PDF `168bc8d1a87e072b0fb752f998edf9937a3d5fce6d2292e995d38865783a6d0d`.
5. Ripristinare **Enable PHP material delivery = No** e verificare il valore dopo riapertura delle opzioni.

Esito positivo limitato all'anteprima del TXT e al normale download PHP autorizzato del PDF. Non sono stati verificati HEAD/Range, browser inline, altri ruoli, scansione, storage esterno o diverse protezioni di hosting.
