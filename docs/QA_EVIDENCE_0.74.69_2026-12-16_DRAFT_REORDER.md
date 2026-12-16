# JD Learn 0.74.69-dev — riordino della bozza e aula assegnata

- 16 dicembre 2026, circa 08:58–09:04 UTC; Joomla 6.2.2, Atum amministrazione e Cassiopeia sito, browser Chromium, istanza di collaudo isolata. Pacchetto `0.74.69-dev`, codice `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`, SHA-256 ZIP `fb706320242ec19c1795b9a378333547d65acce0b3ca8d04632f3a7b03078e05`.
- Super User per modifica della sola bozza; discente sintetico autenticato con versione pubblicata V3 assegnata (iscrizione attiva #3; precedentemente migrata dalla V2) per verifica separata. Nessun aggiornamento pubblicato, nessun invio o accodamento email.

## QA-EDITOR-07469-DRAFT-KEYBOARD-ORDER — esito puntuale positivo

1. In Courses aprire Curriculum del corso di prova. Il riepilogo distingue lo stato **Published** del corso da **Version 4 · Draft** della copia di lavoro. Contare un modulo e quattro lezioni.
2. In Actions del quiz, aprire il menu con Invio e attivare Move up con Invio. Il quiz passa dalla seconda alla prima posizione; l'ordine persiste dopo la ricarica. Con Move down si ripristina la posizione iniziale.
3. Aprire il collegamento Move up senza passare dal gestore JavaScript del clic. La pagina mostra Change order e Cancel. Cancel lascia l'ordine invariato; riaprendo la conferma e premendo Change order il quiz si sposta. Ripristinare con Move down.
4. Separatamente, mentre la bozza aveva il quiz in prima posizione, ricaricare l'aula con il discente già assegnato alla V3. L'aula mostra prima la lezione e poi il quiz; il valore del campo editoriale riportato dalla V2 è immutato.
5. Con Add module e Save & Close aggiungere un modulo vuoto sintetico. La verifica preliminare rileva il blocco “Each module must contain at least one lesson.” Con Actions → Move up e Invio il modulo passa davanti al modulo originale. Delete non procede senza selezionare la casella di conferma; selezionata **I confirm the deletion of this item.**, Delete rimuove soltanto il modulo sintetico.
6. Verificare che restino un modulo, quattro lezioni nell'ordine originario e la Version 4 ancora Draft.

Evidenza di supporto per AUT-01, CORE-20 e SCR-13. Il trascinamento tramite puntatore remoto non ha fornito un esito riproducibile, non è marcato superato; il test del collegamento nativo non equivale a una sessione con JavaScript disattivato. Non cambia l'accettazione integrale.

## QA-EDITOR-07469-PROGRAMME-V2-RECOVERY — esito puntuale positivo

1. Da Teaching versions aprire **v2 · Published**. La versione mostra un modulo e tre lezioni, "This version cannot be modified", nessuna maniglia di riordino o Add module. Teaching rules mostra modalità di apprendimento con completamento, navigazione libera e soglia video 90%, tutte in sola lettura.
2. Aprire Recover as a new draft. Il testo distingue la struttura copiata da presentazione, docenti e accessi correnti, e dichiara che la precedente bozza viene conservata. Selezionare la conferma con Spazio e premere Recover as a new draft.
3. Il successo indica che il programma attivo e le altre bozze sono conservati. **Version 5 · Draft** contiene un modulo e tre lezioni; l'elenco conserva distintamente **v4 · Draft**, **v3 · Published** e **v2 · Published**. Tornare a V4 e verificare un modulo e quattro lezioni.
4. Ricaricare l'aula separata del discente con V3 attiva. Restano invariati ordine e valore editoriale riportato dalla V2. Il registro mostra V2 (#2) migrata, distinta dall’iscrizione V3 attiva (#3). Nessuna bozza pubblicata. V5 resta una copia sintetica non pubblicata in questa istanza effimera.

Evidenza di supporto per CORE-16. Non è un confronto esaustivo di risorse o un upgrade, e non cambia lo stato di accettazione.
