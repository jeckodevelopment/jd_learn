# Verbale Joomla supplementare: logout dal quiz, pulizia e migrazione

17 dicembre 2026, circa 22:11–22:14 UTC. Joomla 6.2.2 su istanza temporanea, JD Learn 0.74.69-dev, [artefatto candidato #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo dati sintetici; riscontri parziali, nessuna nuova accettazione.

## Destinazione del logout dal quiz scaduto

Nel modulo Joomla **Login Form** #16, entrambi i campi di destinazione erano vuoti. Impostata temporaneamente la sola **Logout Redirection Page** sulla voce pubblica sintetica dei percorsi #116. Dalla pagina del tentativo scaduto, il normale **Log out** del discente sintetico #257 ha aperto esattamente la destinazione configurata, con **Log in** disponibile da ospite e senza 401/403.

Rimossa la destinazione di uscita, salvato e riaperto il modulo per verificare che entrambi i campi fossero nuovamente vuoti. Dopo un nuovo accesso, riaperto lo stesso singolo tentativo **Expired 0/1** e ripetuto **Log out**: con configurazione predefinita si apre la scheda pubblica del corso A, con **Log in** da ospite e senza errore. Nessuna modifica a Joomla core, né prova di registrazione o MFA.

## Pulizia manuale con limite uno

In **Scheduled Tasks** creato il solo task sintetico #6 per la pulizia materiali, **Manual Execution**, massimo 1. La UI indicava l’idoneità oltre un giorno; non c’erano oggetti di prova invecchiati. Due avvii manuali, entrambi **Completed**; dopo la disabilitazione, Diagnostics indicava #6 **Disabled**, ultima esecuzione 22:09:13 UTC, codice 0 e zero fallimenti. Il task email #4 risultava **Disabled / Never**.

Verifica indipendente in **Teaching versions → V5 → Extra materials**: esattamente due righe, PDF #7 da 1.388 B **Ready / Private** della lezione e TXT #5 da 56 B **Ready / Private** del corso. Nessuna rimozione o convalida dei byte inferita; non provati oggetti scaduti, cron o esecuzioni sotto carico.

## Anteprima e migrazione esplicita

Sul discente sintetico #253, iscrizione #3 **Active**, V3 Edition #3 al 50%, aperta l’anteprima V3→V6: inizialmente indicava zero trasferimenti, conservava **QA Step One** nella sorgente ed esplicitava che quiz, copertura video e attestati non sono trasferiti. Scelta l’equivalente lezione testuale obbligatoria e usato **Refresh preview**: un trasferimento previsto. Senza motivo, conferma o esecuzione, il registro indipendente mostrava soltanto la #3 originaria **Active** al 50%.

In una nuova ripetizione, esplicitato il motivo sintetico, selezionata con Spazio l’autorizzazione obbligatoria e usato **Confirm migration**. Il registro ha mostrato la #3 **Migrated**, V3 Edition #3, 50% con timestamp storico invariato, e la nuova #9 **Active**, V6 Edition #8, 33% con data di inizio conservata. Un altro discente V6, #257, è rimasto allo 0%. Nella sessione italiana del titolare, **Riprendi** ha aperto effettivamente l’aula della #9 al 33%, con **QA Step One** **Completata**; nessuna azione sul quiz durante questa prima verifica.

Nel seguito, nello stesso ambiente italiano, **Segna la lezione come completata** sul secondo testo ha portato al 66% senza 403. **Inizia il quiz** mostrava 0/3 tentativi, 60 secondi e soglia 70%; avviato il primo tentativo, scelta **Tre** e confermata la normale **Consegna tentativo**. Risultato **Superato 1/1**, un solo tentativo **Consegnato**, feedback corretto visibile dopo il superamento. **Torna alla lezione** ha aperto l’aula V6 al 100%, con **Corso completato** e tre attività **Completata**. In amministrazione la #9 era **Completed** al 100% con un solo timestamp di completamento (22:13:43 UTC); la #3 V3 restava **Migrated** al 50%.

Outbox 0. Un solo testo mappato; nessuna prova di trasferimento di quiz, video o attestati, né di inversione della migrazione.

## Calendario e cambio di ora legale

Sul corso B #2 il fuso iniziale era **Use global (UTC)**, apertura della pubblicazione 17 dicembre 2026 21:24:10 UTC, altre tre date vuote. Impostato **Europe/Rome** con la stessa apertura assoluta (22:24:10 locale) e fine didattica 1 luglio 2027 22:00 locale. Il calendario in italiano mostrava Europe/Rome con offset +01:00 d’inverno e +02:00 d’estate. Verificato indipendentemente nel registro: #5 V1 **Active** 100% e #8 V2 **Active** 0% invariati.

La fine didattica locale inesistente del 28 marzo 2027 02:30 è stata accettata con **Course saved** e mostrata alle 03:30 +02:00 senza un avviso. Ricollaudo dell’issue già aperta [#1906](https://github.com/jeckodevelopment/jd_learn/issues/1906); nessun nuovo ticket né correzione. Ripristinate esattamente la configurazione UTC, l’apertura originaria e la fine didattica vuota. Il calendario pubblico mostrava di nuovo 21:24:10 +00:00 e nessuna scadenza sperimentale.
