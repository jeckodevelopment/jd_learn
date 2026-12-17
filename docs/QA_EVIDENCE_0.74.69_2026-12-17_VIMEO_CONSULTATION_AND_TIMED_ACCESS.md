# Verbale supplementare: Vimeo, consultazione e revoca durante il quiz

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo account e dati sintetici. Nessuna email o operazione su produzione.

## Vimeo riconosciuto senza riproduzione

**VID-02, PVD-02/05 — [#1898](https://github.com/jeckodevelopment/jd_learn/issues/1898).** Con plugin Vimeo temporaneamente attivo, SDK ufficiale Yes e policy **Show player**, l’esempio pubblico 76979871 è riconosciuto a 62 s. Lezione sintetica in bozza con soglia 25% e trascrizione; poi pubblicazione nativa del corso di prova #4 e iscrizione sintetica a 0%. Presente iframe Vimeo e opzioni sottotitoli Off, Deutsch, Español, English e Français. Sia **Play** sia un secondo Play dopo ricarica mostrano **The video is unavailable. Reload the lesson to try again.** L’apertura separata della pagina pubblica Vimeo incontra un controllo umano non risolto. Nessuna attribuzione della causa né riproduzione o sottotitoli effettivi attestati. Ripristinata la policy **Blocked**: iframe assente e progresso 0%; plugin riportato a Disabled e SDK No.

## Nuova prima pubblicazione in sola consultazione

**AUT-01, LES-01 — non riproduzione [#1763](https://github.com/jeckodevelopment/jd_learn/issues/1763).** Corso sintetico #6, V1 nuova, descrizione completa, un modulo e due lezioni Text facoltative. Riaprendo, entrambi i testi sono presenti senza prerequisiti; impostazione **Consultation only** persistita e preflight positivo. **Approve and publish** riesce. Con una vera iscrizione di accesso sintetica, entrambi i testi sono consultabili in sola lettura, senza comando **Mark**, progresso o data di completamento. Caso distinto dagli artefatti storici già provati; nessuna chiusura del ticket.

## Sospensione e ripristino durante il quiz a tempo

**QUI-02, STA-03, EDGE-08 — [#1899](https://github.com/jeckodevelopment/jd_learn/issues/1899) per la sola resa.** Sul quiz #6 da 60 s, un tentativo disponibile, discente sintetico V5 al 33%: salvata la prima risposta. La conferma amministrativa di sospensione da un’anteprima obsoleta (0 quiz prima del tentativo) viene respinta senza applicare la modifica, ma mostra una pagina Joomla generica: **Data changed or the request conflicts. Reload the preview.** Nessun recupero contestuale.

Nuova anteprima con 1 quiz e sospensione nativa riuscita. Durante la sospensione, il normale salvataggio di una risposta diversa è rifiutato con **Quiz access is unavailable. Reload the page after access is restored.** Riattivato prima della scadenza, alla riapertura compare lo stesso e unico tentativo con la prima risposta selezionata e scadenza originale 18:59:02 UTC. A timeout: una sola riga **Expired 1/1 Counts Yes**, progresso 66%, due eventi nello storico di stato dell’iscrizione. Nessuna modifica alle impostazioni di posta. Non provati dispositivi diversi, rete, altri perimetri o invii.

Nessuna nuova accettazione: totale invariato, 120/234.
