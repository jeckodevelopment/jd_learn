# MAIL-02 — notifiche delle transizioni didattiche

**Esito: superato nel perimetro 1.0.0 (`outbox_events`, `event_matrix`).** Clone Joomla 6.2.1 / JD Learn 0.74.70-dev con Scheduler Joomla e SMTP reale su loopback. Account, corsi e recapiti esclusivamente sintetici. Per ciascuna transizione si è eseguito lo Scheduler prima di cambiare di nuovo lo stato, così da verificare il recapito nella condizione pertinente.

| Transizione | Esito |
| --- | --- |
| Due richieste di accesso con approvazione | Due richieste pendenti effettive, un solo record/recapito `enrollment.requested` per richiesta. Ripetendo le richieste con la stessa chiave, stessi identificativi e nessun nuovo invio. |
| Approvazione e rifiuto | Una sola iscrizione creata per l'approvazione e nessuna per il rifiuto. Ricevuti `enrollment.approved` e `enrollment.rejected` una volta ciascuno, senza riportare la nota interna. La seconda decisione con revisione precedente è rifiutata. |
| Iscrizione automatica | Il corsista usa l’accesso diretto al corso; la ripetizione con la stessa chiave conserva l’iscrizione. Un solo recapito `enrollment.confirmed`. |
| Iscrizione manuale | L'operatore conferma l'anteprima tramite il servizio del registro iscrizioni. La ripetizione restituisce lo stesso identificativo e arriva una sola `enrollment.confirmed`. |
| Sospensione, riattivazione e annullamento | Tre cambi di stato nativi, con anteprima e conferma; lo stesso comando ripetuto non crea altra transizione. Una consegna `enrollment.suspended`, una `enrollment.reactivated` e una `enrollment.cancelled`. |
| Completamento tramite quiz e lezione testuale | Un solo evento `course.completed` per ciascuna iscrizione, anche al replay. Il [verbale NOT-02](QA_EVIDENCE_2026-12-21_NOT02_TRANSPORT_OUTAGE.md) documenta anche il passaggio dal retry al recapito SMTP unico dopo il ripristino. |

Per le transizioni d'iscrizione il ricevitore ha confermato nove messaggi con distinti Message-ID e corrispondenti righe `sent` al primo tentativo; una seconda esecuzione per ciascun lotto non ha prodotto consegne aggiuntive. Nota interna assente dal messaggio di test. Non sono state eseguite campagne o notifiche commerciali.
