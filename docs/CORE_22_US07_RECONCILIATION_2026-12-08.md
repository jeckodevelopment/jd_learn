# CORE-22 — US-07: changelog nativo dell'aggiornamento

Completamento candidato software: 3/3 criteri, di cui due già integrati con #1328. Nuovo changelog XML della versione proposta prodotto dalle stesse note del rilascio GitHub, asset immutabile con URL esatto nel feed, controllo byte e versione nel record candidato, verifica HTTPS prima di promuovere il feed. Nessuna pubblicazione stabile effettuata; nessun cambiamento runtime o schema del package. Regole di autorizzazione della release invariate.

Test automatici: `tests/release-workflow.py` verifica elemento, tipo, versione, note, URL, escaping, rifiuto prerelease e note vuote, alterazione del contenuto e versione XML o URL, record candidato DOC-10. La CI completa del candidato deve essere superata prima del merge. Collaudo manuale AC-14/76 e US-07 in attesa: su Joomla con versione precedente installata, aprire il changelog della versione proposta da Sistema → Aggiornamenti → Estensioni, confrontare con GitHub e verificare che la versione installata resti invariata. Nessun risultato manuale attribuito.

Minimo documentato candidato 90,02%; collaudo manuale invariato 4,27%.
