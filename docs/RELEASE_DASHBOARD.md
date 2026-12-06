# Riepilogo progetto/release JD Learn 1.0.0

Generato da `tools/functional_audit.py --sync`; verificato da `--check`. Fonte: `docs/FUNCTIONAL_CRITERIA_1.0.0.json` e `docs/REQUIREMENTS_STATUS.csv`. Il JSON `docs/REQUIREMENTS_RECONCILIATION.json` espone gli stessi indicatori al dashboard di progetto.

## Sviluppo documentato (minimo confermato)

**80.84%** — media a peso uguale della quota di criteri `implemented` documentati per ciascun requisito in scope (214 requisiti).
Il registro contiene 633 criteri implementati con evidenza, 5 lacune accertate, 125 non verificabili e 0 non ancora esaminati. I criteri non verificabili/non esaminati non entrano nel numeratore: il valore è un minimo supportato dalle evidenze, non una stima del codice che potrebbe esistere senza riscontro.

La percentuale funzionale globale rigorosa resta **non determinabile** finché i criteri non verificabili non vengono risolti.

## Avanzamento per macroarea

| Macroarea | Peso | Sviluppo comprovato | Collaudo avviato | Accettati | Lacune | Non verificabili |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Catalogo, frontend e navigazione | 10.75% | 100.00% | 13.04% | 0.00% | 0 | 0 |
| Corsi, versioni e pubblicazione | 9.35% | 98.33% | 0.00% | 0.00% | 0 | 1 |
| Iscrizioni, lezioni e progressi | 8.88% | 92.11% | 5.26% | 0.00% | 0 | 4 |
| Provider e fruizione video | 8.41% | 79.07% | 0.00% | 0.00% | 0 | 14 |
| Materiali, quiz e attestati | 7.94% | 97.06% | 17.65% | 0.00% | 0 | 1 |
| Email e notifiche | 6.07% | 89.74% | 15.38% | 0.00% | 0 | 3 |
| Joomla, ACL e configurazione | 17.76% | 73.03% | 2.63% | 0.00% | 0 | 23 |
| Privacy, sicurezza e compatibilità | 23.83% | 68.02% | 0.00% | 0.00% | 0 | 55 |
| Packaging, documentazione e reporting | 7.01% | 53.33% | 0.00% | 0.00% | 5 | 24 |

I pesi derivano dal numero di requisiti in scope, senza doppio conteggio. Il delta per macroarea richiede una baseline storica calcolata con la stessa metodologia; le vecchie stime non sono confrontabili.

## Collaudo manuale Joomla

**4.67%** — requisiti con almeno un esito registrato (10/214). È copertura per requisito, non percentuale di casi di test superati.
- Parziale / avviato: **10**
- Superato integralmente: **0** (0.00% del perimetro)
- Fallito: **0**
- Non eseguito: **204**

La verifica automatica CI è un asse separato e non modifica il dato di accettazione Joomla. Un esito parziale conta come collaudo avviato; un esito fallito conta nella copertura perché è stato eseguito, ma resta distinto dai superati.
