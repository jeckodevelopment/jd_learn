# Riproduzione di una lezione audio locale — LES-01 / SCR-06
14 dicembre 2026; JD Learn 0.74.52-dev, Joomla 6.2.2, Cassiopeia. Corso e account sintetici, test senza servizi remoti.
- Lezione audio richiesta, trascrizione fittizia. Prima dell'upload la checklist richiede un MP3/OGG ready. Caricato OGG sintetico di 8,0065 secondi, 41.813 byte, SHA-256 bb576e3af5c786d1ba14c3c8afbbc4a4b4a2c753ba16ccc3db7eec2b6c336327. Materiale della lezione, privato e ready, nessuno scanner attestato. Checklist senza blocco e pubblicazione V1 riuscita.
- Utente Registered iscritto: la trascrizione si espande con Enter e mostra il testo atteso. Con consegna dei materiali PHP attiva, il player nativo parte da tastiera, arriva alla durata completa e indica ended. La riproduzione non assegna completamento: progresso 0%. Dopo Mark lesson as completed il corso va a 100% e conferma che il risultato è salvato.
- Anomalia #1668: al primo recupero da consegna PHP disattivata ad attiva, avviso di file non disponibile visibile nonostante playback fino in fondo (readyState 4, ended). Al successivo caricamento stabile l'avviso è nascosto e il playback funziona. Non stabilito impatto sulla posizione salvata.
- Dopo il ripristino di consegna PHP a No, la stessa aula non espone a ospite player o trascrizione. Corso sintetico riportato Unpublished con V1 storica Published. Coda 0, task posta disabilitato, Last execution Never. Esito parziale: non provate tutte le altre combinazioni di formati, browser, accesso o hosting.
- Con un secondo discente, riprodotto il tono e messo in pausa a 4,295 s. Dopo logout dal catalogo pubblico e nuovo login, l’aula riporta la posizione salvata 4.294 ms e il player riparte da 4,294 s, ancora a 0%. Nessuna prova fra dispositivi distinti. Ripristinate di nuovo le impostazioni del laboratorio.

---

# Secondo template Joomla indipendente — UI-01 / UI-26
14 dicembre 2026; JD Learn 0.74.52-dev su Joomla 6.2.2. Prova circoscritta a un layout nativo minimale senza dipendenza da Cassiopeia, con area componente e sidebar; nessun asset remoto aggiunto.
- Installato temporaneamente un template QA indipendente dal tema predefinito. Assegnato soltanto a due voci QA, catalogo pubblico del laboratorio e preferenze Registered, senza cambiare il default Joomla.
- Controllate cinque viste frontend dalla navigazione reale: catalogo (jlms-courses, tre card), scheda (jlms-course), profilo docente (jlms-teacher-profile, una card), My courses (jlms-dashboard, quattro card per il discente di prova), aula (jlms-classroom, completamento 100% già esistente).
- In tutte è stato osservato il layout QA, i titoli attesi e l'assenza di ID duplicati nel documento. Solo CSS versionati del componente per catalogo, scheda, docente e area personale; in aula anche outline e lesson-progress. Nessun overflow nel campione desktop; Enter apre e richiude Search and filters restando sul controllo.
- Riportate entrambe le voci a Use Default, verificato che il layout QA sparisse; disinstallato soltanto il template temporaneo. Esito parziale: non tutte le 17 viste, non tutti i viewport/zoom, non layout teacher/courses, screen reader, lingue e matrice completa ruoli.

---

# Form nativi e guide distribuite dei quattro provider — PBASE-02
14 dicembre 2026; JD Learn 0.74.52-dev su Joomla 6.2.2, sola lettura dei form di amministrazione.
- Nel gruppo jlmsvideo aperti i form dei soli quattro plugin del pacchetto, tutti disabilitati. YouTube: lingua, cache, timeout e Privacy mode; Vimeo: lingua, cache e timeout; Cloudflare Stream: hostname, account, dominio playback, riferimento al token (non il token), TTL e rinnovo; HTML5: lingua, cache, timeout, storage, modalità consegna, limite upload e Preload. Letti solo i nomi dei campi, nessuna credenziale o modifica.
- Confrontato il ZIP della candidata: ciascuno dei quattro sotto-pacchetti contiene il proprio manifest e docs/README.md; verificato il riferimento ai nomi di tutti i campi di configurazione nel relativo README. Questo è un riscontro di inclusione e copertura dei campi, non un test di semantica dei servizi.
- Esito parziale: non configurati account esterni, credenziali, storage alternativo o playback dei quattro plugin; nessuna rete esterna contattata dal collaudo.

---

## Accesso al corso con assegnazione manuale del gruppo Joomla (REL-04)

- Joomla 6.2.2, JD Learn 0.74.52-dev, corso e discente sintetici con iscrizione esistente, stato In progress, progresso 0%.
- Backend: gruppo figlio di Registered, livello di visualizzazione riservato esclusivamente al nuovo gruppo. Sul corso si cambia soltanto Learning content access; Promotional page access resta Registered. La versione 1 resta quella didattica pubblicata.
- Senza il gruppo, My courses conserva la scheda e il progresso; mostra il diniego e non offre Resume. Dopo l'assegnazione manuale via Joomla Users, al ricaricamento nella stessa sessione la stessa scheda mostra Classroom available e Resume. Il collegamento apre la lezione attesa, al 0%. Dopo la revoca, nella stessa sessione tornano il diniego e l'assenza di Resume, con stato e percentuale invariati.
- Ripristinati Registered per l'accesso didattico e lo stato editoriale iniziale; rimossi il livello e il gruppo temporanei. Nessun acquisto, abbonamento reale, operazione di iscrizione, invio mail o cambio dei progressi.
- La simulazione è completa per il passaggio assegnazione/revoca del gruppo. Non copre i casi residui del requisito REL-04, che resta Parziale.
