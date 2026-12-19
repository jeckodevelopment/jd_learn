# CORE-04: collaudo dei permessi Joomla

## Perimetro e candidata

19 dicembre 2026; clone isolato, Joomla 6.2.2, Atum/Cassiopeia e Chromium, utenti e record sintetici. Send Mail No; nessuna email inviata né accodata. JD Learn 0.74.69-dev, pacchetto Joomla della [candidata #2102](https://github.com/jeckodevelopment/jd_learn/actions/runs/50447932387/artifacts/17293922123), commit `51f54cc91ad4bcac7fd4c82066601876fb5285b6`, SHA-256 `0e837d9cff0ddd1b7aaf10c02b111bb7bbc63b8f87b98d2d5c68bc90ce7e5119`. Solo UI nativa Joomla e configurazione del clone; nessuna modifica al codice.

## Esito integrale CORE-04

**QA-07469-BQN-CORE04-ACL-FULL · Superata per il perimetro 1.0.0.** Evidenza cumulativa da collaudi reali, non inferita dalla CI. I riferimenti storici identificano ciascuna build e non vengono riscritti come nuove prove.

| Criterio | Evidenza Joomla |
| --- | --- |
| `edit_acl` | La delega minima non vede il corso #1. Aggiunto **Edit** soltanto su quel record via **Options → Permissions**: il delegato vede #1, salva **Short description** e la rilegge riaprendo il record. I percorsi rendono 403 senza **Manage pathways** nonostante i permessi di categoria; con **Manage pathways** e la delega sulla categoria #10, il salvataggio del titolo porta North da revisione 1 a 2 e South resta a 1. |
| `record_acl` | Nel batch ordinario Docenti con **Manage teachers**, **Edit State**, **Edit Own** e senza **Edit** generale, profilo proprio #1 Unpublished rev. 2 e altrui #2 Unpublished rev. 1 sono selezionabili. **Publish** insieme restituisce 403: alla riapertura entrambi mantengono stato e revisione. **Publish** per #1 solo riesce (Published rev. 3); **Unpublish** per #1 solo ripristina Unpublished rev. 4; #2 resta rev. 1. A complemento, [corsi: Trash con ACL mista, nessuna mutazione](QA_EVIDENCE_0.74.69_2026-12-17_9K_COURSE_BATCH_TEACHER_CHECKIN.md) e [percorsi: Unpublish misto respinto, controllo positivo singolo](QA_EVIDENCE_0.74.69_2026-12-17_HISTORICAL_PDF_AND_NATIVE_BATCHES.md). Il precedente caso docente bloccato dal checkout non è usato come prova del diniego ACL. |
| `teacher_edit` | Con **Edit Own** e senza **Manage teachers**, l'elenco mostra solo il profilo collegato, il delegato salva **Biography (plain text)** e la ritrova alla riapertura (revisione 2); account collegato invariato e stato Unpublished. Lingua, livello di accesso e tag risultano disabilitati. Dopo la revoca di **Edit Own**, un nuovo accesso dello stesso delegato con **Manage teachers** dà **Edit not permitted** aprendo anche il proprio profilo: nessun comando di salvataggio. La prova [sul valore del campo docente e sulla revoca nella sessione già aperta](QA_EVIDENCE_0.74.69_2026-12-18_KX_NATIVE_LOT06.md) completa il caso frontend, senza attribuire la stessa proprietà alla prova odierna dopo nuovo login. |

Restano distinti i ruoli e i flussi avanzati fuori dal perimetro 1.0.0, l'accessibilità integrale, le altre integrazioni e la certificazione di sicurezza. Nessuna issue chiusa dal verbale.
