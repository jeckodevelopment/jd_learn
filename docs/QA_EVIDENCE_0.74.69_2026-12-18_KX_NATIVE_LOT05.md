# Collaudo Joomla: revoca nativa, scadenza quiz e attestato storico

18 dicembre 2026, 21:29–21:37 UTC. Joomla 6.2.2 Atum/Cassiopeia, JD Learn 0.74.69-dev, e14f437, [build candidata](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo clone e utenti sintetici, Send Mail No, task posta disabilitato e non eseguito.

## Revoca nel mezzo di un quiz

Corso #1 V5, una domanda, 120 s, iscrizione #7. Il discente D parte e salva esplicitamente la risposta errata Five, conferma a schermo; scadenza 21:32:56 UTC. Amministratore cambia il gruppo Joomla da Registered a Public senza disattivare l'account. Nella stessa sessione compare l'avviso sul livello e non il link di ripresa; riapertura del normale URL del tentativo già aperto restituisce 403 e non mostra domanda o comandi di risposta. Non sono state costruite o inoltrate richieste mutate.

## Chiusura e recupero del quiz

Task nativo Close expired quizzes, Manual Execution, massimo 1. Prima della scadenza il task termina normalmente e nell'elenco amministrativo il tentativo è #1 Open —/1. Dopo la scadenza, con gruppo ancora revocato, il task termina e lo stesso tentativo è Expired 0/1, contato una volta. Rimesso Registered senza ripetere l'accesso, lo storico mostra 1/3 ed Expired 0/1. Il secondo tentativo valido viene consegnato normalmente e ottiene 1/1; frontend e backend mostrano due righe, #1 Expired 0/1 e #2 Submitted 1/1. Disattivato il task di prova, separato da quello e-mail.

## Attestato preservato

Corso #1 V6 con attestati espressamente abilitati prima della pubblicazione, assegnazione nuova #8 al discente E. Due lezioni di testo e un quiz: 0→33→66→100%, un solo attestato #1 con codice stabile, inizialmente PDF pending. Il titolare usa My certificates → Generate PDF e ottiene 1.583 byte. In una seconda prova Registered→Public nella stessa sessione, la voce personale Registered sparisce e la scheda corso non autorizza la fruizione, mentre l'attestato resta Available nel backend. Dopo ripristino Registered, My certificates mostra ancora un attestato con stesso codice e stesso URL; Download PDF produce nuovamente 1.583 byte con SHA-256 `18bd178e2e9898bc315a860a892ef3c080461abbaeeb8e2947542351a28b68a2`, identico al primo. Non si verifica l'URL diretto del PDF con gruppo revocato né il rinnovo token video. Nessuna accettazione integrale inferita dalle sole prove quiz e attestati.
