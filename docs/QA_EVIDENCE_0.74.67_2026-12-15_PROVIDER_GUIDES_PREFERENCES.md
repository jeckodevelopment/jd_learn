# Candidata 0.74.67-dev · specifiche dei provider e preferenze

15 dicembre 2026 · Joomla 6.2.2, Atum / Cassiopeia, istanza di prova. Pacchetto e digest in [verbale di installazione](QA_EVIDENCE_0.74.67_2026-12-15_INSTALL_LOGOUT_LIFECYCLE.md).

## PBASE-02 — specifiche effettivamente distribuite, confronto su Joomla

1. Da **System → Plugins** cercare **JD Learn**. Aprire i quattro plugin separati (gruppo `jlmsvideo`, tutti **Disabled**). Controllare i campi del form nativo in sola lettura, poi **Close** senza salvare. I quattro identificativi sono `youtube`, `vimeo`, `cloudflarestream`, `html5`.
2. Estrarre dallo ZIP installato i quattro sottoarchivi. Ognuno contiene il proprio manifest e `docs/README.md`, non un rinvio al solo contratto comune. Confrontare in ogni guida identità/versione, dipendenze, prerequisiti, sorgente e dati lezione, parametri, capacità, player/eventi, avanzamento, consenso/privacy, errori, prestazioni, limiti, ciclo di vita e scenari di collaudo.
3. Confrontare manualmente i parametri del manifest e le proprietà dei controlli realmente renderizzati: 6 per YouTube, 5 Vimeo, 8 Stream e 9 HTML5. Cache e timeout documentati uguali al form. Campioni distintivi: Privacy mode di YouTube = inherit; Vimeo non offre quell'opzione; timeout massimo Stream 10, durata/rinnovo token 900/120 s; HTML5 modalità webserver, preload metadata, limite con minimo 1 e nessun valore di default. Letti solo nomi e tipi dei campi testuali, non valori o segreti.
4. Su copia di build, `tests/provider-doc-contract.py` verifica i contratti e la fixture negativa; `tests/provider-package-gate.py` conferma che una guida mancante o incompleta impedisce la creazione del pacchetto. Nessuna modifica alle estensioni installate.

**Esito:** Superata per i tre criteri documentali PBASE-02: specifiche per ciascun plugin, copertura e riscontro nel pacchetto/form nativi, non solo contratto astratto. La configurazione con account reali, i flussi runtime AC-97/98, l'hosting e la riproduzione non sono attestati da questo requisito: rimangono nel collaudo dei provider.

## UI-16 — riscontro della correzione #1609, stato parziale

Creare una voce **JD Learn preferences** con accesso **Registered**, in **Page Display** impostare due stringhe diverse per **Browser Page Title** e **Page Heading**, e attivare **Show Page Heading**. Entrare come discente sintetico. La scheda browser mostra il titolo configurato; il solo H1 mostra invece l'intestazione configurata. Il form ha una colonna nella vista Cassiopeia provata. Il consenso è separato dai messaggi operativi e non preselezionato; il controllo, abbinato all'etichetta, alterna lo stato con Spazio. Premere **Request subscription** con consenso non selezionato: il browser mantiene la pagina e porta il focus sul campo obbligatorio. Non inviata una richiesta valida, non testata la persistenza del consenso né la consegna email.
