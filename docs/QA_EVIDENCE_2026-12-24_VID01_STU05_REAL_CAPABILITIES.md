# VID-01 / STU-05 — Capacità e preferenze dei quattro provider reali

24 dicembre 2026, Joomla 6.2.2/PHP 8.5.14, istanza di collaudo tst, versione 0.74.85-dev, PR #2266, merge `c357e63bd562767235c9d4766a0fa73fe15e10df`, [artefatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51631404084/artifacts/17786009837). Prove eseguite dal titolare su Safari/macOS, account discente QA Player e anteprima editoriale per la nuova bozza Vimeo. Nessun riferimento privato, URL firmato o segreto riportato.

## Nuova campagna su tst (orari CET)

| Provider | Procedura | Evidenza |
|---|---|---|
| YouTube | Corso #10, discente: video, velocità 1,5× dal selettore JD Learn, pausa e refresh; verifica ripresa e velocità, disponibilità sottotitoli | 22:24:33 «funziona tutto». Conferma complessiva; lingue esatte non riportate. |
| HTML5 locale | Corso #6, discente: verifica preferenza 1,5×, modifica 2×, refresh | 22:26:11 «confermo» per HTML5 e Stream. |
| Cloudflare Stream | Corso #7, discente: stessa prova con velocità disponibili | 22:26:11 conferma complessiva. |
| Vimeo | Anteprima lezione nella nuova bozza con video autorizzato, verifica velocità, sottotitoli ove offerti e persistenza al refresh | 22:26:54 «confermo». Non sono forniti lingua, valori esatti né telemetria di questa ripetizione. |

## Evidenze cumulative e limiti

- [VID-02/PVD-03](QA_EVIDENCE_2026-12-24_VID02_PVD03_REAL_PROVIDERS.md): quattro sorgenti reali, playback, trascrizioni/versioning, anteprima, flussi autorizzati; il demo Vimeo originale non riproducibile resta un caso negativo, non sostituito retroattivamente.
- [VID-03](QA_EVIDENCE_2026-12-24_VID03_HTML5_TRACKING_FULL.md): intervalli, resume, fine non sufficiente; Safari Mac/iPhone e Chrome Android fisici, insieme al [collaudo STU-03](QA_EVIDENCE_2026-12-20_STU03_CROSS_DEVICE_RETRY.md). Non si inferisce che ogni combinazione di player/browser abbia avuto una misurazione di velocità.
- [Vimeo velocità](QA_EVIDENCE_0.74.69_2026-12-18_VIMEO_AND_CONSULTATION.md): 1,25× effettivo conservato, 100% invariato; [sottotitoli Vimeo](QA_EVIDENCE_0.74.69_2026-12-18_CATEGORY_FINDER_AND_VIMEO_CAPTIONS.md): English reale e preferenza conservata attraverso nuova lezione senza traccia, 0% invariato. [Metà velocità e fallback](QA_EVIDENCE_2026-12-19_SUZ_LOCAL_ESSENTIAL_VIMEO.md): 0,5× reale, ripresa, adapter disabilitato e riabilitato senza credito indebito; consenso non espresso, zero iframe.
- [Stream/HTML5 anteprima](QA_EVIDENCE_2026-12-23_TST_BROWSER_VIDEO.md): Stream reale 1,5×, HTML5 preferenza 1,5×; nuove iscrizioni 0%, storici immutati. [HTML5 .84](QA_EVIDENCE_2026-12-24_MP4_POST_LIMIT.md): 2× effettivo, riproduzione intera e ripristino. [Stream Safari .85](QA_EVIDENCE_2026-12-24_STREAM_RESUME.md): posizione/completamento, errore 422 corretto e ricollaudato. [CMP reale](QA_EVIDENCE_2026-12-24_TST_PRIVACY_CMP.md) e [protezione poster/Stream](QA_EVIDENCE_2026-12-24_EDGE12_REAL_POSTER_AND_SIGNED_URLS.md).
- Contratto comune e separazione delle capacità in `component/media/js/video.js`, plugin `plugins/jlmsvideo/{youtube,vimeo,html5,cloudflarestream}`, `docs/VIDEO.md`, `tests/video-player.mjs`: opzioni filtrate, fallback su rate non offerto, tracce opzionali, storage negato, preferenze locali al browser, parametri iniziali YouTube/Stream. Queste prove sono controllate e non sono una nuova campagna di dispositivi reali. Nessuna promessa di sincronizzazione tra dispositivi o di sottotitoli su sorgenti che non espongono tracce. Le attribuzioni e i controlli del provider rimangono del provider.

## Esito

| Requisito | Criteri | Esito cumulativo |
|---|---|---|
| VID-01 | provider_adapters, capabilities, provider_parity | Superata: quattro adapter, capacità opzionali offerte dalla sorgente e controllo comune verificati su Joomla reale, in combinazione con contratto e prove precedenti. |
| STU-05 | speed_control, provider_parity | Superata: velocità e lingua quando offerte, preferenze locali e comportamento al refresh; precedenti prove di effettiva velocità/traccia e assenza di credito da preferenza. Fallback storage non disponibile coperto da contratto controllato, non da Safari fisico. |

Segnalibri e appunti (fase 2), matrice cartesiana di ogni device/provider, classificazione errori, prestazioni, privacy estesa e rilascio sono distinti. Nessuna modifica codice o workflow CI.
