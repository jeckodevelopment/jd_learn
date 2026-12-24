# JOO-02, UI-27 — accettazione cumulativa; ACC-01 parziale

24 dicembre 2026. **JOO-02 (AC-21/32/34) e UI-27 (AC-154): superati nel perimetro dei requisiti 1.0.0. ACC-01: parziale.** Non è certificazione WCAG 2.2 AA né accettazione di ogni template esterno o di tutti i dieci scenari del gate FE-12.

## Riscontro reale congiunto sulla candidata ufficiale .85

Sul sito Joomla 6.2.2/PHP 8.5.14 di collaudo ospitato, il titolare ha installato il [pacchetto 0.74.85-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/51631404084/artifacts/17786009837) PR #2266, merge `c357e63bd562767235c9d4766a0fa73fe15e10df` (ZIP interno SHA-256 `ff3c8c209a989c754cfe624a42df2b2e0e05f4a7c18da780d9839cc7318ab7e9` verificato). Discente sintetico Registered, corso Stream #7. Le seguenti conferme sono del titolare, sul proprio dispositivo, non inferite da CI o da una simulazione.

| Dispositivo e scenario | Esito |
|---|---|
| Safari macOS, aula Stream, zoom reale 200%, Tab/Shift+Tab | Confermata leggibilità, navigazione del programma e player da tastiera, assenza di sovrapposizioni. |
| Safari macOS con VoiceOver (Ctrl+Option+freccia destra) | Confermate lettura titolo, stato Completed, programma e controlli player. |
| Safari macOS, 200% zoom e VoiceOver | Catalogo corsi, categorie, percorsi, docenti, scheda corso #7: il titolare ha confermato tutte le cinque viste a posto nella verifica di leggibilità, Tab e lettura titoli/link. |
| iPhone, stesso discente e corso | Il titolare conferma apertura aula, programma, riproduzione e assenza di overflow orizzontale. Non è rilevato un modello/versione iOS specifico; non è un test Android. |
| Conservazione funzionale | [Verbale Stream .85](QA_EVIDENCE_2026-12-24_STREAM_RESUME.md): ripresa a 00:10 e 00:15, Completed persistente e rewatch dall’inizio, revoca 403, riattivazione con Completed invariato. |

Il template del sito ospitato non è stato identificato separatamente nella prova congiunta; la dimostrazione di Cassiopeia e dei template indipendenti proviene dalle prove native già registrate sotto. Non si presume che tutte le viste siano state provate con VoiceOver su ogni combinazione.

## JOO-02 — AC-21, AC-32 e AC-34

| Criterio | Evidenza cumulativa |
|---|---|
| AC-21 override corso/aula e aggiornamento, regole invariate | [Override nativi, reinstallazione e passaggio di versione](QA_EVIDENCE_0.74.67_2026-12-15_NATIVE_REINSTALL_AND_LOCALE.md): override corso/aula preservati dopo reinstallazione nativa e 100% invariato; upgrade reale .66→.67 con override corso/dashboard e file IT/EN byte-identici. [UI-11](QA_EVIDENCE_UI11_CLASSROOM_LAYOUT_OFFLINE.md): upgrade reale .71→.72 con override aula preesistente, otto combinazioni IT/EN riuscite e hook/fallback preservati. [UI-05](QA_EVIDENCE_0.74.67_2026-12-15_PM_OVERRIDES_PREFLIGHT.md): stessi dati e regole, negazione 403 con override su template indipendente. |
| AC-32 personalizzazione ID/classi/variabili senza patch | [UI-03/AC-32](QA_EVIDENCE_0.74.67_2026-12-15_TOKENS_AND_OVERRIDES.md): 36 misure su 18 layout per due template realmente installati, token colore/font/spaziature e isolamento del tema ospitante, override nativi e ID stabili. [UI-26](QA_EVIDENCE_0.74.67_2026-12-15_FRONTEND_VISUAL_MATRIX.md): 162 combinazioni Joomla con Cassiopeia, indipendente e solo essential. |
| AC-34 upgrade con tema/override | Gli aggiornamenti nativi e riscontri di cui sopra preservano override, layout e CSS, autorizzazioni e risultati. [Matrice JOO-02](QA_EVIDENCE_2026-12-22_JOO02_MATRIX.md): 30 combinazioni effettive a 320/768/1280 su due template. Il nuovo riscontro fisico Safari/macOS e iPhone aggiunge il caso zoom, tastiera e lettore di schermo sulle viste principali, senza ricontare gli esiti storici come nuove prove. |

Il requisito riguarda contratto pubblico di personalizzazione e compatibilità Joomla, non l’intera qualificazione WCAG/FE-12. I tre AC mappati nella specifica sono coperti dalle prove cumulative citate. Accessibilità estesa, lingue/ruoli per le ulteriori combinazioni FE-12 e override di terze parti restano in ACC-01 e nel gate integrato, non sono dichiarati superati.

## UI-27 — AC-154

- Layout adattivo: [162 combinazioni AC-153](QA_EVIDENCE_0.74.67_2026-12-15_FRONTEND_VISUAL_MATRIX.md) reali a 360/768/1280 CSS px, 18 viste/layout in tre modalità, account ospite, discente e docente titolare, dieci viste in italiano. [Matrice 320](QA_EVIDENCE_0.74.67_2026-12-15_NARROW_AND_COLD_RESTORE.md) verifica titolo lungo e stati minimi; unica anomalia switcher #1723 corretta e [ricollaudata 305/305](QA_EVIDENCE_0.74.69_2026-12-16_TEACHER_RETEST.md), [confermata indipendentemente](QA_EVIDENCE_2026-12-19_SUZ_LOCAL_REVOCATION.md).
- Focus, semantica, contrasto e stati: precedenti misure contrasto, tastiera e testi espliciti in [matrice visuale](QA_EVIDENCE_0.74.67_2026-12-15_FRONTEND_VISUAL_MATRIX.md) e [ricollaudo UI-11](QA_EVIDENCE_UI11_CLASSROOM_LAYOUT_OFFLINE.md), inclusi focus, ritorno da tastiera, IT/EN e contenitore stretto; [modalità Essential su otto viste e fruizione nativa](QA_EVIDENCE_2026-12-19_SUZ_LOCAL_ESSENTIAL_VIMEO.md). Prove reali nuove su Safari VoiceOver e zoom 200% per sei viste, iPhone per corso/aula, stato Completed anche dopo refresh.
- Compatibilità: due template realmente installati, CSS e override conservati, senza dipendenze imposte; si sommano le verifiche di JOO-02 e il riscontro reale iPhone/macOS. I controlli delle 17 viste e layout docente sono stati già eseguiti sia con Joomla reale sia mediante le fixture CI previste; la [CI esatta .85](https://github.com/jeckodevelopment/jd_learn/actions/runs/51631404084) ha completato 7/7 controlli previsti, senza nuovi workflow.

AC-154 richiede prova su Joomla con Cassiopeia, template indipendente, viewport e ruoli pertinenti; non richiede certificazione universale del markup del provider o di ogni tema. Evidenze cumulative native e prove fisiche sopra coprono il perimetro specifico. L'ulteriore verifica WCAG, tutti gli scenari FE-12, i media sottotitolati reali e altri browser resta separata.

## ACC-01 — stato parziale

Esiti veri di zoom 200%, tastiera, lettore di schermo VoiceOver e iPhone registrati; rimangono i check AC-16/90 su quiz/timer, ulteriori ruoli/form, browser e contenuti con sottotitoli/trascrizioni reali, contrasto/annunci estesi. Non attestata conformità WCAG 2.2 AA.
