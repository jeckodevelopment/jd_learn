# Verbale Joomla 0.74.69-dev – Campi delegati, migrazioni e anteprime

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Campo docente e permesso delegato

Account sintetico collegato soltanto al docente Alfa: Edit profile su Alfa, non sul docente pubblico Beta. In frontend il campo Text era visibile ma disabilitato con Edit Custom Field Value ereditato e negato. Consentito esplicitamente solo sul campo per il gruppo sintetico, il titolare lo ha modificato e salvato. Impostando Editable In Administrator, il campo spariva dal suo editor frontend nonostante il permesso. Dopo Cancel il checkout veniva rilasciato e il backend ritrovava il valore immutato; mentre l'editor era aperto il backend indicava Another user is editing. Ripristinati opzioni e ACL ereditata, rimosso il gruppo dall'account, campo ritirato.

Come ospite, Label Hide e Do not automatically display risultavano salvati ma lasciavano etichetta e valore del campo docente ancora visibili. Il ritiro del campo li ha rimossi senza ritirare il profilo. Il controllo corso precedente applicava correttamente entrambe le opzioni. Ricollaudo [#1995](https://github.com/jeckodevelopment/jd_learn/issues/1995#issuecomment-7842012153), nessuna correzione.

## Migrazione con storico non trasferito

Anteprima nativa V1 completata → V5: nessun completamento trasferibile e avviso che tentativi, risposte e certificati non erano trasferiti. Conferma esplicita con motivazione e casella; esattamente una nuova iscrizione V5 Active 0%, storica V1 Migrated/Completed 100% con data invariata. In My Courses Resume solo sulla nuova e 100% storico; Open quiz nella nuova mostrava 0/2 e Start, senza iniziare un tentativo. My Certificates mostrava lo stesso unico certificato storico, scaricato dal link nativo e identico byte per byte al PDF precedente. Nessuna nuova emissione o spostamento dei riferimenti.

## Equivalenze e anteprima da aggiornare

Per una V4 con video completato al 50% di corso, la V5 usava un altro riferimento remoto pur con uguale titolo della lezione. L'anteprima nativa proponeva di non trasferire e contava zero. Selezionando esplicitamente la corrispondenza, l'anteprima diventava obsoleta e Confirm si disabilitava; Refresh ricalcolava un solo completamento senza trasferire copertura, tentativi, risposte o certificati. Annullando la corrispondenza, Confirm si disabilitava di nuovo fino al refresh. Nessuna migrazione confermata: sette iscrizioni e V4 50% invariati. Riscontro #1800, non una deduzione sull'equivalenza pedagogica.

## Diagnostica privacy e richiesta non contestuale

Anteprima nativa di cancellazione in sola lettura: primo discente trattenuto con un certificato, due consegne mail attive registrate, due iscrizioni e quattro risposte; secondo senza certificato ma con due consegne registrate, due iscrizioni, una sessione e due risposte. Account sintetico nuovo senza attività: conteggi zero e nessun blocco, poi account bloccato. Nessuna cancellazione, esportazione o spedizione. Per quest'ultimo, il normale controllo di iscrizione amministrativa ha invece restituito 403 Joomla senza recupero contestuale e con sola uscita verso Dashboard; controllo sul discente valido offriva Confirm, non usato, sette iscrizioni immutate. Riscontro esistente [#1952](https://github.com/jeckodevelopment/jd_learn/issues/1952#issuecomment-7842118317), nessun duplicato.

## Materiale della lezione pubblicato esplicitamente

In V6 bozza, TXT sintetico da 60 B con anteprima Yes per lezione non pubblica rifiutato con messaggio contestuale e titolo conservato; nessun record aggiunto ai due allegati iniziali. Con la stessa lezione e anteprima No creato un solo allegato privato. Attivati poi il flag della lezione e il flag dell'allegato (regola versione già attiva). Con consegna PHP temporaneamente attiva, in V5 corrente l'ospite non vedeva né testo né file. Rimossa solo una copia video incompatibile dalla bozza; V4/V5 video pubblicati invariati. Pubblicazione V6 confermata preservando sette assegnazioni. L'ospite ha aperto Open preview: testo e unico link atteso, 60 B identici byte per byte alla fixture; nessuna iscrizione V6 o accredito. Ripristinata la consegna PHP disabilitata, testo ancora visibile e link sparito. Evidenza per public_preview_flags, non prova del trattamento di file temporanei, altri ruoli, scanner o accettazione MAT-02 integrale.

## Finder e visibilità promozionale

Indice Joomla inizialmente con tre categorie; il corso V6 con accesso didattico Registered e promozionale Public non era indicizzato. Save nativo con solo accesso didattico Public: indice da 3 a 4 con unica riga Course; ricerca guest «Misurare» restituiva il corso e il link apriva il suo H1. Save & Close ripristinando Registered: da 4 a 3 senza reindicizzazione, stessa ricerca No Results Found, mentre l'URL promozionale ospite mostrava ancora lo stesso H1. Nessuna deduzione su altri stati, motori o plugin.
