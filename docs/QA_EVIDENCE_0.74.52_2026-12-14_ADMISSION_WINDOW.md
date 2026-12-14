# Collaudo ammissioni: richiesta pendente, chiusura e riapertura

14 dicembre 2026, Joomla 6.2.2, JD Learn 0.74.52-dev. Solo corso e account sintetici, quindici avvisi disabilitati.

1. Pubblicare un corso in **Request with approval**. Da discente Registered inviare **Request enrollment**. Il frontend conferma ricezione e attesa, il registro mostra esattamente una richiesta in sospeso e zero iscrizioni.
2. In **Course availability** confermare la chiusura con motivazione. Il frontend mantiene **Your enrollment request is awaiting approval**; la scheda amministrativa aggiornata mantiene la richiesta ma mostra ancora **Approve enrollment**. Il normale comando è rifiutato con **409 – The request, course or available capacity has changed. Reload the page.** Nessun record convertito; richiesta originaria ancora visibile dopo ricarica. Feedback UI tracciato in [#1634](https://github.com/jeckodevelopment/jd_learn/issues/1634).
3. Riaprire le ammissioni dal medesimo pannello e approvare la richiesta originaria. Una sola iscrizione compare **Active · Not started · 0%**, sulla V1; sul frontend l’attesa lascia posto a **Start**. Non avviata una seconda iscrizione. L’audit della disponibilità mostra in ordine chiusura e riapertura.

Esito parziale ISC-01/STA-03: nessuna prova di tutte le combinazioni di ruolo, capienza, finestre o localizzazione. Nessun invio.

In verifica finale **Start** apre la lezione del corso corretto allo 0% per il solo discente appena approvato. La copia è stata riportata su Unpublished senza eliminare lo storico.
