# Inventario contratti frontend — FE-10 (ricognizione 16 novembre 2026)

> **Fonte tecnica dei selettori già implementati.** Questa guida non equivale alla specifica UX futura ([FRONTEND_UX_SPECIFICATION.md](FRONTEND_UX_SPECIFICATION.md)) e non dichiara collaudo Joomla. Il contratto CSS pubblico dettagliato resta in [FRONTEND_CSS.md](FRONTEND_CSS.md). Prima di rimuovere/renominare un ID, classe o data-hook, cercarne l'uso in markup, JS, CSS, test e override.

## Viste pubbliche: contratto e override

| Vista | Layout PHP nativo | Radice DOM corrente | Componenti condivisi | Stato |
|---|---|---|---|---|
| Catalogo corsi | `courses/default.php` | `#jlms-courses` / `.jlms-catalog` | `.jlms-course-grid`, `.jlms-card.jlms-course-card` | Implementato |
| Scheda corso | `course/default.php` | `#jlms-course` | `.jlms-module`, `.jlms-lesson`, `.jlms-material` | Implementato |
| Catalogo percorsi | `pathways/default.php` | `#jlms-pathways` | `.jlms-course-grid`, `.jlms-card.jlms-course-card` | Implementato, stile percorso dedicato in FE-07 |
| Dettaglio percorso | `pathway/default.php` | `#jlms-pathway` | `.jlms-pathway-timeline__item`, `.jlms-pathway-timeline__action`, `.jlms-pathway-pagination` (oltre 20 tappe) | Visual-06 integrata; collaudo Joomla pendente |
| Categorie | `categories/default.php` | `#jlms-categories` | `.jlms-category-grid`, `.jlms-card.jlms-category-card` | Implementato |
| Dettaglio categoria | `category/default.php` | `#jlms-category` | `.jlms-course-grid`, `.jlms-course-card`, `courses/_catalog_card.php` | Visual-06 candidata |
| La mia formazione | `dashboard/default.php` | `#jlms-dashboard`, `#jlms-dashboard-summary` | `.jlms-summary-stats`, `.jlms-card.jlms-my-course` | Quarta tranche FE-05 candidata: sola sintesi, collaudo pendente |
| I miei corsi | `mycourses/default.php` | `#jlms-dashboard` / `.jlms-my-courses-view` | `dashboard/_courses.php` | Implementato; collaudo Joomla pendente |
| I miei attestati | `mycertificates/default.php` | `#jlms-my-certificates-view` / `.jlms-my-certificates-view` | `dashboard/_certificates.php`, `.jlms-certificates-pagination` (oltre 20 attestati) | PR #510; collaudo Joomla pendente |
| Preferenze personali | `preferences/default.php` | `#jlms-preferences-view` | `dashboard/_preferences.php` e servizio consenso esistente | Candidata FE-05; collaudo pendente |
| Aula | `classroom/default.php` | `#jlms-classroom` | `.jlms-classroom-layout`, `.jlms-classroom-lesson`, `.jlms-material` | Implementato, redesign FE-03/04 |
| Quiz | `quiz/default.php` | `#jlms-quiz` | `.jlms-quiz-question`, `.jlms-quiz-clear`, `.jlms-quiz-navigation`, `.jlms-quiz-option-review` | Visual-05: navigazione, riepilogo, stati e revisione autorizzata |
| Docente | `teacher/default.php` | `#jlms-teacher-profile` | `#jlms-teacher-presentation`, `#jlms-teacher-courses` | Implementato |
| Modifica docente | `teacheredit/default.php` | `#jlms-teacher-profile-form` | Campi Joomla native | Implementato |
| Elenco docenti | `teachers/default.php` | `#jlms-teachers` | `.jlms-course-grid`, `.jlms-teacher-card`, `.jlms-teacher-avatar` | Visual-07 candidata; collaudo Joomla pendente |

I template nativi sono sotto `component/site/tmpl/`; gli override si trovano in `templates/NOME/html/com_jlms/VISTA/default.php`. I CSS vengono distribuiti via Web Asset Manager (`component/media/joomla.asset.json`): `com_jlms.site` punta a `component/media/css/site.css`. Non richiedere modifiche ai file del core Joomla.

