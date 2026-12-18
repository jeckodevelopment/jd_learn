# Collaudo Joomla: due edizioni, campi lezione e authoring senza credenziali

Joomla 6.2.2, Atum/Cassiopeia; JD Learn 0.74.69-dev, pacchetto della [build candidata](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218), commit `e14f43728cd7559d01b430628f6b2d3cbd8c4d1e`. Clone, sole identità sintetiche, Send Mail No. Prove 18 dicembre 2026, 21:06–21:17 UTC.

## Edizioni V2 e V3

L'iscrizione #1, V2, era già Active / Completed 100%, con una lezione. V3 aggiunge una seconda lezione testuale obbligatoria. La pubblicazione da confronto V2→V3 ha preservato l'assegnazione storica: la scheda pubblica mostrava due lezioni, Review del discente già iscritto apriva V2 con una sola lezione e 100%. Un altro discente si è iscritto dallo stesso corso: V3 a 0%, poi 50% dopo una lezione, infine 100% dopo la seconda. Il registro elencava due righe, #1 V2 ed #2 V3, entrambe Completed 100% con date distinte. Nessuna migrazione esplicita, stessa installazione e stesso browser.

## Sospensione individuale e riattivazione

Sospendendo #1 da Suspension and reactivation, il registro conservava V2, stato didattico Completed e 100%. La scheda mostrava “Your enrolment is suspended” senza Review o nuova iscrizione. L'iscritto #2 continuava a usare V3 al 100%. Riattivando #1, Review apriva nuovamente V2 con la sola lezione originaria e il 100%. Nessuna prova di mail o consegna di risorse private.

## Campi nativi nella lezione V4

Curriculum → Lesson fields ha aperto com_fields con contesto Lessons. Due campi Text: Registered / After Display Content e Special / Before Display Content. Valori sintetici salvati nell'editor V4, con persistenza del primo verificata riaprendo. Dopo pubblicazione e nuova iscrizione V4 di un discente solo Registered, la seconda lezione mostrava il valore Registered dopo il testo; non mostrava il valore Special. Il riscontro non chiude CORE-10: l'anomalia [#1995](https://github.com/jeckodevelopment/jd_learn/issues/1995) resta aperta nel distinto contesto Docenti.

## Autore senza credenziali del provider

ACL-DET-02, AC-53: amministratore ha impostato nel plugin Cloudflare Stream, rimasto Disabled, un riferimento a una variabile inesistente. Nessun segreto server reale era presente o configurato; nessun contatto con Cloudflare. Nell'editor del plugin l'amministratore vedeva il riferimento, non un token. Diagnostica e registro Joomla non mostravano il marcatore: il log conteneva la modifica al plugin, ma la ricerca del marcatore non produceva risultati.

Con sola amministrazione ed editing delle lezioni, senza Options o diritti di configurazione del provider, l'autore ha salvato una lezione nella sua bozza usando Vimeo. L'editor riaperto mostrava l'ID normalizzato, nessun campo credenziale e nessun marcatore. La diagnostica consultabile dall'autore indicava la disponibilità dei provider senza mostrare il riferimento. Dopo disabilitazione Vimeo, la stessa lezione conservava l'ID e segnalava il provider inattivo. Impostazioni Vimeo ripristinate; rimosso il riferimento Cloudflare sintetico. Non verificati la risoluzione di un segreto server, la rotazione o la consultazione delle risposte di un grant effettivo: nessuna accettazione integrale attribuita.
