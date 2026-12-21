# JD Learn — installazione e primo avvio (DOC-01)

[English](INSTALLATION.en.md)

Guida per amministratori Joomla. La baseline è la 1.0.0; fino all'approvazione finale sono disponibili solo build di sviluppo, da provare su un clone isolato. Non è un verbale di collaudo.

## 1. Requisiti e preparazione

- Joomla 6.x, PHP 8.3+ a 64 bit, MySQL 8.0.13+ oppure MariaDB 10.6+, InnoDB e utf8mb4. Utilizzare patch di sicurezza mantenute, HTTPS e hosting compatibile con Joomla (Apache/LiteSpeed). I minimi dell'installer non certificano la compatibilità di ogni patch o hosting.
- Predisporre un database e un sito Joomla funzionanti; accedere come amministratore autorizzato a installare estensioni. Verificare spazio disco, permessi, limiti PHP di upload/post e tempo di esecuzione. Per materiali, MP4 e attestati predisporre storage privato scrivibile dal processo PHP, non servito direttamente dal web server.
- Per email occorrono trasporto Joomla/SMTP e Scheduler funzionante; per video remoti, account e autorizzazioni del provider, HTTPS, CSP e politica di consenso adeguate. Non occorre installare separatamente i quattro provider né inserire credenziali reali per provare un corso testuale.
- Prima di intervenire su un sito esistente, creare il punto di recupero indicato al §5. Disattivare invii e accessi a provider reali sul clone.

## 2. Installazione pulita

1. Scaricare il package JD Learn della versione da provare e il relativo SHA256SUMS.txt. Per un artefatto GitHub Actions estrarre il contenitore e usare lo ZIP interno pkg_jlms-VERSION-dev.zip (oppure pkg_jlms-VERSION.zip per una stabile autorizzata), con pkg_jlms.xml in radice. Confrontare lo SHA-256 dello ZIP interno con il checksum pubblicato; non installare in caso di differenza.
2. Nell'amministrazione Joomla aprire Sistema → Installa → Estensioni e caricare lo ZIP completo. Non installare il solo com_jlms e non importare SQL manualmente.
3. In Sistema → Gestisci → Estensioni controllare package, componente, libreria jlms e i quattro plugin video (YouTube, Vimeo, Cloudflare Stream, HTML5). Sono inclusi anche i plugin task, privacy, system, finder, user e actionlog. Verificare versione e stato effettivo; non abilitare tutto indiscriminatamente.
4. Aprire Componenti → JD Learn. Attesi dashboard accessibile al ruolo autorizzato, nessun errore di installazione, nessun corso o iscritto di esempio e nessuna credenziale preconfigurata. La guida offline è disponibile dal comando Guida nelle viste amministrative.

## 3. Primo avvio e configurazione iniziale

1. **Permessi e lingua:** usare gli utenti, gruppi e livelli di accesso Joomla già esistenti. Nelle Opzioni di JD Learn assegnare i soli permessi necessari per amministrazione, docenza e iscrizioni; non assegnare automaticamente gruppi tramite iscrizione. Verificare la lingua dell'amministratore e del frontend. Il docente deve essere pubblicato e assegnato al corso quando richiesto.
2. **File privati:** nelle Opzioni configurare storage materiali/video e limiti coerenti con PHP e hosting; predisporre scanner ClamAV se previsto dalla policy. Non rendere pubblici i file per aggirare un errore 503. Verificare caricamento e download autorizzato con un file innocuo e un utente distinto non autorizzato. La consegna PHP dei materiali e dei video locali richiede configurazione esplicita.
3. **Provider video:** per ciascun provider necessario aprire il plugin nel gestore Joomla, configurarlo, abilitarlo e attivare playback_enabled. In una nuova installazione il playback è disattivato; video_external_policy è blocked e video_delivery_mode è disabled. YouTube/Vimeo usano riferimenti ammessi e incorporamento consentito; Stream richiede account e riferimento server-side JLMS_SECRET_ al token, non il token in chiaro; HTML5 richiede storage privato e MP4 valido. Selezionare la policy esterna embed o site_consent solo dopo le verifiche di privacy/CMP e CSP; con site_consent serve il bridge documentato. Provare la diagnostica e il player come studente autorizzato; non aggirare il consenso.
4. **Email e attività pianificate:** configurare e provare il mailer Joomla con destinatario autorizzato; verificare i modelli email e le preferenze/consensi. In Sistema → Attività pianificate il task jlms.mail.dispatch nasce disabilitato con intervallo di 5 minuti; attivarlo deliberatamente soltanto dopo le verifiche. Le routine quiz, materiali e attestati sono disponibili senza istanze attive precreate; configurare quelle necessarie e il runner Joomla. Controllare lo stato nella dashboard e nella coda; un task riuscito non prova recapito SMTP.
5. **Attestati e privacy:** l'emissione attestati è disabilitata inizialmente; configurare modello, logo PNG, storage protetto e chiavi server se richieste, verificare emissione e download con un corso di prova. Definire retention, informative e consensi del sito; verificare le integrazioni Joomla Privacy e Action Log con account di prova. Non pubblicare dati personali o segreti nei log o negli screenshot.

