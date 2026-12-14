# CFG-02 — collaudo dei vincoli assegnati e degli snapshot dopo aggiornamento

14 dicembre 2026. Joomla 6.2.2, candidata JD Learn 0.74.52-dev. I quattro riscontri sono su due ambienti Joomla isolati con dati sintetici: browser per assegnazioni, quiz e modifica globale, clone nativo con CLI per aggiornamento reale. Mail disabilitata. Perimetro AC-48/71.

## Vincoli didattici della versione assegnata

- Il discente già completato sulla V1 conserva l'unica lezione e 100% dopo la pubblicazione V2, mentre la nuova iscrizione entra a 0% con entrambe le lezioni V2.
- Sulla V3 rimangono le regole 80%, due tentativi e 720 secondi e la risposta corretta della revisione originaria. La V4 usa 90%, un tentativo e 180 secondi più la revisione nuova della domanda. La pubblicazione non riallinea l'iscritto storico alla nuova regola.
- La pubblicazione V6 lascia la V5 storica a 100% con il quiz e l'attestato originali, senza la lezione aggiunta alla V6. La scheda editoriale corrente e l'aula assegnata sono distinte.

Riscontri puntuali già registrati nel [verbale assegnazione](QA_EVIDENCE_0.74.52_2026-12-14_VERSIONS.md), nel [verbale snapshot](QA_EVIDENCE_0.74.52_2026-12-14_SNAPSHOTS.md) e nel [verbale di recupero](QA_EVIDENCE_0.74.52_2026-12-14_RECOVERY_CHECKOUT.md).

## Snapshot dopo modifica globale e rigenerazione

Su Joomla con attestato V5 già emesso, cambiato e verificato il titolo globale del modello. Il documento scaricato conserva titolo, codice, intestazione originale e SHA-256. **Regenerate certificate PDF** con motivazione e conferma ricrea lo stesso documento, con lo stesso hash e dati; l'evento amministrativo è visibile. Ripristinato il titolo globale.

Riscontri puntuali nel [verbale snapshot](QA_EVIDENCE_0.74.52_2026-12-14_SNAPSHOTS.md) e nel [verbale di rigenerazione](QA_EVIDENCE_0.74.52_2026-12-14_LIFECYCLE_PDF.md).

## Aggiornamento reale del pacchetto con storico popolato

1. Clonata una seconda installazione Joomla 6.2.2 con JD Learn **0.74.47-dev**, dati sintetici preesistenti e PHP/MariaDB di laboratorio. Nessuna disinstallazione; archivio PDF appartenente al clone, non all'ambiente di origine.
2. Acquisita un'impronta per tabella sulle righe intere in ordine stabile: **7 versioni didattiche, 16 iscrizioni, 15 progressi lezione, 3 tentativi conclusi per scadenza con 3 domande e 3 risposte, 12 attestati e 12 snapshot documento**. Due documenti pronti sono stati aperti attraverso lo storage nativo e verificati come PDF integri; gli altri erano in attesa di generazione.
3. Verificato SHA-256 del pacchetto [0.74.52-dev distribuito da Actions](https://github.com/jeckodevelopment/jd_learn/actions/runs/49187020045/artifacts/16706218570): `aaf1bbcd66483e437c2aabb458f942d5ebaa6d52af64dc7e2b0daa966c59b26b`. Eseguito il comando nativo Joomla CLI **extension:install** con quel pacchetto. Joomla conferma il successo e il manifesto passa da **0.74.47** a **0.74.52**.
4. Rieseguite le stesse letture: riepiloghi prima/dopo identici byte per byte, SHA-256 del riepilogo `197edea9ffd53b90419c48ed38e22d7e484e3267be5a8b90b70f29906e5f4383`. Entrambi i PDF sono rimasti leggibili con gli SHA-256 originari `18103fbe7534847dacb776d3aa8d683fa61fbe90bc2d049fecee09b301bc0bcf` e `162e20f66b5e022ca4275ae043de7645f9c36ccdecb7baafb635226777096c3a`.

**Esito:** superata CFG-02 nel perimetro 1.0.0: assegnazione congelata e conservazione di tentativi e attestati dopo cambi globali e upgrade nativo. Il collaudo riguarda questo aggiornamento in laboratorio; non attesta un aggiornamento dal feed pubblico, un ripristino da backup di hosting o la compatibilità con integrazioni esterne.
