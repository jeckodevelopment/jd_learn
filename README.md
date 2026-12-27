# JD Learn

**Versione sorgente corrente:** `0.74.87-dev`. Il changelog registra le modifiche della versione; questo riepilogo non sostituisce le evidenze dell'audit funzionale.

**Stato al 26/12/2026:** sviluppo software **100%** (811/811 criteri implementativi, nessuna lacuna o criterio software non verificato) e accettazione funzionale cumulativa su Joomla **100%** (234/234 requisiti di prodotto, 0 parziali, 0 falliti, 0 non eseguiti). La candidata 1.0.0 è stata installata e verificata su Joomla di prova; [REL-01](docs/acceptance/REL01_CUMULATIVE_ACCEPTANCE_2026-12-26.md) è accettato. La [release stabile 1.0.0](https://github.com/jeckodevelopment/jd_learn/releases/tag/v1.0.0) è pubblicata su GitHub e i suoi asset sono verificati. Il [feed di aggiornamento Joomla](https://www.jeckodevelopment.com/updates/jdlearn.xml) è attivo e verificato; le verifiche operative del singolo ambiente restano separate. Per i dati correnti consultare [Release Dashboard](docs/RELEASE_DASHBOARD.md), [matrice](docs/REQUIREMENTS_STATUS.csv) e [dashboard pubblica](https://jeckodevelopment.com/dev/jdlearn/). Le build `-dev` non sono release stabili; verificare sempre artefatto e checksum della build effettivamente distribuita.

**JD Learn** è un componente e-learning per Joomla 6 che integra corsi, lezioni, percorsi, iscrizioni e fruizione didattica nell'ecosistema nativo Joomla. La **prima release stabile 1.0.0** ha completato il collaudo funzionale di prodotto ed è disponibile su [GitHub Releases](https://github.com/jeckodevelopment/jd_learn/releases/tag/v1.0.0): le build `-dev` sono destinate a sviluppo e collaudo, non alla produzione.

## Funzionalità e perimetro della 1.0.0

- Gestione amministrativa dei corsi e del programma didattico, docenti, versioni e pubblicazione.
- Fruizione di lezioni testo, documento, audio e video, con controllo degli accessi e tracciamento di base.
- Provider YouTube, Vimeo, Cloudflare Stream e HTML5 locale; materiali privati e allegati.
- Iscrizioni e roster essenziali, catalogo e percorsi, integrazione con ACL, categorie, lingue e servizi Joomla.
- Comunicazioni operative tramite **Modelli email Joomla**, coda e Scheduler, preferenze di invio; annunci di nuovi corsi soltanto con adesione esplicita.
- Attestati PDF essenziali di completamento. Open Badges/Credentials, reporting avanzato e quiz avanzati non fanno parte della prima release stabile.

L'implementazione non equivale al collaudo: il workflow protetto di pubblicazione [#8](https://github.com/jeckodevelopment/jd_learn/actions/runs/51983997819) ha superato i gate di sicurezza e documentazione, pubblicato e verificato gli asset della 1.0.0. Il caricamento FTPS è stato bloccato dalla verifica del certificato; il titolare ha pubblicato il feed esatto tramite il canale di gestione dell'hosting e la verifica HTTPS del 26/12/2026 ha confermato versione 1.0.0 e SHA-256 identico alla candidata.

## Stato dello sviluppo e ultime integrazioni

Il [report dell’audit funzionale](docs/FUNCTIONAL_AUDIT_CURRENT.md) distingue i criteri software dai gate storici di accettazione e pubblicazione. Al 26/12/2026, l’audit storico complessivo è pari al 97,33% (811 implementati, 5 mancanti e 17 non verificabili riferiti ai gate separati); non è la percentuale di sviluppo software. I 234 requisiti di prodotto sono accettati nel perimetro concordato. La tracciabilità e i limiti delle verifiche cumulative sono nel [verbale finale REL-01](docs/acceptance/REL01_CUMULATIVE_ACCEPTANCE_2026-12-26.md); le modifiche versionate sono nel [Changelog](CHANGELOG.md).

Il [contratto CFG-01–04](docs/CFG_01_04_CONFIGURATION_CONTRACT.md) descrive precedenze, storico, classificazione errori e manuali distribuiti.

## Installazione e sviluppo

Guida DOC-01 completa: [Installazione e primo avvio (IT)](docs/INSTALLATION.md) · [Installation and first start (EN)](docs/INSTALLATION.en.md).

Schema InnoDB: **48 tabelle / 66 FK**.

Requisiti documentati: **Joomla 6**, PHP 8.3+ a 64 bit, MySQL 8.0.13+ oppure MariaDB 10.6+, InnoDB e utf8mb4. Hosting compatibile con gli ordinari requisiti Joomla e ambienti Apache/LiteSpeed; nessun requisito Nginx aggiuntivo.

Per preparare una build di sviluppo:

```sh
python3 tools/build.py
python3 tools/check.py
php tests/run.php
```

Il pacchetto da installare è il **`pkg_jlms-<versione>-dev.zip` interno**; quando distribuito tramite GitHub Actions, estrarlo dall'eventuale contenitore dell'artefatto prima di usare il gestore estensioni Joomla. Installare sempre l'intero pacchetto su un sito di prova; non eseguire test di database su siti di produzione. Configurare i provider video e i relativi consensi prima di abilitarli. Per dettagli su upgrade e rilascio vedere [Politica versioni](docs/VERSIONING.md) e [Testbook Joomla](docs/QA_TESTBOOK.md).

## Documentazione

**Raccolta PDF 1.0.0 (IT/EN):** [brochure, rapporto di sviluppo e collaudo, Technical Deep Dive e manuali amministratore, docente e discente, guida alla personalizzazione](docs/publications/1.0.0/README.md).

| Argomento | Documento |
|---|---|
| Ricognizione dei merge fino alla PR #578 | [POST_MERGE_578_RECONCILIATION.md](docs/POST_MERGE_578_RECONCILIATION.md) |
| Stato corrente e lavoro residuo | [IMPLEMENTATION_STATUS.md](docs/IMPLEMENTATION_STATUS.md) |
| Piano delle PR verso la stabile | [STABLE_1.0.0_PR_PLAN.md](docs/STABLE_1.0.0_PR_PLAN.md) |
| Specifica UX frontend approvata (target) e contratto CSS corrente | [FRONTEND_UX_SPECIFICATION.md](docs/FRONTEND_UX_SPECIFICATION.md) · [FRONTEND_CSS.md](docs/FRONTEND_CSS.md) · [FRONTEND_CONTRACT_INVENTORY.md](docs/FRONTEND_CONTRACT_INVENTORY.md) |
| Requisiti, tracciabilità e decisioni | [REQUIREMENTS_STATUS.csv](docs/REQUIREMENTS_STATUS.csv) · [REQUIREMENTS_CHANGES.md](docs/REQUIREMENTS_CHANGES.md) |
| Test e accettazione | [QA_TESTBOOK.md](docs/QA_TESTBOOK.md) |
| Gate CI e revisione dei merge | [CI_MERGE_REVIEW.md](docs/CI_MERGE_REVIEW.md) |
| Modelli e notifiche email | [MAIL_TEMPLATES.md](docs/MAIL_TEMPLATES.md) |
| Corsi e pubblicazione | [COURSE_EDITOR.md](docs/COURSE_EDITOR.md) · [PUBLICATION.md](docs/PUBLICATION.md) |
| Didattica, video e materiali | [LEARNING.md](docs/LEARNING.md) · [VIDEO.md](docs/VIDEO.md) · [MATERIALS.md](docs/MATERIALS.md) |
| Iscrizioni, docenti e catalogo | [ENROLLMENT_ROSTER.md](docs/ENROLLMENT_ROSTER.md) · [TEACHERS.md](docs/TEACHERS.md) · [CATEGORIES.md](docs/CATEGORIES.md) |
| Sicurezza, privacy e test release | [SECURITY_PRIVACY_RELEASE_GATE_1.0.0.md](docs/SECURITY_PRIVACY_RELEASE_GATE_1.0.0.md) |
| Changelog delle versioni | [CHANGELOG.md](CHANGELOG.md) |
| Evidenze e cronologia tecnica | [IMPLEMENTATION_EVIDENCE.json](docs/IMPLEMENTATION_EVIDENCE.json) · [IMPLEMENTATION_HISTORY.md](docs/IMPLEMENTATION_HISTORY.md) |

## Sviluppi successivi

JD Learn Credentials / Open Badges è pianificato separatamente e non rientra nel gate 1.0.0; vedere il [piano Credentials](docs/CREDENTIALS_IMPLEMENTATION_PLAN.md). La vendita di corsi e la gestione di abbonamenti rimangono esterne al componente.

## Regole per contribuire

Ogni PR deve indicare requisiti e issue interessati, descrivere i **Comportamenti da testare** in Joomla, aggiornare tracciabilità e guide pertinenti e verificare la CI. Il **README non è un diario delle PR**: lo storico delle modifiche va nel changelog, le evidenze operative e i test nei rispettivi documenti. Una PR esclusivamente documentale non aumenta la percentuale di implementazione.

Per la campagna pre-stabile separata: [profilo di carico PERF-01](docs/PERF01_LOAD_PROFILE_1.0.0.md). Il piano si controlla offline; nessuna prova di carico è avviata dalla CI o dal rilascio.
