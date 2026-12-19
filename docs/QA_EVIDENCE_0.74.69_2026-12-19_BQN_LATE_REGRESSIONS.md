# Collaudi Joomla 0.74.69-dev – regressioni al termine della sessione
19 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, [candidata #2102](https://github.com/jeckodevelopment/jd_learn/actions/runs/50447932387/artifacts/17293922123), commit `51f54cc91ad4bcac7fd4c82066601876fb5285b6`. Clone e dati sintetici, Send Mail No, task di invio Disabled/Never. Solo riscontri successivi alla preparazione del verbale #2112. Nessun aggiornamento dello stato di accettazione.

## Ammissioni ed erogazione
V4 del corso di prova. Close new admissions con motivo e conferma: il discente già iscritto conservava l’accesso alla medesima aula allo 0%. Suspend learning delivery con motivo e conferma: l’aula non si apriva più (403). Resume learning delivery e riapertura delle ammissioni hanno ripristinato la stessa aula, con sette iscrizioni intatte, progresso del discente allo 0% e uno storico al 100%. Quattro cambi registrati, nessun invio.

## Quiz in corso durante la sospensione
V5 del corso di prova, con quiz a tre tentativi e 15 minuti. Una risposta salvata prima della sospensione; l’anteprima contava un tentativo aperto. Durante Suspend learning delivery il quiz non era fruibile (403). Dopo Resume learning delivery il discente ritrovava lo stesso tentativo, risposta e scadenza originali; la normale consegna ha prodotto un unico risultato Passed, 1/1.

Con un secondo tentativo aperto e senza risposte salvate, pubblicare in banca una nuova revisione con altra risposta corretta non ha cambiato la revisione fissata nella V5. La chiusura delle sole nuove ammissioni lasciava accessibile il quiz. La sospensione della singola iscrizione lo bloccava; riattivarla riportava allo stesso tentativo e alla stessa scadenza. Completare la lezione restante portava il corso al 100% sulla base del primo tentativo già superato; il titolare otteneva un attestato. Dopo la scadenza, 18:05:20 UTC, riaprire il quiz ha mostrato tentativo 2 Expired · 0/1, tentativo 1 Submitted · 1/1 e Best result 1/1, senza nuovo invio né terzo tentativo. Rimaneva un solo attestato con lo stesso codice; i PDF scaricati prima e dopo erano entrambi di 1.597 byte con SHA-256 `ba65419d57073eb4ecf52ca14ba87ca5e11a667172fa026803da43d75dcc52fb`.

## Cache pagina nativa
Joomla System - Page Cache temporaneamente abilitato, senza browser caching. La home pubblica produceva un file nel gruppo page; le visite dopo l’accesso a My courses, My learning, My certificates e aula non aumentavano il conteggio. Dopo il logout, lo stesso URL attestati richiedeva il login. Il secondo account sintetico vedeva zero attestati, non quello del primo. Plugin e gruppo di cache ripristinati. Nessuna prova di CDN o cache di proxy.

## Richiesta rifiutata e secondo invio
Due schede native con Request enrollment. Dalla prima, una richiesta poi rifiutata dall’amministratore. Un invio dalla seconda scheda rimasta aperta tornava alla scheda del corso con l’indicazione del rifiuto, non a una pagina 409; nessuna nota interna al discente e nessuna seconda iscrizione o richiesta. Nell’Action Log nativo è comparsa una sola decisione JD Learn con origine e data, senza nota interna. Ricollaudo della #1388 già chiusa; nessuna modifica al software.

## Diritto di accesso con la lezione video aperta
Sessione ordinaria del discente sulla V4, con iframe Vimeo già aperto. La rimozione del gruppo Registered nel backend ha portato all’avviso «Access is no longer available. Reload the lesson.» senza accreditare progresso; riaprendo l’aula il server rispondeva 403. Ripristinare il gruppo ha restituito la stessa iscrizione allo 0%. Politica video e plugin ripristinati; nessuna prova con altri provider o integrazione reale di consenso.