## Viste aggiuntive distribuite

| Vista | Layout PHP | Radice DOM | Contratti da preservare |
|---|---|---|---|
| Anteprima pubblica di lezione | `lessonpreview/default.php` | `#jlms-public-lesson-preview` | `.jlms-lesson__body`, `.jlms-public-preview-materials`, `data-course-id` |
| Revoca consenso email | `mailconsentrevoke/default.php` | `#jlms-mail-consent-revoke` | `#jlms-mail-consent-revoke-form`, `#jlms-mail-consent-link-completed`, `#jlms-mail-consent-link-invalid` |

I tre stati della revoca sono alternativi, non simultanei. Il pannello opzionale `.jlms-mail-consent-revoke__panel` usa le primitive comuni; `#jlms-mail-consent-revoke-title` identifica il titolo. Il successo richiede l'esito positivo della revoca POST nella sessione; un URL con `done=1` da solo non lo attesta. L'anteprima non deve rendere disponibili allegati non autorizzati anche quando un template Joomla personalizzato sostituisce il layout. L'inventario non implica accettazione manuale ne' consente di aggirare ACL, token o protezioni server.

## Contratti JavaScript indispensabili

| Modulo JS | Hook DOM / contratto | Layout | Conseguenza se rimosso |
|---|---|---|---|
| `classroom-outline.js` | `#jlms-classroom-outline-toggle`, `#jlms-classroom-outline`, `aria-expanded`, `data-show-label`, `data-hide-label` | `classroom` | Toggle non funzionante |
| `lesson-progress.js` | `#jlms-lesson-progress-status`, `[data-jlms-lesson-state="{id}"]` (fallback legacy `#jlms-classroom-lesson-{id} > span`) | `classroom` | Stato aggiornato non visibile |
| `audio-progress.js` | `#jlms-audio-player`, `#jlms-audio-progress-status`, `#jlms-audio-unavailable` | `classroom` | Progressi audio/stato non funzionanti |
| `video.js` | `#jlms-player`, `#jlms-player-status`, `#jlms-video-region`, `#jlms-video-speed[-control]`, `#jlms-video-language[-control]`, `#jlms-progress-meter` | `classroom` | Player/controlli/tracciamento compromessi |
| `quiz.js` | `#jlms-quiz`, `#jlms-quiz-form`, `#jlms-quiz-status`, `#jlms-quiz-warning`, `#jlms-quiz-extension`, `#jlms-quiz-duration`, `#jlms-quiz-save`, `#jlms-quiz-start`, `#jlms-quiz-timer`, `[data-jlms-quiz-clear]` (fallback legacy `.jlms-quiz-clear`), `[data-question-id]`, opzionali `[data-jlms-quiz-jump]`, `#jlms-quiz-answered`, `#jlms-quiz-unanswered` | `quiz` | Risposte, navigazione, timer, salvataggio e feedback autorizzato |

Questa tabella è una **mappa delle dipendenze**, non autorizza a rinominare unilateralmente le stringhe. Attributi `data-` già esistenti come `data-enrollment-id`, `data-course-id`, `data-question-id` e `data-layout` restano contratti di compatibilità. La convenzione desiderata `data-jlms-*` è per **nuovi** hook; la migrazione dei legacy va fatta atomicamente insieme agli script e ai test.

## CSS: baseline da preservare e debito tecnico

- Token esistenti: `--jlms-color-primary`, `--jlms-color-text`, `--jlms-color-surface`, `--jlms-space-unit`, `--jlms-radius`, `--jlms-content-width`. UI-03 estende il contratto con tipografia, bordo, ombra, larghezza e gap: vedere il contratto corrente in `FRONTEND_CSS.md`. La radice di ogni vista distribuita supporta i token condivisi.
- Attualmente le definizioni **sono in `:root`**: possono essere ereditate anche da elementi fuori da JD Learn. Non riscrivere il default in un selettore più specifico senza prima verificare le personalizzazioni template già basate su `:root`; la migrazione è un intervento separato con test cascata, fallback e override.
- Tutte le nuove regole visive devono essere limitate alle radici JD Learn; `.jlms-card` è una **classe grafica**, non un selettore usato dal JS.
- Le griglie `.jlms-course-grid`, `.jlms-category-grid`, `.jlms-my-course-grid` e gli ID di pagina hanno già stili; non moltiplicare versioni di uno stesso componente. Unificazione ulteriore da discutere nei rispettivi FE senza cambiare selettori di terze parti.
- Il frontend oggi usa nel catalogo anche un selettore `data-layout` e la variante `.jlms-course-grid--list`: la UX approvata preferisce la griglia, ma rimuovere la vista elenco richiede una decisione di compatibilità, non è parte di FE-10.

