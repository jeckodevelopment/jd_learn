# DOC-10 — candidata 1.0.0 costruita su GitHub e installata in Joomla

## Esito integrale DOC-10

19 dicembre 2026 UTC (20 dicembre CET). [Run GitHub Actions 50555115460](https://github.com/jeckodevelopment/jd_learn/actions/runs/50555115460), `main` al commit `32bca6227d0c870356b93b813672a91bdf8501e7`. Preparazione non pubblicante riuscita; il job **Protected release and production feed update** risulta **skipped**. [Artefatto candidato 17337115419](https://github.com/jeckodevelopment/jd_learn/actions/runs/50555115460/artifacts/17337115419).

| Criterio | Evidenza verificata |
| --- | --- |
| DOC-10/criterion_01 | Le note della candidata e il changelog sono della stessa versione. Verificata la voce «Prima versione stabile di JD Learn» sia in `CHANGELOG.md` del commit sorgente sia nel changelog nativo XML della 1.0.0; il validatore del workflow ha superato il confronto delle note. |
| DOC-10/criterion_02 | La bozza controllata dello stesso commit dichiara Joomla 6.x/PHP 8.3+ come matrice da convalidare, il limite delle API di sviluppo, le dipendenze operative, le funzionalità fuori perimetro e l'assenza di rollback automatico. Non dichiara supporti o compatibilità non provati. |
| DOC-10/criterion_03 | Scaricato ed estratto il wrapper; SHA-256 dello ZIP interno `pkg_jlms-1.0.0.zip`: `d382b4d38dc2b24a9a58a74e540f4978ddef1f3f1fb41e9373aad05c492f04bf`, identico a checksum, feed e record candidato. Nome, commit e versione corrispondono. Joomla 6.2.2 Atum sul clone di prova pulito: nessun JD Learn in Extensions → Manage prima del test; System → Install → Extensions → Upload Package File dello stesso ZIP, messaggio «Installation of the package was successful». In Extensions → Manage 13 voci JD Learn (package + 12 estensioni), tutte 1.0.0; Components → JD Learn → Dashboard apre correttamente. |
| DOC-10/criterion_04 | Scaricati e controllati, dallo stesso artefatto, feed, changelog nativo, bundle documentale con 39 file inclusi manuali installabili IT/EN, ZIP e record candidato: tutti i digest dei file distribuiti corrispondono al record; integrità ZIP interna verificata. |

Accettazione limitata ai quattro criteri documentali DOC-10. Nessun aggiornamento dal feed pubblico, pubblicazione, autorizzazione della stabile, upgrade su dati esistenti o ripristino dedotto da questa installazione pulita. Il record di build resta `candidate_not_approved` / `manual_joomla_acceptance=not_asserted`; qui si registra l'osservazione manuale separata. In Joomla configurazione Send Mail impostata e salvata su No prima dell'installazione; nessuna mail generata.
