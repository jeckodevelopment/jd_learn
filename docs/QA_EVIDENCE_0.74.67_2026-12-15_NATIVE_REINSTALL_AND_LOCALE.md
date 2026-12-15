# CORE-05 — override nativi preservati; verifiche parziali lingua e progresso

15 dicembre 2026. Joomla 6.2.2 di prova, Chromium, template Cassiopeia e `tpl_jdqa_contract` 1.0.10. Candidata 0.74.67-dev dal commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10` (#1703); ZIP SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Dati sintetici, invio mail disattivato. Nessun aggiornamento del core Joomla, nessun intervento su produzione.

## AC-21/34 — template, CSS e conservazione

- Le [prove sul template installato](QA_EVIDENCE_0.74.67_2026-12-15_TOKENS_AND_OVERRIDES.md) coprono 18 layout frontend/alternativi con override PHP indipendenti, fallback dei partial, override parziale separato e due risorse CSS WAM indipendenti. La [matrice](QA_EVIDENCE_0.74.67_2026-12-15_FRONTEND_VISUAL_MATRIX.md) e il [verbale WAM](QA_EVIDENCE_0.74.67_2026-12-15_WAM_ESSENTIAL.md) documentano viewport, precedenza, isolamento, accesso e conservazione dei risultati.
- Su Joomla 6.2.2 selezionato come default solo per il collaudo il template sintetico che contiene due override indipendenti, `course/default` e `classroom/default`. Prima del pacchetto: radici `jlms-course` e `jlms-classroom`, un marcatore per vista, template attivo, titoli originali, progresso del quiz **100%**, catalogo e link di ritorno localizzati.
- Da **System → Install → Extensions → Upload Package File** installato sopra l'esistente lo stesso ZIP attestato, senza disinstallare. Joomla: “Installation of the package was successful.” Ripetute le letture con nuova navigazione: stesso template e marcatori, radici, titoli, lingua e link; progresso ancora 100%. Era una **reinstallazione in place dello stesso numero**, non un passaggio di versione sul sito di prova.
- **Aggiornamento tra versioni separato** su Joomla 6.2.1, PHP 8.4 e MariaDB 11.8.9 isolati: installati con Joomla CLI prima 0.74.66-dev (ZIP SHA-256 `244d54e714ed09354d4bb2f561470aff012bd9141aa540f604a2f40c6b5e5947`), poi 0.74.67-dev senza uninstall; letti i due numeri dal manifest del componente installato. Il controllo nativo [core05-06-upgrade-overrides.py](../tests/core05-06-upgrade-overrides.py) attesta che gli override reali di scheda corso lato sito e dashboard lato amministrazione, più quattro file Joomla IT/EN site/admin, sono rimasti byte per byte identici. Nessuna pretesa di UI o storico su questa seconda istanza non popolata.
- Dopo il collaudo ripristinati template Cassiopeia e lingua di sito English. Il loader nativo CI delle viste distribuite e le prove su browser sono evidenze complementari; non sono supporto universale per override esterni o iframe di terzi.

**Esito:** CORE-05 superato per override nativi, copertura e conservazione del contratto. UI-05 resta parziale per compatibilità specifica di template/iframe esterni.

## AC-20/62 — localizzazione, esito parziale CORE-06

- Da **System → Language Overrides** creato `COM_JLMS_ALL_COURSES` in English (United Kingdom) – Site (“QA catalogue link EN 1215”) e Italiano – Site (“QA link catalogo IT 1215”). Lo stesso link `/index.php/qa-catalogue` ha restituito solo il testo della lingua attiva, verificato sul frontend. L'italiano è rimasto dopo reinstallazione del pacchetto. Dopo eliminazione del solo override IT, fallback “Tutti i corsi”; cambiando lingua all'inglese l’override EN è rimasto presente, poi la sua rimozione ha restituito “All courses”.
- Il passaggio reale di versione sull'istanza locale attesta la persistenza dei quattro override site/admin IT/EN; non copre il rendering di tutti i testi, PDF emessi in più lingue, plugin esterni o SMTP. Non è stato inviato né accodato alcun messaggio.

## AC-135 — feedback dopo conferma server, esito parziale UI-08

- Sul quiz già svolto, “Result / Passed: 1/1” leggibile con icona decorativa `aria-hidden=true`. Scheda pulsante primario: bianco su `rgb(17, 40, 85)`; pulsante secondario con colori inversi. Nel quiz il passaggio da tastiera ad Attempt 2 ha mantenuto `:focus-visible`, contorno 3 px.
- Da My Courses → QA Approval Course → Resume: aula con viewport utile 345 px, barra nativa 0/100. Premendo Enter su “Mark lesson as completed”, pulsante disabilitato durante il salvataggio mentre barra e testo restano a 0; a risposta arrivata, barra 100/100, avviso “Course completed. Your result has been saved.”, azione non più disponibile, nessuno scroll orizzontale. Quiz, storico e progressi sono sintetici; questa verifica non copre tutti gli stati di errore, revoca effettiva via email, provider reali, zoom o tecnologie assistive.
