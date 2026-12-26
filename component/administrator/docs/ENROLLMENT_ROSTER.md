# Elenco amministrativo iscritti

Dal backend **Corsi → Iscritti al corso** si apre `administrator/index.php?option=com_jlms&view=enrollments&id=ID_CORSO`. L’elenco è in sola lettura; le azioni autorizzate sono collegate separatamente: iscrizione manuale, stato della singola iscrizione e [disponibilità operativa del corso](COURSE_OPERATIONS.md).

## Richieste in attesa di approvazione

Se il corso usa l'iscrizione con approvazione, le richieste pendenti sono mostrate in una sezione separata sopra lo storico. Il totale delle iscrizioni può essere zero anche quando è presente una richiesta: l'approvazione autorizzata crea l'iscrizione soltanto se i requisiti e la disponibilità del corso lo consentono; il rifiuto non concede accesso. L'eventuale motivazione interna non viene inviata al discente. Non occorre creare manualmente un'iscrizione duplicata.

## Permessi e dati

Ogni lettura ricarica l’account Joomla e i diritti correnti. Servono account attivo, `core.manage` sul componente e `jlms.enrollments.manage` sul singolo asset `com_jlms.course.ID`. Non basta essere autore o visualizzare la scheda pubblica. Le eredità e i dinieghi sono quelli core. Un tutor/operatore con permesso su un corso non può scegliere un altro corso o una versione esterna modificando l’URL. Anche gli accessi al servizio fuori dal controller verificano i permessi; le cache locali ListModel non li sostituiscono.

Il servizio seleziona soltanto lo storico del corso autorizzato: nome e username nativi, ID iscrizione/versione/edizione, titolo/versione congelati, stato amministrativo, contatori e date. Niente email, password, chiave soggetto, gruppi commerciali, regole di valutazione, domande/risposte, corpi delle lezioni o URL media. Account mancanti/anonymizzati mantengono la riga storica con etichetta neutra; un account bloccato viene segnalato senza sbloccarlo.

La tabella mostra stato iscrizione e completamento separatamente: una frequenza completata può essere scaduta o sospesa. Lo stato dell’iscrizione **non è una certificazione dell’accesso effettivo**: per fruire valgono sempre i controlli runtime correnti del LMS. Per un’iscrizione annullata il collegamento **Storico dello stato dell’iscrizione** apre una vista in sola lettura, senza comandi di sospensione o riattivazione. Non si eseguono verifiche di aula o query per studente nel riepilogo. Le date sono indicate esplicitamente in UTC; la presentazione con fuso utente rimane da completare. `started_at` rappresenta l’inizio persistente dell’attività, non il login o il primo accesso visuale.

## Filtri e paginazione

Form GET nativo Joomla con selettore ricercabile `filter[version]` per le versioni del corso autorizzato e selettore esatto `filter[user]` per gli iscritti mostrati nella pagina più l’eventuale selezione corrente, `filter[search]`, `filter[status]` e `filter[progress]`. Ricerca per sottostringa nel nome visualizzato o nello username Joomla, massimo100 caratteri; i caratteri `%`, `_` e `!` sono letterali. Ricerca e filtri si combinano. Per scegliere un iscritto non presente nella pagina, cercarlo prima per nome o nome utente in tutto il registro del corso. ID0/vuoti significano tutti, ID negativi/non interi sono rifiutati. La versione deve appartenere al corso autorizzato. Stati ammessi: requested, active, completed (compatibilità storica), suspended, migrated, expired, cancelled, rejected; avanzamento: not_started, in_progress, completed. Campi e ordinamento SQL sono fissati dal servizio, valori bindati; il filtro non accetta SQL o nomi di colonna arbitrari.

Paginazione ListModel/Pagination con massimo50 righe, ordine ID iscrizione decrescente, totale filtrato. Applicare i filtri torna alla prima pagina. I comandi nativi di Joomla impostano lo scorrimento sul form GET `adminForm`, preservando corso, filtri e ordinamento. Il contenitore `jlms-roster-filters` resta disponibile agli override. Il totale comprende le righe storiche, senza filtrare sui diritti di fruizione attuali degli studenti. Nessuna cache condivisa contenente dati personali. Gli indici esistenti `ix_reports` coprono il corso/versione/stato; i test di carico e piani su dataset reali restano pendenti.

Il servizio `EnrollmentRosterService::course/query`, registrato nella DI del componente, alimenta modello, HtmlView e layout nativi. Header `private, no-store`; letture GET senza token CSRF perché non mutano dati. Anonimi negati dal servizio401 (il backend nativo può presentare il login), permesso sul corso negato403 (la revoca dell’accesso al backend può invece presentare il login nativo), versione esterna o corso inesistente autorizzato404, filtri errati400. Errori tecnici diventano messaggi generici500 senza SQL o parametri.

## Personalizzazione e collaudo

Override `html/com_jlms/enrollments/default.php` del template amministrativo. ID stabili: `jlms-admin-enrollments`, `jlms-roster-policy`, `jlms-roster-filters`, `jlms-roster-total`, `jlms-roster-table`, `jlms-roster-enrollment-{ID}`, `jlms-roster-empty`, `jlms-roster-pagination`. Stili tabella/form/responsive nativi del template Joomla; nessun CSS globale aggiunto. Gli override devono conservare escaping, etichette, intestazioni e confine del servizio.

Test su sito effimero: operatori con scope diverso, account studente/anonimo, revoca gruppo e diniego per corso su identità già caricata, totale/pagine native, ricerca per nome/username e caratteri jolly, filtri e input ostili, nomi HTML escapati, nessuna mutazione dello storico e conservazione al reinstall. Il collaudo su Joomla reale resta aperto; questo non equivale a completamento dei requisiti REP-01/02 o ISC-02.

Sono disponibili il selettore ricercabile per versione, la ricerca iscritti in tutto il corso e il selettore esatto per pagina; risultati quiz/attestati nel riepilogo, dashboard aggregata, export e dettaglio studente restano fuori dal roster core. Ammissione singola, stato della singola iscrizione e comandi di corso con motivo/anteprima/audit sono flussi separati, non azioni batch nella tabella. R-03 0.41.9 è integrata con la PR #70 e ha superato la CI standard (run 42428496835); resta il collaudo manuale su Joomla reale.

## Gestione stato dalla0.18

Il collegamento per iscrizione apre il flusso separato [Sospensione e riattivazione](ENROLLMENT_STATE.md), con anteprima/conferma/motivo/audit. La pagina elenco rimane in sola lettura; le operazioni si applicano esclusivamente attraverso il task POST autorizzato.

## Iscrizione manuale dalla0.19

Il link [Iscrizione manuale singola](MANUAL_ENROLLMENT.md) apre un flusso separato di selezione/anteprima/conferma con audit. L’elenco rimane in sola lettura e non assegna automaticamente utenti o gruppi.
