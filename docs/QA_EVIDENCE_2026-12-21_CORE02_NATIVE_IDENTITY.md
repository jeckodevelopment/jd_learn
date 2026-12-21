# CORE-02 — registrazione, recupero e provider di identità Joomla

**Esito:** superati entrambi i criteri 1.0.0, `native_users` e `auth_variants`, consolidando le prove precedenti e il nuovo collaudo del 21 dicembre 2026. Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, Atum e Cassiopeia, in inglese. Installato con l’installer nativo il pacchetto [0.74.71-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50704394331/artifacts/17398017110), SHA-256 `bbfe1f4a04162fe79717e03fd6f33b64c83bb505131eb11560b5c9e88dedb929`.

| Caso | Esito osservato |
| --- | --- |
| Registrazione e attivazione | Il form nativo `com_users` crea l’account Registered. Una mail di attivazione arriva al ricevitore SMTP di prova. Il login non apre il profilo prima del clic; dopo l’attivazione il profilo si apre con le stesse credenziali. |
| Recupero password | La richiesta dal form di Joomla produce una seconda email. Il link e i form nativi confermano il recupero; il vecchio segreto non consente più il login, il nuovo apre lo stesso profilo e I miei corsi. |
| Profilo e autorizzazione | Il nome aggiornato dal form frontend rimane dopo una nuova lettura. I miei corsi usa la sessione Joomla. In amministrazione rimane la maschera di login, non il pannello. |
| Provider configurato | OpenLDAP 2.6.10 effettivo sul clone: nessun account Joomla iniziale per l’identità della directory. Due login indipendenti attraverso il plugin Joomla Authentication - LDAP producono due bind osservati, aprono entrambi I miei corsi con il medesimo account Joomla e lasciano una sola identità nel gruppo Registered, senza creazione di un account JD Learn. |
| MFA, blocco e revoca | Il [collaudo MFA nativo](QA_EVIDENCE_0.74.69_2026-12-19_SUZ_IDENTITY_VIMEO_FIELDS.md) ha verificato la richiesta del secondo fattore e il passaggio a I miei corsi. Il [verbale di blocco account](QA_EVIDENCE_0.74.69_2026-12-16_HISTORICAL_CERTIFICATE.md) copre blocco Joomla, aula/PDF e integrità dello storico. Il [verbale AC-25](QA_EVIDENCE_2026-12-20_ISC07_ACCESS_RENEWAL.md) copre la revoca nella sessione e il rinnovo del video protetto. |

Joomla, OpenLDAP e SMTP erano istanze di prova isolate su loopback, con soli dati sintetici. Nessun servizio di produzione modificato, nessuna email inviata all’esterno. Il caso LDAP verifica interoperabilità funzionale con un provider distinto, non il deployment LDAP/TLS né provider non configurati. Non vengono promossi CORE-03 o il gate esterno SECDEV-02.
