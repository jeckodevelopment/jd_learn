# Candidata 0.74.67-dev · checkout del profilo docente

15 dicembre 2026 · Joomla 6.2.2, Atum e Cassiopeia en-GB, soli dati sintetici. Pacchetto in [verbale di installazione](QA_EVIDENCE_0.74.67_2026-12-15_INSTALL_LOGOUT_LIFECYCLE.md).

1. Collegare un profilo pubblicato a un account di prova. In questa installazione pulita impostare temporaneamente **Edit Own** a **Allowed** per Registered nelle sole opzioni di JD Learn; valore iniziale **Inherited**. Aprire il profilo in modifica da amministratore backend.
2. In un'altra scheda, come titolare sintetico della scheda, aprire **Edit profile**. Joomla torna alla pagina pubblica del profilo con **This profile cannot be opened for editing. It may be locked by another editor.** Nessun form di modifica e nessun pulsante **Save**.
3. Chiudere con **Cancel** l'editor backend. Dallo stesso **Edit profile**, il titolare può davvero cambiare e salvare la biografia di prova; il valore è visibile sul profilo al rientro. Ripristinare la biografia originale. Riportare **Edit Own** a **Inherited** e verificare che al titolare non venga più offerto **Edit profile**.

Ricollaudo positivo di #1661. CORE-16 resta parziale: il caso riguarda il profilo docente, non l'intera matrice dei checkout/versionamenti di corsi e percorsi.
