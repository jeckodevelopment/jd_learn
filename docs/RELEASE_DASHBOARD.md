# Riepilogo progetto/release JD Learn 1.0.0

Generato da `tools/functional_audit.py --sync`; verificato da `--check`. Fonte: `docs/FUNCTIONAL_CRITERIA_1.0.0.json` e `docs/REQUIREMENTS_STATUS.csv`. Il JSON `docs/REQUIREMENTS_RECONCILIATION.json` espone gli stessi indicatori al dashboard di progetto.

## Sviluppo documentato (minimo confermato)

**96.98%** — media a peso uguale della quota di criteri `implemented` documentati per ciascun requisito in scope (234 requisiti).
Il registro contiene 808 criteri implementati con evidenza, 5 lacune accertate, 20 non verificabili e 0 non ancora esaminati. I criteri non verificabili/non esaminati non entrano nel numeratore: il valore è un minimo supportato dalle evidenze, non una stima del codice che potrebbe esistere senza riscontro.

La percentuale funzionale globale rigorosa resta **non determinabile** finché i criteri non verificabili non vengono risolti.

## Avanzamento per macroarea

| Macroarea | Peso | Sviluppo comprovato | Collaudo avviato | Accettati | Lacune | Non verificabili |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Catalogo, frontend e navigazione | 18.38% | 100.00% | 51.16% | 11.63% | 0 | 0 |
| Corsi, versioni e pubblicazione | 8.55% | 100.00% | 55.00% | 15.00% | 0 | 0 |
| Iscrizioni, lezioni e progressi | 8.12% | 92.11% | 57.89% | 21.05% | 0 | 4 |
| Provider e fruizione video | 7.69% | 85.00% | 11.11% | 5.56% | 0 | 10 |
| Materiali, quiz e attestati | 7.26% | 97.06% | 58.82% | 0.00% | 0 | 1 |
| Email e notifiche | 5.56% | 96.15% | 15.38% | 0.00% | 0 | 1 |
| Joomla, ACL e configurazione | 16.24% | 100.00% | 39.47% | 0.00% | 0 | 0 |
| Privacy, sicurezza e compatibilità | 21.79% | 99.78% | 11.76% | 1.96% | 0 | 1 |
| Packaging, documentazione e reporting | 6.41% | 88.33% | 13.33% | 0.00% | 5 | 3 |

I pesi derivano dal numero di requisiti in scope, senza doppio conteggio. Il delta per macroarea richiede una baseline storica calcolata con la stessa metodologia; le vecchie stime non sono confrontabili.

## Collaudo manuale Joomla

**34.62%** — requisiti con almeno un esito registrato (81/234). È copertura per requisito, non percentuale di casi di test superati.
- Parziale / avviato: **67**
- Superato integralmente: **14** (5.98% del perimetro)
- Fallito: **0**
- Non eseguito: **153**

La verifica automatica CI è un asse separato e non modifica il dato di accettazione Joomla. Un esito parziale conta come collaudo avviato; un esito fallito conta nella copertura perché è stato eseguito, ma resta distinto dai superati.
