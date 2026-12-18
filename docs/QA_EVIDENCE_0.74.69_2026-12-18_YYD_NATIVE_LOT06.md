# Collaudo Joomla 0.74.69-dev — laboratorio serale, lotto 6

18 dicembre 2026 UTC. Joomla 6.2.2 Atum/Cassiopeia, [candidata e14f437](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo identità, materiali e profili di prova. Nessuna modifica runtime né nuova accettazione integrale. Send Mail No.

## Ritratto dal contatto Joomla

Docente pubblico #1 senza immagine propria, collegato a un account Joomla sintetico. Associato al corso #2: link dal corso al profilo e scheda del corso nel profilo, con biografia e sito; l’email dell’account non appare nel profilo. Creato un contatto Joomla #1 per lo stesso account, con immagine sintetica. Da pubblicato e Public il ritratto di fallback compare. Togliendo la pubblicazione sparisce la foto, non il profilo o il corso. Pubblicato con livello Registered, il ritratto compare al discente autenticato e non all’ospite; il profilo resta visibile a entrambi. È un controllo sulla proiezione della pagina, non sulla consegna del file pubblico del Media Manager. Contatto di prova lasciato non pubblicato.

## Modifica da docente collegato

L’account sintetico collegato ma solo Registered vede il profilo senza Edit profile. Gruppo dedicato e isolato, assegnato soltanto a quell’account: in JD Learn concesso Edit Own, Edit e accesso amministrativo lasciati ereditati. Il comando compare nella stessa sessione; il form frontend non presenta stato, collegamento account o tag. Salvataggio della biografia su due righe con conferma e corso ancora visibile. Ripristinando Edit Own a Inherited il comando scompare e il testo rimane. Rimossa anche l’assegnazione temporanea, account di nuovo solo Registered. Non copre altri profili, ruoli delegati o campi aggiuntivi.

## Changelog prima dell’installazione

Staging HTTPS temporaneo sul clone: due XML statici sintetici, nessun pacchetto distribuito. Rileggere la sola fonte nel manifest esterno di una copia della candidata (costituenti binariamente identici) registra il feed HTTPS di prova sul package Site. Check For Updates associa **0.74.69 installata / 0.74.70 proposta**. Il pulsante Changelog apre, nella schermata nativa Joomla, titolo JD Learn 0.74.70 e nota di prova prevista. Chiudendo il riquadro la versione installata resta 0.74.69; nessuna azione Update eseguita.

Ripristinato il package originale verificato da CI e l’URL originale nell’installazione di prova: la proposta temporanea scompare dalla lista; disinstallata la sola estensione file che conteneva i due XML. Le due righe degli attestati conservano nome storico, codice, data e stato; E1/V1 e E6/V6 restano 100%, E8/V8 0%; Scheduler #4/#5/#6 resta disabilitato. Nessuna modifica al feed pubblico, nessun aggiornamento scaricato dal feed e nessuna nuova versione distribuita. [Riscontro in #1575](https://github.com/jeckodevelopment/jd_learn/issues/1575#issuecomment-7849091399). Restano l’upgrade con asset di rilascio, la topologia di hosting definitiva e il ripristino coordinato.
