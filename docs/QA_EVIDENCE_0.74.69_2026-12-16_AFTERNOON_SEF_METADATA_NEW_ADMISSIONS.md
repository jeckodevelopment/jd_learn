# JD Learn 0.74.69-dev — finestra didattica, SEF e metadati

16 dicembre 2026 · Joomla 6.2.2, Atum/Cassiopeia, istanza di collaudo con dati sintetici. Candidata di #1759, commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`.

## Fine didattica per nuove iscrizioni e istanza del corso già assegnata

- Caso: `QA-07469-AFTERNOON-LEARNING-END-NEW-VS-ASSIGNED`; riferimenti: STA-01, ISC-04, EDGE-11.
- Esito: superato per il caso osservato. Corso pubblicato e senza iscrizione: Enroll and start con finestra aperta, assente dopo aver impostato soltanto la fine didattica nel passato UTC. Il corso resta nel catalogo. L’iscritto alla seconda versione mantiene Riprendi, aula e 28%; finestra ripristinata e account sintetico aggiuntivo disabilitato.

## Voce Course details con SEF: titolo browser, intestazione e titolo del corso

- Caso: `QA-07469-AFTERNOON-SEF-COURSE-PAGE-TITLE`; riferimenti: CORE-13, CAT-04.
- Esito: superato per il caso osservato. Voce nascosta pubblica con un URL SEF reale. Mostrando Page Heading: titolo browser configurato, un solo H1 configurato, titolo del corso H2; nascondendolo: titolo browser invariato, un solo H1 col titolo del corso. URL ordinario senza la voce dedicata: titolo del corso. Voce sintetica spubblicata.

## Metadati della scheda corso e copertina locale

- Caso: `QA-07469-AFTERNOON-COURSE-SEO-SOCIAL-COVER`; riferimenti: CAT-04, CORE-12.
- Esito: superato per il caso osservato. Come ospite: contenuto Registered con noindex,nofollow e senza canonical/OG. Rendendo temporaneamente pubblico: titolo/descrizione SEO accentati esatti, canonical e og:url sul medesimo URL stabile, titolo visibile invariato. PNG locale con alt: presenza di og:image e passaggio da summary a summary_large_image. Su voce con SEF, Browser Page Title distinto dal titolo OG. Ripristinati livello e campi originari; verificato ritorno a noindex.

## Limiti

Nessuna nuova accettazione integrale. I casi su finestre non sostituiscono le verifiche di #1805 sulla sola fine di pubblicazione. Nessuna prova di indicizzazione esterna, CDN o anteprima sulle piattaforme social. Nessun invio o accodamento di posta, nessuna modifica al core di Joomla.
