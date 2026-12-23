# SECDEV-04 e SECDEV-05 — riconciliazione implementativa 1.0.0

PR #1339, candidata 0.74.1-dev. La revisione riguarda i confini software distribuiti, non un test di penetrazione o l'accettazione dell'installazione reale. La CI completa deve confermare il candidato.

## SECDEV-04 — identità, autorizzazioni e richieste

| Criterio | Evidenza software |
| --- | --- |
| 01 | Contratti HTTP-01–06 e matrice ACL-DET-04: allowlist di controller/task, oggetti, permessi, asset e prove associate. |
| 02 | Identità/sessione nativa e livelli Joomla; CourseEditorAccess ricarica identità e diritti e nega account bloccati, con regressioni editor e apprendimento. |
| 03 | Matrice ACL-DET-04 e gate HTTP: 242 probe negativi documentati, impronta delle tabelle invariata dopo dinieghi, controlli per parent/owner, lock/revisioni e prove di replay nelle suite Learning, roster, quiz e video. |
| 04 | Gate POST/token distinto dalla verifica corrente dell'attore e dello scope; test editor nativi e HTTP. |
| 05 | Dieci Extension e quattro task Scheduler: handler limitati a routine specifiche e batch bounded, senza sostituzione di identità o assegnazione di gruppi. Nuovo gate su chiamate esplicite di elevazione nelle Extension. Non dimostra assenza di elevazione indiretta da estensioni esterne. |

## SECDEV-05 — file e chiamate esterne

| Criterio | Evidenza software |
| --- | --- |
| 01 | Threat model SEC-P1, gate dei sink PHP, policy materiali/video, contratti provider e prove Joomla. |
| 02 | MaterialFilePolicy verifica MIME, estensioni e archivi senza estrazione; ProtectedMaterialStorage genera chiavi casuali, rifiuta radici pubbliche configurate e protegge blob managed; ProtectedVideoStorage richiede root privata, verifica digest e non ricade nello storage pubblico. Scanner obbligatorio configurabile e prove negative MAT/HTML5. |
| 03 | Cloudflare Stream usa l'endpoint HTTPS fisso con TLS del trasporto Joomla, redirect disabilitati e timeout 1–10 secondi. Nessun retry automatico server; retry/rinnovo esplicito del client riattraversa autorizzazione e limiti. Nuova verifica canonica prima di segreti/rete. |
| 04 | L'inventario SEC-P1 delimita il trasporto HTTP remoto distribuito e ffprobe locale; input di authoring normalizzato in ID, mai URL server arbitrario. YouTube/Vimeo usano SDK browser. |
| 05 | Errori provider, protezione Stream/origini/token e storage privato non consentono ripiego pubblico; player e servizi mantengono lo storico senza conferire accesso nuovo. Prove Cloudflare, HTML5 e video. |

Gli URL riconosciuti in authoring vengono normalizzati, mentre la frontiera API accetta soltanto l'identificativo canonico persistito. I test verificano che riferimenti non canonici non provochino né chiamate HTTP né risoluzione di credenziali.

## Accettazione separata

AC-113 e AC-114: collaudo con gruppi e ruoli reali, revoca in sessione, token privo di permesso, upload oltre limite e non ammessi, scanner effettivo, radici storage, alias/proxy, provider reale con errori e retry, verifica di assenza di accesso pubblico. Revisione indipendente e SEC-P5 restano separati. Nessun esito manuale o nuova certificazione attribuito.

## Collaudo SECDEV-05 — 23 dicembre 2026

[Verbale .83 su tst](QA_EVIDENCE_2026-12-23_SECDEV05_TST_083.md): AC-114 superato cumulativamente 5/5 dopo correzione #2259. Gate indipendenti e ambiente di destinazione non attestati.
