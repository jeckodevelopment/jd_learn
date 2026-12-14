# Docenti e banca domande — CORE-01 / QUI-02, 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev, UI inglese, installazione di prova con dati sintetici.

- **Docenti:** New Teacher non espone Category. Salvato un docente non pubblicato con biografia e senza account collegato: «Teacher saved.» e riga Unpublished. Filter Options offre Author, Access, Status e Language, senza Category.
- **Contesti:** Question bank → New offre la categoria dedicata alle domande, non quelle di corsi o percorsi. Salvata una domanda Single choice con due opzioni e la prima corretta. Testo, categoria, risposte e spunta persistono; il filtro per la categoria include la domanda.
- **Duplicazione:** Duplicate apre una nuova bozza indipendente, con un ID e una famiglia diversi, mantenendo categoria, stato Unpublished, opzioni e risposta corretta. Modificata la prima opzione nella copia; riaperta la versione originale, risultava ancora v1 e riportava testo e spunte iniziali.
- **Cestino e ripristino:** Trash sulla sola copia la sposta in Trashed, con conferma «Question moved to Trash.»; Restore conferma «Question restored.» e riporta la copia a Unpublished conservandone l'ID. L'originale resta v1. Non è stato provato qui Delete permanente né l'uso in un quiz pubblicato.
- **Difetto [#1673](https://github.com/jeckodevelopment/jd_learn/issues/1673):** Save & Close salva alla prima creazione e nell'aggiornamento della copia, ma resta in Edit question con «Question saved or editing reservation updated.». Cancel chiude l'editor senza perdere il salvataggio.

Evidenze supplementari: CORE-01 resta Parziale; per QUI-02 non cambia l'accettazione già registrata. Nessun altro requisito viene dichiarato accettato.
