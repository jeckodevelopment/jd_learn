# UI-02 · Riferimenti DOM e comandi di tabella nel backend · 14 dicembre 2026

**Build:** 0.74.52-dev, Joomla 6.2.2, Atum; account amministrativo sul sito isolato.

Verificate cinque viste del componente. Per `for`, `aria-controls`, `aria-labelledby` e `aria-describedby` sono stati contati gli ID referenziati nel contenuto principale, verificando l'esistenza della destinazione nel documento. Non risultano riferimenti orfani: Courses (17 riferimenti), Learning pathways (11), Teachers (10), Question bank (4) e Certificates (5). Le prime quattro viste non hanno ID duplicati nel documento.

In **Certificates**, due menu per le colonne condividono `id="columnList"`: quello della tabella attestati e quello della sezione **Completed courses without a certificate**. Enter apre separatamente il menu corrispondente; Escape lo chiude. Non sono state modificate le colonne o le preferenze. Solo il difetto strutturale è accertato; nessun difetto di apertura/chiusura osservato. Tracciato in [#1637](https://github.com/jeckodevelopment/jd_learn/issues/1637).

**Esito:** parziale UI-02; resta il difetto strutturale e non si tratta di un audit complessivo di accessibilità.
