# Verbale di collaudo: stile essenziale, lingua e diagnostica

16 dicembre 2026. Joomla 6.2.2, Atum e Cassiopeia, candidato [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431) da `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Istanza Joomla di prova, utente e corsi sintetici, browser Chromium desktop. Nessuna modifica al core, alla base dati fuori interfaccia, a un ambiente di produzione o al rilascio pubblico.

## QA-07469-AFTERNOON-ESSENTIAL-CLASSROOM — JOO-02 / UI-08

1. L'area personale standard mostrava lo stato completato a 100% e, nella consultazione, un solo landmark principale, programma con lezione corrente e progresso numerico. Invio chiude e Spazio riapre il programma.
2. In Joomla creato un tema figlio su Cassiopeia, senza modificare il tema padre né il componente. In una copia nativa del solo layout aula è stata aggiunta la disattivazione documentata di `com_jlms.site`; stile assegnato soltanto a una voce di menu QA.
3. In aula, DOM verificato: `essential.css` presente, `site.css` assente, progresso a 0% e programma funzionante. Il controllo riporta l'azione successiva e al focus da tastiera l'outline è solido da 2 px. Dalla lezione, **Open quiz** apre il quiz separato, dove resta visibile il tentativo facoltativo scaduto con risultato 1/1; **Back to the lesson** torna in aula. Il quiz non ha ricevuto l'opt-out.
4. Ripristinato `Use Default` sulla voce di menu; entrambi i fogli CSS sono tornati presenti in aula. Il tema figlio non è assegnato. Non è un collaudo integrale delle viewport o degli altri temi.

## QA-07469-AFTERNOON-NATIVE-LANGUAGE-OVERRIDES — CORE-06

1. Da **Language Overrides** accertata l'assenza della costante `COM_JLMS_ALL_COURSES` nei due contesti Site. Creati due override distinti via modulo nativo.
2. Nell'area personale il link di navigazione mostra il valore QA inglese quando la pagina è `en-gb`, e il valore QA italiano quando è `it-it`. Il filtro omonimo, stringa distinta, resta tradotto normalmente.
3. Eliminati i soli override appena creati: il link torna “Tutti i corsi” in italiano e “All courses” in inglese. Ripristinata la lingua frontend originale `en-GB`. Nessun cambio della lingua backend; modelli mail non testati in questa prova.

## QA-07469-AFTERNOON-DIAGNOSTIC-KEYBOARD — DOC-07 / CORE-19

1. Diagnostica: **Operations health: queues and storage**, **Configuration checks** e **Bulk certificate recovery** inizialmente chiusi. I primi due si aprono indipendentemente da tastiera (Invio, Spazio); il recupero resta chiuso.
2. **Expire quiz attempts** disabilitato dopo prova, ultimo exit code 0; **Dispatch email notifications** disabilitato e **Never** eseguito. Il pannello specifica che un task riuscito non prova la consegna; le notifiche globali restano disabilitate. Non è stato inviato né accodato alcun messaggio.
3. Non include cron del provider, consegna SMTP o recupero massivo.

Perimetro: evidenze supplementari; nessuna nuova accettazione integrale e nessuna modifica alle percentuali.
