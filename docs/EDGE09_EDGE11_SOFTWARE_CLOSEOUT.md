# EDGE-09 e EDGE-11 — incremento candidato

Il ritiro dal catalogo, la chiusura delle ammissioni e la sospensione dell’erogazione rimangono distinti. Il ripristino dal cestino impone ora stato bozza e leve chiuse anche per righe pregresse incoerenti. Le dipendenze storiche non vengono rimosse; la pubblicazione rimane un’azione separata e validata.

Le revisioni editoriali utilizzano Joomla Content History. La regressione `tests/joomla-editorial.php` confronta tutte le righe delle versioni del corso e la definizione corrente del campo nativo durante il ripristino di un valore storico. Le suite programme-restore, teachers, pathways e dashboard coprono ulteriori flussi di immutabilità e accesso corrente.

Stato: incremento candidato; la riconciliazione dei cinque criteri residui, le verifiche di tutti gli URL storici e l’esito CI non sono ancora attestati. Il collaudo Joomla AC-82 e AC-71/119/120/125 rimane separato.
