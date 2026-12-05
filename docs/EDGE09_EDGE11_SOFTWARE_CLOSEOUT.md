# EDGE-09 e EDGE-11 — chiusura software 1.0.0

Candidata 0.70.10-dev, PR #1266. Perimetro implementativo core; collaudo Joomla non eseguito.

| Requisito | Evidenza | Collaudo |
| --- | --- | --- |
| EDGE-09 (9/9) | Leve indipendenti, ripristino dal cestino in bozza con leve chiuse anche su righe legacy; snapshot delle dipendenze note e protezione purge. Pubblicazione distinta; versioni storiche immutate. | AC-82 |
| EDGE-11 (9/9) | Content History per corso, docente e percorso, versioni e risultati immutabili, recupero programma in bozza indipendente, definizioni native correnti, URL privati e revoca. | AC-71/119/120/125 |

Le regressioni sono in `tests/joomla-courses-ui.php`, `tests/joomla-editorial.php`, `tests/joomla-programme-restore.php`, `tests/joomla-teachers.php`, `tests/joomla-pathways.php`, `tests/quiz-attempts-http.py` e `tests/dashboard-http.py`. Nessuna dipendenza esterna non dichiarata è certificata; il ripristino in bozza non è ripubblicazione e non riapre ammissioni o erogazione. I controlli di accesso e disponibilità sono correnti. CI candidata, verifica su Joomla reale separata.
