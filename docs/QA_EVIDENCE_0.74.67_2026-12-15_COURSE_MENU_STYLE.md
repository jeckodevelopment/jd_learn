# Candidata 0.74.67-dev · scheda corso da menu e template

15 dicembre 2026 · Joomla 6.2.2, Atum en-GB, due stili Joomla in frontend. Corso, docente e voce di menu di prova.

1. Creare una voce Public **JD Learn → Course details** con il corso sintetico che contiene un docente pubblico e un documento privato. Selezionare **Cassiopeia Extended - Default** per la sola voce. In **Page Display** salvare due valori distinti per **Browser Page Title** e **Page Heading**, con **Show Page Heading** su **Show**. Entrambi persistono riaprendo la voce.
2. Dal frontend aprire l'alias dedicato come discente. Risorse CSS dello stile Extended effettivamente presenti. Profilo docente e regole di completamento visibili; nessun link al PDF privato nel programma pubblico. Titolo del browser e H1 restano il titolo editoriale del corso, non i due valori configurati.
3. Passare alla variante **Cassiopeia - Default**: le risorse specifiche Extended scompaiono, ma il comportamento del titolo resta identico. Ripetere da ospite: titolo e H1 ancora quelli del corso, testo di accesso disponibile per il login e nessun link al materiale privato. Ritirare la sola voce di prova via **Unpublished**.

Rilievo [#1711](https://github.com/jeckodevelopment/jd_learn/issues/1711), distinto dalle preferenze personali di #1609. SCR-03 rimane parziale: il programma e il collegamento al docente in due stili sono verificati, ma non l'intera matrice.
