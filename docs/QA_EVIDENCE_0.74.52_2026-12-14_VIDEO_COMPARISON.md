# Collaudo video: riproduzione non verificabile in questa sessione

14 dicembre 2026, Joomla 6.2.2, JD Learn 0.74.52-dev. Solo corso e account sintetici, notifiche disabilitate.

- Corso di prova a una lezione testuale e un video YouTube obbligatorio (soglia 80%, durata manuale 19 s). Temporaneamente attivati plugin e SDK YouTube e la policy esplicita di apertura del player. Il preflight non segnala blocchi, la V1 si pubblica, la scheda presenta la soglia e il discente raggiunge il player dal proprio corso.
- Il player incorporato si inizializza e mostra durata **0:19**, ma rimane a **0:00** dopo Play; JD Learn mostra **YouTube is not loading the video. You can try again without losing saved progress.**, senza accreditare avanzamento. Aprendo direttamente lo stesso video tramite **Watch on YouTube**, anche il player esterno mostra **0:00 / 0:19** e non avanza in questa sessione.
- Non osservati riproduzione, intervalli di copertura, velocità, resume, completamento o comportamento prima/dopo archivio. Il confronto non identifica la causa e non dimostra un difetto JD Learn. Ripristinati corso Unpublished, policy Blocked e plugin YouTube con SDK No e stato Disabled.

Esito bloccato per la parte di riproduzione di LCM-01/PRO-04; non contare come superamento. Conservati gli altri esiti già registrati per LCM-01.
