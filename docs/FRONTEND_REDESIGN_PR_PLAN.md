# JD Learn — Piano PR redesign frontend nativo

Approvazione progettuale 6 dicembre 2026. Perimetro: 17 viste e layout alternativo teacher/courses; redesign incrementale, non riscrittura. [Design system](FRONTEND_DESIGN_SYSTEM.md), [specifiche viste](FRONTEND_VIEW_DESIGN.md), [accettazione](FRONTEND_VISUAL_ACCEPTANCE.md). Il piano attua i requisiti canonici UI-08–UI-27, approvati il 6 dicembre 2026 e dettagliati in [Requisiti grafici UI-08–UI-27](FRONTEND_UI_REQUIREMENTS_1.0.0.md). La progettazione non attesta implementazione.

| Lotto proposto | Ambito | Dipendenze |
| --- | --- | --- |
| Visual-01 (UI-08) | Audit layout/tokens, componenti comuni, card, avatar, stato, barra, form, filtri | Contratti UI/FE esistenti; [#1312](https://github.com/jeckodevelopment/jd_learn/pull/1312) integrata; [#1314](https://github.com/jeckodevelopment/jd_learn/pull/1314) integrata |
| Visual-02 (UI-09/10) | Catalogo e scheda corso | Visual-01 (UI-08); [#1315](https://github.com/jeckodevelopment/jd_learn/pull/1315) integrata |
| Visual-03 (UI-11/12) | Aula e anteprima | Visual-01/02; [#1316](https://github.com/jeckodevelopment/jd_learn/pull/1316) integrata |
| Visual-04 (UI-13–16) | Dashboard, miei corsi, attestati, preferenze | Visual-01 (UI-08); [#1317](https://github.com/jeckodevelopment/jd_learn/pull/1317) integrata, 13 criteri software riconciliati |
| Visual-05 (UI-17) | Quiz e stati del tentativo | Visual-03, contratti motore; [#1318](https://github.com/jeckodevelopment/jd_learn/pull/1318) integrata, 4 criteri software riconciliati |
| Visual-06 (UI-18–21) | Percorsi e categorie | Visual-01/02; [#1319](https://github.com/jeckodevelopment/jd_learn/pull/1319) integrata, 12 criteri software riconciliati |
| Visual-07 (UI-22–24) | Docenti, profilo, layout corsi, modifica docente | Visual-01/02; [#1320](https://github.com/jeckodevelopment/jd_learn/pull/1320) integrata, 9 criteri software riconciliati |
| Visual-08 (UI-25/26) | Revoca consenso e consolidamento trasversale | Visual-01/04; [#1321](https://github.com/jeckodevelopment/jd_learn/pull/1321) integrata, 6 criteri software riconciliati |
| Visual-09 (UI-27) | Audit visuale e compatibilità, correzioni, accettazione finale | Lotti precedenti; [#1322](https://github.com/jeckodevelopment/jd_learn/pull/1322) candidata unica, 4 criteri software riconciliati |

Una PR coerente e revisionabile per lotto, eventuali suddivisioni motivate; priorità e mapping canonico da stabilire prima dei runtime. FE-01–FE-12 restano work item UX esistenti. Non introdurre funzionalità non approvate o rivendicare la chiusura di requisiti dalla sola documentazione.

## Riconciliazione preventiva
Verificare codice, XML menu, servizi, matrice e contratti prima di ogni PR. Elementi da verificare (non dichiarati mancanti): docenti multipli e avatar nelle card; conteggi e metadati/criteri completamento; filtri e destinazioni dashboard; anteprime corsi da iniziare e ultimi attestati; ordinamenti/paginazione personale; stati reali PDF, storico e link corso; navigazione quiz per domanda, riepilogo consegna, storico/revisione, timer/avvisi, tipi risposta supportati; filtri percorsi/categorie/docenti, parametri visibilità immagine/descrizione, conteggi e presentazione breve; link e azioni nel percorso; modifica foto docente; fallback revoca. Dove la capacità non esiste, proporre riconciliazione e addendum canonico prima di sviluppo, oppure mantenere il layout condizionale. Nessuna modifica di ACL, punteggi, completamento, autorizzazioni o business logic per mera estetica.

## Processo
Consultare AGENTS, CI_POLICY, piano stabile, matrice, contratto DOM/CSS e guida override. Aprire draft, applicare milestone 1.0.0, una priorità, body completo e casi Joomla concreti. Per modifiche runtime aggiornare matrice con PR effettiva, audit generati, guide e changelog secondo regole. Conservare hook e migrare atomicamente se indispensabile. Verificare CI sul candidato reale; per runtime non mergiare senza job PHP8.3/MySQL8.4, PHP8.4/MariaDB10.6 e Chromium previsti, full matrix quando richiesta. PR documentali seguono policy lightweight; integrazioni saltate non sono passate. Non aggirare controlli. Riportare progresso implementativo separato da approvazione visuale e fornire pacchetto verificato secondo AGENTS.

## Stato
17/17 viste approvate progettualmente il 6 dicembre 2026; implementazione redesign non certificata; collaudo grafico da svolgere. La baseline include ora 20 requisiti visuali aggiuntivi, da riconciliare prima di attribuire completamenti. Le decisioni grafiche sono consolidate nella presente serie documentale, non nei file di runtime.
