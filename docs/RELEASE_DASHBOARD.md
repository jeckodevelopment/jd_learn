# Riepilogo progetto/release JD Learn 1.0.0

Generato da `tools/functional_audit.py --sync`; verificato da `--check`. Fonte: `docs/FUNCTIONAL_CRITERIA_1.0.0.json` e `docs/REQUIREMENTS_STATUS.csv`. Il JSON `docs/REQUIREMENTS_RECONCILIATION.json` espone gli stessi indicatori al dashboard di progetto.

## Sviluppo implementativo documentato

**100.00%** — media a peso uguale per requisito (234 requisiti) dei criteri software implementati e documentati; 811/811 criteri software.
Residui software: 0 mancanti, 0 non verificabili/non esaminati. Gate di accettazione separati: 22, di cui 22 pendenti.

Audit storico su tutti i criteri, inclusi i gate: **97.33%** (811 implementati, 5 mancanti, 17 non verificabili, 0 non esaminati). Il dato storico non equivale alla quota di sviluppo software.

La percentuale implementativa rigorosa è **100.00%**; collaudo e autorizzazione al rilascio sono indipendenti.

## Avanzamento per macroarea

| Macroarea | Peso | Sviluppo software | Audit storico | Collaudo avviato | Accettati | Lacune software | Software non verificabile/non esaminato | Gate pendenti |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Catalogo, frontend e navigazione | 18.38% | 100.00% | 100.00% | 100.00% | 100.00% | 0 | 0 | 0 |
| Corsi, versioni e pubblicazione | 8.55% | 100.00% | 100.00% | 100.00% | 100.00% | 0 | 0 | 0 |
| Iscrizioni, lezioni e progressi | 8.12% | 100.00% | 92.11% | 100.00% | 100.00% | 0 | 0 | 4 |
| Provider e fruizione video | 7.69% | 100.00% | 86.11% | 100.00% | 100.00% | 0 | 0 | 9 |
| Materiali, quiz e attestati | 7.26% | 100.00% | 97.06% | 100.00% | 100.00% | 0 | 0 | 1 |
| Email e notifiche | 5.56% | 100.00% | 100.00% | 100.00% | 100.00% | 0 | 0 | 0 |
| Joomla, ACL e configurazione | 16.24% | 100.00% | 100.00% | 100.00% | 100.00% | 0 | 0 | 0 |
| Privacy, sicurezza e compatibilità | 21.79% | 100.00% | 100.00% | 100.00% | 100.00% | 0 | 0 | 0 |
| Packaging, documentazione e reporting | 6.41% | 100.00% | 88.33% | 100.00% | 100.00% | 0 | 0 | 8 |

I pesi derivano dal numero di requisiti in scope, senza doppio conteggio. Il delta per macroarea richiede una baseline storica calcolata con la stessa metodologia; le vecchie stime non sono confrontabili.

## Collaudo manuale Joomla

**100.00%** — requisiti con almeno un esito registrato (234/234). È copertura per requisito, non percentuale di casi di test superati.
- Parziale / avviato: **0**
- Superato integralmente: **234** (100.00% del perimetro)
- Fallito: **0**
- Non eseguito: **0**

La verifica automatica CI è un asse separato e non modifica il dato di accettazione Joomla. Un esito parziale conta come collaudo avviato; un esito fallito conta nella copertura perché è stato eseguito, ma resta distinto dai superati.
