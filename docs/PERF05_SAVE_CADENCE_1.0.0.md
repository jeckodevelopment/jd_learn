# PERF-05 — Frequenza dei salvataggi

## Contratto software

- L’opzione Joomla è in **Opzioni → Video**. La cadenza nominale è 20 s (18–22 s con jitter); a 15 s vale la finestra 15–17 s, a 30 s la finestra 28–30 s. Pausa e fine accorpano gli invii ravvicinati con almeno un secondo di distanza. Una navigazione può tentare un solo invio best effort, senza aggirare un retry in attesa. Consultazione e anteprima non inviano progressi.
- Un batch video conserva al massimo 80 eventi, con altrettanti campioni accodati. I retry usano lo stesso corpo e la stessa sequenza, sono dilazionati da circa 2 s fino a 30 s e non aggirano dinieghi o conflitti. Le conferme incomplete non avanzano la sequenza.
- Il quiz raggruppa le modifiche, usa un ciclo di 18–22 s a scheda attiva e non scrive risposte immutate. I retry mantengono UUID e corpo, come prima, senza memorizzare le risposte permanentemente nel browser.

## Collaudo Joomla AC-37 e AC-52

Usare una candidata in staging, un’iscrizione valida, un video sufficientemente lungo per ciascun provider abilitato e un quiz a più domande. Aprire gli strumenti di rete del browser e contare solo `video.save` o le mutazioni delle risposte, non le richieste media, i grant e le letture di stato. Non salvare i token, le risposte o gli URL privati nei report.

1. Per YouTube, Vimeo, Cloudflare Stream e MP4 locale, verificare gli invii periodici durante la riproduzione, la pausa, il cambio di lezione e la fine. Confrontare 15, 20 e 30 secondi nelle opzioni Joomla e provare almeno un browser mobile. Le attese sono tempi di pianificazione a scheda attiva, non garanzie di rete o di esecuzione in background.
2. Interrompere la rete durante un salvataggio, ripristinarla e verificare che lo stesso corpo e identificativo siano ritentati senza accrediti duplicati. Aprire di nuovo la lezione e controllare il progresso sul server. L’ultimo tratto non confermato può andare perso se si chiude subito la scheda.
3. Modificare più risposte in rapida successione: verificare un salvataggio raggruppato e la distinzione tra modifiche pendenti e confermate. Ripetere dopo un’interruzione e verificare le risposte recuperate. Controllare scadenza, invio esplicito e rifiuto dopo revoca dell’accesso.

La regressione funzionale automatica non usa provider reali, non applica carico e non sostituisce AC-37 o AC-52. Il benchmark su 300/500 resta fuori dalle pipeline, anche di rilascio, e si decide separatamente.

## Esito 25/12/2026

**Superato cumulativamente:** [verbale finale](QA_EVIDENCE_2026-12-25_PERF05_FINAL_CADENCE.md), dodici combinazioni provider × cadenza, ripresa su iPhone fisico, retry e quiz nativi. Impostazione originale 20 s ripristinata. Limiti di capacità e rilascio indipendenti.
