# Verbale Joomla 0.74.69-dev – Finestre, PDF emesso e ripresa video

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Finestre del catalogo e della didattica

Corso sintetico con V2 corrente e una sola iscrizione esistente V1. Con la sola fine di pubblicazione spostata nel passato, il catalogo ospite ha ritirato la scheda (altre due schede invariate). Il discente Registered già iscritto vedeva ancora Resume in My Courses e accedeva al testo originale V1, 0%, senza titolo V2 o nuova iscrizione.

In seconda prova, fine pubblicazione vuota e sola fine didattica nel passato: il catalogo mostrava ancora la scheda. Il titolare dell'iscrizione V1 accedeva ancora al testo assegnato, 0%. Un diverso Registered non iscritto vedeva il programma V2, «The learning window is not currently open.» e nessun Enroll and start. Cancellata solo la fine didattica, la CTA è ricomparsa dopo reload; non è stata usata. Entrambe le date ripristinate, corso ritirato come prima, account bloccati, esattamente una iscrizione V1 Active 0%. Nessuna generalizzazione a ogni edizione o regola temporale.

## PDF emesso prima e dopo rinomina

Dalla voce My Certificates, il titolare sintetico ha scaricato il suo unico certificato esistente prima e dopo una modifica del solo campo Name in Joomla. I due eventi di download hanno restituito file identici per confronto binario e SHA-256: PDF 1.4, una pagina, 1.586 B ciascuno. Nessuna emissione, revoca, rigenerazione o migrazione. Nome originale ripristinato e account bloccato. Non vengono pubblicati nominativi, seriali o file.

## Ripresa Vimeo dopo logout e login

Stesso discente e iscrizione V3, stesso Chrome, Vimeo SDK attivo e policy Show player solo durante la prova. Play ordinario e pausa reale a 10,96 s. Logout con riscontro del modulo ospite; nuovo login, Resume e pausa a 14,99 s. Nuovo logout fino allo stato ospite, nuovo login e Resume. Il player inizialmente mostrava buffering da zero, ma dopo Play a 1× ha mostrato currentTime 20,160 s entro 6,10 s reali (readyState 4): offset minimo 14,06 s, coerente con la posizione salvata e non raggiungibile partendo da zero. Corso invariato 0%. Non sono stati verificati cambio dispositivo, browser indipendente, perdita rete o isolamento di due posizioni salvate non nulle. Ripristinati Blocked, SDK No, plugin Disabled e account bloccati.

## Conflitto dell'editor e ricarica

Stesso amministratore, due editor A/B del corso sintetico ritirato. B ha salvato una descrizione diversa. Il successivo Save di A, su revisione non più attuale, è stato respinto esplicitamente e il form A ha tenuto il proprio testo. Un reload ordinario di B ha mostrato anche lì il testo non salvato di A, rendendo ambiguo il valore visualizzato. Cancel in A e riapertura dalla lista confermavano che il valore persistito era ancora B. Ripristinata la descrizione iniziale, corso ancora assente dal catalogo; nessuna sovrascrittura o perdita di dati dedotta. [#1999](https://github.com/jeckodevelopment/jd_learn/issues/1999).

## Anteprima ospite del solo TXT selezionato

Nella V4 sintetica, confermata esplicitamente preservando un'iscrizione V1, allegati Ready: TXT pubblico in anteprima 61 B e CSV privato 55 B. Con consegna PHP disabilitata il catalogo ospite non mostrava download. Abilitata temporaneamente la consegna protetta, la pagina mostrava solo «Open or download preview» del TXT, mai il CSV; scaricato dal link visibile, TXT da 61 B identico byte per byte alla fixture. Ripristinata la consegna disabilitata, link scomparso; corso ritirato di nuovo e utenti ancora bloccati. Nessun accesso diretto al CSV, prova scanner, cancellazione o deduzione generale.
