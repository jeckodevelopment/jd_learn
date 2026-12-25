# PBASE-04 — ciclo di vita reale e riconciliazione della matrice provider
25/12/2026, accettazione cumulativa parziale. Candidato ufficiale 0.74.87-dev PR #2279, [pacchetto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385/artifacts/17810093071), ZIP SHA-256 `39f78819f8b59467b2a8e6e19e5236c0611af703c72479cb6c2904fcebd12d00`. Nessun cambio runtime, workflow o criterio normativo.

## Prove nuove
- Clone isolato Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9 / Chromium 156. Upgrade tramite installer nativo dal precedente clone .67 a .86. Corso sintetico #11 V11: riferimenti ai quattro provider configurati localmente senza richieste a servizi esterni; corso #12, V12, lezione HTML5 #14 con MP4 H.264 sintetico 25 s caricato dal form Joomla, iscritto Registered #23. Riproduzione effettiva 7,0189 s, pausa e reload a 7,019 s.
- Configurazioni miste prima dell'upgrade: Stream attivo/playback attivo con marker esterno sintetico, HTML5 attivo/playback attivo, Vimeo attivo/playback off/TTL654, YouTube disabilitato/playback on/TTL765. Conteggi riferimenti 1/2/1/1, un progresso video non vuoto; override e blob MP4 reali. Upgrade nativo .86 → .87: impostazioni provider, nove tabelle di dati (corsi, versioni, lezioni, iscrizioni, progressi, allegati, tentativi, documenti attestati, mail queue) e hash blob/override identici; 13/13 estensioni.
- Disinstallazione nativa nel solo clone: componente e provider rimossi; nove tabelle, file, override e marker esterno invariati. Reinstallazione .87: dati e file invariati; tutti i quattro plugin hanno default disattivati e playback off. Dopo ripristino della sola configurazione locale HTML5, stesso discente e iscrizione, player riprende a 7,019 s, readyState=4, durata 25; riproduce fino al termine e corso 100%, Completed. Nessuna chiamata a provider reali durante rimozione; nessun tentativo di rimuovere asset da servizi esterni.
- Stessa installazione .87: HTTP Range in sessione discente sul file privato effettivo, bytes=0-99 e 100-199: 206, Content-Range rispettivamente bytes 0-99/12151 e 100-199/12151, 100 byte ciascuno, private/no-store/no-transform. Range fuori limite e multiplo: 416, Content-Range bytes */12151; ospite 401 senza Content-Range.
- Tst (Joomla 6.2.2/PHP 8.5.14/MariaDB 11.4.13), .87 ufficiale installata con 13/13 estensioni. Corso QA #10, V3 bozza ID16, modulo #19, nuova lezione facoltativa #34. URL YouTube watch, youtu.be e embed, stessa sorgente autorizzata già presente nel corso: ciascun salvataggio e riapertura restituisce esclusivamente lo stesso ID; durata manuale 597 (non misura automatica); URL estraneo rifiutato con Invalid video source; dopo annullamento e riapertura ID corretto mantenuto. 4/4. Rimossa soltanto #34: lezioni originarie #27/#28 invariate, nessuna pubblicazione. Anteprima Vimeo autorizzata su .87 riproduce fino a Replay; nessuna modifica alle credenziali remote. Diagnostica reale .87 mostra Configured e verifica remota pending.
- Le prove storiche già registrate sono riutilizzate secondo il loro effettivo perimetro, senza ricontare altri requisiti.

## Riconciliazione
22 scenari superati, 15 parziali e 3 da eseguire, su 40; nessun fallimento attribuito. La [matrice](specifications/Matrice_collaudo_plugin_video_1.0.csv) conserva precondizioni, azioni e risultati attesi. Nelle evidenze, gli ID puntano al registro MANUAL_QA_EVIDENCE.json; le build storiche sono esplicite: non si dichiara che ogni scenario sia stato ripetuto integralmente sulla .87.

