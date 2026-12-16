# Collaudo Joomla — programma, anteprima e Scheduler

16 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, Chromium, 0.74.69-dev, istanza e identità sintetiche. Pacchetto installato [#1827](https://github.com/jeckodevelopment/jd_learn/pull/1827), codice `3232fd6ee05ab8ab6be0775b26c98af74ac7c41e`, SHA-256 `a831dee496a602381bdd602be5021607e1b212fbf9e298bf4e2ff2e4af60aa85`.

La coda email conserva le due righe sintetiche precedenti, Pending con zero tentativi. Il task email è rimasto disabilitato, Never; nessuna mail inviata o aggiunta in questa sessione di retest.

## QA-07469-EVENING-ADMIN-COUNTS

**Conteggi amministrativi al singolare e al plurale.** Nel badge del modulo e in Course publication: 1 module · 1 lesson, 2 modules · 5 lessons; in italiano 1 modulo · 1 lezione, 2 moduli · 5 lezioni. Rilevati anche badge 2/3 lezioni al plurale. Non verifica tutte le viste UI-02.


## QA-07469-EVENING-ANNOUNCEMENT-SITE-ROUTE

**Anteprima annuncio: collegamento al frontend.** Su corso sintetico con accesso Public, HTML “Discover the course” e testo semplice mostrano lo stesso indirizzo frontend. Verificata apertura del corso con voce catalogo, senza SEF e con voce Course details dedicata. Zero destinatari confermati; invio non provato. Ripristinati SEF, livello Registered e voce sintetica ritirata.


## QA-07469-EVENING-COURSE-UPDATE-TEMPLATE-TITLE

**Titolo italiano del modello aggiornamento corso.** Nel modello com_jlms.course.updated la lista e l’editor mostrano “Aggiornamento significativo del corso”. L’oggetto “Aggiornamento del corso: {COURSE_TITLE}” e i segnaposto restano invariati. Nessun salvataggio del modello; lingua amministratore riportata al valore predefinito.


## QA-07469-EVENING-CERTIFICATE-SCHEDULER-FORM

**Il form di recupero PDF offre il limite effettivo.** Il nuovo form di recupero attestati passa da default 100, max 100 a default 5, intervallo 1–5. Il task di scadenza quiz mantiene 1–100 e default 100. Nessun task creato o eseguito per questa prova; non è una prova di carico.
