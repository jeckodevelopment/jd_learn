# NOT-02 — continuità didattica con SMTP indisponibile

**Esito: superato nel perimetro 1.0.0 (AC-13/57).** Clone Joomla 6.2.1 / JD Learn 0.74.70-dev, MariaDB e due corsi con iscrizioni sintetiche. SMTP puntava solo a loopback: nessun server in ascolto nella fase di guasto, poi ricevitore SMTP controllato, limitato a un indirizzo sintetico. Nessuna produzione o casella reale coinvolta.

| Caso | Risultato osservato |
| --- | --- |
| Invio quiz con SMTP irraggiungibile | Risposte sintetiche accettate dal servizio Quiz nativo: esito passato e corso al 100%. Ripetere la stessa richiesta restituisce il risultato senza un secondo completamento. |
| Completamento lezione testuale con SMTP irraggiungibile | Il servizio Learning registra il completamento 1/1; ripetere l'operazione non duplica il completamento. Entrambe le iscrizioni hanno una data di completamento persistente e un attestato. |
| Guasto reale del trasporto | Il task `jlms.mail.dispatch` fallisce con 4 connessioni SMTP non riuscite (due notifiche di completamento e due di attestato). Quattro righe `retry` al primo tentativo, disponibilità differita, claim rilasciato e diagnostico generico. Nessuna notifica risulta consegnata. |
| Area personale durante il guasto | Con login Joomla del corsista, i due endpoint di download restituiscono HTTP 200, `application/pdf`, cache privata/no-store; i dati corrispondono ai due attestati presenti nell’area personale. |
| Ripristino SMTP | Reso dovuto il retry solo sul clone e avviato il ricevitore. Consegnati quattro messaggi distinti, tutte le righe `sent` al secondo tentativo. Un altro giro non consegna duplicati. Esito, date di completamento e hash dei due PDF invariati. |

I casi di backoff, quinto errore, cron reale e riconciliazione verificata di invii incerti sono nel [verbale MAIL-09](QA_EVIDENCE_2026-12-21_MAIL09_SMTP_RECOVERY.md). ACL e minimizzazione del registro, policy di test con batch limitato, export/rimozione e ripristino del clone sono nel [verbale MAIL-10](QA_EVIDENCE_2026-12-21_MAIL10_AUDIT_RETENTION.md), sullo stesso runtime. Non si presume una garanzia exactly-once con esiti remoti ambigui e non si certificano policy, tempi di conservazione o trasporto di produzione.
