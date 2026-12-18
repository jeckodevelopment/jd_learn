# Collaudo Joomla: Vimeo pubblico, audio, versioni e ripristino

Joomla 6.2.2, Atum/Cassiopeia, Chromium, clone isolato con soli dati sintetici e invio email Joomla disattivato. Runtime `e14f437`, candidata [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Nessun riferimento privato riportato.

## Secondo campione pubblico Vimeo

Nella V2 del corso sintetico, con SDK Vimeo attivo e policy **Show player when the lesson opens**, la clip pubblica [Big Buck Bunny](https://vimeo.com/1084537) ha riprodotto nell'anteprima editoriale: tempo 4,33 s, durata media effettiva 596,46 s, non in pausa e nessun errore. Durata didattica automatica visualizzata 597 s, soglia 5%. Pubblicata V2 solo per le future iscrizioni, con conferma esplicita, senza modificare la V1.

Un nuovo Registered parte da 0%; mette in pausa a 21,38 s e, dopo ricarica e nuovo Play, il media riparte (25,62 s dopo circa quattro secondi). A 41,72 s la lezione risulta **Completed**, corso 100%, persistente dopo ulteriore ricarica. Il campione pubblico originale, nella sola anteprima con il riferimento pubblico completo, continua invece a mostrare **Video provider unavailable.** #1898 non è chiusa: il nuovo campione passa, la causa del primo fallimento resta indeterminata.

## Audio privato e completamento manuale

Retest [#1907](https://github.com/jeckodevelopment/jd_learn/issues/1907#issuecomment-7835604046). In V2, file MP3 sintetico privato Ready, 20.497 byte e circa cinque secondi, trascrizione presente e lezione obbligatoria secondo l'interfaccia pubblicata. Con consegna PHP attiva il nuovo Registered riproduce il media fino a `ended`: corso ancora 0% e comando di completamento manuale presente. Un click porta **Completed** al 50% (una di due attività obbligatorie), stato persistente dopo ricarica e comando non più presente. Ripristinata la consegna PHP disattivata: il 50% e l'assenza del comando restano; non provata una nuova riproduzione in tale stato.

## Iscrizioni V1 e V2 preservate

Dopo la pubblicazione esplicita di V2, l'elenco nativo mostra il primo Registered ancora attivo in V1 di sola consultazione e il nuovo Registered in V2 al 50%. Nella nuova sessione autenticata dello stesso browser, **Resume** del primo riapre l'ultima lezione testuale B in V1, senza aggiunta dell'audio V2, barra di progresso o comando di completamento. Nessuna migrazione o prova su altri dispositivi.

## Ripristino da archivio con erogazione sospesa

Retest della sequenza completa [#1903](https://github.com/jeckodevelopment/jd_learn/issues/1903#issuecomment-7835534925), distinto dal controllo ristretto sulle sole ammissioni: corso sintetico V1 con una iscrizione preesistente, archiviato e poi ripristinato a Published con ammissioni chiuse. **Open admissions** senza **Resume** lascia l'erogazione sospesa. Per il nuovo Registered non compare **Enroll and start**, nessun 403 e conteggio ancora uno. **Resume** ripristina il comando e riporta il corso alla configurazione iniziale.

## Quiz di esercitazione e feedback

Nella V3 con iscrizioni V1/V2 conservate, la nuova lezione quiz nasce valutata e obbligatoria. Passando a **Practice** con feedback **After submission** e lasciando l'obbligatorietà selezionata, il salvataggio segnala **A practice quiz cannot be required. Set Required lesson to No or choose a graded quiz.** senza perdere l'input. Impostato esplicitamente **No**, la lezione si salva come **Quiz · Optional**, il preflight passa e V3 si pubblica. Un nuovo discente Registered in V3 conclude un tentativo con una domanda sintetica: 1/1, feedback e spiegazione visibili dopo l'invio finale, progresso ancora 0% al ritorno nella lezione. Non verificata l'idoneità agli attestati né una selezione automatica di No.

Riscontri puntuali soltanto: niente nuove accettazioni integrali o modifiche applicative.
