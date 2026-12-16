# Collaudo Joomla: ricollaudo di due blocchi editoriali

16 dicembre 2026, 10:27–10:35 UTC. Joomla 6.2.2, Atum/Cassiopeia, PHP 8.4.28 e MariaDB 11.4.12. JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; istanza e dati sintetici.

## Preflight di Consultazione con prerequisito

Ricollaudo del controllo preliminare [#1736](https://github.com/jeckodevelopment/jd_learn/issues/1736). Nella bozza non pubblicata con due lezioni facoltative: **Teaching rules → Course mode → Consultation only**. Nella seconda lezione, **Lesson prerequisites**: selezionare la prima, salvare e riaprire **Curriculum**. **Preliminary checks** espone ora **Items to fix before publication**, con il messaggio “Remove all lesson prerequisites before publishing a consultation-only course.”. Dopo aver reso entrambe le lezioni testuali non vuote, **Approve and publish → Execute transition** ha restituito lo stesso messaggio nell’avviso Joomla, mantenendo **Unpublished / Draft**. Con una lezione vuota, separatamente, prevaleva l’avviso di programma incompleto. Rimossi contenuto temporaneo e prerequisito: torna **No basic structure blockers were detected**. I 15 override email del corso, disattivati durante la prova, sono stati ripristinati; la coda resta a zero.

## Quiz Practice marcato obbligatorio

Ricollaudo [#1737](https://github.com/jeckodevelopment/jd_learn/issues/1737). In **Add quiz**, una revisione valida della banca, titolo sintetico, **Practice (optional)** e **Required lesson → Yes**. Con **Save & Close** lo stesso editor conserva titolo e tipo e indica “A practice quiz cannot be required. Set Required lesson to No or choose a graded quiz.”. Selezionato **No**, salvataggio positivo: compare **Quiz · Optional**. Rimosso soltanto il quiz di prova tramite conferma di eliminazione della lezione in bozza; il programma torna a un modulo, due lezioni e nessun blocco preliminare. Nessuna notifica generata.

AUT-03 resta parziale: campione positivo sui messaggi e sul salvataggio della bozza, non copre tutte le combinazioni provider/materiali o la pubblicazione positiva di questa bozza.

## Timer, lettura da tastiera e protezione degli attestati

Sul tentativo di pratica già aperto (scadenza 10:31:16 UTC), il widget ha annunciato “At most five minutes remain.” e “At most one minute remains.” alle soglie reali con `role=alert` e `aria-live=assertive`. Osservazione del DOM e della pagina Chromium, non prova con lettore di schermo.

In **Component diagnostics**, Invio apre e richiude **Configuration checks** e **Operations health: queues and storage**. Verificati messaggi distinti per task disabilitato e non configurato, cinque contatori email a zero, hash PDF integro e storico Verified. In **Preview account erasure** il discente sintetico con attestato riceve il blocco; un altro account sintetico senza iscrizioni o documenti mostra tutti i contatori a zero. Entrambe anteprime di sola lettura: nessuna rimozione, nessuna richiesta Privacy, nessun invio.

Senza **Submit attempt**, alla scadenza lo storico del secondo tentativo mostra **Expired · 1/1**, mentre il precedente senza risposte resta **Expired · 0/1**. La risposta già salvata è valutata e il tentativo scaduto rimane distinguibile. Rientro in aula: corso al 100%, senza attribuire nuovi crediti alla lezione facoltativa.

Ricollaudo [#1656](https://github.com/jeckodevelopment/jd_learn/issues/1656): dalla lezione quiz dell'iscrizione completata, **Previous lesson** apre la lezione di testo obbligatoria già completata. Lo stato è **Completed**; il comando **Mark lesson as completed** non è presente; **Next lesson** è disponibile e il progresso del corso rimane 100%. UI-11 resta parziale per gli altri tipi, condizioni e configurazioni della vista.

## Descrizioni dei campi nel form del corso

Nel form amministrativo EN, 32 descrizioni collegate ai campi tramite `aria-describedby` (Course 7, Access and publication 7, Certificates 1, Email notifications 15, Options 2). Schede cambiate da tastiera; nessuna destinazione vuota. Esempi: limite della descrizione breve, prerequisiti dichiarati informativi, testo alternativo, accessi promozionale e didattico separati, finestre incluse/escluse e override email. Questo campione non copre il form IT, le altre viste o un lettore di schermo.
