# Verbale di collaudo Joomla 0.74.38-dev — 12 dicembre 2026

Istanza di prova Joomla 6.2.2, pacchetto della PR #1475. Dati sintetici; invio email disattivato.

## Banca domande: eliminazione non disponibile al revisore

**QA-QUIZ-07438-BANK-ACL — Superato (QUI-02).** Joomla 6.2.2, installazione pulita della candidata 0.74.38-dev. Il gruppo sintetico figlio di Manager conserva, dopo salvataggio, Access Administration Interface e Manage quizzes = Allowed, Delete = Denied. L’account appartiene soltanto a quel gruppo. L’amministratore crea e cestina una domanda autonoma in una categoria nativa; sulla riga cestinata Restore e Delete sono disponibili. Con l’account limitato, nella stessa banca e sulla stessa riga Restore resta abilitato e Delete non compare. A fine verifica il solo account sintetico è stato bloccato. Nessuna email inviata.

## Accettazione QUI-02 nel perimetro 1.0.0

**QA-QUIZ-07438-QUI02-FULL — Superato (QUI-02).** AC-131, amministrazione della banca domande in scope 1.0.0: i casi QA-QUIZ-07418-BANK, QA-QUIZ-07418-BANK-REVISIONS, QA-QUIZ-07418-BANK-TRASH documentano lista separata dal form, creazione, rifiuto della risposta non valida, duplicazione senza alterare l’originale, revisione, conservazione del tentativo storico, cestinazione/ripristino ed eliminazione di una copia autonoma con protezione della domanda in uso. QA-QUIZ-07438-BANK-ACL completa la prova con ruolo senza diritto di eliminazione e sostituisce il precedente blocco QA-QUIZ-07418-BANK-ACL, lasciandolo a storico. Nessuna estensione del perimetro ai processi di rivalutazione o ad altri scenari didattici.
