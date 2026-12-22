# ACL-DET-02 — accettazione cumulativa

22 dicembre 2026. Perimetro 1.0.0, AC-53. Esito Superata per i quattro criteri.

## Accesso e credenziali

I verbali [autore delegato](QA_EVIDENCE_0.74.69_2026-12-18_NATIVE_LEARNER_FRONTEND_LOCALE.md), [riferimento provider](QA_EVIDENCE_0.74.69_2026-12-18_YYD_NATIVE_LOT13.md), [log](QA_EVIDENCE_0.74.69_2026-12-18_YYD_NATIVE_LOT14.md) e [controllo del riferimento inesistente](QA_EVIDENCE_0.74.69_2026-12-18_KX_NATIVE_LOT03.md) documentano accesso amministrativo delegato senza lettura delle credenziali e consultazioni senza il marcatore sintetico. Nessun segreto reale era configurato in tali prove.

## Diniego diretto

[PR #2243](https://github.com/jeckodevelopment/jd_learn/pull/2243), [CI 51169387596](https://github.com/jeckodevelopment/jd_learn/actions/runs/51169387596), Joomla 6.2.1 su MySQL 8.4 e MariaDB 10.6. Un autore delegato autenticato riceve 403 su GET e POST per sostituire o rimuovere la credenziale, anche con token CSRF valido. Il marcatore sintetico inviato non compare nella risposta.

## Conservazione e consultazione

Il [test Joomla Cloudflare](../tests/joomla-cloudflare.php) verifica il rifiuto di segreti letterali nel form dei riferimenti, la conservazione cifrata del token sintetico, la rotazione e la rimozione. I precedenti controlli di diagnostica e registro coprono la consultazione senza esposizione. Nessuna richiesta a Cloudflare è stata effettuata per questo collaudo.
