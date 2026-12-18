# Verbale Joomla 0.74.69-dev – Etichette native, ruoli e riproduzione in due schede

18 dicembre 2026. Joomla 6.2.2, Atum e Cassiopeia, dati sintetici su installazione di prova autorizzata. Pacchetto 0.74.69-dev, runtime `e14f43728cd7559d01b430628f6b2d3cbd8c4d1e`. Nessuna modifica runtime. I riscontri sono circoscritti: non cambiano l'accettazione dei requisiti né il conteggio.

## Etichette amministrative

Con il pacchetto ufficiale it-IT 6.2.2.1, la pagina amministrativa risultava in italiano. Aperte 14 viste: corsi, percorsi, docenti, banca domande, attestati, le due liste categorie, outbox, modelli e variabili, campi, plugin video, dipendenze categorie e diagnostica. Nei testi principali osservati nessuna chiave grezza COM_JLMS, JGLOBAL, JFIELD, JACTION o PLG_JLMSVIDEO. Le dieci schede Options e le sei del corso si aprivano con Invio e mostravano nomi localizzati. Filtro Corsi: «Seleziona docente». Nei permessi: «Modifica elementi propri» e «Modifica stato» in italiano; «Edit Own» e «Edit State» in inglese. Ripristinate e verificate le impostazioni predefinite en-GB di sito e amministrazione. Controllo campionario CORE-06/DOC-06, senza lettore di schermo o invio di posta. [#1435](https://github.com/jeckodevelopment/jd_learn/issues/1435#issuecomment-7837802361).

## Banca domande delegata

Un solo operatore sintetico in un gruppo figlio di Manager. Nel componente Access Administration Interface e Manage quizzes consentiti, Delete negato; dopo riapertura, rispettivamente Allowed, Allowed e Not Allowed (non Locked). Dal menu nativo l'operatore ha duplicato una domanda sintetica inutilizzata e cestinato solo la copia. Nel filtro Trashed erano visibili Restore ma non Delete; sulla stessa copia il Super User vedeva entrambi. Nessuna eliminazione definitiva, nessuna richiesta costruita a mano. Bloccato l'operatore e ripristinate e verificate le tre decisioni ereditate iniziali. [#1397](https://github.com/jeckodevelopment/jd_learn/issues/1397#issuecomment-7837802041).

## Corsi: batch misto

Due corsi sintetici A e B, non pubblicati e senza contenuti o iscrizioni, in categorie diverse. Il gruppo di prova aveva autorizzazione di accesso amministrativo al componente e Edit State esplicitamente negato soltanto nella categoria B. Dalla lista nativa, Trash su A+B ha restituito il 403 atteso, con entrambi ancora Unpublished dopo reload. Come controllo, Trash su A solo è riuscito: A nel filtro Trashed, B invariato. Restore ha riportato A a Unpublished. Dopo il test l'utente è stato bloccato e i permessi temporanei sono tornati ereditati. CORE-04/ACL-DET-01: nessuna deduzione su batch docenti o azioni dirette.

## Vimeo: due schede

Un nuovo discente sintetico, due schede Chrome nella stessa sessione Joomla. Su un video pubblico da 596,458 s con soglia 5%, entrambe le schede sono partite da zero e sono state messe in pausa a 19,97 e 20,16 s. Entrambe mostravano 0%: sommare aritmeticamente i due intervalli sovrapposti supererebbe la soglia, ma non il tratto effettivamente guardato. Dopo reload una scheda è ripartita da zero, è arrivata a 24,21 s e, dopo Play nella stessa scheda, a 37,87 s, con corso al 100%. Reload dell'altra scheda: 100%; nel backend una sola iscrizione V2, Completed 100%. Ripristinati policy Blocked, SDK No e plugin Disabled; discente bloccato. Non è stato osservato il ripristino concorrente della posizione; non sono stati emulati dispositivi o sessioni Joomla indipendenti.
