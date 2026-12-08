# DAT-04 e DAT-08 — riconciliazione implementativa

Candidata PR #1331, versione 0.73.23-dev. I risultati automatici del candidato e il collaudo manuale Joomla rimangono distinti.

## DAT-04 — risorse

| Criterio | Evidenza software |
| --- | --- |
| criterion_01 | SourceNormalizer e adapter provider; MaterialFilePolicy e VideoFilePolicy verificano formato/identità. PublicationService blocca risorse non pronte. |
| criterion_02 | ProtectedMaterialStorage e ProtectedVideoStorage applicano limiti separati (20 e 250 MiB massimi) e il limite effettivo PHP; MaterialService verifica upload, ACL e collegamenti. Le viste mostrano il limite effettivo. |
| criterion_03 | MaterialService, MaterialDownload, VideoProgressService e preflight di consegna MP4 impediscono fallback pubblico. Scansione obbligatoria fallisce in modo chiuso; CI esegue ClamAV reale e prove HTTP. |

Le regressioni MAT-01–08, LES-02–04 e SIC-01/02 coprono i comportamenti software. I test su configurazione hosting reale, alias, scanner e provider autorizzati restano manuali. L'importazione massiva CSV (10 MiB/10.000 righe) rimane fase 2 come stabilito dalla matrice; nessuna modifica a quel perimetro.

## DAT-08 — configurazione sicura

| Criterio | Evidenza software |
| --- | --- |
| criterion_01 | ConfigurationDiagnostics, configurazione componente, PBASE-04 e test di installazione pulita. Le impostazioni non configurate non rendono pubblici i contenuti. |
| criterion_02 | Il pacchetto contiene i quattro adapter con playback disabilitato per default e nessuna credenziale dimostrativa. Il test clean install verifica anche assenza di corsi, versioni, moduli, lezioni, iscrizioni e tentativi; unico task preconfigurato email disabilitato. |
| criterion_03 | MailTemplateLanguageFactory usa la lingua predefinita del sito Joomla quando manca una lingua esplicita, con fallback tecnico en-GB se la configurazione è invalida o indisponibile. Il contatto supporto usa mailfrom Joomla valido, altrimenti vuoto. La diagnostica segnala la disponibilità delle impostazioni senza mostrare i valori. Storage riservato e task seguono le configurazioni e i preflight esistenti. |
| criterion_04 | Pubblicazione corso senza quiz e attestati attraverso i gate delle sole funzioni richieste; fixture Joomla di pubblicazione e apprendimento. |

Non sono richiesti nuovi parametri duplicati nel componente: lingua predefinita sito e indirizzo mittente vengono gestiti nel core Joomla. Una lingua esplicita valida continua a essere rispettata. I template, le impostazioni e gli override esistenti restano invariati durante l'upgrade.

## Collaudo manuale Joomla

- AC-76: installare il package completo in un nuovo sito; controllare i quattro provider, playback, storage, assenza contenuti, configurazione globale e task email disabilitato.
- AC-80/95: configurare limiti, storage e scanner; provare file consentiti, eseguibili, oltre limite, utenti non autorizzati e MP4 non disponibile; verificare la conservazione dei dati e nessun fallback pubblico.
- AC-84: disabilitare un provider usato, verificare errore controllato e dati storici intatti; impostare lingua predefinita sito e mittente Joomla, verificare la diagnostica e inviare una notifica su un trasporto di prova autorizzato.
- Pubblicare un corso testuale senza quiz/attestati con le relative funzioni inattive; non devono essere richiesti parametri non pertinenti.

La CI verifica il comportamento applicativo nel sito effimero; hosting, provider e SMTP reali richiedono il successivo collaudo manuale.
