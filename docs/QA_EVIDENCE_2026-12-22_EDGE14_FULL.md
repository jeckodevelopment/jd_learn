# EDGE-14 — accettazione cumulativa

22 dicembre 2026. Perimetro 1.0.0, AC-84. Esito Superata per i sei criteri.

## Riferimenti mancanti

[PR #2243](https://github.com/jeckodevelopment/jd_learn/pull/2243), [CI 51169387596](https://github.com/jeckodevelopment/jd_learn/actions/runs/51169387596), Joomla 6.2.1 su MySQL 8.4 e MariaDB 10.6. Su un corso pubblicato sintetico sono stati simulati categoria, livello catalogo, livello contenuti e livello categoria inesistenti. Il controllo della chiave esterna è stato sospeso sulla sola connessione di test per introdurre l'orfano e immediatamente ripristinato. Catalogo, accesso diretto e proiezione aula negati, scelta categoria assente, diagnostica segnala il riferimento invalido. Ripristinando ogni riferimento tornano accesso e stato diagnostico iniziali.

## Altri criteri

- Ritiro e riassegnazione categorie, nessun ripiego implicito a Public, verificati nei [verbali precedenti](QA_EVIDENCE_0.74.69_2026-12-19_BQN_DEPENDENCIES.md) e nel [collaudo upgrade](QA_EVIDENCE_2026-12-20_EDGE14_NATIVE_UPGRADES.md).
- Provider disabilitato senza credito implicito e recupero dei riferimenti verificati nel verbale upgrade e nelle prove Joomla native del [ciclo provider](../tests/joomla-provider-lifecycle.php).
- Modello attestato e snapshot storico verificati nei [verbali nativi](QA_EVIDENCE_0.74.69_2026-12-18_YYD_NATIVE_LOT18.md).
- Aggiornamento con template email, ACL, override e identificativi conservati: [upgrade nativo](QA_EVIDENCE_2026-12-20_EDGE14_NATIVE_UPGRADES.md).

Le prove manuali pregresse e i test automatici isolati sono distinti. Nessuna modifica al sito di destinazione per introdurre riferimenti corrotti.
