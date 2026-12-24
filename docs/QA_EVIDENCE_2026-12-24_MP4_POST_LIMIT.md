# Collaudo #2262 — limite PHP MP4, 24 dicembre 2026

**Difetto riprodotto e correzione locale verificata, ricollaudo hosting pendente.** Tst Joomla 6.2.2/.83, PHP 8.5.14, `upload_max_filesize=32M`, `post_max_size=32M`, limite video componente 250 MiB, storage cifrato gestito e consegna PHP protetta. Questi sono valori reali osservati in Joomla; capacità/quota storage, CDN e throughput non sono certificate. Il successivo login frontend su tst ha risposto `HTTP 503 connection timeout`, poi il browser ha perso accesso alla bozza; i test di upload qui riportati sono su Joomla isolato, non su tst.

## Riproduzione e ricollaudo
a) Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, installazione nativa pacchetto ufficiale `pkg_jlms-0.74.83-dev.zip`, SHA256 `d342ffc9c7e852f79547d3c609c73ff043f69322b8123a33c1fac3360a21ba50` ([artifact](https://github.com/jeckodevelopment/jd_learn/actions/runs/51377245297/artifacts/17681724065)). PHP isolato impostato 32M upload/post, memoria 2G, componente 250 MiB, storage gestito, SMTP non inviato. MP4 H.264 silenziosi da 25 secondi con atom MP4 `free` valido per centrare i byte, generati da fixture sintetica; 31 MiB = 32505856 byte, 33 MiB = 34603008 byte.

| Caso nell’editor amministrativo nativo Chromium | Prima (.83) | Con la patch isolata |
|---|---|---|
| MP4 31 MiB come nuova sorgente | 303, Video processed, sorgente allegata | 303, Video processed, sorgente allegata |
| MP4 33 MiB come sostituzione | 200 dashboard JD Learn senza errore; asset originale conservato | 413 `The file or request exceeds the effective upload limit.`; asset, source revision, lesson revision, durata, hash riferimenti e parametri identici |
| GET sul task | n/a | 405 |
| POST privo di CSRF sul task | n/a | 403, stato immutato |

Il `post_max_size` fa scartare tutto il corpo multipart prima del dispatch; il task nascosto si perde. Il semplice action del form con `&task=videofile.upload` preserva il dispatch al controllo 413 già esistente. Campo task nel body conservato per compatibilità; metodo, CSRF, ACL, controller, upload-service e renderer non modificati. Nessun test automatico o workflow CI modificato. La prova dopo la patch è su copia locale, non sulla futura ZIP ufficiale .84.

## Ricollaudo su tst indispensabile
Installare `.84` verificata; sulla bozza di test caricare MP4 entro il cap PHP e tentare sostituzione oltre il cap, verificando 413 e ricontrollando riferimento/lezione precedente; rimuovere soltanto l'asset di prova. Restano dimensionamento hosting/provider e validazione della capacità; LES-04 non diventa Superata per il solo fix.
