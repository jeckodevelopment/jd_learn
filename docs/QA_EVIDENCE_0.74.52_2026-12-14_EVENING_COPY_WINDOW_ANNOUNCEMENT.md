# Copia del corso, operazioni sul programma e giorno iniziale · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici.

## Duplicazione e riordino

- Duplicate course dal curriculum del corso sintetico crea una bozza con ID distinto, un modulo e le tre lezioni, catalogo frontend senza la copia. Registro originale con due iscrizioni; registro iniziale della copia vuoto.
- Nella sola copia aggiunto il secondo modulo, Move to another module sposta C mantenendola Required. Duplicate lesson da B crea una nuova attività Optional nel secondo modulo senza spostare l'originale. Dalle Actions aperte con Enter, Move up → Change order salva la nuova copia di B prima di C. Riaprendo il secondo modulo l'ordine è confermato.
- Non sono stati coinvolti quiz, media o template esterni; non è un'accettazione integrale AUT-01/CORE-20.

## Preflight e validazione del giorno zero

- In quella copia in bozza, ritardi 2 e 3 giorni salvati e verificati per entrambe le lezioni obbligatorie. Le attività facoltative immediate non sostituiscono il requisito di un'attività obbligatoria disponibile al giorno zero.
- Preflight «No basic structure blockers were detected»; Approve and publish rifiuta e lascia la copia Unpublished/Draft, ma il solo messaggio «Check the submitted values.» non identifica la causa e il preflight non si aggiorna. Rilievo [#1658](https://github.com/jeckodevelopment/jd_learn/issues/1658).
- Rimossa solo l'attesa della prima lezione obbligatoria. La validazione pubblica correttamente, poi la copia viene ritirata con Unpublish e non è più visibile in catalogo. L'originale rimane pubblicato e distinto. Quindici notifiche della copia verificate No prima della prova; prova su copia, non rilascio del prodotto.

## Controllo delle etichette ACL sulla sola copia

- Options → Permissions → Registered: «Edit Own» e «Edit State» sono tradotte in en-GB, non compaiono le chiavi JACTION. Modificando solo Edit Own → Allowed, salvando e riaprendo, il selettore conserva Allowed e il valore calcolato è Allowed. Ripristinando Inherited, si legge «Not Allowed (Inherited)», non «Locked» per il gruppo/record provato. Edit State rimane Inherited.
- Nessun permesso globale o azione effettiva di un discente verificati. Non si generalizza a categorie con un Denied esplicito ereditato.

---

# Apertura programmata di una sola lezione in V3 · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo contenuto e utenti sintetici.

- Nel corso sintetico esistente, V3 con la sola lezione C programmata per il 14 dicembre 2026 alle 17:14:00 UTC. Il valore è stato riletto dopo il salvataggio. V1 e V2 conservano rispettivamente un'iscrizione ciascuna nel riepilogo di pubblicazione; una sola lezione modificata, zero aggiunte o rimozioni.
- Nuovo discente sulla V3: aula allo 0%, C non cliccabile prima dell'orario con messaggio «Available from 2026-12-14 17:14:00». Non presenta lo stesso blocco dei prerequisiti osservato in V1. Il suo stato precedente non viene contato come completamento.
- Dopo le 17:14 UTC, ricaricata la stessa aula: il messaggio di attesa sparisce, C diventa un collegamento attivo e si apre; il solo accesso lascia il progresso a 0%. Mark lesson as completed porta la V3 al 50%. Nel registro rimangono tre iscrizioni (V1 100%, V2 50%, V3 50%) e la data di completamento della V1 non cambia. Nessun Scheduler lanciato per sbloccare la lezione.
- Prova del solo inizio assoluto di una lezione testuale, non di fuso diverso, ora legale, revoca ACL o scadenza quiz.

---

# Anteprima annuncio corso senza invio · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo contenuto sintetico.

- Nella vista Course announcement preview, il corso con fruizione Registered non risulta idoneo. In un secondo corso sintetico portato temporaneamente a fruizione Public, il pannello offre Subject e HTML preview, con zero destinatari confermati. L'oggetto mostra il titolo del corso. Nessun indirizzo di destinatario esposto.
- Nell'anteprima HTML compaiono i token letterali {COURSE_DESCRIPTION}, {COURSE_DURATION}, {COURSE_START_DATE}, {CONTACT_EMAIL}; la descrizione effettiva compare separatamente. Rilievo [#1659](https://github.com/jeckodevelopment/jd_learn/issues/1659). Non verificata la resa di una mail recapitata, né il pannello testo semplice.
- Ripristinata la fruizione Registered del secondo corso. Outbox: Messages 0, task/plugin disabilitato, ultima esecuzione Never. Non aperti link di disiscrizione; nessun consenso, invio, accodamento o consegna.
