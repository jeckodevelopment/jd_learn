# VID-06 — Errori reali YouTube e anteprima HTML5 senza file (#2275)

24 dicembre 2026, tst Joomla 6.2.2, JD Learn 0.74.85-dev, [pacchetto ufficiale #2266](https://github.com/jeckodevelopment/jd_learn/actions/runs/51631404084/artifacts/17786009837), merge `c357e63bd562767235c9d4766a0fa73fe15e10df`. Browser cloud Chromium, sessione amministrativa autorizzata, corso di test #10, Version 3 draft ID 16, due lezioni iniziali (#27 YouTube, #28 Vimeo). Non modificata la versione pubblicata. Nessuna credenziale o sorgente privata acquisita.

## YouTube — prova negativa, esito positivo

Lezione opzionale temporanea #29 con riferimento sintatticamente valido ma indisponibile `00000000000`. Il rilevamento durata mostra «This YouTube video is private, unavailable, or cannot be played as an embed.»; si salva durata manuale 25 s, e l'anteprima editoriale mostra «Video provider unavailable.»; nessun progresso da anteprima. Lezione rimossa con la conferma nativa, bozza torna a due lezioni.

## HTML5 senza file — difetto riprodotto

Lezione opzionale temporanea #30, tipo Video, plugin HTML5, nessun MP4 allegato. La bozza viene salvata; il controllo pubblicazione segnala configurazione non supportata e durata mancante, nessuna pubblicazione tentata. L'anteprima autorizzata mostra «Access is no longer available. Reload the lesson.» invece del file mancante. L'editor riporta correttamente «No video file is attached yet.»; il messaggio di accesso non corrisponde alla condizione del file. Rimossa solo #30, due lezioni iniziali restano nella bozza. [Issue #2275](https://github.com/jeckodevelopment/jd_learn/issues/2275).

## Candidata .86 da ricollaudare

- Dopo l'autorizzazione `lessonForEdit`, una lezione video HTML5 priva di sorgente restituisce il caso esplicito 422 `COM_JLMS_VIDEO_FILE_MISSING`. Conservata 404 per lezione non video o fuori perimetro e 401/403/404 del client. Nel player comune l'esito specializzato è riconosciuto solo nell'anteprima editoriale e solo con il codice e status allowlist; non viene usato il testo arbitrario del server. Riusa la traduzione già disponibile. Nessun cambiamento ai progressi discente, grant, consegna file, policy o dati.
- Verifica locale: la suite esistente `tests/video-player.mjs` passa, inclusi esiti 422 specifico, 403/404 e 422 sconosciuto. Il controllo HTTP esistente su HTML5 verifica 422 prima del primo upload, usando la lezione nativa autorizzata; da eseguire in CI. Python sintassi verificata; PHP non disponibile nel computer di controllo locale.
- Ricollaudo reale richiesto sul pacchetto ufficiale: ripetere una sola lezione HTML5 facoltativa senza MP4, attendere «No video file is attached yet.», rimuovere fixture e verificare anteprima MP4 valida e accesso invariati. Accettazione VID-06 ancora Parziale in attesa, nessuna nuova chiusura dal solo fix.
