# Collaudo LIFE-01: revisione concorrente e purga del corso vuoto

14 dicembre 2026, Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici.

1. Creare un corso di prova e salvarlo senza mai aprire il programma. Dopo **Trash** aprire **Review permanent deletion impact** nella scheda A. Il pannello mostra tutte le dipendenze a zero e una revisione editoriale Joomla eliminabile con il corso.
2. In una seconda scheda, ripristinare lo stesso corso, modificarne il titolo con **Save & Close** e rimetterlo nel cestino. Il registro mostra il titolo aggiornato, stesso ID, mentre l’anteprima già aperta mostra ancora il vecchio titolo.
3. Nella scheda A usare il normale **Confirm permanent deletion** senza modificare la richiesta. Joomla rifiuta con **The course was changed elsewhere. Reload before saving.** Ricaricare il registro nella scheda B: il corso aggiornato è ancora presente nel cestino.
4. Aprire una nuova anteprima: stesso ID, titolo aggiornato, due revisioni editoriali, dipendenze a zero. La conferma ordinaria ora elimina soltanto il corso sintetico; ritorno alla lista **Courses** e **No Matching Results** nel cestino.

Esito parziale: comprovati conflitto di revisione da due schede e purga selettiva corrente. Gli esiti complementari di ruolo senza Delete e corso con dipendenze sono registrati nel verbale precedente. Non svolte altre combinazioni IT/EN, nuova dipendenza concorrente o manipolazioni HTTP.
