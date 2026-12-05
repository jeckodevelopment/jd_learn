# EDGE-01 e EDGE-02 — chiusura software 1.0.0

Candidata 0.70.8-dev, PR #1264. Le evidenze sono di perimetro implementativo; l'accettazione Joomla non è stata eseguita.

| Requisito | Evidenza | Collaudo |
| --- | --- | --- |
| EDGE-01 (8/8) | Catena corrente account/corso/categorie/antenati/versione/edizione/iscrizione/prerequisiti; proprietà e finestre; URL diretti; attestato con account bloccato. [Learning](LEARNING.md), suite learning e dashboard. | AC-60/61 |
| EDGE-02 (7/7) | Anteprime pubbliche Testo/Documento selezionate, allegati autonomi e corrente versione pubblicata; regressione ID canonici e scope metadati. Anteprima editoriale read-only e consultazione degli iscritti con percentuale non applicabile, nessun attestato e video senza tracking. | AC-78 |

La prova di immutabilità confronta hash delle righe di iscrizioni, progressi, sessioni, tentativi, attestati e documenti degli attestati prima/dopo le anteprime pubbliche positive e rifiutate. Le anteprime editoriali e i campioni allegati sono coperti dalle suite materiali e pubblicazione. Le aperture autorizzate in consultazione iscritta possono conservare la navigazione, ma non attribuiscono credito didattico, percentuale o attestato. Audio/video/quiz non diventano anteprime anonime; non si introducono nuove iscrizioni anonime. I risultati della CI candidata e del collaudo Joomla restano distinti.
