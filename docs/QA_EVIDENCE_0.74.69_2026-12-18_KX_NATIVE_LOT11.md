# Collaudo Joomla: banca domande

Clone sintetico, Joomla 6.2.2, Atum en-GB, JD Learn 0.74.69-dev su [artefatto CI](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo dati sintetici e Send Mail No. La domanda originale pubblicata e in uso (#1, v1) non è stata modificata.

## Ricerca filtri e copie indipendenti

Duplicate ha creato bozze indipendenti. La ricerca testuale insieme a categoria, Unpublished e it-IT, inviata da tastiera, ha restituito le sole due bozze italiane, escludendo la copia inglese e l'originale pubblicato. Ricerca per ID con sintassi `id:3`: unica riga restituita, la copia inglese #3 (revisione 5). Senza prefisso `3` viene interpretato come testo. Clear ha ripristinato l'elenco completo. Su una copia non usata, Trash ne ha aperto la vista Trashed; Restore l'ha riportata a Unpublished con lo stesso ID e senza toccare l'originale.

## Ordinamento ID

Con gli stessi filtri, il testo in ordine alfabetico mette la domanda #4 (suffisso 00) prima di #2 (suffisso 01). Il comando ID attivato col puntatore e con Invio non ha cambiato l'ordine né fatto comparire i parametri di ordinamento, mentre i filtri sono rimasti. Tracciato in [#2079](https://github.com/jeckodevelopment/jd_learn/issues/2079). La prova non attesta paginazione su due pagine né copertura completa di altri elenchi e ruoli.
