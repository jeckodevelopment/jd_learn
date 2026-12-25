# ACC-01 — accettazione cumulativa; PERF-05 — cadenza HTML5

25 dicembre 2026. **ACC-01: Superata 4/4 nel perimetro del componente 1.0.0 (AC-16/90). PERF-05: Parziale.** Nessuna certificazione WCAG 2.2 AA, giudizio universale su contenuti editoriali, temi di terze parti o completamento del gate FE-12.

## Riproduzione e provenienza

Clone Joomla isolato, 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9 / Chromium 156.0.8078.79; aggiornamento con installer nativo dalla .67 al [pacchetto ufficiale .87 PR #2279](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385/artifacts/17810093071), head `7e111154402639f731c936fd62b658007bb8a807`, merge `3ef9dd55161833d8d66b7f610d7c46d65719d326`. SHA-256 ZIP interno `39f78819f8b59467b2a8e6e19e5236c0611af703c72479cb6c2904fcebd12d00`. Corso sintetico #11 V11 con lezione #10 e quiz #11, enrollment Registered #23; mail disattivata, nessun servizio esterno chiamato.

Il titolare ha eseguito separatamente la verifica assistiva sul quiz dell'istanza ospitata tst: alle 11:56:53 CET gli è stato chiesto esplicitamente di avviare un quiz come discente con VoiceOver e controllare lettura di timer, domanda, risposte e pulsanti di salvataggio/consegna; alle **11:58:58 CET del 25/12** ha confermato «Funziona». Era stato fornito il link al corso QA #5 o, in alternativa, un altro quiz di test già disponibile. Il titolare non ha precisato ID effettivo, modello/device, versione browser o singoli annunci; non si attribuiscono dettagli non forniti. Ultima build verificata direttamente su tst: .86; la .87 è stata installata e verificata sul clone isolato, non su tst. I cambiamenti .86→.87 riguardano diagnostica e campi lezione, non il timer/runtime quiz.

## ACC-01 — mappa dei quattro criteri

| Criterio | Evidenza cumulativa |
| --- | --- |
| accessible_css | [Matrice visuale](QA_EVIDENCE_0.74.67_2026-12-15_FRONTEND_VISUAL_MATRIX.md), [JOO-02/UI-27](QA_EVIDENCE_2026-12-24_FRONTEND_REAL_DEVICES.md), [DOC-06](QA_EVIDENCE_2026-12-24_DOC06_VOICEOVER.md): 162 combinazioni su tre configurazioni CSS, due template realmente installati, larghezze e focus; 18 layout, mobile, zoom reale 200%, tastiera e VoiceOver su sei viste, iPhone corso/aula. |
| wcag_keyboard | Quiz a tempo .87: Open quiz, Start a new attempt, scelta radio con Space, Tab fino a Clear selection, Save answers, Submit attempt, link storico e ritorno. Focus visibile (box shadow sul pulsante Save answers), stato salvataggio confermato, timer 1:59→1:47, elemento role=timer aria-live=off, stato polite e avvisi role=alert; quiz 1/1 passato. L'iscrizione #23 risulta 2/2 completata. Ultima conferma reale VoiceOver del titolare su tst, come sopra. |
| wcag_visual | A 640 CSS px sul quiz .87, larghezza documento 640 px, contrasto timer e stato iniziale 15,23:1, Save 11,33:1, Submit 14,4:1; cumulativo con zoom reale 200%, reflow 320 e prove IT/EN. Immagine informativa con alt obbligatorio ed errore conservativo, decorativa con alt vuoto: [prove reali](QA_EVIDENCE_0.74.69_2026-12-18_YYD_NATIVE_LOT08.md#immagine-informativa-e-decorativa). |
| captions | MP4 sintetico H.264 silenzioso di 70 s, upload nativo; 2 cue WebVTT e trascrizione conservati, pubblicazione positiva. Discente: Caption language selezionabile con tastiera, track locale en showing e primo cue attivo a 3,0126 s (video readyState=4), testo effettivamente visualizzato; Off disabilita la traccia, trascrizione espandibile e visibile. Cumulativo con [Vimeo English effettivo](QA_EVIDENCE_0.74.69_2026-12-18_CATEGORY_FINDER_AND_VIMEO_CAPTIONS.md#sottotitoli-vimeo), [preferenze reali nei quattro provider](QA_EVIDENCE_2026-12-24_VID01_STU05_REAL_CAPABILITIES.md) e test nativi di validazione, sostituzione/revisione, isolamento e rigetto della divulgazione. |

### AC-90 — tempo aggiuntivo

Sul clone .87 l'amministratore ha usato il form Joomla **Quiz extra time** e autorizzato 5 minuti per l'iscrizione #23, con motivo sintetico, revision 1, operatore e UTC nel registro. Tentativo precedente e deadline rimasti invariati, durata del tentativo successivo 420 s (120+300), avvio alle 10:28:05 UTC e deadline 10:35:05 UTC; risposta salvata e 1/1 superato. Conferma VoiceOver del quiz da parte del titolare separata da questa misurazione locale; non sostituita da AX tree. Nessuna voce di audit sensibile acquisita.

La mappa copre i quattro criteri ACC-01 con prove cumulative native, browser e tecnologia assistiva reale nel perimetro JD Learn. Le combinazioni esaustive FE-12, audit indipendente/attestazione WCAG, accessibilità di PDF e media degli autori e dei provider fuori dal controllo del componente restano distinti.

## PERF-05 — riscontro parziale AC-37/52

Tre prove di fruizione MP4 reale con impostazioni nominali 15/20/30 s sul clone .87. Richieste video.save HTTP 200: 15 s, delta periodici 16,356/15,789 s e pausa 14,845 s; 20 s, 20,624/22,087 s e invio ravvicinato 1,020 s dopo pausa/completamento (tempi osservati, non promessa rigida di 22 s); 30 s, 28,429 e 57,464 s dal play, delta 29,035 s. A 63,064 s è stata interrotta deliberatamente la richiesta di pausa nel solo browser di test; retry a 65,644 s, stesso hash del corpo e HTTP 200 (2,580 s). Riapertura del video completato: 0 s, conforme al rivedi. Nessun corpo della richiesta, token o dato personale conservato in questo rapporto.

Mancano misure di cadenza dei tre provider esterni con video sufficientemente lunghi, mobile e quiz con più domande, salvataggio raggruppato/retry e scadenza/revoca nell'intera matrice; PERF-05 non promosso a superato. Nessuna prova di carico sullo shared hosting o nuova CI.

Totale a valle dell'integrazione: **214/234 integrali (91,45%)**, 9 parziali, 11 non eseguiti, 0 falliti, 223/234 con un esito. Sviluppo documentato 100%; nessun GO stabile.
