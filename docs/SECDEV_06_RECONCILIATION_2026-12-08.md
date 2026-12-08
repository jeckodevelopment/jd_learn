# SECDEV-06 — segreti e dati, chiusura implementativa 1.0.0

Base: main #1341, CI [48156163392](https://github.com/jeckodevelopment/jd_learn/actions/runs/48156163392) verde. Il nuovo candidato 0.74.2-dev deve superare la matrice completa.

| Criterio | Evidenza software |
| --- | --- |
| 01 | Resolver ristretto, filtro Joomla nativo prima della persistenza, log minimizzati, export a whitelist, scansione package. |
| 02 | Risoluzione a richiesta, rotazione e rimozione sulla stessa istanza, riferimenti non scalari/letterali/arbitrari negati, DTO senza credenziali amministrative, storage managed con chiave da configurazione Joomla separata dal DB, gate sorgenti e ZIP. |
| 03 | OpenSSL AES-256-GCM/HKDF, nonce casuale, digest, prova HTTP di rifiuto ciphertext manomesso; `random_bytes`, HMAC, `hash_equals`; suite no-store, isolamento per sessione e risposte quiz non anticipate. |
| 04 | Nessun campo password considerato cifratura; documentazione distingue storage managed cifrato da storage esterno e MP4 in chiaro in root privata. |

## Difetti corretti

Il precedente campo `api_token_ref` usava il filtro Joomla generico string; la configurazione avrebbe potuto memorizzare un valore letterale anche se poi rifiutato dal provider. Il filtro nativo ora blocca input non conforme prima della persistenza; usa un messaggio costante, senza eco del valore. L'adapter legacy accettava qualunque nome `ENV:`, ora usa lo stesso resolver ristretto. I due contratti mantengono le rispettive sintassi `ENV:` e `env:`. Nessun segreto reale usato in CI.

## Limiti e accettazione

AC-115 non eseguito: ispezione e rotazione con provider, Joomla, proxy, log e backup effettivi. La CI verifica la form nativa installata e le richieste con trasporto simulato; non dimostra l'assenza di log/debug esterni o la sicurezza di ogni configurazione. Valori reali erroneamente salvati prima della PATCH devono essere sostituiti e ruotati e le copie esaminate; nessuna cancellazione automatica di configurazioni o backup. Per lo storage gestito conservare il secret Joomla protetto e distinto dalle copie DB; la cifratura esterna dipende dall'hosting. Non si aggiunge una rotazione automatica della chiave storage né una certificazione ASVS. Gli export avanzati fuori scope non sono inclusi. Il token di playback temporaneo è intenzionalmente visibile al discente autorizzato.

Sviluppo documentato candidato 90,77% (762/833 criteri implementati con evidenze, 5 lacune, 66 non verificabili); collaudo manuale 4,27% invariato. PATCH compatibile, nessuna migrazione schema.
