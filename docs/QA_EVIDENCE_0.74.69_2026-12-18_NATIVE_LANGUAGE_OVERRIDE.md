# Verbale Joomla 0.74.69-dev – Override lingua nativo

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici, pacchetto 0.74.69-dev e runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Override del catalogo

In Joomla System → Language Overrides, English (UK) Site, la ricerca per valore «Explore the course» ha individuato COM_JLMS_CATALOG_VIEW_COURSE. Non c'era già un override corrispondente. Salvata una sola stringa sintetica per il sito, senza Both Locations: le due CTA del catalogo pubblico mostravano la stringa sia in Grid sia in List, con gli stessi due href. L'override esisteva solo per en-GB Site, non per it-IT. Rimossa la sola voce appena creata con conferma nativa: Joomla indicava l'eliminazione e le due CTA «Explore the course» sono tornate in List. Nessuna modifica a contenuti, codice o lingue predefinite. Prova circoscritta a questo override, non a tutte le viste, localizzazioni o notifiche.

## Sostituzione dell'allegato nel corso

Nella sola V5 di lavoro, caricamento di un CSV sintetico UTF-8 con BOM e testo accentato (55 B) come allegato privato del corso #10, Ready, text/csv; scanner non configurato. «Link existing material» ha creato #11 sulla lezione testuale con lo stesso CSV da 55 B. Sostituito solo #10 con un TXT sintetico da 61 B: ha conservato ID, ambito, titolo, Ready e Private, mentre #11 è rimasto il CSV originale. Rimossi i soli due collegamenti di prova in bozza; i due allegati preesistenti (#7 TXT 51 B e #8 MP3 20.497 B) conservavano nomi, ID, misure e ambiti. Nessuna versione pubblicata modificata. Nessuna prova di scanner, hash di download protetto o cancellazione fisica.
