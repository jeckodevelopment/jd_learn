# Ricollaudo UI-16: titolo browser e intestazione della pagina preferenze

Joomla 6.2.2, JD Learn 0.74.52-dev. Voce sintetica **JD Learn preferences**, accesso Registered. Nella scheda **Page Display**, salvati **Browser Page Title** e **Page Heading** volutamente diversi, con **Show Page Heading** attivo. Entrambi persistono riaprendo l'editor Joomla.

Il frontend mostra l'intestazione H1 prevista, ma il titolo del browser ripete H1 invece dell'opzione **Browser Page Title** sia con Cassiopeia standard sia con un figlio con CSS dedicato, senza override sulla vista preferences. Il difetto noto [#1609](https://github.com/jeckodevelopment/jd_learn/issues/1609) è quindi riprodotto nella candidata. Il consenso facoltativo ha un'etichetta associata, è non selezionato e il campo è obbligatorio per la richiesta. Nessuna iscrizione o conferma email è stata avviata. Ripristinato lo stile predefinito e ritirata la sola voce di prova.