## 4. Primo corso e verifica dei ruoli

- Creare un utente studente di prova con il livello di accesso corretto e una categoria JD Learn pubblicata; creare un corso in bozza con titolo, categoria, accesso e lingua coerenti. Aggiungere un modulo e una lezione testuale con regola di completamento manuale. Salvare, controllare l'anteprima, completare la revisione e pubblicare la versione con conferma esplicita.
- Nel gestore menu Joomla creare una voce JD Learn di tipo catalogo corsi e una voce Area didattica per lo studente, con accessi appropriati. Verificare titolo e collegamento al corso senza dipendere da un template specifico.
- Dall’aula, **Log out** nel modulo nativo **Login** torna alla scheda del corso visibile agli ospiti, oppure alla home se la scheda non è accessibile. Una **Pagina di reindirizzamento dopo uscita** configurata nel modulo ha sempre la precedenza. Fuori dall’aula, ad esempio in I miei corsi, vale il comportamento nativo Joomla: configura una destinazione pubblica per evitare un ritorno alla stessa pagina riservata. Gli URL diretti dell’aula restano protetti.
- Effettuare l'iscrizione manuale autorizzata o il flusso di iscrizione configurato; accedere come studente, aprire il corso, completare la lezione e verificare la persistenza del progresso al nuovo accesso. Con un secondo account non iscritto verificare che una lezione riservata non sia accessibile.
- Solo dopo questo percorso aggiungere quiz, provider video e attestati, provando ciascuno separatamente. Una nuova versione pubblicata non modifica lo storico degli iscritti; usare la migrazione esplicita se prevista. In caso di errore verificare dashboard, permessi, stato del corso, configurazione e log redatti, senza modifiche SQL dirette.

## 5. Aggiornamento, backup e rollback

1. Prima dell'upgrade, leggere changelog e compatibilità della candidata, verificare versione e checksum. Mettere il sito in manutenzione, fermare Scheduler e worker; acquisire un backup coerente di database, file Joomla, configurazione, storage privato esterno e chiavi necessarie. Custodire i segreti separatamente e verificare che il backup sia ripristinabile sul clone.
2. Installare il nuovo package completo tramite il gestore Joomla o, soltanto dopo pubblicazione autorizzata, usare Sistema → Aggiornamenti → Estensioni con feed HTTPS e checksum. Conservare override, impostazioni dei plugin, template email e configurazione Scheduler; l'upgrade non deve resettarli. Non disinstallare prima di aggiornare.
3. Verificare versione, corsi e versioni pubblicate, iscrizioni, progressi, quiz, attestati, ACL, override, provider, coda e task prima di riattivare il servizio. Non considerare sufficiente il solo messaggio di installazione riuscita.
4. Se l'upgrade fallisce, conservare diagnostica redatta e mantenere il sito in manutenzione. Ripristinare insieme database, filesystem, configurazione e storage dello stesso punto di backup, non eseguire downgrade SQL selettivo. Controllare documenti protetti, accessi e code, riconciliare invii incerti prima di riattivare i worker. La disinstallazione conserva le tabelle didattiche ma non è un backup; ripristinare il feed non ripristina i siti già aggiornati. Seguire [procedura di recupero](JOO_INSTALL_RECOVERY_PERFORMANCE.md).

Se il controllo preliminare del pacchetto segnala un riferimento a una categoria Joomla mancante, non sostituisce la categoria. Su una copia di prova ottenuta da un backup verificato, correggere esplicitamente le assegnazioni nella versione precedente funzionante; riprovare l’aggiornamento solo dopo le verifiche di storico e accesso.

## 6. Evidenza DOC-01 — collaudo da registrare

La CI esegue installazione pulita, default sicuri, upgrade con dati/configurazioni esistenti e restore su ambiente disposable. Sul sito di collaudo ripetere i passi 1–5 con entrambi i manuali IT/EN. Registrare versione Joomla/PHP/DB, commit, SHA-256 del package, data, ruolo, passaggi, esito osservato e riferimenti redatti nel testbook. Stato accettazione manuale: **Non eseguita**. Non pubblicare la stabile prima del gate IMP-10.