## Criteri di compatibilità per ogni PR frontend

1. **Rilevare:** consultare `FRONTEND_CSS.md`, questo inventario e `FRONTEND_UX_SPECIFICATION.md`, poi cercare ogni ID/classe nei layout/JS/CSS.
2. **Modificare:** aggiungere nuove classi stilistiche senza rimuovere le precedenti; mantenere ID univoci e i data-hook esistenti. Non fare DOM accesso/POST tramite classi decorative.
3. **Testare:** eseguire `python3 tests/frontend-css-contract.py` e `python3 tests/frontend-contract-hooks.py`, oltre alla CI completa. Gli script verificano la corrispondenza dei contratti *statici*: non sostituiscono browser reale.
4. **Collaudare in Joomla:** CSS personalizzato sul template, override precedenti, SEF, IT/EN, ACL, categorie con contenuti riservati, video/audio/quiz e vista stretta con moduli laterali.
5. **Tracciare:** per ogni PR runtime, aggiornare `REQUIREMENTS_STATUS.csv`, changelog, testbook e contratto CSS; distinguere il progresso implementativo dall'accettazione.

**UI-04/05/06:** cascata a bassa specificità, asset essenziale indipendente per tutte le viste, override autonomi dei partial personali, nuovi hook semantici con fallback legacy. La verifica visuale e ambientale su template reali resta collaudo manuale; vedere FRONTEND_CSS.md.


FE-06 candidata: partial site/tmpl/dashboard/_personal_navigation.php condiviso dalle quattro viste personali; #jlms-personal-navigation, .jlms-personal-navigation__list, .jlms-personal-navigation__link e .jlms-personal-navigation__current; impostazione menu show_personal_navigation=0 per default; senza JavaScript. Collaudo Joomla pendente.


FE-07 candidata: catalogo percorsi `pathways/default.php` con #jlms-pathways e #jlms-pathway-grid, `.jlms-pathway-card__cover`, `.jlms-pathway-card__title`. Dettaglio `pathway/default.php`: #jlms-pathway, #jlms-pathway-cover, #jlms-pathway-sequence, #jlms-pathway-courses.jlms-pathway-timeline, `.jlms-pathway-timeline__item`, `.jlms-pathway-timeline__card`, `.jlms-pathway-timeline__step`; ID stabili basati sul record visibile; passi anonimi privi di ID. Immagine facoltativa validata nel backend e proiettata dal servizio read-only; progresso soltanto autenticato. Nuovo menu di dettaglio. Collaudo Joomla pendente.


FE-08 integrata e FE-11 aggiornata: `category/default.php` conserva `#jlms-category`, `#jlms-subcategories` e `#jlms-category-courses` con paginazioni distinte. Le sezioni e i rispettivi ID sono condizionali; sottocategorie `.jlms-card.jlms-category-card.jlms-subcategory`, corsi `.jlms-card.jlms-course-card`. Due opzioni indipendenti `category_show_subcategories` e `category_show_courses` con default globale 1, override menu Globale/Sì/No valutati da CategoryOptions solo per la categoria corrispondente. FE-11 ha uniformato i fallback; collaudo Joomla pendente. Collaudo Joomla pendente.


FE-12: il gate strutturale in `tests/frontend-release-gate.py` verifica alcuni invarianti del presente inventario. Il registro di accettazione visuale, funzionale e di sicurezza resta `docs/FRONTEND_FE12_ACCEPTANCE.md`; nessuna prova statica certifica WCAG o override su un sito reale.

## UI-07 — baseline versionata e copertura delle viste

