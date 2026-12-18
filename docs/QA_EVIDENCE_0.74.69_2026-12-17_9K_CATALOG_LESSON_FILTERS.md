# Verbale Joomla supplementare: opzioni catalogo, editor e filtri personali

17 dicembre 2026. Joomla 6.2.2 su istanza temporanea, Atum e Cassiopeia, JD Learn 0.74.69-dev, [artefatto candidato #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo dati sintetici. Quattro riscontri parziali; nessuna variazione delle accettazioni.

## Precedenza delle opzioni catalogo

Nella voce Joomla sintetica #114, **Default catalogue order** e **Show course summaries** erano entrambe su **Use Global**. L’elenco seguiva l’ordine editoriale C, B, A e mostrava tre riassunti. Impostando sulla sola voce **Title** e **No**, l’elenco è passato a B, C, A senza riassunti. Da tastiera, **Enter** ha aperto **Search and filters**; scegliendo **Most recent** e **Apply** è tornato l’ordine C, B, A, senza riassunti. **Clear filters** ha ripristinato il default locale B, C, A, lasciando invariata la scelta di non mostrare i riassunti. Dopo avere riportato entrambe le opzioni a **Use Global**, una nuova apertura ha confermato C, B, A e tre riassunti. Nessuna modifica alle impostazioni globali; paginazione non collaudata.

## Titolo e testo non salvati nei tipi di lezione

Nel nuovo editor lezione della bozza A V7, titolo e testo sintetici non salvati sono rimasti intatti passando fra **Text**, **Lesson document**, **Audio lesson**, **Video** e tornando a **Text**. L’audio offriva una trascrizione opzionale. Il video mostrava i campi distinti per riferimento e trascrizione e la guida contestuale, con selezione del provider disabilitata e **No active video providers**. **Cancel** è tornato alla V7 con il modulo e le quattro lezioni originarie, senza nuove lezioni. Nessun caricamento, salvataggio, riproduzione o attivazione di provider.

## Filtri dello stato di apprendimento

Nell’area **My Courses** del solo discente sintetico #251 l’attivazione via **Enter** dei collegamenti in **Learning status** ha selezionato ciascun filtro con `aria-current`. **Completed** mostrava A e B al 100%; **In progress** soltanto il corso C di consultazione, senza barra di progresso; **Not started** lo stato vuoto nativo con collegamento al catalogo. **All courses** ha ripristinato i tre corsi, con progresso non applicabile a C. Nessuna modifica a iscrizioni, progressi od opzioni.

## Indice Finder e pubblicazione della categoria

La categoria sintetica #9 conteneva i tre corsi di prova. Rendendo temporaneamente pubblico il solo accesso didattico di C #3, senza cambiare l’accesso promozionale Public, Smart Search mostrava una riga **Course**. **Unpublish Item** sulla categoria ha tolto quella riga dall’indice e portato a zero le schede del catalogo. **Publish Item** sulla medesima categoria ha fatto ricomparire la riga e tutte e tre le schede. Non è stato eseguito il comando **Index**. Ripristinando **Registered** su C, la riga è scomparsa come nella configurazione di partenza; il registro ha mantenuto le stesse tre iscrizioni. Nessuna prova su indici esterni.
