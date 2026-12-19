# MAIL-01: accettazione Joomla dei modelli email nativi

19 dicembre 2026, 22:19–22:37 UTC. Joomla 6.2.2 Atum con pacchetto ufficiale it-IT 6.2.2.1, solo clone temporaneo e dati sintetici. Installazione nativa della [candidata 0.74.69-dev, artefatto 17333365815](https://github.com/jeckodevelopment/jd_learn/actions/runs/50545373364/artifacts/17333365815), ZIP interno SHA-256 `0e837d9cff0ddd1b7aaf10c02b111bb7bbc63b8f87b98d2d5c68bc90ce7e5119`; aggiornamento senza disinstallare a **1.0.1 esclusivamente di prova**, preparata localmente dal [commit 553d02783be78bf9f222384cdddabb910e321bf8](https://github.com/jeckodevelopment/jd_learn/commit/553d02783be78bf9f222384cdddabb910e321bf8), ZIP SHA-256 `5448226614faae89a72388b7aa0f1e49e78388dc77a43749b9b0c73d556d16f6`. Confronto ricorsivo dei 635 file figli rispetto al pacchetto CI: identici eccetto versioni nei 13 manifest e versione dell’asset nel Web Asset Manager. Nessun rilascio o pubblicazione di un pacchetto stabile.

## Esito integrale MAIL-01

**QA-U87-20261219-MAIL01-NATIVE-FULL · Superata per il perimetro 1.0.0.** I due criteri canonici sono verificati da installazione, modifica e riapertura di form nativi, non inferiti dalla CI.

| Criterio | Evidenza Joomla |
| --- | --- |
| `native_templates` | System → Mail Templates: 17 modelli JD Learn, azioni EN e IT per ciascuno (17 + 17) dopo l’aggiornamento. Course updated mostra «Course update: {COURSE_TITLE}» in EN e «Aggiornamento del corso: {COURSE_TITLE}» in IT, confermando #1724. L’inventario precedente dei 34 form e 102 parti resta nel registro storico. |
| `custom_upgrade` | Con Both e Per Template Mail Settings Yes, personalizzati in modo indipendente oggetto, testo, HTML e opzione Mail Template Layout per EN e IT di course.updated, poi riaperti e confrontati prima/dopo. Upgrade in-place nativo riuscito; re-installazione del medesimo ZIP riuscita e secondo confronto stretto identico al primo. Il [verbale #2130](QA_EVIDENCE_2026-12-19_SUZ_CORE06_NATIVE_UPGRADE.md#native-mail-templates-bilingual) verifica i default e altri sei campi personalizzati dei modelli certificate.available/course.completed su Joomla, incluse riapertura per lingua e reset nativo. |

### Cosa è cambiato e cosa è rimasto identico

In oggetto e corpo semplice, soltanto `{NAME}` → `{USER_FULLNAME}`, `{COURSE}` → `{COURSE_TITLE}`, `{SITENAME}` → `{SITE_NAME}`. In HTML, soltanto le tre forme corrispondenti con suffisso `_HTML`. Il riferimento canonico già presente accanto a quello legacy è rimasto (anche quando la normalizzazione crea due occorrenze canoniche). `{CUSTOM}` e `{NAME_SUFFIX}`, testo, accenti, punteggiatura, markup EN `<strong>` e IT `<em>`, e i due layout opposti (Disabled EN / Enabled IT) sono rimasti invariati. Al secondo passaggio non vi è stata alcuna ulteriore sostituzione. Prova Joomla specifica sui modelli indicati, affiancata alla regressione DB dei modelli registrati e alle prove precedenti; non viene dichiarata la modifica manuale di tutti i 34 form.

### Perimetro escluso

Il Testbook alla sezione MAIL-01/02/03 separa personalizzazione e upgrade (MAIL-01) da eventi, invii e consegna SMTP (MAIL-02, trasporto anche in CORE-18). Send Mail è stato mantenuto No, notifiche corso tutte No, coda vuota e attività email Disabled/Never. Non eseguiti invii, accodamenti, prove di trasporto o installazioni pubbliche. Nessuna promozione oltre MAIL-01.
