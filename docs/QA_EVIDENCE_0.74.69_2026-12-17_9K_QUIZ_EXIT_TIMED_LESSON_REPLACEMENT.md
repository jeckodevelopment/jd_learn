# Verbale Joomla supplementare: uscita quiz, lezione a orario e materiali

17 dicembre 2026, 23:07–23:14 UTC. Joomla 6.2.2 su istanza temporanea, JD Learn 0.74.69-dev, [artefatto candidato #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Dati sintetici e riscontri parziali; nessuna nuova accettazione.

## Uscita dal quiz prima del salvataggio

Sul corso A V4, discente sintetico #254, progresso 33%, iniziato il tentativo 2/3 con scadenza 23:07:32 UTC. Selezionata **Tre** e premuto subito **Back to the lesson**, prima dell’autosalvataggio: nessun avviso visibile, ritorno all’aula. Riaperto con **Open quiz** lo stesso tentativo, con la stessa scadenza; **Tre** e **Quattro** non selezionate. Riscontro [#1945](https://github.com/jeckodevelopment/jd_learn/issues/1945), senza correzione.

Controllo positivo sullo stesso tentativo: selezionata **Tre**, attivato **Save answers** con Invio e verificato **Answers saved**. Uscendo e rientrando normalmente, risposta ancora selezionata e scadenza invariata. Nessuna consegna; non provate disconnessione, rete offline o sessioni su dispositivi distinti.

## Lezione facoltativa a orario assoluto

Nel corso B #2, bozza V5 dal V4: aggiunta solo la lettura facoltativa #35, testo sintetico senza prerequisiti o anteprima, aperta dalle 23:11:30 fino alle 23:14:00 UTC. Lezione obbligatoria originale invariata. Controllo senza blocchi e conferma di pubblicazione con una nuova lezione, nessun’altra riga o regola cambiata e due iscrizioni storiche V1/V2 da conservare.

Nuova iscrizione #11 del discente #251 alla V5, progresso 0%. Prima delle 23:11:30 la lettura non era apribile, il testo non era mostrato e **Next lesson** non era attivo; la lezione obbligatoria rimaneva accessibile. Alle 23:11:55, su normale ricarica, link e **Next lesson** attivi: con Invio dal programma si aprivano titolo e testo attesi, allo 0%, senza marcare la lettura. Tornato alla lezione obbligatoria con **Previous lesson**, alle 23:14:04 la nuova ricarica mostrava la lettura senza link e **This lesson is no longer available** nel programma e come motivo per il passo successivo.

Marcata con tastiera soltanto la lezione obbligatoria: #11 V5 **Completed 100%**, lettura facoltativa scaduta mai marcata. #5 V1 e #8 V2 restavano **Completed 100%**, senza migrazione. Il controllo nativo in sola lettura successivo alla pubblicazione aveva trovato l’unico attestato storico **Intact PDF / Verified**, senza rigenerare. Nessuna prova su URL preesistenti, date relative o altre zone di erogazione.

## Fuso assente nel messaggio della lezione

Prima dell’apertura, il testo **Available from 2026-12-17 23:11:30** non indicava UTC o offset nella zona della lezione; il testo era uno span senza semantica `time/datetime`, title o nota sul fuso. [#1947](https://github.com/jeckodevelopment/jd_learn/issues/1947) riguarda la presentazione, non il funzionamento della finestra temporale verificato sopra. Nessuna correzione.

## Sostituzione TXT in bozza

A V7: nuovo materiale del corso sintetico #13, TXT da 59 B, `text/plain`, **Ready / Private**, anteprima pubblica No. Con **Replace file** sullo stesso ID, il secondo TXT da 93 B manteneva `text/plain` e **Ready**; ID, titolo, descrizione e ambito invariati, nome file aggiornato. Rimosso soltanto il collegamento in bozza #13 e ricaricata la lista: presenti solo gli ID preesistenti 10 e 11. Nessuna pubblicazione o verifica di download, scanner o cancellazione fisica.

## Dettagli di diagnostica da tastiera

In **Configuration checks**, riepilogo inizialmente chiuso; Invio ha aperto i dettagli con focus visibile, mostrando tra l’altro **OK** per la lingua di ripiego del sito, **Needs attention** per Remote Stream e **Error** per il recupero attestati non configurato. Un secondo Invio ha richiuso il riepilogo mantenendo il focus visibile. Nessun aggiornamento della configurazione, esecuzione del task o richiesta remota.
