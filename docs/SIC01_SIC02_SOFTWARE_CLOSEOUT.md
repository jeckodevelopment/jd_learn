# SIC-01 e SIC-02 — chiusura software 1.0.0

Candidata 0.70.7-dev, PR #1263. Questo è il perimetro implementativo, non una certificazione ASVS, un penetration test indipendente o l'accettazione dell'hosting.

| Criterio | Evidenza software | Verifica residua |
| --- | --- | --- |
| SIC-01 autenticazione e guardie | identità/ACL Joomla; POST/CSRF; [inventario SEC-P1](SEC_P1_THREAT_MODEL_1.0.0.md) | AC-02/49/95 su ruoli reali |
| SIC-01 oggetto e input | [120 task e 242 probe](HTTP_CORE_CONTRACTS_1.0.0.md), [suite negative SEC-P5](SEC_P5_RISK_REVIEW_1.0.0.md), regressioni su ID canonici e GET/HEAD/Range di materiali | matrice completa ruolo × oggetto, review indipendente e pen test della release candidata |
| SIC-02 upload e consegna | [policy materiali](MATERIALS.md), controlli MIME/dimensione, archivio non estratto, link/file speciali respinti, hash prima di cifratura, ACL e stato asset | AC-67/95 su hosting effettivo |
| SIC-02 isolamento | storage managed cifrato/guardato, root esterna non pubblica, video in root privata, scanner obbligatorio fail-closed, regressioni HTTP e ClamAV | regole webserver, file legacy, scanner reale e definizioni aggiornate |

Le cinque suite negative SEC-P5, la review SEC-P1 e i 242 probe HTTP costituiscono evidenze di perimetro software, non dimostrano l'assenza di vulnerabilità o ogni combinazione di ruoli. L'importazione eseguibile di pacchetti futuri non viene introdotta. Gli ZIP sono materiali passivi scaricabili, mai estratti dal componente. Non si modificano i gate SEC-P2–SEC-P5 e non si promuove il go/no-go. Collaudo nel [testbook](QA_TESTBOOK.md).
