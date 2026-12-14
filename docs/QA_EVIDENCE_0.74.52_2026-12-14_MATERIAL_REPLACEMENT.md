# MAT-06 — sostituzione del TXT senza riscrivere gli allegati storici

14 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.52-dev. Solo contenuto sintetico e invii disattivati.

1. Partire da corso con **V1 Published**, TXT pubblico e PDF privato di lezione. Un discente ha una sola iscrizione V1 ed è ancora allo 0%.
2. Aprire **Edit curriculum**, poi **Extra materials** della V2 Draft. Entrambi gli allegati sono stati copiati nella bozza con nuovi ID. Aprire **Replace file** del solo TXT e caricare la variante. La bozza mostra il nome nuovo, mantenendo assegnazione pubblica e PDF privato.
3. Pubblicare l'aggiornamento V1→V2 per le sole nuove iscrizioni. La scheda pubblica presenta il TXT sostitutivo, scaricato con SHA-256 `a254de2d7f9149f2fed1a1db49126a3ac64f4d4c25f794b9718c50b4ac64da4e`.
4. Il discente torna nell'aula V1 a 0% e scarica il PDF di lezione precedente. Da amministrazione, aprire **Teaching versions** della V1 e scaricare il TXT originario. I tre download sono stati confrontati con le rispettive sorgenti: byte identici. Ripristinata e verificata l'opzione di consegna PHP originale (No).

Positivo per sostituzione, assegnazioni e integrità dei download. Non attestati rimozione fisica, cleanup Scheduler, backup/ripristino o upgrade degli allegati.

Come ulteriore verifica, un altro account Registered già esistente è stato ammesso manualmente dal registro. L'anteprima indicava V2, la conferma esplicita ha creato una sola riga. Ripetendo l'anteprima compare **This user is already enrolled in this edition. Status and progress are preserved.**. Il registro finale distingue V1 già esistente e V2 della nuova iscrizione, entrambe con il progresso precedente/atteso a 0%. Nessun gruppo è stato concesso.

## STA-02 — finestra della singola lezione più breve del timer

Sulla copia V3 è stato impostato nel solo editor del quiz **Available until 2026-12-14 12:27:35 UTC** e un timer di 30 minuti. L'orario persiste dopo il salvataggio, poi V3 è pubblicata soltanto per nuovi iscritti. Nel registro i primi due iscritti restano rispettivamente V1 e V2; il terzo, sintetico, è sulla V3 a 0%. Dal frontend il quiz è raggiungibile mentre la lezione è aperta, ma la pagina mostra **1800 secondi richiesti, 636 disponibili**, spiega che il timer non viene accorciato automaticamente e non espone **Start a new attempt**. Il contatore rimane **0 / 1**. Nessuna mutazione fuori dalla UI ordinaria. Prova circoscritta al termine della lezione, senza attestare soglia esatta, zero timer o tutte le altre finestre. Il termine è parte della V3 sintetica; le due versioni precedenti non sono state modificate.
