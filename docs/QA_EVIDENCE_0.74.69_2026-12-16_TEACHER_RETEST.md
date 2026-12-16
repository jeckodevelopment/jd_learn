# Collaudo Joomla — form docente a 320 px e ricerca corsi

16 dicembre 2026, 09:08–09:13 UTC. Joomla 6.2.2, Atum; frontend Chromium con template indipendente `tpl_jdqa_contract` e Cassiopeia. Candidata `0.74.69-dev`, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; istanza e identità sintetiche.

## QA-UI-07469-TEACHER-EDIT-SWITCHER-320 — esito puntuale positivo (#1723)

1. Per il solo test impostare **Registered → Edit Own** nelle opzioni di JD Learn. Aprire il profilo esposto e selezionare **Edit profile** come discente collegato; nessun ruolo amministrativo è stato concesso.
2. Sul template indipendente, aprire **Edit profile** nel frame reale a 320 CSS px. Con il CSS del componente e i CSS media/switcher di Joomla misurare viewport 320, `scrollWidth = clientWidth = 305` al netto della scrollbar, switcher Decorative image da x32 a x273 (241 px). Il difetto documentato in #1723 riportava 319/305.
3. Partendo da **Title**, Tab porta a **Biography (plain text)** con contorno solido. Non è stato salvato il profilo.
4. Ripristinare **Cassiopeia - Default** e **Registered → Edit Own → Inherited**. Con lo stesso discente il profilo rimane pubblico ma **Edit profile** scompare. Non sono state modificate biografia e immagine.

Il foglio aggiuntivo WAM del profilo non è stato caricato dopo la navigazione al form; questo esito riguarda il template indipendente e il CSS ordinario del form. Non attesta tutte le combinazioni di UI-27, zoom, lettori di schermo o dispositivi fisici.

## QA-TEACHER-07469-COURSE-SEARCH-CLEAR — ricerca funzionale, messaggio da correggere

1. Sul profilo Cassiopeia, il corso sintetico è visibile con stato **In progress** e **Resume**. Scrivere un termine senza corrispondenze e azionare **Search**: il risultato scompare e compare **No courses available.**.
2. Invio su **Clear** ripristina corso, stato e link di ripresa. Il titolo sopra il filtro indica **1 visible courses** in entrambi gli stati.
3. Tracciato [#1771](https://github.com/jeckodevelopment/jd_learn/issues/1771): singolare e distinzione tra nessun risultato e nessun corso. Nessuna modifica di dati o permessi durante la ricerca.

Controllo finale **Email outbox audit**: entrambi i filtri su **All**, nessuna riga, attività disabilitata e **Last execution: Never**.

## QA-UI-07469-CLASSROOM-KEYBOARD-STATUS — esito puntuale positivo (UI-08)

- In Cassiopeia, Resume apre l'aula V2 del discente già iscritto. Il progresso mostra 0% ed è un elemento HTML `progress` con `max=100`, associato esplicitamente alla sua etichetta tramite `for`.
- La lezione non disponibile indica in testo **Complete the required lessons before opening this lesson.** e offre il collegamento al prerequisito. Il contrasto misurato del link campione è 7,59:1 (RGB 34,79,170 su bianco). Tab porta alla lezione documento con contorno solido; lo stato **In progress** resta leggibile come testo.
- Con Invio su **Next lesson** e **Open quiz** si raggiunge il tentativo già in corso. Visibili condizioni, stato **1 of 1 questions answered**, risposta sintetica già selezionata e feedback di salvataggio. Nessuna risposta modificata, nessuna consegna. È un campione di stati e solo del link misurato, non un audit completo.

### Confronto della cascata su template indipendente

Tra le 09:15 e le 09:18 UTC, otto viste reali a 360 CSS px: catalogo, corso, area personale, aula, quiz, preferenze, docente e percorso. Cassiopeia usa la primaria `#112855`; il tema indipendente usa il fallback `#315c96`, la scheda corso eredita `#124e59` e la griglia del catalogo eredita superficie `#eef5f7` e raggio 1rem. Il testo In progress nel catalogo usa un'icona decorativa `aria-hidden=true`; contrasto 13,79:1 nel campione del tema indipendente. Il riscontro di risposta salvata nel quiz ha contrasto 5,33:1 sia nel campione Cassiopeia sia nel tema indipendente.

Con i due fogli WAM caricati: card catalogo con spazio 13 px e padding 7 px, segnaposto senza immagine presente e decorativo; card area personale con bordo iniziale di 6 px in `#124e59` e progress nativo intatto; il docente privo di foto mostra le iniziali decorative. Con il solo `essential.css`, a 360 CSS px l'aula rimane 345/345 senza overflow; **Show curriculum** con Invio cambia `aria-expanded` false → true e mostra il link del prerequisito, un secondo Invio richiude. Il progress conserva `max=100`. Ripristinata Cassiopeia e verificata assenza del contenitore QA.

Restano campioni completi di tutti gli stati previsti da AC-135, inclusa revoca, e verifiche su altre configurazioni. UI-08 rimane parziale.
