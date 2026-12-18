# Verbale Joomla supplementare: versioni editoriali, plugin e introduzione del catalogo

17–18 dicembre 2026, circa 23:52–00:02 UTC. Joomla 6.2.2 su istanza temporanea, JD Learn 0.74.69-dev, [artefatto candidato #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Dati sintetici e riscontri parziali; nessuna nuova accettazione.

## Confronto e ripristino della descrizione

Sul corso sintetico C #3, modificata solo **Short description** con un testo di prova. Nell’interfaccia nativa Joomla **Versions**, confrontati il salvataggio delle 23:52:00 e il precedente delle 23:41:06: differenze nella sola descrizione e nei dati tecnici di revisione e modifica. Con **Restore** sulla sola revisione precedente, tornata la descrizione originale **Two optional synthetic readings for consultation.** Il corso è rimasto Published V5, con un modulo e due testi facoltativi; immutate le iscrizioni attive di consultazione #10 (V1), #12 (V4) e #13 (V5). Account sintetici ancora bloccati e outbox a zero. Non è un test di ripristino dell’intero programma o di tutte le proprietà editoriali.

## Paginazione e ricerca dei plugin

In **Plugins** con interfaccia inglese, ricerca **JD Learn**: dieci righe. Portando il limite della singola lista da 20 a 5, le due pagine contenevano cinque risultati ciascuna, distinti. Dalla seconda pagina, ricerca **JD Learn - Vimeo**: ritorno all’unica pagina con un solo risultato, ID #255 ancora disabilitato. Ripristinato il limite a 20 e pulita la ricerca. Nessuna modifica alle impostazioni dei plugin o al limite globale.

## Introduzione formattata del catalogo

Voce menu sintetica #114, inizialmente non pubblicata e con introduzione vuota. Inserito un breve testo di prova e applicato **Strong** da tastiera in TinyMCE; pubblicata temporaneamente solo quella voce. Da ospite, **Home → Catalogue** mostrava un solo elemento semantico `strong` con il testo di prova e le tre schede corso esistenti. Svuotata l’introduzione, salvata la voce nuovamente non pubblicata: Home invariata e collegamento assente da ospite. Nessuna modifica alle impostazioni globali o ai corsi.

## Inventario plugin in inglese e italiano

Scelta la lingua italiana solo nel modulo di accesso amministrativo Joomla. La pagina mostrava `it-it`; con lo stesso filtro comparivano dieci plugin, con stati e azioni nativi in italiano e nomi di prodotto invariati. Aperte in sola lettura le schede **JD Learn - Scheduled Tasks** e **Smart Search**: descrizioni italiane per la chiusura dei quiz scaduti e per l’indicizzazione del catalogo pubblico, senza chiavi letterali nelle due descrizioni osservate. Chiusi gli editor, pulito il filtro ed effettuato nuovamente l’accesso con **Language - Default**: `en-gb` ripristinato, lingua globale invariata. Nessun plugin abilitato o configurato, né azione di posta o coda.

## Aiuti contestuali e manuali da tastiera

In amministrazione inglese, quattro campi del quiz (**Pass threshold**, **Maximum attempts**, **Time limit**, **Delay**) e quattro del corso (**Learning content access**, **Promotional page access**, **Publication starts**, **Learning ends**) avevano riferimenti `aria-describedby` risolti su testo di aiuto non vuoto; nel corso i riferimenti erano distinti e distinguevano la visibilità promozionale dall’accesso didattico. Attivando con Invio il comando **Help** della toolbar, aperte le pagine locali inglesi `quiz.html` e `course.html`; verificati il titolo e le istruzioni pertinenti. Chiuse le pagine di prova, senza salvataggi. Nessuna verifica con lettore di schermo reale o sulle altre schermate.

## Immagine del contatto nel catalogo

Con il solo contatto sintetico #1 collegato al docente #252, impostato temporaneamente su **Published / Registered**, con PNG di prova e senza email associata, e con la sola voce catalogo sintetica #114 pubblicata, il link del docente sulla scheda di B mostrava le iniziali da ospite, senza immagine del contatto. Dopo lo sblocco del solo account sintetico #251 e l’accesso ordinario come Registered, sullo stesso catalogo il link mostrava il PNG atteso con alt decorativo vuoto e la stessa destinazione al profilo docente. Logout, contatto ripristinato a **Public / Unpublished**, #251 nuovamente bloccato e #114 non pubblicata; verificati i ripristini. Non aperte rotte del contatto e non provati altri ruoli o contenuti.
