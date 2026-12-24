# Collaudo #2262 — limite PHP MP4, 24 dicembre 2026

**Difetto riprodotto e corretto; ricollaudo nativo della build ufficiale .84 su tst superato (scenari puntuali).** Tst Joomla 6.2.2/.83, PHP 8.5.14, `upload_max_filesize=32M`, `post_max_size=32M`, limite video componente 250 MiB, storage cifrato gestito e consegna PHP protetta. Questi sono valori reali osservati in Joomla; capacità/quota storage, CDN e throughput non sono certificate. Il successivo login frontend su tst ha risposto `HTTP 503 connection timeout`, poi il browser ha perso accesso alla bozza; i test di upload qui riportati sono su Joomla isolato, non su tst.

## Riproduzione e ricollaudo
a) Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, installazione nativa pacchetto ufficiale `pkg_jlms-0.74.83-dev.zip`, SHA256 `d342ffc9c7e852f79547d3c609c73ff043f69322b8123a33c1fac3360a21ba50` ([artifact](https://github.com/jeckodevelopment/jd_learn/actions/runs/51377245297/artifacts/17681724065)). PHP isolato impostato 32M upload/post, memoria 2G, componente 250 MiB, storage gestito, SMTP non inviato. MP4 H.264 silenziosi da 25 secondi con atom MP4 `free` valido per centrare i byte, generati da fixture sintetica; 31 MiB = 32505856 byte, 33 MiB = 34603008 byte.

| Caso nell’editor amministrativo nativo Chromium | Prima (.83) | Con la patch isolata |
|---|---|---|
| MP4 31 MiB come nuova sorgente | 303, Video processed, sorgente allegata | 303, Video processed, sorgente allegata |
| MP4 33 MiB come sostituzione | 200 dashboard JD Learn senza errore; asset originale conservato | 413 `The file or request exceeds the effective upload limit.`; asset, source revision, lesson revision, durata, hash riferimenti e parametri identici |
| GET sul task | n/a | 405 |
| POST privo di CSRF sul task | n/a | 403, stato immutato |

Il `post_max_size` fa scartare tutto il corpo multipart prima del dispatch; il task nascosto si perde. Il semplice action del form con `&task=videofile.upload` preserva il dispatch al controllo 413 già esistente. Campo task nel body conservato per compatibilità; metodo, CSRF, ACL, controller, upload-service e renderer non modificati. Nessun test automatico o workflow CI modificato. La prova dopo la patch è su copia locale, non sulla futura ZIP ufficiale .84.

## Ricollaudo reale su tst — 24 dicembre 2026, 11:25–11:39 UTC

Joomla 6.2.2, sito QA autorizzato (nessuna produzione); installazione da System → Install → Extensions → Upload Package File del pacchetto ufficiale `.84` della PR #2263, [artifact](https://github.com/jeckodevelopment/jd_learn/actions/runs/51558403604/artifacts/17757081746), SHA256 interno `0bb3490a8aabeac0fe2c2c20e7746ba7da1e4d9686e6c2b6787356d262d097c5`, verificato con SHA256SUMS. Joomla ha mostrato “Installation of the package was successful”; in Manage → Extensions, 13/13 risultati JD Learn (package + 12 costituenti) hanno versione 0.74.84 ed erano abilitati. I 10 corsi preesistenti erano presenti.

| Prova manuale nativa sul target | Risultato osservato |
|---|---|
| Corso QA #10, versione 15 V2 in bozza, modulo #18, lezione HTML5 sintetica #26 | Creata; versione pubblicata non modificata |
| Upload del MP4 silenzioso 31 MiB (32505856 byte) tramite Upload MP4 | Success: Video processed; file allegato e durata rilevata 25 s; nessun blocco preliminare |
| Tentativo di sostituirlo con MP4 33 MiB (34603008 byte) | Pagina Joomla Error: 413, `The file or request exceeds the effective upload limit.`; URL `task=videofile.upload`, nessun ritorno silenzioso alla dashboard |
| Ritorno e nuova lettura server della lezione | File ancora allegato, durata 25 s, assenza di blocchi preliminari; non è una comparazione hash/DB sul target |
| Editorial preview della stessa lezione | HTML5 readyState 4; pausa a 14,6323 s, ripresa, `currentTime=25`, `duration=25`, `ended=true`, `playbackRate=2`; nessun progresso discente attribuito; velocità ripristinata 1× |
| Pulizia | Eliminata soltanto la lezione #26 in bozza mediante conferma nativa; `Curriculum updated`, di nuovo 1 modulo / 2 lezioni originali; raccolta fisica eventuali file orfani non attestata |
| Regressione Cloudflare Stream | Corso QA #7, V2 in bozza #9, lezione #9: iframe del provider reale, riproduzione effettiva fino a `currentTime=25.00789`, `duration=25.00789`, `ended=true`, `readyState=4`; anteprima editoriale, nessuna attribuzione di credito |
| Diagnostica reale | Private material storage e Certificates: directory/protezioni locali verificate nella diagnostica operativa; configurazione HTML5 `Bounded PHP delivery enabled` con invito a verificare quote, Range e autorizzazioni; analizzatore MP4 built-in disponibile. Il pannello non espone quota fisica residua né quote del piano Cloudflare; nessuna dichiarazione di capacità CDN o carico concorrente |

Il sito è stato raggiunto e usato normalmente dopo il rinnovo del form di login. La sessione front-end della prova discente non è stata autenticata; l'utente sintetico #257, riattivato soltanto per tale prova, è stato ribloccato e osservato con `Last Visit: Never`. Non sono state inviate email, alterate le impostazioni del traffico, pubblicate versioni didattiche o modificati i workflow CI.

**Esito:** correzione #2262 confermata sul target (QA-20261224-TST-084-MP4-LIMIT); prova Stream/HTML5 supplementare (QA-20261224-TST-084-EDITORIAL-PLAYBACK). LES-04 resta Parziale: capacità/quote effettive storage e CDN/provider, dimensionamento e riscontri di carico restano aperti; VID-02/STU-05 restano Parziali per la matrice discente/browser/provider. Nessuna promozione integrale: 197/234, 21 parziali, 16 non eseguite.
