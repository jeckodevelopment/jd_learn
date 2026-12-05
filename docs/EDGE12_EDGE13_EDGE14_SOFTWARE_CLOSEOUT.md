# EDGE-12, EDGE-13 e EDGE-14 — chiusura software 1.0.0

Candidata 0.70.11-dev, PR #1267. Perimetro implementativo core, non collaudo manuale.

| Requisito | Criteri software | Prove |
| --- | ---: | --- |
| EDGE-12 | 9/9 | TTL e rinnovo con accesso corrente, protezione Stream, dominio e privacy, nessun fallback, claim download malformato rifiutato. |
| EDGE-13 | 7/7 | Account ricreato, subject distinto, ricevuta vincolata all'identità, ammissione e progresso iniziale distinti. |
| EDGE-14 | 6/6 | Riferimenti nativi mancanti, avviso amministrativo, provider assente, FK modello attestato e upgrade con personalizzazioni. |

Le regressioni sono nelle suite `tests/cloudflare.php`, `tests/joomla-cloudflare.php`, `tests/joomla-learning.php`, `tests/joomla-preassignment.php`, `tests/joomla-dashboard.php` e `tests/joomla-provider-lifecycle.php`. I token e il buffer già ricevuti conservano la validità residua: il software non promette la revoca immediata sul provider. Import CSV massivo e trasferimenti fra identità esclusi dal core approvato. Restano separati AC-28/29, AC-40/55 e AC-84 su Joomla reale, con account/provider effettivi e personalizzazioni locali. Nessuna estensione terza viene certificata.
