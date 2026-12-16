# Verbale di accettazione UI-08 — AC-135

16 dicembre 2026. Joomla 6.2.2, vestizione Cassiopeia e tema figlio Joomla realmente installato, candidato [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431) da `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Tutti i dati e i profili sono sintetici. Nessuna modifica al core, al componente installato, alla produzione o al rilascio.

## QA-UI-07469-AFTERNOON-UI08-AC135-FULL

| Criterio UI-08 | Esito osservato |
| --- | --- |
| 1. Token, fallback, varianti e contrasto | Baseline Cassiopeia e tema figlio con `user.css` nativo, assegnato solo alle voci QA. A 360, 768 e 1280 CSS px, misurati catalogo, area personale e aula, inclusa area con moduli nativi di lato sul desktop. Override globale: raggio 14 px, spazio griglia 24 px, bordo 2 px; override catalogo prioritario: raggio 4 px, griglia 32 px e colore bordo dedicato. CTA del catalogo cambia da `#112855` a `#243b65`; bianco su CTA 11,12:1, testo scheda su superficie 14,45:1. Focus da tastiera 3 px nel colore custom. Dimensioni, contrasto e colori del pulsante di login/logout Joomla fuori dal componente invariati nel confronto diretto. |
| 2. Schede, CTA, avatar e segnaposto | Schede e CTA ricevono i token; il titolo sintetico lungo va a capo in sei righe entro 259 px nel viewport 360, senza overflow del titolo o della scheda. Ritratto da Contatto Joomla pubblicato visibile anche da ospite, mentre il ritiro restituisce le iniziali decorative; il segnaposto cover locale è decorativo, il titolo docente resta esposto. Nessun recapito del contatto viene pubblicato. |
| 3. Stati, progresso, form e accordion | L’area personale mostra contemporaneamente “Not started”, “In progress” e “Completed”, con testo e icone decorative; osservato lo stato effettivo di aula indisponibile. Il quiz mostra esiti e risposta salva/consegna come testo, con icone separate; il caso fallito è già documentato [nella prova della stessa candidata](QA_EVIDENCE_0.74.69_2026-12-16_STATUS_AND_REACTIVATION.md). Filtri con label associata, apertura da tastiera, ricerca senza risultati e ripristino. Sospensione con pagina già aperta: l’azione non assegna credito, il messaggio spiega il 403 e dopo riattivazione rimane il 28%; tentativo quiz e risultato sono conservati. Gli stati avviso, conferma e successo della revoca sono stati verificati [nel verbale IT/EN della stessa build](QA_EVIDENCE_0.74.69_2026-12-16_CHECKOUT_AND_REVOCATION.md). Il difetto dei landmark annidati è distinto e resta aperto in UI-25 (#1777). |
| 4. Stili confinati, modalità essenziale e override | Copia nativa del layout del tema figlio di prova, con la sola disattivazione dell’asset grafico: `essential.css` resta caricato, un solo contenitore dell’aula, focus/programma/quiz operativi. Confermata la risposta server di una lezione testuale: 14→28%, “Completed”, 28% dopo ricarica. Con i token applicati, il player utilizza gli stessi script e si adatta a 313 px in un viewport da 360; il quiz conserva i controlli, il risultato e i link di rientro. Sospendere la normale iscrizione rende il quiz inaccessibile anche con il tema; riattivarla restituisce lo stesso risultato. |
| 5. Regressione strutturale e browser | Riscontri browser sopra, [verbale su stile essenziale e tastiera](QA_EVIDENCE_0.74.69_2026-12-16_AFTERNOON_ESSENTIAL_LOCALE.md), [tre viewport in Cassiopeia](QA_EVIDENCE_0.74.69_2026-12-16_AFTERNOON_PATHWAY_COMPLETION_CI.md) e gate di regressione CSS/strutturale/Chromium della candidata. |

Ritagli anonimi:

![CTA di catalogo con il colore primario del tema QA](qa-images/2026-12-16-ui08-catalog.jpg)
![Progresso 28 per cento dopo conferma server nell’aula con stile essenziale](qa-images/2026-12-16-ui08-progress.jpg)

**Esito:** superata per i cinque criteri di UI-08 nel perimetro AC-135. Non equivale a verifica WCAG completa, a collaudo su dispositivo fisico, a test di riproduzione Vimeo o alla chiusura di UI-25/UI-27. Per UI-25 resta #1777.

## QA-07469-AFTERNOON-THEMED-QUIZ-AUTOSAVE

In quiz graduato nuovo, 0/2 prima del comando esplicito, poi 1/2. Scelta con Spazio e nessun clic su **Save answers**: autosalvataggio confermato, selezione identica dopo ricarica. Annullata la prima conferma; la seconda, accettata, mostra Passed 1/1 e un solo tentativo dopo ricarica. Durante una temporanea sospensione normale, il quiz non è fruibile; dopo riattivazione presenta lo stesso punteggio. Nessuna interruzione di rete o test multi-dispositivo.

## QA-07469-AFTERNOON-THEMED-PLAYER-FALLBACK

Policy Blocked: indicazione testuale, trascrizione apribile da tastiera, nessun iframe, script locali presenti. Temporaneamente montato il solo iframe di prova autorizzato nel laboratorio, senza premere Play: nel viewport 360 la regione e l’iframe misurano entrambi 313 px, nessun overflow, progresso invariato a 0. Ripristinati policy Blocked e provider Vimeo disattivato. Ripristinati titolo e stile predefinito delle voci QA, wrapper non pubblicato, tema di prova non assegnato. Nessuna email inviata o accodata.
