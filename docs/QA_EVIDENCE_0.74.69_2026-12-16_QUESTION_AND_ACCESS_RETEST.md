# Collaudo Joomla: banca domande, etichette e livello di accesso

16 dicembre 2026, 10:35–10:43 UTC. Joomla 6.2.2, Atum/Cassiopeia, PHP 8.4.28 e MariaDB 11.4.12. JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; istanza e dati sintetici.

- **[#1749](https://github.com/jeckodevelopment/jd_learn/issues/1749), banca domande.** Creata una domanda Multiple choice, English (en-GB), Unpublished, con tre opzioni e due corrette. Duplicate apre una copia indipendente. Deselezionate entrambe nella copia; Save & Close resta in Edit question con l’avviso “Select at least one correct answer; true/false and single choice require exactly one.”. Testo, tre opzioni, lingua e tipo sono mantenuti. Cancel mostra entrambi i record distinti e ancora v1. Cestinati solo i due record sintetici; v2 corrisponde al cestinamento, non al salvataggio non valido.
- **[#1743](https://github.com/jeckodevelopment/jd_learn/issues/1743), Teachers.** Appare Search teachers, non Search courses. Il nome sintetico produce una corrispondenza e Clear ripristina il filtro.
- **[#1731](https://github.com/jeckodevelopment/jd_learn/issues/1731), lezione in bozza.** Gruppo e legenda mostrano Custom fields; il relativo campo è visibile e non compare la chiave letterale JFIELD_CUSTOM_FIELDS. Nessuna modifica salvata nel campo.
- **[#1726](https://github.com/jeckodevelopment/jd_learn/issues/1726), Learning content access.** Creato un livello Joomla temporaneo per il solo gruppo Registered e assegnato al corso sintetico già completato. I 15 override di notifica del corso erano No. L’aula mostrava 100% con il livello autorizzato. Eliminato soltanto il livello temporaneo; l’editor non ripiega su Public e mostra “Learning content access level #9 no longer exists. Select an available level.”. L’URL dell’aula nella sessione già aperta mostra la pagina di errore Joomla, senza contenuto né progresso. Scelto Registered esplicitamente e salvato: dalla stessa sessione il discente rientra al 100%. Nessuna modifica ad account o iscrizione. Non attestati provider, proxy o tutte le altre dipendenze EDGE-14.

Esiti puntuali positivi; nessuna nuova accettazione integrale.

L’attestato già emesso è rimasto disponibile dopo il ripristino; il PDF scaricato dal titolare è identico byte per byte alla copia ottenuta prima del cambio di livello.

## Azione di emissione storica non disponibile

Ricollaudo [#1714](https://github.com/jeckodevelopment/jd_learn/issues/1714), **Certificates → Completed courses without a certificate**: due completamenti di prova senza emissione consentita mostrano “Certificate issuance disabled in global or course preferences.” e non offrono un pulsante o link **Issue certificate** nelle righe. Non cambiata la configurazione, non eseguita emissione storica, non simulato un form aperto prima del cambio di impostazione.
