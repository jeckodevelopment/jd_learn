# REL-01/02 — Dossier della candidata

Un comando offline raccoglie prove già ottenute per la candidata. Non
esegue prove, non produce un via libera e non pubblica alcun file.

## Prima di compilare

Prendere l'evidenza DOC-10 (`RELEASE_CANDIDATE_EVIDENCE.json`) dalla preparazione
senza pubblicazione. Estrarre dallo ZIP GitHub il pacchetto Joomla
`pkg_jlms-X.Y.Z.zip`. Conservarli senza alterazioni. Rendere disponibile nel
checkout il commit preciso della candidata: il comando legge da quel commit la
matrice dei requisiti, non dal ramo corrente. Il digest dello ZIP deve coincidere
con quello del record DOC-10.

Usare come punto di partenza il [registro vuoto](REL_01_02_REVIEW_TEMPLATE.json).
Registrare in `candidate_evidence_sha256` il SHA-256 dei byte esatti del JSON
DOC-10. Conservare il registro compilato e i rapporti in uno spazio riservato:
non versionare dati d'allievi, credenziali, richieste HTTP complete o log grezzi.

## REL-01: scenari e anomalie

In `cases` registrare per ogni caso effettivamente previsto per la candidata:
`requirement`, `scenario` (ID nella colonna «Scenari previsti»), `method`
(`manual` o `automated`), `outcome` ed `evidence` (riferimento al testbook o al
rapporto archiviato, da cui si ricavano build, data, ambiente e risultato).
Gli esiti sono `passed`, `failed`, `blocked`, `not_run`. Per `failed` indicare
`anomaly` nella lista di anomalie. Un caso bloccato richiede un riscontro
del blocco. Un caso `not_run` non va spacciato per assente o superato.

Avviare il registro con i casi obbligatori selezionati nel testbook, includendo i
controlli per opzioni disabilitate; non omettere un caso difficile. Serve almeno
un caso superato per requisito, ma un altro caso obbligatorio fallito, bloccato
o marcato non eseguito rimane esplicito, anche se il primo è verde. La selezione
completa dei casi resta responsabilità del revisore. I requisiti di fase 2 sono
esclusi; sulle righe miste scegliere soltanto il sottoinsieme del
[perimetro 1.0.0](RELEASE_SCOPE_MATRIX.md) e motivarlo nel rapporto di verifica.

In `anomalies` registrare `id`, `severity` (`critical`, `major`, `minor`,
`info`), `state` (`open`, `fixed`, `deferred`), `reproduction`, `decision`,
`evidence`; per `fixed` serve `retest`. Le anomalie gravi non diventano
accettabili segnandole come differite. Dopo una correzione, conservare il
rapporto della candidata precedente e aggiornare lo scenario effettivamente
rieseguito sulla nuova candidata.

## REL-02: CI e prove non funzionali

La CI esistente è una fonte di evidenza. Facoltativamente importare gli export
GitHub, con provenienza verificata da chi prepara il
dossier. Per `verification` usare il normale workflow «JD Learn verification»
eseguito sul commit della candidata con matrice full; per `requirements` usare
«Requirements CSV integrity» sullo stesso commit. Non riusare i job verdi di
una PR: possono avere testato un merge di prova o sorgente diversi.

In un file JSON con chiavi `verification` e `requirements` usare, per ciascuna,
`run` = oggetto restituito da `GET /repos/jeckodevelopment/jd_learn/actions/runs/{id}`,
`jobs` = oggetto `total_count/jobs` restituito da
`GET /repos/jeckodevelopment/jd_learn/actions/runs/{id}/attempts/{attempt}/jobs?per_page=100`.
Se il risultato fosse paginato consolidare tutte le pagine dello stesso
tentativo. Verificare in GitHub la provenienza dei file prima di importarli;
l'assemblatore controlla workflow, commit, run, tentativo e job attesi ma non ne
autentica l'origine. Un job saltato/non concluso non assume un esito positivo.

In `checks` registrare singolarmente verifica del perimetro e opzioni
disattivate, accessibilità automatica e manuale, unicità degli ID DOM,
sicurezza su ruoli e oggetti, aggiornamento con dati, ripristino,
YouTube, Vimeo, Cloudflare Stream e HTML5. Usare evidenze effettive,
non fixture di test come sostituto di prove con browser, ruoli e provider reali.

Il [rapporto PERF-10](PERF09_10_FRONTEND_BENCHMARK_1.0.0.md) è facoltativo come
input: senza misure il dossier resta incompleto. Importarlo solo **dopo** la
campagna concordata, nella quale si usano i dati e l'infrastruttura autorizzati.
Il comando non avvia il benchmark e non è chiamato dalla pipeline di rilascio
o da quella ordinaria; la CI normale esercita solo fixture locali sintetiche.

## Generazione e lettura

```sh
python3 tools/rel_candidate_dossier.py --candidate RELEASE_CANDIDATE_EVIDENCE.json \
  --package pkg_jlms-1.0.0.zip --review registro.json --ci export-ci.json \
  --performance perf10.json > dossier.json
```

Gli input `--ci` e `--performance` si possono omettere per ottenere un dossier
preliminare. Esiti: 0 = completo **da riesaminare**, 1 = input non valido o
della build sbagliata, 2 = problemi segnalati, 3 = incompleto, 4 = dati sintetici.
Lo strumento non scrive nella matrice requisiti, non modifica la pipeline e
non attribuisce accettazione manuale o autorizzazione alla pubblicazione.
