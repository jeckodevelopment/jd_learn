# LES-03 — Storage protetto su Windows e Unix

**Esito: parziale.** Prove Windows e Unix superate. Rimane il controllo ambientale degli accessi diretti al blob locale gestito tramite alias e CDN del sito di destinazione. Nessuna promozione del requisito.

## Build e ambienti

21 dicembre 2026. [ZIP ufficiale 0.74.79-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50877465503/artifacts/17471682169), SHA-256 interno `9c068f0ef32b2e92fd3140ca0897edc04c662e65185b337b30f7975f6879668e`. Dati esclusivamente sintetici.

- **Windows:** Joomla 6.2.1, Windows Server 2025, Apache 2.4.55 Win64/mod_php, PHP 8.4.29, MySQL 8.4.13. [Job Windows verde](https://github.com/jeckodevelopment/jd_learn/actions/runs/50888857030/job/157079553708), fixture di prova separata dal rilascio, commit `2a34e02fe9c7a1093ce146146020df7431b11f08`.
- **Unix:** Joomla 6.2.1, PHP 8.4.28 e MariaDB 11.8.9, Nginx con cache proxy attiva e inoltro Range. Due cloni separati: modalità gestita e radice privata esterna.
- **Hosting di prova:** Joomla 6.2.2, 0.74.78-dev [#2223](https://github.com/jeckodevelopment/jd_learn/pull/2223). Prova complementare di riproduzione HTML5 protetta fino al 100%, non prova di accesso storage tramite un CDN.

## Esiti

1. **Consegna dei materiali riservati.** Dal normale form Joomla, un allegato sintetico è stato scritto nella radice privata Windows, sorella della document root. Impostando temporaneamente per lo storage la directory pubblica `images`, il form ha dato 503 senza aggiungere file o record. Ripristinando la radice privata, pubblicazione e download sono riusciti. Sul link emesso dall'aula: GET 200, HEAD 200 senza corpo, Range 206 con intervallo byte per byte, ETag e private/no-store; ospite 401 e altro discente 404 per tutte e tre le richieste, senza byte del file. Allegato 115.024 B, SHA-256 `ee2b760f0488e76ff628e54b9aaa0612f68582a1ffb86bc8ba30c92b2842790c`.
2. **Range MP4 protetto.** Nei due cloni Unix, H.264 riprodotto per oltre 1 s; GET/HEAD/Range 200/200/206 precisi per il discente autorizzato, ospite 401 prima e dopo l'accesso autorizzato; nessun HIT per il percorso protetto.
3. **Separazione dello storage pubblico.** I due proxy di prova avevano un alias esplicito solo per una radice pubblica separata. Il suo MP4 intenzionalmente pubblico restituiva 200/200/206 con i byte attesi. Nessun alias configurato mappava la radice privata. Il rifiuto dopo scadenza dell'URL emesso direttamente da [Cloudflare Stream](QA_EVIDENCE_2026-12-21_VID05_STREAM_EXPIRY.md) riguarda il video di quel provider, non un blob locale dietro CDN.

Non è stata esercitata la verifica diretta GET/HEAD/Range del blob locale gestito attraverso alias o CDN dell'ambiente finale. Un file volutamente pubblico resta pubblico; la protezione degli URL non impedisce la registrazione o la copia da parte di un utente autorizzato. Nessuna modifica al core Joomla, nessun accesso alla produzione.
