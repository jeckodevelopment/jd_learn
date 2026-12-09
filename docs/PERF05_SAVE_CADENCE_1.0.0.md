# PERF-05 — Frequenza dei salvataggi

## Collaudo Joomla AC-37 e AC-52

Usare una candidata in staging, un’iscrizione valida, un video sufficientemente lungo per ciascun provider abilitato e un quiz a più domande. Aprire gli strumenti di rete del browser e contare solo `video.save` o le mutazioni delle risposte, non le richieste media, i grant e le letture di stato. Non salvare i token, le risposte o gli URL privati nei report.

1. Per YouTube, Vimeo, Cloudflare Stream e MP4 locale, verificare gli invii periodici durante la riproduzione, la pausa, il cambio di lezione e la fine. Confrontare 15, 20 e 30 secondi nelle opzioni Joomla e provare almeno un browser mobile. Le attese sono tempi di pianificazione a scheda attiva, non garanzie di rete o di esecuzione in background.
2. Interrompere la rete durante un salvataggio, ripristinarla e verificare che lo stesso corpo e identificativo siano ritentati senza accrediti duplicati. Aprire di nuovo la lezione e controllare il progresso sul server. L’ultimo tratto non confermato può andare perso se si chiude subito la scheda.
3. Modificare più risposte in rapida successione: verificare un salvataggio raggruppato e la distinzione tra modifiche pendenti e confermate. Ripetere dopo un’interruzione e verificare le risposte recuperate. Controllare scadenza, invio esplicito e rifiuto dopo revoca dell’accesso.

La regressione funzionale automatica non usa provider reali, non applica carico e non sostituisce AC-37 o AC-52. Il benchmark su 300/500 resta fuori dalle pipeline, anche di rilascio, e si decide separatamente.
