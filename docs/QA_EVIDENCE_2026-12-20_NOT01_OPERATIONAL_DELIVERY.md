# NOT-01 — recapito di notifiche operative

## Collaudo parziale NOT-01

Caso `QA-20261220-NOT01-OPERATIONAL-DELIVERY`, 20 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, istanza di prova dedicata e un solo discente Registered sintetico. Il task email nativo è stato avviato manualmente; la pianificazione è rimasta disabilitata. Nessuna modifica globale a SMTP.

| Evento | Coda | Riscontro in casella |
| --- | --- | --- |
| Conferma iscrizione | #1, Sent, 1 tentativo | Già verificato nel [verbale del lotto SMTP](QA_EVIDENCE_0.74.69_2026-12-20_SMTP_DELIVERY.md). |
| Sospensione e riattivazione | #4 e #5, Sent, 1 tentativo ciascuna | Una notifica per ciascuna transizione. |
| Promemoria di scadenza | #6, Sent, 1 tentativo, nessuna duplicazione alla seconda esecuzione | Oggetto con scadenza 2026-12-21 17:00 UTC. Nuovo corso #4, prima edizione pubblicata con scadenza, un solo iscritto attivo non completato. La sola modifica della fine formativa di un corso già pubblicato non ha creato un promemoria per la vecchia edizione. |
| Completamento da lezione testuale | #7, Sent, 1 tentativo | Ricevuta una notifica sul corso A. |
| Richiesta ricevuta e rifiuto | #8 e #9, Sent, 1 tentativo ciascuna | Ricevuta una notifica per evento. Il corpo del rifiuto non contiene il marcatore inserito nella motivazione interna. Avviso agli approvatori disabilitato durante questa prova. |
| Approvazione | #10, Sent, 1 tentativo | Una sola notifica di approvazione, con oggetto e corpo corretti sulla richiesta sintetica #2. Conferma iscrizione e avvisi agli approvatori disabilitati per isolare l'evento. |
| Completamento via quiz e disponibilità attestato | #11 `com_jlms.course.completed`, #12 `com_jlms.certificate.available`; una riga per evento | Corso sintetico #5, quiz obbligatorio superato 1/1. Entrambi i messaggi presenti una sola volta nella casella QA, in inglese. Accesso autenticato del discente: `Generate PDF` produce il download, dopo reload compare `Download PDF`. |

Le preferenze temporanee dei corsi A e B e del corso sintetico usato per l'approvazione sono state ripristinate. Questo verbale non certifica l'intero requisito: mancano ciclo IT/EN (incluso fallback), retry con errore SMTP isolato e copertura completa delle preferenze. La prova di deduplicazione del promemoria non equivale a verifica del retry dopo errore SMTP. Nessuna promozione ad accettazione integrale.
