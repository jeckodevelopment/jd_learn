# JOO-02 — Matrice template e viewport

22 dicembre 2026. **Esito parziale** per l'accettazione integrale.

## Prove eseguite

La [CI della PR #2246](https://github.com/jeckodevelopment/jd_learn/actions/runs/51181706410) è verde. Su Joomla isolato, Chromium ha misurato catalogo corsi, categorie, percorsi, docenti e scheda corso a 320, 768 e 1280 px, con Cassiopeia e template indipendente. Tutte le 30 combinazioni hanno superato il controllo di larghezza della vista e del documento.

Il test esistente verifica inoltre override nativi di catalogo e corso, CSS circoscritto, stile essenziale, focus e contrasto del controllo principale. Il [verbale del 19 dicembre](QA_EVIDENCE_2026-12-19_SUZ_LOCAL_ESSENTIAL_VIMEO.md) registra prove manuali su otto viste, tastiera e aula con template indipendente.

Build 0.74.81-dev, commit `f0305ebf575d4bf4c8605b21d43d016549d90427`, [artefatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51181706410/artifacts/17598823050).

## Residui

Il gate FE-12 richiede verifiche manuali di zoom reale 200%, lettore di schermo e accessibilità estesa, con lingue e ruoli pertinenti. La matrice automatica non certifica tali verifiche o ogni template di terze parti. JOO-02 resta parziale.


**Aggiornamento 24/12:** completata l'accettazione cumulativa JOO-02 AC-21/32/34 con i riscontri reali Safari/macOS e iPhone del [verbale finale](QA_EVIDENCE_2026-12-24_FRONTEND_REAL_DEVICES.md), che integra le evidenze di override e upgrade nativi. FE-12 complessivo e WCAG restano distinti.
