# Accettazione CORE-17: audit transazionale e registro nativo Joomla

14 dicembre 2026. Joomla 6.2.2 sull’istanza di collaudo, Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9 in cloni isolati; JD Learn 0.74.52-dev. Solo contenuto sintetico, nessuna pubblicazione esterna o invio.

## Audit transazionale

Sul clone popolato, usare un corso sintetico pubblicato. Il discente Registered senza gestione iscritti non vede un’anteprima operativa autorizzata; il servizio restituisce 403 e stato, revisione, tabella operazioni e registro Joomla non cambiano. Un’iniezione di errore controllata **dopo la scrittura dell’audit nativo**, circoscritta a un callback nel processo di collaudo, annulla insieme lo stato didattico, la riga operativa e il log Joomla. Con il servizio ordinario, la stessa transizione valida crea una riga di dominio e una riga Joomla con riferimento e attore corrispondenti; il payload contiene ID e operazione ma non titoli, risposte, indirizzi o dati del discente. La ripetizione della stessa conferma non duplica le righe. Riaperte le ammissioni per ripristinare lo stato iniziale; zero nuove email.

## Registro nativo Joomla

In [QA CORE-17 del 14 dicembre (IT)](QA_EVIDENCE_0.74.52_2026-12-14_ACTIONLOG_IT.md) e nei test in inglese già registrati nella matrice, l’operatore esegue pubblicazione/ritiro (oltre alle transizioni editoriali e archivio/ripristino già verificate) e il registro nativo mostra le righe localizzate, una per transizione, senza segnaposto o dati riservati. Con il plugin dedicato disabilitato la transizione rimane disponibile senza aggiungere righe del plugin; riattivarlo non rigioca gli eventi, come verificato nel verbale 0.74.18 del 11 dicembre.

In un ulteriore clone Joomla, prodotte due operazioni su un corso sintetico e disabilitato il solo plugin **JD Learn – Action Log** dal modello nativo. Aggiornamento reale in-place del pacchetto da 0.74.42-dev a 0.74.52-dev usando il comando Joomla CLI **extension:install** con ZIP verificato. Il plugin rimane disabilitato; due righe operative e tre righe Joomla restano identiche prima/dopo (SHA-256 del registro `6910a80bfc56824c60b6e45935e5ea0bc7fd9fae9a1af06b2845865ef04df052`, operazioni `7c8a39f97fcb3380a78731a88803e2d8165e59ff99d77f914eb8236a838d06b1`). Nessun uninstall o deploy.

Entrambi i criteri CORE-17 risultano coperti nel 1.0.0. Il risultato non attesta politiche di conservazione, esportazioni o integrazioni di audit esterne.
