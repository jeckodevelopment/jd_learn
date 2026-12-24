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


## Ricollaudo ufficiale su tst — 24 dicembre 2026, ore 23:54–23:56 CET

Pacchetto ufficiale `JD-Learn-0.74.86-dev`, [run 51680435689 / artefatto 17806789474](https://github.com/jeckodevelopment/jd_learn/actions/runs/51680435689/artifacts/17806789474), head verificata `40571d395c491d54557fd88e0b707de291f61c3a`, merge #2276 `a476fe96c1f4b7cceab958b5cf0f108839d40022`. SHA-256 archivio Actions `dd115fc8ef51ba93b85acf6cab1ccd306690421669700c097f15f9ff191090e9`; SHA-256 ZIP Joomla interno `1f958e7ff54fc80b44914561e26118ec800c68010581d6b83009c218bdfd2426` verificato sul checksum incluso, ZIP integro. Installazione Joomla nativa riuscita; Extensions: Manage mostra tutte le 13 estensioni JD Learn alla 0.74.86.

- Ripetuto scenario #2275 sul corso #10, V3 draft ID16: creata solo lezione facoltativa HTML5 #31 senza file. Joomla segnala pubblicazione bloccata. Editorial preview mostra **No video file is attached yet.**, non più revoca accesso. Rimosso soltanto #31 con conferma nativa: bozza torna alle due lezioni iniziali #27/#28 e rimane Draft; corso Published non modificato. La prova in anteprima non ha registrato progressi.
- Corso #6 V1 pubblicato, lezione #7 Protected local MP4: anteprima autorizzata carica il video, durata 25 s, readyState 4; Play reale, currentTime 6.392707 s e paused=false. Nessuna modifica al corso o ai materiali. Non è stato necessario modificare impostazioni di consegna o credenziali.
- I controlli leggeri e le quattro integrazioni DB/PHP, Chromium e CSV della PR #2276 sono 7/7 verdi. La prova HTTP nativa già esistente distingue il caso autorizzato 422 dal diniego, preserva l'anteprima valida; la regressione del client conserva 403/404 e separa il 422 sconosciuto. Questi risultati sono distinti dalla prova sopra.

## Accettazione integrale VID-06, cumulativa sul componente

| Criterio | Evidenza |
|---|---|
| consent_gate | Reale tst .83 con CMP Klaro per tre provider: rifiuto/consenso selettivo/revoca; .85 policy senza CMP fa fail-closed in aula Safari e anteprima, HTML5 indipendente, iPhone positivo. [Verdetto CMP](QA_EVIDENCE_2026-12-24_TST_PRIVACY_CMP.md) e [ricognizione browser](QA_EVIDENCE_2026-12-24_PRIVACY_REAL_NETWORK_STORAGE.md). |
| error_messages | YouTube indisponibile reale .85 metadati specifici e anteprima provider unavailable; HTML5 file mancante ora specifico .86; Vimeo demo indisponibile e fonte autorizzata funziona ([VID-02/PVD-03](QA_EVIDENCE_2026-12-24_VID02_PVD03_REAL_PROVIDERS.md)); Stream invalid source e permesso Read negato distinto da Edit operativo ([Stream credenziali](QA_EVIDENCE_2026-12-24_STREAM_CREDENTIALS_ROTATION_FULL.md)); risposta 403 per revoca accesso [Stream resume](QA_EVIDENCE_2026-12-24_STREAM_RESUME.md). [STU-03](QA_EVIDENCE_2026-12-20_STU03_CROSS_DEVICE_RETRY.md) reale avviso offline e recupero rete. Classificazione di tutti i codici noti tramite contract SDK controllato distinta dalla prova reale. |
| no_false_progress | Vimeo su .69 errore diritti, 0% invariato; [Vimeo a mezzo rate e policy](QA_EVIDENCE_2026-12-19_SUZ_LOCAL_ESSENTIAL_VIMEO.md) adapter disabilitato senza iframe/credito, ripristino e completamento naturale; anteprime reali senza progressi, revoca Stream e storico Completed preservato .85; retry offline reale e [PRO-06](QA_EVIDENCE_2026-12-24_PRO06_PHYSICAL_DEVICES.md) cumulativi, protezioni HTTP nativamente verificate. |
| cmp_integration | Klaro reale su tst .83, interruttori selettivi e revoca distinta per tre provider con rimozione player, Stream avviato realmente; .85 prove browser/consenso mancato, iframe assenti, alternative locali. |

**VID-06: superato cumulativamente 4/4**. Il caso .85 fallito resta nel registro storico e il ricollaudo .86 lo risolve; non si promette un messaggio differente per qualunque futuro codice non documentato dagli SDK o un audit universale di hosting/CSP; tali perimetri e i collaudi prestazionali rimangono separati.
