# Collaudo Joomla: consegna del PDF in aula e titoli menu

16 dicembre 2026, 10:45–10:57 UTC. Joomla 6.2.2, Atum/Cassiopeia, PHP 8.4.28 e MariaDB 11.4.12. JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; istanza e dati sintetici.

## Materiale privato e opzione di consegna

Ricollaudo [#1709](https://github.com/jeckodevelopment/jd_learn/issues/1709). Versione V3 pubblicata, un PDF privato Ready nella lezione documento, discente sintetico titolare di un'iscrizione completata. Con **Options → Extra materials → Enable PHP material delivery = No**, il PDF rimane identificabile in **Lesson materials**, con descrizione e 1378 byte; non compare **Download file** e si legge “These materials cannot be opened or downloaded because file delivery is disabled on this site.”.

Impostato temporaneamente **Yes** sulla sola istanza, verificato **Configuration saved** e riaperta l'opzione. Dopo ricarica della lezione appare **Download file**. Il file scaricato è PDF 1.3, una pagina, 1378 byte, identico byte per byte all’originale sintetico (SHA-256 `168bc8d1a87e072b0fb752f998edf9937a3d5fce6d2292e995d38865783a6d0d`). Ripristinato **No** e verificati di nuovo messaggio e assenza del link. Il progresso resta 100% in tutti gli stati. Nessuna risorsa resa pubblica; nessuna prova di proxy, scanner o altri trasporti.

## Course details e preferenze

- Ricollaudo [#1711](https://github.com/jeckodevelopment/jd_learn/issues/1711): nella voce Joomla **Course details** di prova, **Page Display** conserva titoli distinti, **Browser Page Title** “QA scheda titolo browser 1216” e **Page Heading** “QA scheda intestazione 1216”, con **Show Page Heading → Show**. Nel frontend via la voce di menu il primo appare come titolo del browser, il secondo è il solo H1. Nessuna modifica alla voce.
- Voce **JD Learn preferences** riservata: i valori distinti salvati “QA browser preferenze 1216” e “QA intestazione preferenze 1216” corrispondono rispettivamente a titolo browser e H1. Il testo distingue le email facoltative dai messaggi operativi. La casella è etichettata, inizialmente non selezionata e richiesta per l'adesione; Spazio cambia stato e validità e li riporta ai valori iniziali. Non premuto **Request subscription**; nessuna adesione, revoca, email o accodamento.

Riscontri puntuali positivi; nessuna nuova accettazione integrale.

## Date invertite nell'upload di bozza

Ricollaudo [#1527](https://github.com/jeckodevelopment/jd_learn/issues/1527), corso sintetico, V5 in bozza, **Extra materials**. Compilati titolo e descrizione, allegato un TXT consentito da 71 byte, impostato inizio 10:00 UTC e fine 09:00 UTC. Dopo **Upload material** resta il pannello della bozza, con titolo, descrizione e i due orari ancora presenti. L'avviso “Each end must follow its start, and publication and learning windows must overlap. Choose the file again before resubmitting.” spiega come correggere. Numero di allegati invariato (uno). Corretto il solo orario di fine a 12:00 UTC e riselezionato il TXT: compare esattamente un nuovo allegato Ready, privato e non abilitato all'anteprima pubblica. **Remove link from draft** ha rimosso soltanto il nuovo collegamento, lasciando intatto il PDF originario. Nessuna pubblicazione o prova con scanner operativo.

## Livello promozionale mancante

Ricollaudo [#1654](https://github.com/jeckodevelopment/jd_learn/issues/1654) distinto dal livello didattico. Assegnato al solo **Promotional page access** del corso sintetico un nuovo livello Joomla Registered, mantenendo **Learning content access → Registered**. Con il livello valido il discente vede la scheda. Eliminato soltanto il livello di prova: nella form compare “Unavailable access level (ID: 10). Choose a replacement.” invece di Public; il livello didattico resta Registered. La scheda non si apre e il vecchio URL dell'aula mostra la pagina di errore mentre il corso ha un riferimento non valido. Selezionato **Public** esplicitamente come valore originale; la scheda e Review ricompaiono. Nessuna modifica alle iscrizioni, ai gruppi o alle opzioni email.
