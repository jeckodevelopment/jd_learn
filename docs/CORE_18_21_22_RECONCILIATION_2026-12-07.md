# CORE-18/21/22 — riconciliazione implementativa

**Data:** 7 dicembre 2026 · **Baseline:** JD Learn 1.0.0  
**Esito:** nessuna lacuna software residua nei tre requisiti. I test manuali restano in attesa e nella percentuale di collaudo separata.

| Requisito | Esito implementativo | Evidenza principale | Accettazione ancora da eseguire |
|---|---|---|---|
| CORE-18 | **Completato** | Mail Templates, coda Joomla, eventi approvati, preferenze, retry, audit e retention; test sui template installati e sul catalogo completo. | AC-13/24/57: SMTP reale, personalizzazioni IT/EN e Scheduler sul sito. |
| CORE-21 | **Completato** | Web Asset Manager, no-store prima del dispatch/rifiuto, inventario completo di viste e task privati, isolamento owner/altro account/guest nei test HTTP. | AC-38/75: proxy/CDN, reverse proxy e hosting effettivo. |
| CORE-22 | **Completato** | Package/installer/migrazioni, builder, feed update con checksum, release protetta FTPS e procedure di recovery; test package e workflow. | AC-14/76: updater Joomla, preservazione dati e backup/restore sull’hosting candidato. |

## CORE-18 — posta e notifiche

Il catalogo in `MailTemplateInstaller` include gli eventi operativi approvati e mantiene i modelli amministratore durante gli upgrade. `MailQueue` applica le preferenze, deduplica gli eventi, invia tramite il Mailer Joomla, gestisce retry e audit; i test Joomla esercitano il catalogo completo e la risoluzione dei modelli/localizzazioni.

I precedenti residui “altri eventi MAIL-G/H”, retention e audit erano superati dai lotti MAIL integrati. Non serve altro sviluppo per il perimetro CORE-18. SMTP e resa dei modelli effettivamente personalizzati sono accettazione reale; restano **Non eseguiti**.

## CORE-21 — asset e cache privata

La specifica CORE-21 approvata richiede Web Asset Manager e protezione cache/sessione delle viste personali. La suite censisce tutte le viste private e gli endpoint task, applica `private, no-store` prima del parsing o del rifiuto della route e verifica le risposte HTTP con owner, altro account e guest.

“Cache metadati e invalidazione multilivello dei flussi core” non compare nella descrizione né nei criteri approvati CORE-21. Era un residuo documentale improprio e viene eliminato. Cache/proxy sul provider, CDN e reverse proxy restano verifiche AC-38/75 sull’ambiente reale, senza rappresentare lavoro software incompleto.

## CORE-22 — installazione e aggiornamenti

L’installer e le migrazioni sono nel package; il workflow produce e verifica il candidato, il feed Joomla espone versione/compatibilità/URL/SHA-256 e la pubblicazione usa il canale FTPS verificato. Il runbook documenta backup, recupero e casi di errore. **La firma crittografica Joomla non è stata adottata come requisito**: il checksum SHA-256 non viene descritto come firma.

Il software di rilascio è presente. Restano da eseguire su Joomla/hosting candidato i test dell’updater nativo, dell’upgrade con dati persistenti, delle risposte di errore e del restore in ambiente isolato. Nessuno di questi collaudi viene dato per eseguito dalla CI.

## Registri aggiornati

- `REQUIREMENTS_STATUS.csv`: CORE-18, CORE-21 e CORE-22 passano a `Completata`; residui implementativi `Nessuno`; accettazione Joomla resta `Non eseguita`.
- `FUNCTIONAL_CRITERIA_1.0.0.json`: i tre criteri software risultano implementati con riferimenti a codice e regressioni; le azioni manuali restano nel testbook/ledger esterno.
- Il minimo documentato di sviluppo viene ricalcolato dal ledger; la copertura di collaudo manuale rimane invariata.
- Il ledger SECDEV-02 non elenca più CORE-18/22 tra i criteri di sviluppo pendenti; mantiene SMTP e updater/recovery nell’elenco manuale.
