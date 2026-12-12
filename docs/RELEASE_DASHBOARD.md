# Riepilogo progetto/release JD Learn 1.0.0

Generato da `tools/functional_audit.py --sync`; verificato da `--check`. Fonte: `docs/FUNCTIONAL_CRITERIA_1.0.0.json` e `docs/REQUIREMENTS_STATUS.csv`. Il JSON `docs/REQUIREMENTS_RECONCILIATION.json` espone gli stessi indicatori al dashboard di progetto.

## Sviluppo documentato (minimo confermato)

**97.07%** — media a peso uguale della quota di criteri `implemented` documentati per ciascun requisito in scope (234 requisiti).
Il registro contiene 809 criteri implementati con evidenza, 5 lacune accertate, 19 non verificabili e 0 non ancora esaminati. I criteri non verificabili/non esaminati non entrano nel numeratore: il valore è un minimo supportato dalle evidenze, non una stima del codice che potrebbe esistere senza riscontro.

La percentuale funzionale globale rigorosa resta **non determinabile** finché i criteri non verificabili non vengono risolti.

## Avanzamento per macroarea

| Macroarea | Peso | Sviluppo comprovato | Collaudo avviato | Accettati | Lacune | Non verificabili |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Catalogo, frontend e navigazione | 18.38% | 100.00% | 69.77% | 34.88% | 0 | 0 |
| Corsi, versioni e pubblicazione | 8.55% | 100.00% | 65.00% | 20.00% | 0 | 0 |
| Iscrizioni, lezioni e progressi | 8.12% | 92.11% | 73.68% | 26.32% | 0 | 4 |
| Provider e fruizione video | 7.69% | 86.11% | 27.78% | 5.56% | 0 | 9 |
| Materiali, quiz e attestati | 7.26% | 97.06% | 76.47% | 17.65% | 0 | 1 |
| Email e notifiche | 5.56% | 96.15% | 38.46% | 0.00% | 0 | 1 |
| Joomla, ACL e configurazione | 16.24% | 100.00% | 52.63% | 5.26% | 0 | 0 |
| Privacy, sicurezza e compatibilità | 21.79% | 99.78% | 15.69% | 11.76% | 0 | 1 |
| Packaging, documentazione e reporting | 6.41% | 88.33% | 40.00% | 0.00% | 5 | 3 |

I pesi derivano dal numero di requisiti in scope, senza doppio conteggio. Il delta per macroarea richiede una baseline storica calcolata con la stessa metodologia; le vecchie stime non sono confrontabili.

## Collaudo manuale Joomla

**48.72%** — requisiti con almeno un esito registrato (114/234). È copertura per requisito, non percentuale di casi di test superati.
- Parziale / avviato: **77**
- Superato integralmente: **36** (15.38% del perimetro)
- Fallito: **1**
- Non eseguito: **120**

La verifica automatica CI è un asse separato e non modifica il dato di accettazione Joomla. Un esito parziale conta come collaudo avviato; un esito fallito conta nella copertura perché è stato eseguito, ma resta distinto dai superati.
