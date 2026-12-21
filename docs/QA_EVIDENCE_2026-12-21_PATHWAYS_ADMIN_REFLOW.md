# #2226 — Rientro della lista Percorsi in Atum

21 dicembre 2026. Joomla 6.2.1 / PHP 8.4 / MariaDB 11.8.9, Atum nativo, Chromium, clone isolato con dati sintetici. Pacchetto di riferimento 0.74.79-dev, [ZIP CI #2224](https://github.com/jeckodevelopment/jd_learn/actions/runs/50877465503/artifacts/17471682169). Correzione ricollaudata nel clone sostituendo solo il template JD Learn della lista Percorsi. Nessuna modifica al core Joomla. Non è un'accettazione integrale CORE-20 o SCR-13.

- Prima: a 390 px, anche senza righe, la tabella porta l'intero documento a circa 669 px in IT; con una stringa di 196 caratteri senza spazi in una riga di prova persiste lo sforamento anche su desktop. Il confronto con Articoli Joomla alla stessa larghezza non mostra il problema nella tabella nativa.
- Dopo: a 390 px il documento misura 390 px (area della tabella 358 px), sia IT sia EN. Restano le tre colonne principali; visibili ricerca, toolbar, selezione, stato e link del titolo completo, anche con testo lungo.
- A 1348 px il documento misura 1348 px (area della tabella 996 px) sia IT sia EN, con tutte e sette le colonne e tooltip/azioni nativi non modificati. Lint PHP passato. Non osservata una mutazione batch in questo ricollaudo: l'intervento riguarda soltanto la resa della vista.

Procedura: creare un Percorso di prova con un titolo singolo molto lungo, aprire **Percorsi** in Atum a 390 e 1348 CSS px in IT/EN. Verificare assenza di scorrimento orizzontale globale, titolo leggibile e link/ricerca raggiungibili. Ricontrollare la lista senza righe.
