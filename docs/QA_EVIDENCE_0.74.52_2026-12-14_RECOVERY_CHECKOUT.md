# Collaudo Joomla: recupero di programmi storici in bozze distinte

14 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici.

1. Partire da corso con **Version 6 · Published** (due moduli, quattro lezioni), discente già completato sulla V5 a 100% e attestato esistente.
2. In **Teaching versions**, aprire V5. Usare **Recover as a new draft**, leggere l'impatto e confermare la creazione di una bozza. Compare **Version 7 · Draft**, un modulo, tre lezioni e quiz storico, senza lezione aggiunta alla V6.
3. Riaprire V6: rimane Published con quattro lezioni. Dal frontend il discente resta a 100% nell'aula V5 con lo stesso quiz.
4. Recuperare un'altra versione storica, V4. Compare **Version 8 · Draft**. In **Teaching versions** coesistono V8 Draft, V7 Draft e V6 Published. Riaprendo V7, programma e quiz sono ancora presenti.

Nessuna nuova bozza è stata pubblicata. Esito positivo per la conservazione del programma attivo, della prima bozza separata e dell'assegnazione storica. Restano check-in concorrente, ruoli delegati e fixture con risorse diverse.

## Check-out e rilascio del blocco con due ruoli

Sulla sola copia in bozza del corso, l'amministratore apre l'editor, poi cambia sessione senza usare Cancel. Un secondo account Joomla sintetico, membro solo di Manager, riceve temporaneamente **Access Administration Interface** su JD Learn, con **Edit** ereditato. Nella lista vede **Checked out** da un altro operatore. Usando il normale comando **Edit** ottiene l'editor in sola lettura, titolo disabilitato e toolbar senza Save. Il messaggio spiega che il corso è in check-out a nome di un altro operatore. L'amministratore rientra nell'editor e usa **Cancel**; il blocco scompare dalla lista. Il Manager può quindi modificare e salvare la descrizione della copia, poi ripristina la descrizione iniziale. Il privilegio temporaneo torna a **Inherited** e il Manager sintetico è disabilitato. La prova copre il blocco persistito fra due account e due sessioni successive, non due invii simultanei né il ripristino concorrente dei profili docenti o dei percorsi.

## Ripristino del profilo docente associato

Creare un docente sintetico pubblicato con biografia A, quindi associarlo al corso originale con notifiche disabilitate. Salvare la biografia B in una revisione distinta. In **Versions** del docente ripristinare A: il profilo resta pubblicato e la lista mostra un corso associato. Nell'aula V5 il discente resta a 100% con il quiz storico; **My Certificates** mostra sempre un solo attestato con lo stesso codice. Non è stato ricalcolato o riscaricato il PDF in questo caso.

## Percorso con corso associato e limiti per operatore delegato

In un percorso sintetico con un corso associato, salvare il titolo A e poi il titolo B, lasciando intatta l'associazione. Da **Versions** ripristinare A: Joomla mostra **The selected pathway version was restored.**; titolo A e relazione con il corso tornano visibili. Non si attesta ordinamento con un solo elemento (la posizione viene normalizzata).

Il test delegato sul docente e sul percorso non si è potuto concludere: il Manager che accede regolarmente a **Courses** riceve un errore PHP sul binding di valori nella lista **Teachers** ([#1625](https://github.com/jeckodevelopment/jd_learn/issues/1625)); in **Learning pathways** riceve 403 con i soli permessi assegnati. Non è stato concesso alcun altro privilegio per aggirare il problema. L'amministratore ha rilasciato entrambi i check-out; accesso amministrativo al componente ripristinato a **Inherited**, account sintetico nuovamente bloccato. CORE-16 resta parziale.