| Scenario | Esito | Riscontro / residuo |
| --- | --- | --- |
| PV-COMMON-01 | Superata | Installazione pulita reale 13/13, quattro plugin inclusi. |
| PV-COMMON-02 | Superata | Default disattivati e playback off; diagnostica distinta configurato/non verificato remoto. |
| PV-COMMON-03 | Superata | Provider dimostrativo effettivamente installato, riproduce e completa senza modifica core. |
| PV-COMMON-04 | Superata | Collisione/major incompatibile senza sostituzione silenziosa e fonte invariata. |
| PV-COMMON-05 | Superata | Ruoli/utenti estranei negati, dati invariati. |
| PV-COMMON-06 | Parziale | Consenso e revoca positivi; resta verifica esplicita di listener/timer dopo cambio lezione. |
| PV-COMMON-07 | Superata | Upgrade nativo, stati misti e rimozione/reinstallazione; disabilitazione Vimeo reale con riattivazione; dati e segreto esterno sintetico preservati. |
| PV-COMMON-08 | Superata | Guide e confronto con form nativi, contratto e dipendenze documentati. |
| PV-YOUTUBE-01 | Superata | Tst .87: watch, short, embed normalizzati allo stesso ID; input estraneo rifiutato, valore anteriore invariato. |
| PV-YOUTUBE-02 | Superata | Player ufficiale effettivamente avviato da discente; nessuna API key amministrativa richiesta. |
| PV-YOUTUBE-03 | Superata | ID sintetico realmente indisponibile nel player/editor; errore controllato senza fallback. |
| PV-YOUTUBE-04 | Parziale | Riproduzione e completamento reali; resta seek alla fine e intervalli ripetuti specifici YouTube. |
| PV-YOUTUBE-05 | Superata | Safari Mac/iPhone fisici, ripresa confermata dopo ricontrollo. |
| PV-YOUTUBE-06 | Superata | Solo risorse same-origin prima del consenso, poi domini YouTube. |
| PV-YOUTUBE-07 | Parziale | Player reale; resta combinazione specifica template custom/branding. |
| PV-YOUTUBE-08 | Parziale | Errore SDK gestito; resta disconnessione/ricreazione reale con ispezione duplicati. |
| PV-VIMEO-01 | Parziale | Sorgente autorizzata riproducibile; manca confronto esplicito URL standard/player con hash preservato e ricerca nei log. |
| PV-VIMEO-02 | Superata | Riproduzione SDK reale, anche anteprima .87; credenziali admin non richieste. |
| PV-VIMEO-03 | Parziale | Demo indisponibile in embed, sorgente autorizzata funzionante; causa dominio non dimostrata. |
| PV-VIMEO-04 | Da eseguire | Resta policy Referrer/CSP incompatibile configurata in ambiente isolato e diagnosi. |
| PV-VIMEO-05 | Superata | Player reale 0,5×, pausa/ripresa, seek senza credito improprio, completamento persistito. |
| PV-VIMEO-06 | Parziale | Blocco/no iframe e revoca reali; resta ispezione esplicita cleanup. |
| PV-VIMEO-07 | Parziale | Errore embed reale e nessun ripiego; hash errato/video eliminato non isolati. |
| PV-VIMEO-08 | Parziale | Sottotitoli Vimeo effettivi e accessibilità cumulativa; resta tastiera + template custom con Vimeo. |
| PV-CLOUDFLARESTREAM-01 | Superata | Account reale con credenziali e permessi validi/insufficienti, configurazione .87, diagnostica locale distinta da remoto. |
| PV-CLOUDFLARESTREAM-02 | Superata | Test reale signed URLs on/off, grant autorizzato e iframe senza firma rifiutato. |
| PV-CLOUDFLARESTREAM-03 | Superata | Grant e dinieghi reali cross-user e dopo revoca. |
| PV-CLOUDFLARESTREAM-04 | Superata | Expiry HLS 200→401, rinnovo negato dopo sospensione, durata residua e storico. |
| PV-CLOUDFLARESTREAM-05 | Superata | Rotazione/revoca reale e ripristino, log hosting/Joomla e storage frontend verificati dal titolare. |
| PV-CLOUDFLARESTREAM-06 | Parziale | Errori remoto/permessi e recupero; manca misurazione di retry limitato su API indisponibile. |
| PV-CLOUDFLARESTREAM-07 | Parziale | Download privato negato; resta embed reale da origine esclusa isolata. |
| PV-CLOUDFLARESTREAM-08 | Da eseguire | Resta carico concorrente autorizzato e conteggio API remota rispetto a timeupdate. |
| PV-HTML5-01 | Superata | Storage privato e consegna applicativa reale, senza path pubblico. |
| PV-HTML5-02 | Parziale | H.264 riprodotto; resta prova reale di codec non supportato e messaggio. |
| PV-HTML5-03 | Superata | Range 206 byte-esatto; fuori limite e multiplo 416 Content-Range */12151; guest 401 senza range. |
| PV-HTML5-04 | Parziale | ID altrui negati, radice pubblica rifiutata; resta traversal esplicito della richiesta. |
| PV-HTML5-05 | Superata | Pausa/seek/resume reali anche dopo reinstallazione e completamento persistente. |
| PV-HTML5-06 | Parziale | V1/V2 servono file storici e diversi; resta tentata cancellazione blob ancora referenziato. |
| PV-HTML5-07 | Parziale | Prerequisiti storage e mancanza file dichiarati; resta disabilitazione delivery con asset protetto già presente. |
| PV-HTML5-08 | Da eseguire | Resta benchmark streaming e occupazione sessione/worker su ambiente di riferimento dichiarato. |

**PBASE-04 resta Parziale.** Residui principali: cleanup e rete reali, hash/domains/Referrer/CSP Vimeo, seek/branding YouTube, origine esclusa e carico Stream, codec/traversal/cancellazione/consegna HTML5, benchmark reale. Non attestati carichi su hosting condiviso, modifiche provider remote o restore su topologia di rilascio. Nessun requisito integrale incrementato.
