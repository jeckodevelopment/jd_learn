# Collaudo Joomla — guide delle 29 schermate amministrative

16 dicembre 2026, 10:00–10:10 UTC. Joomla 6.2.2, Atum/Cassiopeia, Chromium, JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; istanza e identità sintetiche. Riferimento: [matrice delle schermate](DOC02_SCREEN_REVIEW_1.0.0.md). Nessun annuncio o messaggio inviato/accodato.

## Guide installate, confrontate con la UI

Percorsi amministrativi effettivi. Per ciascuna schermata è stata aperta la destinazione locale del comando **Help**, confrontata con titolo e azioni operative della vista. Le 29 guide EN osservate contengono il proprio rimando al manuale installato. Le duplicazioni di visita, come Quiz in bozza e Quiz pubblicato, non aumentano il conteggio.

| Area | Schermate Joomla confrontate |
| --- | --- |
| Accesso, configurazione e catalogo (9) | Dashboard, Courses, Course, Curriculum, Coursepreview, Publicationreview, Courseannouncement, Courseoperations, Categoryreassignment |
| Persone, iscrizioni e percorsi (8) | Enrollments, Manualenrollment, Enrollmentstate, Enrollmentmigration, Pathways, Pathway, Teachers, Teacher |
| Materiali, verifiche e quiz (7) | Materials, Questionbank, Question, Quiz, Quizextend, Quiztime, Quizreview |
| Comunicazioni e notifiche (3) | Mailqueue, Mailvariables, Coursemessage |
| Attestati (2) | Certificates, Certificate |

- **Publicationreview:** su una bozza del corso sintetico già pubblicato, l’azione apre il riepilogo di impatto e una conferma distinta **Publish update**, coerente con la guida. Premuto **Cancel**; bozza non pubblicata. Sono state solo aperte l'anteprima annuncio e la schermata comunicazioni.
- **Quiztime e Quizreview:** il normale contesto amministrativo del quiz pubblicato mostra la separazione fra tempo aggiuntivo per i futuri tentativi e revisione del singolo tentativo. La via normale dalla lista del programma pubblicato non è però visibile: la riga del quiz è testo semplice. [#1779](https://github.com/jeckodevelopment/jd_learn/issues/1779) registra l'ostacolo. Le schermate operative sono raggiungibili nel contesto autorizzato del quiz e coerenti con le rispettive guide una volta aperte.
- **Quizextend (riscontro operativo):** in un corso distinto con quiz facoltativo e timer di 600 secondi, l’anteprima è stata ricalcolata per 1 minuto. Dopo ragione operativa e conferma esplicita, il registro mostra da 10:17:38 a 10:18:38 UTC, una sola estensione. Nel frontend dopo ricarica il tentativo corrente espone 60 secondi di proroga; il prossimo resta a 600 secondi, tempo aggiuntivo 0. Nessuna risposta è stata introdotta o modificata durante la proroga.
- **Certificate (riscontro operativo):** abilitato alla pubblicazione del solo corso sintetico, con tutti i 15 override di notifica disattivati. Dopo l'unica lezione obbligatoria completata, il backend mostra il dettaglio del certificato con snapshot e **PDF pending**. Il titolare usa **Generate PDF** dalla propria area e dopo ricarica vede **Available / Download PDF**. Il file scaricato è PDF 1.4, una pagina, 1579 byte.

**Esito:** 29 schermate confrontate nella sessione EN. DOC-02 resta parziale: #1779 sul percorso al quiz e ulteriori verifiche per ruoli, guida IT contestuale e ambienti operativi non osservati qui. Le guide spiegano procedure, ma non certificano la disponibilità dei servizi esterni o un audit di accessibilità completo.
