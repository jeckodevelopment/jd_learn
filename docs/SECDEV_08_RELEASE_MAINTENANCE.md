# SECDEV-08 — rilascio e manutenzione (AC-117)

## Perimetro implementativo

- Build deterministica e controllo ricorsivo del pacchetto: tools/build.py, SEC-P2, manifest e checksum.
- Preparazione stabile: tests/release-workflow.py verifica pacchetto, feed HTTPS, changelog e identità della candidata; la stessa sorgente e data devono produrre gli stessi byte.
- Installazione e upgrade: il workflow CI installa il package della precedente revisione, crea dati e configurazioni, aggiorna al candidato e verifica la persistenza. Le prove retained e gli override verificano anche un secondo aggiornamento.
- Recupero: la CI esegue un dump e ripristino effettivo del database disposable, manomette dati controllati e recupera PDF e logo storici; seguire docs/JOO_INSTALL_RECOVERY_PERFORMANCE.md per ripristino coerente su un clone isolato.
- Retest: docs/CI_POLICY.md impone nuove verifiche dopo modifiche sensibili, con matrice completa per le riconciliazioni; gli esiti devono riferirsi al candidato esatto.
- Nessuna approvazione implicita: tools/release_candidate_evidence.py registra candidate_not_approved e not_asserted; tools/sec_p5_release_approval.py richiede approvazione protetta vincolata al candidato. IMP-10 resta il gate finale.

## Collaudo manuale Joomla — eseguito sulla candidata .82

AC-117: su un clone isolato con invii/provider reali disabilitati, registrare commit, versione Joomla/PHP/database e checksum del package. Installare da zero; ripetere su un sito con corsi, iscrizioni, progressi, quiz, attestati, template mail, override e configurazioni esistenti. Verificare che dati e permessi restino coerenti dopo l'upgrade. Creare un backup coerente di DB, file, storage privato, configurazione e chiavi; simulare un guasto esclusivamente sul clone, ripristinare insieme e verificare accessi, documenti e code. Verificare rilevamento HTTPS, integrità e compatibilità del feed sul target autorizzato; non pubblicare durante questa PR.

Registrare ogni caso con data, ambiente, risultato osservato e riferimenti redatti nel testbook. In caso di modifica sensibile ripetere i casi interessati; non riutilizzare esiti di candidate diverse. Il superamento della CI non è collaudo manuale, non autorizza la pubblicazione e non dimostra l'effettiva disponibilità del feed produttivo. Nessuna firma aggiuntiva è richiesta dal criterio AC-117, che richiede checksum e HTTPS; non introdurre una firma proprietaria.

**Esito 23/12/2026:** [Verbale AC-117](QA_EVIDENCE_2026-12-23_SECDEV08_TST_082_RECOVERY.md) Superata 5/5, nuova installazione, aggiornamento, rifiuto e ripristino reale stessa candidata su clone isolato; feed staging HTTPS testato su tst. Non è restore specifico dell'hosting, né autorizzazione alla pubblicazione. IMP-10 resta il gate finale.
