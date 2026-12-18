# Collaudi Joomla: migrazione video, logout, calendario e selettore copertina

Joomla 6.2.2, Atum/Cassiopeia, Chromium, clone isolato con dati sintetici e invio email Joomla disattivato. Runtime `e14f437`, candidata [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo prove ordinarie nelle interfacce installate.

## Migrazione esplicita: stato sì, posizione no

Iscrizione sintetica V1 completata al 100%, corso aperto e con erogazione attiva. Anteprima di default senza trasferimento. Allineata esplicitamente la stessa lezione video: anteprima propone un solo stato di completamento, senza copertura, tentativi o attestati. Dopo motivazione e conferma esplicita viene creata esattamente una nuova iscrizione V2 al 100%, con origine V1 marcata **Migrated** e storico, data originaria e 100% invariati. Altre due iscrizioni immutate.

**My Courses** mostra Review sulla nuova iscrizione e nessuna azione aula sulla V1 migrata. Nel player della clip pubblica V2, con policy/SDK autorizzati temporaneamente sul clone, il tempo effettivo è 0,000 s prima di **Play**, poi 0,081 s (durata 596,458 s), senza riprendere la posizione V1 e senza cambiare il 100%. Nessuna prova di sessioni contemporanee o equivalenza dei file locali. Ripristinate opzioni video originali.

## Stato legacy inatteso dopo la migrazione

Nel registro, la nuova riga appena creata mostra **Completed (legacy status)**, mentre una normale iscrizione V2 di confronto riporta **Active** con completamento 100%. Lo storico V1 è conservato; il solo stato inconsueto resta tracciato in [#1985](https://github.com/jeckodevelopment/jd_learn/issues/1985).

## Logout da tre viste riservate

Casi ordinari distinti da My Learning, aula e quiz. Da **My Courses**, **My Certificates** e **Preferences**, con il modulo Login Form senza **Logout Redirection Page**, il logout nativo termina la sessione ma ritorna al medesimo URL riservato e mostra 401. Il catalogo pubblico mostra la schermata ospite; nessun contenuto privato visualizzato e nessuna modifica alle preferenze. L'anomalia di destinazione è tracciata in [#1986](https://github.com/jeckodevelopment/jd_learn/issues/1986#issuecomment-7837465456). Utenze di prova nuovamente bloccate.

## Ore locali inesistente e ambigua

Ricollaudo [#1906](https://github.com/jeckodevelopment/jd_learn/issues/1906#issuecomment-7837520351): 28 marzo 2027 02:30 e 31 ottobre 2027 02:30 in Europe/Rome respinti con avviso DST e input esatto conservato in **Access and publication**. Le altre date non cambiano. **Use global**, verificato UTC sul clone, accetta 31 ottobre 2027 00:30 e il pubblico mostra il timestamp con +00:00. Ripristinati calendario UTC e valori originari.

## Opzione UTC non selezionabile

Il selettore del corso non espone una voce autonoma UTC/Etc, benché il messaggio suggerisca di scegliere UTC. Il percorso **Use global** funziona qui perché la zona globale è UTC; non è stata cambiata la zona globale a non UTC per provare un altro sito. Difetto di recupero distinto in [#1987](https://github.com/jeckodevelopment/jd_learn/issues/1987).

## Selettore nativo della copertina

Ricollaudo [#1940](https://github.com/jeckodevelopment/jd_learn/issues/1940#issuecomment-7837568473). Scelto il PNG locale di prova 96×54 nell'iframe, selezione attiva; il **Select** esterno copia il riferimento nativo nel campo. Salvato con alt distinto, la scheda pubblica mostra il percorso locale pulito, dimensioni naturali 96×54 e alt esatto. Alt e copertina rimossi a fine prova, corso ancora Published. Non conclusivi il solo uso da tastiera e la seconda selezione.

Riscontri puntuali e difetti specifici. Nessuna promozione integrale né modifica applicativa.