La mappa versione 1.0.0 in [FRONTEND_DOM_CONTRACTS_1.0.0.json](FRONTEND_DOM_CONTRACTS_1.0.0.json) copre le 17 viste con `default.php` e tutti i loro ID/classi `jlms-*` *letterali*. È verificata da `tests/frontend-dom-contracts.py` nel gate `tools/check.py`, che fallisce su drift e su una nuova vista non inventariata. La guida di compatibilità e gli esempi per due personalizzazioni CSS indipendenti sono in [UI_07_DOM_CONTRACT_1.0.0.md](UI_07_DOM_CONTRACT_1.0.0.md). La prova statica non copre render condizionale, duplicazione di ID da partial/moduli o compatibilità visuale di override di terze parti: richiedono accettazione browser/manuale separata.

## UI-07 — contratti definitivi dei partial per baseline 1.0.0

Il registro `FRONTEND_DOM_CONTRACTS_1.0.0.json` inventaria **17 layout di vista e cinque partial condivisi**, ciascuno con ID/classi letterali e mappa delle viste consumatrici. `tests/frontend-dom-contracts.py` verifica drift, nuovi file non registrati, collisioni di ID dei partial nella stessa pagina e assenza di moduli bundled nel manifest. `tests/frontend-dom-runtime.py` include fixture con componenti, partial e moduli Joomla esterni che riutilizzano uno stesso ID: la collisione deve essere respinta anche se il modulo si trova fuori dalla root del componente. Le due personalizzazioni CSS A/B sono contratti separati e conservano i selector legacy.

I quattro partial personali usano DashboardPartials::resolve; il partial comune courses/_catalog_card.php usa CatalogCard::resolve; un override isolato non richiede la copia dei file distribuiti e i partial possono essere sostituiti indipendentemente. Gli ID dinamici dipendono dalle chiavi dei record e non devono essere costruiti da titoli/localizzazioni. Le regioni condizionali e i plugin di terze parti richiedono ancora collaudo su installazioni Joomla effettive. Questo **completa la mappa implementativa UI-07**, senza dichiarare l'accettazione manuale su override o temi esterni.

- `video.js`: `#jlms-video-poster` (opzionale), immagine locale protetta; visibile prima dell'avvio e durante il ripristino del player.

## UI-08 — indicatori di stato condivisi

Il markup nativo di catalogo, percorso, miei corsi, aula, quiz e revoca consenso usa `.jlms-state-icon` con `aria-hidden="true"` e `data-jlms-state-display` sul contenitore. Il testo tradotto rimane presente; `data-jlms-lesson-state` conserva la funzione originaria. Il contenitore grafico è opzionale negli override precedenti, e nessun nuovo ID è introdotto.

## Visual-02 — catalogo e corso

Il catalogo aggiunge `.jlms-catalog-disclosure` con summary e form GET nativo; gli ID dei filtri, reset, paginazione e delle schede sono invariati. `.jlms-teacher-avatar--fallback` è uno span decorativo con iniziale del nome pubblico già proiettato. La scheda mantiene tutti gli ID, ma sposta il gruppo docente prima della cover e il completamento nel pannello accesso/fatti; la biografia è consultabile nel profilo pubblico collegato. Nessuna duplicazione del form o nuova autorizzazione. I layout override preesistenti restano caricabili.

Visual-03 (UI-11/12): il toggle del programma opera anche su desktop e conserva tutti gli attributi esistenti. I materiali del corso mantengono il proprio ID, con disclosure nativo interno. Le lezioni bloccate non hanno link; l'anteprima conserva la radice e il contratto di sola lettura (testo/documento pubblicamente autorizzati).

## Visual-04

Area personale: radici e partial preesistenti preservati; aggiunti data-hook di riepilogo, ripresa, anteprime limitate, filtro, thumbnail e azioni corso e checkbox consenso come documentato in [FRONTEND_CSS.md](FRONTEND_CSS.md). Le azioni e gli stati provengono dalle proiezioni proprietarie; nessun nuovo endpoint. Inventario macchina in `docs/FRONTEND_DOM_CONTRACTS_1.0.0.json`.

Il partial `courses/_catalog_card.php` è condiviso da `courses`, `category` e `teacher` (incluso layout alternativo `teacher/courses`). La prova nativa CORE-05 verifica la selezione dell'override per tutti e tre i consumatori.
