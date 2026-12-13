# Riconciliazione asse implementativo — 13 dicembre 2026

Baseline sorgente `f1f2a80b004bb8b1fbda0296a7487d8159e81b51` (aggiornamento dei verbali QA #1537 preservato); nessuna modifica al runtime, alla versione, ai gate di rilascio o agli esiti del collaudo.

## Decisioni sui due criteri software

- EDGE-04/criterion_01: implementato, sulla base del verbale QA-PATH-07440-EDGE04-FULL e delle regressioni già integrate. La issue #1480 è chiusa.
- MAIL-11/campaign: implementato nel perimetro software; sorgenti, vincoli SQL, controllo accessi/consenso, deduplicazione e regressioni puntuali sono registrati nel ledger. La prova integrale Joomla/SMTP non è dichiarata superata.

## Confine di accettazione

I seguenti 22 criteri mantengono lo stato di audit (`missing` o `unverifiable`), i riferimenti e gli obblighi di collaudo. Solo il denominatore dello sviluppo software cambia. I criteri non classificati esplicitamente restano software; il calcolo rifiuta gate privi di motivazione/evidenza o criteri non esaminati.

| Requisito/criterio | Stato conservato | Motivazione |
| --- | --- | --- |
| LES-02/arbitrary_embeds | unverifiable | Contesti di editor ed estensioni Joomla aggiuntive e configurazioni installate, oltre ai filtri del software distribuito. |
| LES-02/external_credentials | unverifiable | Contesti di editor ed estensioni Joomla aggiuntive e configurazioni installate, oltre ai filtri del software distribuito. |
| LES-03/public_storage | unverifiable | Verifica di alias, proxy, accessi diretti e configurazioni reali di hosting. |
| LES-04/capacity_policy | unverifiable | Validazione operativa di capacità storage/CDN su infrastruttura reale. |
| VID-01/provider_parity | unverifiable | Capacità delle sorgenti e controlli dei quattro provider reali, oltre alle fixture. |
| VID-02/previews_provider | unverifiable | Anteprima e diagnostica con sorgenti, browser e configurazioni effettivi. |
| VID-03/browser_matrix | unverifiable | Matrice reale di browser e dispositivi con decodifica media. |
| VID-04/credential_leaks | unverifiable | Scansione di browser, cache, log, risorse correlate e consenso in ambienti reali. |
| VID-04/remote_posters | unverifiable | Scansione di browser, cache, log, risorse correlate e consenso in ambienti reali. |
| VID-05/token_expiry | unverifiable | Misura del residuo di validità del token Cloudflare reale dopo revoca. |
| VID-06/error_messages | unverifiable | Risposte live dei provider, rete e CMP effettiva. |
| VID-06/cmp_integration | unverifiable | Risposte live dei provider, rete e CMP effettiva. |
| VID-07/operational_setup | unverifiable | Validazione di permessi e credenziali tecniche di account provider reali. |
| CERT-07/failure_replay | unverifiable | Esito del trasporto SMTP e comportamento dopo esiti incerti; nessuna garanzia exactly-once sul trasporto. |
| REL-01/criterion_01 | missing | Esecuzione, copertura e registrazione del collaudo obbligatorio della candidata. |
| REL-01/criterion_02 | missing | Esecuzione, copertura e registrazione del collaudo obbligatorio della candidata. |
| REL-01/criterion_03 | unverifiable | Esecuzione, copertura e registrazione del collaudo obbligatorio della candidata. |
| REL-01/criterion_06 | unverifiable | Esecuzione, copertura e registrazione del collaudo obbligatorio della candidata. |
| REL-02/criterion_01 | missing | Esecuzione delle prove non funzionali e accettazione della candidata su ambienti effettivi. |
| REL-02/criterion_02 | missing | Esecuzione delle prove non funzionali e accettazione della candidata su ambienti effettivi. |
| REL-02/criterion_04 | unverifiable | Esecuzione delle prove non funzionali e accettazione della candidata su ambienti effettivi. |
| REL-03/criterion_01 | missing | Consegna pubblica e approvata della release stabile, separata dalla preparazione software. |

## Esito calcolato

- Sviluppo software: 100.00% (811/811 criteri; 234 requisiti).
- Audit complessivo storico a pari peso per requisito: 97.33%.
- Gate pendenti: 22 (17 non verificabili, 5 mancanti).
- Collaudo Joomla: 52.56% con esito registrato, 16.24% superato integralmente. Invariato.

Il 100% non equivale a zero bug, accettazione della candidata o autorizzazione alla pubblicazione. Le issue di stabilizzazione e i collaudi restano aperti secondo gli esiti effettivi.
