# JD Learn — Procedura di rilascio e Update Server Joomla

## Nuova procedura di distribuzione dopo 1.0.0 (26 dicembre 2026)

Le sezioni sulla pubblicazione FTPS sottostanti descrivono il percorso storico della 1.0.0, non quello dei prossimi rilasci. Il workflow protetto mantiene controllo SEC-P5, DOC-08 quando applicabile, integrità della candidata e protezioni GitHub; pubblica ora anche `jdlearn.xml` come asset immutabile della release stabile e ne verifica i byte pubblici insieme allo ZIP, changelog e documentazione. Nessuna credenziale FTP/FTPS viene utilizzata nel job di pubblicazione. Il repository pubblico [jeckodevelopment/updates](https://github.com/jeckodevelopment/updates) sincronizza periodicamente soltanto i feed di release stabili verificate. Il feed della 1.0.0 attualmente pubblicata è conservato byte per byte nel server centrale, verificato tramite SHA-256. La nuova candidata mantiene il numero 1.0.0 su richiesta del titolare, ma nessun tag o ZIP già pubblicato va ritirato prima di candidato verificato e autorizzazione esplicita alla sostituzione; in caso di immutabilità GitHub il tag non è riutilizzabile. Prima di attivare il nuovo flusso per un rilascio futuro, verificare HTTPS, disponibilità del mirror, mantenimento dell'URL legacy e aggiornamento nativo Joomla. La pubblicazione del release asset e la sincronizzazione Pages sono due eventi distinti: controllare il feed pubblico dopo il deploy Pages; non ripubblicare il tag per forzarlo. Il manifest della candidata adotta direttamente https://updates.jeckodevelopment.com/jdlearn.xml. L'endpoint HTTPS deve essere verificato e il comportamento Joomla collaudato prima di qualunque nuova pubblicazione; preservare il feed precedente per ogni copia già scaricata.

Stato: **workflow predisposto, NON autorizzato a pubblicare 1.0.0 fino al gate IMP-10**. Requisiti: CORE-22, JOO-01/03, SECDEV-08, REL-01–03, PBASE-04; US-01–US-07 descritti in [JOOMLA_UPDATE_SERVER_1.0.md](JOOMLA_UPDATE_SERVER_1.0.md).


## Pacchetti di sviluppo e upgrade template Joomla (fix 0.56.20)

La pipeline originale esegue `tools/build.py` e pubblica l'artefatto GitHub Actions `JD-Learn-VERSION-dev`. L'archivio scaricato da Actions è un contenitore: **estrarre** e caricare in Joomla esclusivamente `pkg_jlms-VERSION-dev.zip`, che contiene `pkg_jlms.xml` direttamente in radice. Il file `SHA256SUMS.txt` consente di verificarne l'integrità. Non è prevista una seconda pipeline o prerelease automatica per distribuire il package di sviluppo (le aggiunte delle PR #369–#371 sono state annullate).

Per l'upgrade su siti che possiedono già i Mail Templates, il `postflight` deve sincronizzare i tag usando un oggetto **assegnato a variabile** nella chiamata `DatabaseDriver::updateObject()`; i cast inline producono l'eccezione PHP `Argument #2 ($object) could not be passed by reference`. La regressione è coperta da `tests/joomla-smoke.php` e `tests/database-byref-safety.py`. La CI non equivale al collaudo manuale sul sito dell'utente.

## Versioning

Le versioni del package seguono [la policy SemVer del progetto](VERSIONING.md). Prima di una release stabile, gli strumenti rifiutano numeri non canonici (zeri iniziali) e il controllo strutturale verifica che manifest package e componente riportino la stessa versione. Le versioni di sviluppo restano nel canale `-dev`; non sono release stabili.

## DOC-10 — evidenza vincolata alla candidata

Il workflow di preparazione `publish=false` produce anche `RELEASE_CANDIDATE_EVIDENCE.json`, con commit sorgente, versione, nome e SHA-256 dello **ZIP Joomla interno**, hash del feed, del changelog XML nativo versionato, della bozza controllata, del changelog e del testo effettivo delle note immesso nel workflow. Il changelog deve contenere una sezione `## X.Y.Z — candidata non pubblicata` e le note devono corrispondere al testo di quella sezione; un mismatch interrompe la validazione. Il record è verificato nuovamente dal job di pubblicazione prima di creare la GitHub Release. La verifica fallisce se ZIP, feed, checksum, note o changelog non corrispondono più alla candidata.

Per `pkg_jlms` il feed deve dichiarare esplicitamente `<client>site</client>`, corrispondente al `client_id=0` del package installato. Il validatore della candidata rifiuta il feed se il client è assente o diverso, prima che possa essere pubblicato.

### Ricollaudo isolato dell’associazione all’update nativo (#1580)

Su Joomla 6.2.1, PHP 8.4.28 e MariaDB 11.8.9, una fixture HTTPS locale parte da JD Learn 0.74.38-dev e propone il pacchetto di test 0.74.41. Gli URL degli asset sono mappati solo nella fixture. Senza il client esplicito, l’updater produce una riga con `client_id=1` ed `extension_id=0`, invece dell’identità del package installato (`client_id=0`). Con la sola aggiunta di `<client>site</client>`, Joomla associa la proposta all’ID già installato; il modello nativo del changelog carica le note della versione proposta senza installare nulla, quindi il modello aggiornamenti installa 0.74.41. È una prova dei modelli nativi nell’ambiente isolato, non della schermata nel browser, del feed pubblico, di un rilascio o di un ripristino da backup.

L'evidenza non è un'approvazione: `status=candidate_not_approved` e `manual_joomla_acceptance=not_asserted`. Gli amministratori devono comunque registrare nel testbook collaudi, compatibilità e decisione di rilascio; il record non promuove automaticamente criteri DOC-10 né pubblica la 1.0.0.

## REL-03 — archivio della documentazione

Il dry run unisce alla candidata lo ZIP separato delle guide. Il record DOC-10
ne vincola nome e SHA-256. La pubblicazione approvata espone lo stesso archivio;
prima di promuovere il feed vengono confrontati ZIP Joomla, changelog e guide.
Vedere [indice per ruolo e procedure](REL_03_04_DELIVERY_BOUNDARIES_1.0.0.md).
Solo `pkg_jlms-X.Y.Z.zip` va installato in Joomla.

## Operazioni prima della prima pubblicazione

- **DOC-08 / DOC-P5 (prima stabile 1.0.0):** eseguire e registrare walkthrough, revisione guide IT/EN e accettazione complessiva secondo la [matrice documentale](DOC08_RELEASE_DOCUMENTATION_GATE_1.0.0.md). Il job protetto verifica `python3 tools/doc08_gate.py --release` prima di pubblicare: il solo dry-run non richiede la firma e non costituisce accettazione.

1. Validare la compatibilità della release con la matrice Joomla/PHP approvata; attualmente il generatore usa **Joomla 6.x e PHP minimo 8.3** come default tecnico da verificare rispetto ai target effettivi. Se serve una matrice diversa modificarla esplicitamente, non aumentare arbitrariamente il supporto.
2. Preparare il percorso HTTPS pubblico `https://www.jeckodevelopment.com/updates/jdlearn.xml`, con directory FTPS remota **già creata**, configurazione del server web Apache/LiteSpeed standard e corretta esposizione di XML statico.
3. Configurare in GitHub **Settings → Environments → jdlearn-release-production**: required reviewers, restrizione alla branch `main`, protezione dagli accessi non autorizzati. **Senza protezioni di environment il flag publish=true comporta la pubblicazione reale**.
4. Configurare i seguenti **environment secrets** in `jdlearn-release-production` (mai in chat o nel repository): `JDLEARN_FTPS_HOST` (host FTP senza schema `ftp://`), `JDLEARN_FTPS_USER`, `JDLEARN_FTPS_PASSWORD`, `JDLEARN_FTPS_PORT` (facoltativo; 21), `JDLEARN_FTPS_DIRECTORY` (percorso remoto; usare `/` quando l'utente entra già nella directory `updates`), `JDLEARN_FTPS_CERT_SHA256` (facoltativo; pin SHA-256 del certificato FTPS, verificato con Host.it su un canale indipendente). Nessuna chiave SSH è richiesta. Gli ex secret `JDLEARN_SFTP_*` **non sono utilizzati** dal nuovo workflow e possono essere eliminati dopo la verifica.
5. Il trasporto è **FTPS esplicito (AUTH TLS)**: verifica obbligatoria del certificato CA e del nome dell'host; login soltanto dopo TLS; `PROT P` per cifrare il canale dati, senza fallback a FTP semplice. Il feed viene caricato con nome temporaneo, riletto per verificarne i byte, poi rinominato `jdlearn.xml` e riletto. **Limitazione:** FTP `RNFR/RNTO` non garantisce sostituzione atomica su ogni server; se il server rifiuta il rename sopra un file esistente il workflow **fallisce senza cancellare il vecchio feed**. Prima del primo vero rilascio verificare la capacità di sostituzione sul server con un nome di prova innocuo. Non eliminare in produzione il vecchio XML per forzare un rename.
6. Verificare con prove Joomla reali il package name `pkg_jlms`, il feed, la compatibilità e l'update. Registrare i risultati in `QA_TESTBOOK.md` e `IMPLEMENTATION_EVIDENCE.json`. Prima di aprire la produzione, eseguire il CI completo e l'upgrade/restore manuale previsti da IMP-10.

## Avvio del workflow

Da GitHub → Actions → **Publish JD Learn release** → Run workflow, selezionare branch `main`, versione (default `1.0.0`), canale (`stable` o `prerelease`), note di rilascio (default `Prima versione stabile di JD Learn`) e flag **publish** e campo di conferma **confirmation**. La pubblicazione reale richiede `JDLEARN_RELEASE_ENABLED=YES` e il testo esatto `PUBLISH JD LEARN X.Y.Z`.

- **publish=false (default, sicuro):** viene creato il candidato ZIP stabile con versione incorporata nel manifest package, SHA-256, file `jdlearn.xml` e `jdlearn-changelog-X.Y.Z.xml` da esaminare come artifact GitHub Actions. **Non** crea tag, GitHub Release né deploy.
- **publish=true + channel=stable:** dopo il gate dell'environment, verifica l'artifact e l'assenza di una release con lo stesso tag, pubblica su GitHub Releases `vX.Y.Z`, pubblica anche il changelog XML versionato dalle stesse note validate, controlla via HTTPS che entrambi gli asset siano scaricabili e corrispondano alla candidata, quindi carica via FTPS esplicito/TLS il feed generato, con upload temporaneo e rename (sostituzione dipendente dal server). Infine rilegge il feed sull'endpoint HTTPS pubblico e verifica la versione.
- **channel=prerelease:** soltanto build/artifact, anche se si è selezionato publish=true. Questo workflow non distribuisce prerelease; non modifica il canale Joomla stabile.
- **branch diversa da main:** il workflow non esegue la build. Il CI della PR verifica il codice normalmente.

Il builder originale `python3 tools/build.py` continua a produrre i pacchetti di sviluppo `*-dev.zip`. Il nuovo comando `python3 tools/build.py --release-version 1.0.0` produce `dist/pkg_jlms-1.0.0.zip` e inserisce `1.0.0` nel manifest **dentro il package** senza fare commit o alterare `packages/pkg_jlms.xml` nel sorgente. Lo ZIP comprende componente, libreria e plugin esistenti.

**Limitazione esplicita:** il workflow prepara e verifica la distribuzione, ma non sostituisce i collaudi Joomla né la decisione umana di rilascio. I checksum sono verificati anche dal feed Joomla; non è stata introdotta una firma crittografica Joomla (da valutare separatamente). Le versioni dei singoli plugin interni possono evolvere indipendentemente dalla versione del package.

## Gestione errori e recupero

Per la politica di disinstallazione conservativa, il backup coerente di DB/files/configurazione e le verifiche di ripristino vedere [JOO-01/03/05 — installazione, recupero e prestazioni](JOO_INSTALL_RECOVERY_PERFORMANCE.md).

- Build/validazione fallita: nessuna pubblicazione, correggere e ripetere.
- GitHub Release riuscita ma asset non verificabile: interrompere; feed pubblico invariato. Investigare URL e permessi del repository. **Non** ritentare un tag esistente senza valutazione manuale.
- FTPS o verifica finale falliti: fermarsi, controllare lo stato reale remoto prima di qualsiasi retry. Il feed può essere già stato pubblicato se fallisce la sola verifica HTTPS, quindi controllare cache/redirect e stato effettivo.
- Release pubblicata erroneamente: interrompere ulteriori distribuzioni, verificare i siti aggiornati; per conservare lo storico delle versioni fare un nuovo rilascio correttivo piuttosto che sovrascrivere ZIP/tag già pubblicati. Il ripristino del precedente feed **non è un rollback dei siti già aggiornati**: usare backup/ripristino verificati.
- Non memorizzare segreti nel repository, nel feed o nelle release pubbliche. I pacchetti esistenti devono restare disponibili per gli installati.
- Misurare tempi e risultati su ambiente di test e registrare esplicitamente chi ha approvato, tag, checksum, run e versione del sito Joomla.

## Comportamenti da testare

Nel sito Joomla di prova: installazione iniziale e registrazione dell'Update Site; rilevamento nuova versione; upgrade dell'intero package con quattro provider e altri plugin; preservazione di corsi, lezioni, iscrizioni, progressi, ACL, configurazioni, file e stati plugin; XML o ZIP 404; versione uguale/inferiore; versione Joomla/PHP non supportata; restore; controllo HTTPS e checksum. Confrontare URL e dati restituiti da Joomla col feed pubblico, non considerare superati questi test sulla sola base della CI.

## Riferimenti

- Workflow: `.github/workflows/release.yml`
- Script: `tools/build.py`, `tools/release_feed.py`, `tools/publish_update_feed_ftps.py`
- Specifica: `docs/JOOMLA_UPDATE_SERVER_1.0.md`
- Piano: `docs/STABLE_1.0.0_PR_PLAN.md`

## Migrazione operativa SFTP → FTPS

L'account FTP secondario dell'hosting non consente autenticazione SSH. In FileZilla è stato verificato il supporto per **FTP esplicito su TLS**. La pipeline usa perciò FTPS, **non FTP semplice**.

1. Nel GitHub Environment `jdlearn-release-production`, sostituire i tre secret già creati con i nuovi nomi `JDLEARN_FTPS_HOST`, `JDLEARN_FTPS_USER`, `JDLEARN_FTPS_DIRECTORY`; se il client FTP visualizza direttamente la cartella `updates` come directory radice, `JDLEARN_FTPS_DIRECTORY=/`.
2. Aggiungere `JDLEARN_FTPS_PASSWORD` con la password dell'utente FTP dedicato; `JDLEARN_FTPS_PORT` può essere omesso se il servizio usa la porta 21. Le credenziali sono disponibili soltanto al job di produzione protetto.
3. Verificare che il certificato FTPS presentato dall'host configurato sia valido per quel **nome host**. Se FileZilla chiede eccezioni o mostra un certificato non valido, non disabilitare la verifica nel workflow: utilizzare un hostname fornito dal provider con certificato corretto.
4. Testare prima `publish=false`: crea soltanto un candidato e non tenta connessioni FTP. Una vera prova della connessione va effettuata in modo controllato **senza pubblicare la 1.0.0**, verificando preliminarmente autenticazione FTPS, accesso alla directory, caricamento e rename di file di test, privilegi e comportamento sul rename in presenza di file esistente.
5. Il feed XML della 1.0.0 non va pubblicato finché le verifiche IMP-10 e l'autorizzazione al rilascio non sono completate.


## Verifica di connessione FTPS non distruttiva (pre-release, IMP-09)

Prima di autorizzare la prima release, aprire **Actions → Check JD Learn FTPS access (safe) → Run workflow**, scegliendo la branch `main`. Il job usa i secret già configurati nell'Environment protetto `jdlearn-release-production` e **non** usa `JDLEARN_RELEASE_ENABLED`.

Questa prova:
- stabilisce una connessione FTP **esplicita** con verifica completa del certificato TLS/hostname, effettua `AUTH TLS` prima del login e richiede `PROT P` per le connessioni dati;
- accede a `JDLEARN_FTPS_DIRECTORY` (il valore `/` è corretto per un account confinato alla directory web `updates`);
- crea due file temporanei con nomi casuali `.jdlearn-ftps-probe-*`, rilegge i contenuti, prova a **rinominare sopra un altro file temporaneo già esistente**, verifica il contenuto sostituito e pulisce i file creati;
- **non crea o modifica** `jdlearn.xml`, non genera release GitHub, non abilita `publish=true`, non modifica i dati Joomla;
- segnala esito **KO** se il server nega il rename-overwrite (in quel caso la procedura di pubblicazione resta da adeguare: mai cancellare `jdlearn.xml` per aggirare il problema).

L'esito va registrato con URL della run in `QA_TESTBOOK.md`/evidenze di release prima del gate IMP-10. Un risultato positivo verifica connessione e operazioni sul filesystem, **non** dimostra che l'URL pubblico HTTPS ospiti un feed valido né che Joomla installi un update.

Se il job è bloccato per l'approvazione dell'Environment, approvarlo da GitHub: non equivale ad autorizzare la release stabile. In caso di errore certificato, **non** disabilitare la verifica TLS, ma correggere `JDLEARN_FTPS_HOST` usando il nome host effettivamente coperto dal certificato del provider.

**Condizione operativa:** le credenziali dell'utente FTP dedicato devono consentire scrittura e cancellazione *solo* in `updates`. Il job non deve essere usato prima di aver verificato la corretta segregazione dell'account.


## FTPS con certificato privato: pin SHA-256

L'hosting Host.it può presentare via FTPS un certificato con catena CA non verificabile dai runner GitHub. Senza `JDLEARN_FTPS_CERT_SHA256` resta attiva la verifica standard della CA pubblica e del nome host. **Solo quando il pin è configurato** viene sostituita la verifica CA con il confronto obbligatorio del **certificato esatto** SHA-256 su **connessione di controllo e ogni connessione dati**. La connessione TLS rimane obbligatoria, con TLS minimo 1.2 e `PROT P`. Un mismatch blocca l'operazione prima di inviare credenziali o dati FTP e non abilita FTP in chiaro.

Impostare `JDLEARN_FTPS_HOST=jeckodevelopment.com` e aggiungere nell'environment protetto `JDLEARN_FTPS_CERT_SHA256` dopo aver verificato in modo **indipendente** con Host.it (pannello o ticket) che l'impronta appartenga al certificato FTPS atteso. L'impronta osservata durante la diagnosi del 12 novembre 2026, **ancora da verificare indipendentemente**, è:

`F1:D3:09:AE:D1:FC:C0:8E:54:7A:B5:DF:A5:54:CC:97:EE:18:E0:BD:BE:10:19:08:B3:3D:FD:5B:86:96:32:28`

L'impronta da sola, copiata da una prima connessione non autenticata, **non certifica l'identità di Host.it**: potrebbe riflettere un certificato presentato da un intermediario. Il pin rende attendibile l'esatto certificato configurato, quindi l'autenticazione iniziale va fatta con un canale separato. Non memorizzare qui password o chiavi private.

Dopo aver aggiornato l'hostname e il pin, avviare unicamente **Check JD Learn FTPS access (safe)**. Il job non pubblica la 1.0.0; eventuali errori di certificato, rotazione o uso di certificati diversi sui canali dati vengono segnalati senza fallback. Quando Host.it rinnova il certificato, aggiornare il pin **solo dopo aver verificato il nuovo valore**. Non introdurre `CERT_NONE` come configurazione priva di pin.

**Nota sulla verifica end-to-end:** il test con file temporanei comprova il protocollo e l'accesso alla directory, non la corretta pubblicazione del feed Joomla; IMP-10 resta obbligatorio.


## FTPS 425: riutilizzo della sessione TLS sui trasferimenti

Il test live [43129478205](https://github.com/jeckodevelopment/jd_learn/actions/runs/43129478205) ha **superato handshake TLS e login**, ma il server ha risposto `425 Unable to build data connection: Operation not permitted` al primo `STOR`. Un'origine possibile, documentata per ProFTPD, è il **mancato riutilizzo della sessione TLS** tra connessione di controllo e connessioni dati. La libreria standard Python non riutilizza necessariamente tale sessione nel client FTPS di default.

Il client JD Learn ora apre la connessione dati passiva e richiede al contesto TLS di **riprendere la sessione della connessione di controllo** (`session=self.sock.session`). La verifica PKI standard o la corrispondenza SHA-256 del certificato rimangono obbligatorie, così come `PROT P`; non è consentito passare a FTP non cifrato. Si applica sia al collaudo con file temporanei sia alla pubblicazione effettiva del feed.

**Diagnosi ancora da confermare:** il codice è stato corretto, ma solo un nuovo test live nell'ambiente `jdlearn-release-production` potrà stabilire se il server accetta il trasferimento. Se fallisce ancora, verificare nei log Host.it se l'errore dipenda da TLS session reuse, porte passive/firewall o altre policy del server; non disabilitare TLS o la verifica dell'identità.


### Esito confermato del controllo FTPS live — 12 novembre 2026

Il workflow manuale protetto [run #43131327572](https://github.com/jeckodevelopment/jd_learn/actions/runs/43131327572), eseguito sul commit `dae0751b6828f3dcd6bc3b9a20fdd72e2a94c621` di `main`, si è concluso **SUCCESS**. I log confermano FTPS esplicito, verifica dell'impronta configurata, autenticazione, canale dati TLS protetto, caricamento e lettura dei file temporanei, sostituzione tramite rename di un bersaglio temporaneo esistente e cleanup, senza modificare `jdlearn.xml`. Il riutilizzo della sessione TLS introdotto con PR #249 ha eliminato nell'esecuzione osservata il precedente blocco `425`. Questo è un **collaudo del collegamento FTPS**, non una pubblicazione reale del feed, né la validazione dell'updater Joomla (IMP-10). Per l'impronta di un certificato privato resta raccomandata una conferma d'identità indipendente con Host.it; in caso di rotazione certificato verificare nuovamente il pin. La pubblicazione della 1.0.0 resta non autorizzata.


### Dry-run 1.0.0 verificato — 12 novembre 2026

Il workflow [43131931497](https://github.com/jeckodevelopment/jd_learn/actions/runs/43131931497), eseguito su `main` al commit `67505908b2a7729429f345a420b534f13387070a`, ha concluso **SUCCESS** con `version=1.0.0`, `channel=stable`, `publish=false`. Il job `Validate and build candidate (no publication)` ha generato `pkg_jlms-1.0.0.zip` (569587 byte, SHA-256 `8fd033a56ca4a424d6d754d1f9e13dfc3e78f3b40d64e49f7ad8b01b178b41df`), `jdlearn.xml` e `RELEASE_SHA256SUMS.txt`. L'artefatto [jd-learn-release-candidate-1.0.0](https://github.com/jeckodevelopment/jd_learn/actions/runs/43131931497/artifacts/13906260145) è disponibile come ZIP di GitHub Actions. **Il job `Protected release and production feed update` è SKIPPED**: nessuna GitHub Release né pubblicazione del feed reale; il file XML preparato rimanda a una release non ancora pubblicata. L'esito prova soltanto la preparazione, non l'accettazione dell'installazione/aggiornamento in Joomla. Non abilitare `JDLEARN_RELEASE_ENABLED` finché IMP-10 non è completato.

## SEC-P5 — approvazione vincolata alla candidata

La decisione attuale è **NO-GO**. Prima di pubblicare, il job protetto richiede il record `JDLEARN_SEC_P5_APPROVAL` dell'environment di produzione dopo la verifica DOC-10 e prima di qualsiasi GitHub Release o aggiornamento FTPS. Il record deve riferirsi all'esatto commit, versione, SHA-256 ZIP e hash dell'evidenza candidata, con decisione motivata, reviewer, controlli superati e nessun blocker. Vedere [procedura e decisione SEC-P5](SEC_P5_RELEASE_DECISION_1.0.0.md). Il dry-run rimane disponibile; non configurare il secret prima del collaudo e dell'approvazione reali. Conferma, flag e required reviewers preesistenti restano obbligatori.
