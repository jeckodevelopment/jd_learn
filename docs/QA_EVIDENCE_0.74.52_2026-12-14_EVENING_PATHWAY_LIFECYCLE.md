# Collaudo ciclo del percorso e rotte pubbliche · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev, Cassiopeia en-GB, dati sintetici.

- Il percorso pubblicato con due corsi mostra titolo, ordine, e un solo aggregato personale (50% nel caso provato). La pagina espone HTML robots `noindex, nofollow`, senza canonical. Non si presume alcun comportamento dei motori esterni o un header HTTP.
- Impostato Archived sul solo percorso: il registro indica Archived, scompare dall’elenco e il suo URL, usato dalla sessione del discente, restituisce 404 senza titolo o corsi. Dopo passaggio nel cestino medesimo 404, mentre la scheda pubblica del corso condiviso continua ad aprirsi autonomamente.
- Ripristino a Unpublished: registro conferma, il vecchio URL resta 404. Solo la pubblicazione esplicita riapre lo stesso URL, con i due corsi nell’ordine originario. L’aggregato personale 50% resta. Nel passo con iscrizione storica annullata la scheda indica accesso non disponibile, link soltanto alla scheda promozionale (nessuna ripresa).
- Collaudo circoscritto LCM-05 e SCR-04. Non eseguiti prove di manipolazione, Finder, upgrade, concorrenza o verifiche complete di ruoli.

---

# Filtri incrociati e ricerca nell'elenco Percorsi · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev, Atum en-GB, due percorsi sintetici pubblicati nella stessa categoria.

- Con Published e la categoria sintetica, scegliendo Special e premendo Search compare solo il percorso Special. Cambiando in Public e premendo Search compare solo il percorso Public. Dopo il solo cambio nella tendina Access la lista non si era ancora ristretta: il risultato è stato verificato dopo Search.
- A filtri rimossi, digitare il segno percentuale oppure l'underscore nel campo Search e premere Enter trova solo il titolo che contiene letteralmente entrambi; il percorso privo di questi caratteri non compare. Nessun input diverso da questi due normali caratteri del titolo.
- Collaudo CORE-20 circoscritto alla lista Percorsi come amministratore. Non copre altri elenchi, ruoli delegati, operazioni batch, né visualizzazione mobile.

- Toolbar e programma didattico: dalla lista Corsi, Enter sul collegamento Curriculum apre il programma V4 pubblicato, senza comando di modifica diretta delle lezioni. Edit curriculum crea V5 in bozza con le stesse due lezioni, lasciando V4 pubblicata. Enter sulle lezioni di testo e documento carica un solo editor con il titolo scelto; Cancel torna al programma. Barra spaziatrice sul titolo del modulo: aperto → chiuso → aperto. Enter su Add lesson apre un solo editor vuoto con il modulo contestuale preselezionato; annullato senza salvare né pubblicare.

---

# Profilo Joomla e storico JD Learn · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici.

- In Joomla Users → Manage aggiornato solo Name del discente già iscritto. User saved e stesso ID Joomla nel registro. Riaprendo Course enrollments, il nome nuovo è esposto nella stessa iscrizione V4 annullata allo 0%, senza assegnazioni ulteriori.
- La vista My courses del discente mantiene il corso annullato e l'altro corso completato (100%, Review). Ripristinato il nome originale e confermato User saved. Nessuna modifica email, credenziali, gruppi o stato account, nessuna email inviata.
- Prova integrativa parziale LIFE-03, non un collaudo di MFA, recupero, anonimizzazione, cancellazione o sessioni bloccate.
