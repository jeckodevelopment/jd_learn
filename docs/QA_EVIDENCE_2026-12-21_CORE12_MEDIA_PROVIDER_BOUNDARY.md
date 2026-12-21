# CORE-12 — Media Manager, provider configurati e consegna privata
**Esito: Superata per `media` e `media_providers`, CORE-12/AC-02/67 nel perimetro 1.0.0.** 21 dicembre 2026. Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, installazione nativa dello [ZIP CI 0.74.79-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50877465503/artifacts/17471682169), interno SHA-256 `9c068f0ef32b2e92fd3140ca0897edc04c662e65185b337b30f7975f6879668e`, isolato; Nginx con cache proxy e root privata allegati fuori DocumentRoot (0700). Riscontro hosting reale: Joomla 6.2.2, Atum/Cassiopeia, Chromium, .78-dev da [#2223](https://github.com/jeckodevelopment/jd_learn/pull/2223), solo tst. Utenti, corsi e materiali sintetici; nessuna modifica in produzione.

## media — selezione nativa, senza permesso di upload
Sul clone .79, un operatore ordinario delegato alla modifica del corso con accesso al Media Manager ma senza permesso Joomla di creazione file apre **Course cover → Select**. L'iframe Joomla `com_media` elenca il provider **Local** e la cartella di prova. Il comando Upload non è esposto. Seleziona un JPEG pubblico già esistente (480×270) dalla vista nativa, senza caricare file dall'account delegato, e inserisce un alt. Il salvataggio **Save and open curriculum** conferma **Course saved.**; riaprendo l'editor permangono immagine e alt. Nessuna estensione o codice Joomla modificato.

Su tst .78, in un corso distinto, selezione del PNG dimostrativo nel provider nativo Local, alt esplicito, salvataggio e controllo in sessione anonima: la scheda carica realmente l'immagine dallo stesso sito (naturalWidth 225, alt esatto), ma non mostra iframe, video, host dei provider o collegamenti ai controller riservati. Ripristinate copertina e alt inizialmente vuoti; nessun cambiamento a versioni, storico o iscrizioni.

## media_providers — configurazione reale e separazione dagli asset pubblici
Prove del 21 dicembre su corsi di QA effettivamente aperti su tst, con utenti di test o anteprima editoriale autenticata, non endpoint simulati:

| Adapter | Riscontro |
|---|---|
| YouTube | Fonte pubblica ufficiale salvata nel normale editor; player ufficiale caricato, titolo e durata 9:57 letti dal provider. Seconda fonte di prova: durata 22:24. Il tempo resta a 0 dopo Play; non si attribuisce una causa e non si marca collaudata la riproduzione YouTube. Non sono richiesti segreti account per referenze YouTube pubbliche. |
| Vimeo | Fonte configurata su clip di prova, riferimento salvato e anteprima ufficiale caricata; riproduzione verificata in [verbale hosting Vimeo](QA_EVIDENCE_0.74.69_2026-12-18_VIMEO_AND_CONSULTATION.md). Nessun riferimento Vimeo riservato in questo rapporto. |
| Cloudflare Stream | Account di test reale già configurato; riscontro di player privato, grant a tempo, completamento e rinnovo con ACL, [verbale di fruizione e revoca](QA_EVIDENCE_2026-12-20_ISC07_ACCESS_RENEWAL.md) e [scadenza effettiva](QA_EVIDENCE_2026-12-21_VID05_STREAM_EXPIRY.md). Nessuna credenziale, risposta firmata o chiave riportata. |
| HTML5 locale | Su .78, file protetto 25 s configurato dall'editor; anteprima autentica nel solo backend, 480 px e oltre 3 s. Aula di discente Registered da 0% a 100% senza ricaricamento, stessa iscrizione/edizione/versione. Non è un link pubblico della cartella Media Manager. |

**AC-02/67, consegna dietro proxy sulla candidata esatta.** Caricamento multipart dal form Joomla di un allegato privato sintetico da 115.023 B; pubblicazione nativa, accesso da **Enroll and start**, raccolta dell'effettivo URL Download dall'aula. Il titolo/nome non sono presenti nella promozionale. Stesso URL emesso dal componente per tutti i controlli, nessun identificativo modificato. Cache Nginx abilitata per i 200 pubblici, senza ignorare `Cache-Control`, inoltro Range/If-Range.

| Contesto sul medesimo URL | GET | HEAD | GET Range |
|---|---:|---:|---:|
| Studente iscritto attivo | 200 | 200 | 206 |
| Secondo discente autenticato, su altro corso | 404 | 404 | 404 |
| Ospite | 401 | 401 | 401 |
| Stesso studente dopo sospensione nativa, senza logout | 403 | 403 | 403 |
| Stessa sessione dopo riattivazione nativa | 200 | 200 | 206 |
| Ospite dopo sospensione e dopo riattivazione | 401 | 401 | 401 |

21 richieste: nessun HIT. GET autorizzato byte-identico (SHA-256 `2f1189b2822dcf2131bc63aa90f5742bd0c3192b4c7c02c89e1ea460ce1ff5f5`); HEAD corpo vuoto e lunghezza corretta; Range attraversa il punto 64 KiB, restituisce esattamente i 64 B richiesti con Content-Range; ETag e private/no-store. Nei rifiuti niente byte del file, Content-Disposition o Content-Range. Sul precedente clone ospitato .69, la revoca del gruppo Registered ha già negato il normale link dell'allegato (403), con successivo ripristino degli stessi byte nella medesima sessione: [verbale KX](QA_EVIDENCE_0.74.69_2026-12-18_KX_NATIVE_LOT06.md). Il proxy e la verifica Range ora sono osservati sulla candidata, senza inferire la configurazione interna del target.

**Limiti:** [specifica funzionale](specifications/Specifica_funzionale_LMS_Joomla_1.0.md) AC-02/67: selezione con ACL senza upload e frontiera di consegna privata. Queste prove attestano Media Manager, configurazione dei quattro provider e separazione degli asset; non il playback integrale di tutti i provider, l'audit di ogni topologia storage/alias di LES-03, la sicurezza indipendente o altri hosting. Nessuna estensione del perimetro, né modifica alla configurazione del target.
