# PBASE-04 — Collaudo dei provider base e ciclo di vita

## Perimetro implementativo

La [matrice approvata](specifications/Matrice_collaudo_plugin_video_1.0.csv) contiene 40 scenari, otto comuni e otto per ciascuno dei quattro provider. [PBASE04_COVERAGE.csv](PBASE04_COVERAGE.csv) collega ciascuno a prove automatiche pertinenti (anche parziali) e alle verifiche reali residue. Il test `tests/provider-lifecycle-contract.py` verifica identità, ordine, completezza e riferimenti esistenti, e l'assenza di callback di installazione/rimozione nei quattro manifest provider. Non altera gli esiti di accettazione della matrice approvata.

## Prove di installazione, upgrade e rimozione

- `tests/pbase04-fresh.php`: sul pacchetto candidato installato in una seconda Joomla disposable con prefisso separato, verifica i quattro plugin, la libreria comune, le guide installate, default playback disattivato, assenza di credenziali iniziali e di lezioni create. Il job PHP 8.4/MariaDB 10.6 esegue questa installazione pulita.
- `tests/joomla-provider-lifecycle.php`: in ciascuna coppia PHP/database, dopo tutte le verifiche di conservazione esistenti, imposta stati differenti di abilitazione e configurazione (incluso/non installato, disabilitato, non configurato, pronto localmente, remoto non verificato). Usa l'Installer nativo Joomla per aggiornare il pacchetto con stati misti, confronta configurazioni, riferimenti delle lezioni video dei quattro provider, progressi non vuoti, un override nel template e un segreto esterno fittizio risolto dal contratto EnvironmentSecretProvider. Infine disinstalla il pacchetto disposable e verifica rimozione dei provider e conservazione di riferimenti, progressi, override e segreto esterno. Il test non usa account remoti reali.
- I quattro manifest non dichiarano script di installazione/rimozione o SQL di uninstall; il package non ha callback proprie, il componente conserva esplicitamente i dati. Il ciclo di vita Joomla non è una funzione di amministrazione dei video remoti. Le richieste runtime di Cloudflare e i casi negativi sono provati separatamente con trasporto controllato nelle suite esistenti.
- Le suite PHP, HTTP e JS già attive restano obbligatorie: ACL, consenso, registry, token temporanei, normalizzazione, errori SDK, tracking, Range e conservazione delle versioni. Il gate documentale PBASE-03 resta attivo.

## Accettazione manuale separata

AC-109, AC-117 e AC-118: collaudo cumulativo **parziale**. Il [verbale nativo del 25/12/2026](QA_EVIDENCE_2026-12-25_PBASE04_NATIVE_LIFECYCLE.md) riporta 22/40 superati, 15 parziali e 3 da eseguire, con installazione, upgrade, rimozione, reinstallazione, ripresa e Range effettivi su Joomla .87 e normalizzazione YouTube su tst. Il [ricollaudo HTML5/Vimeo successivo](QA_EVIDENCE_2026-12-25_PBASE04_HTML5_VIMEO.md) porta la matrice a **27/40 superati, 10 parziali e 3 da eseguire**: HTML5 codec, controlli oggetto, revisione, consegna assente e Vimeo hash errato. I residui sono puntuali nella matrice; nessuna attestazione integrale del requisito o del carico hosting.
