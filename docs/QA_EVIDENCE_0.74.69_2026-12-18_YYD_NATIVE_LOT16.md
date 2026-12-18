# Collaudo JD Learn 0.74.69-dev — Lotto serale 16

18 dicembre 2026, 19:44–20:00 UTC. Joomla 6.2.2, Atum e Cassiopeia, candidato e14f437 su clone e identità sintetiche. Send Mail No; nessuna modifica al prodotto.

## Salvataggio e preflight di una lezione video

Corso #2, V2, lezione facoltativa #30, YouTube pubblico. Un PNG sintetico privato da 292 B arriva a Ready ed è selezionabile come Local video poster. Provider disabilitato: il tentativo di salvare il poster dà “Check the submitted values.”, la scelta rimane nel form ma non persiste al riaprire; con provider abilitato la scelta persiste. Con SDK abilitato e policy Blocked, la bozza non mostra blocchi strutturali preliminari, ma Publish update rifiuta giustamente la pubblicazione perché la policy non la consente. [#2058](https://github.com/jeckodevelopment/jd_learn/issues/2058). La stessa V2 è stata pubblicata con Site consent integration senza attivare alcun player.

## Locandina locale nell’aula

Una sola nuova iscrizione sintetica sulla V2 (#10) produce E17, corso a 0%. Con PHP delivery attivo e consenso assente sono visibili un PNG locale effettivo 48 × 48 e il messaggio «Video consent is required.»; nessun iframe. Con policy Blocked il messaggio cambia e il PNG resta visibile. Disattivando nuovamente PHP delivery, la locandina non viene consegnata (immagine completata con larghezza naturale zero), ma nel viewport rimane un riquadro di circa 671 × 378 px: [#2059](https://github.com/jeckodevelopment/jd_learn/issues/2059). Nessun iframe, nessun progresso aggiunto. Ripristinati Blocked, PHP delivery No, SDK e plugin YouTube disabilitati, corso ad ammissioni chiuse ed erogazione sospesa come all'inizio. Nessun CMP reale, caricamento provider o prova storage esterno.

## Campo docente e due profili distinti

Su Teachers in com_fields, creato un campo Text sintetico e impostato dalla segreteria sul docente #1. Il suo titolare #619 ha solo Edit Own nel gruppo sintetico: può aprire Edit profile, mentre il campo ereditato è leggibile ma disabilitato nel form. Salvataggio della sola biografia riuscito e valore originario invariato. Con Edit Custom Field Value Allowed per quel solo gruppo, il valore diventa modificabile, si salva e si ritrova sia sul profilo sia nel backend; altri dati amministrativi non sono nel normale form. Il docente #2, esterno al titolare, resta pubblico ma non ha Edit profile e non mostra il valore del docente #1. Con accesso Registered il titolare vede il campo; lo stesso profilo come ospite resta pubblico, ma il campo non compare. Ripristinata la biografia iniziale, ritirati i due permessi e il gruppo temporaneo, campo non pubblicato. Prova di uso ordinario: non copre tutti i ruoli, le lingue, le viste o le operazioni massive.

Esiti puntuali, non promozioni di accettazione.
