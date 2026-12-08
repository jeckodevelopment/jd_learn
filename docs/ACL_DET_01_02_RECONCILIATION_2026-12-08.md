# Riconciliazione ACL-DET-01 e ACL-DET-02 — 8 dicembre 2026

## Perimetro e risultato

PR [#1333](https://github.com/jeckodevelopment/jd_learn/pull/1333), candidato iniziale `380481ceb369da4a97fe33d30542a8b1c0264238`.

Questa PR chiude il residuo software 1.0.0 dei due requisiti. Il registro del 18 novembre descriveva ancora permessi, credenziali, cache e log come verifiche mancanti, mentre il codice e la matrice dei criteri erano già avanzati. La riconciliazione distingue il comportamento distribuito, le prove automatiche e l'accettazione manuale Joomla.

| Requisito | Criteri software | Esito implementativo | Collaudo Joomla |
| --- | ---: | --- | --- |
| ACL-DET-01 | 4/4 | Completata | AC-49 in attesa |
| ACL-DET-02 | 4/4 | Completata | AC-53 in attesa |

Il completamento non estende il prodotto a report, esportazioni o rettifiche amministrative avanzate esclusi dal perimetro 1.0.0. Le capacità core restano distinte e subordinate agli asset/azioni Joomla; essere associato come docente non sostituisce un'autorizzazione amministrativa.

## ACL-DET-01 — capacità distinte e accesso diretto

- **Pubblicazione:** `PublicationService` valida la transizione del workflow e la capacità sull'asset del corso; la lettura del roster e la cancellazione delle domande usano controlli diversi. Le regressioni Joomla coprono transizioni consentite/negate, operatore e corso, aggiornamenti diretti e rollback dei batch negati.
- **Risultati:** i servizi del quiz richiedono le capacità esplicite di valutazione e l'ambito del corso; i test di review verificano il diniego senza mutazioni.
- **Docente:** la scheda pubblica è un profilo di presentazione. `TeacherProfiles` e `CourseEditorAccess` rileggono identità e diritti correnti; l'assegnazione didattica non concede gestione globale. I test roster provano il solo corso assegnato e il diniego su corsi estranei.
- **URL e richieste dirette:** i controller e i servizi riapplicano metodo, CSRF, identità fresca, capacità e scope ai record; la presenza o assenza di pulsanti non è usata come autorizzazione.
- **Perimetro:** export, report di coorte/KPI e rettifiche/reset amministrativi avanzati sono esplicitamente separati nella matrice della release; questa delimitazione non riapre il requisito core.

Fonti: `component/administrator/src/Application/PublicationService.php`, `QuestionBankService.php`, `QuizTimeService.php`, `TeacherProfiles.php`, `CourseEditorAccess.php`, `EnrollmentRosterService.php`, `tests/joomla-editor-access.php`, `tests/joomla-quiz-review.php`, `tests/joomla-roster.php`, `tests/courses-ui-http.py`, `docs/EDITOR_PERMISSIONS.md` e `docs/RELEASE_SCOPE_MATRIX.md`.

## ACL-DET-02 — credenziali provider, risposte, cache e log

- **Confine delle credenziali:** il token Cloudflare risiede nell'ambiente del server ed è risolto da un riferimento allowlistato. Le lezioni conservano identificatori della sorgente, non credenziali. Il riferimento non è il token e l'autore non deve consultare la configurazione dei provider per redigere contenuti o riprodurre materiale.
- **Form e risposte:** nessuna API di consultazione restituisce il valore del token o il suo riferimento. Le proiezioni amministrative espongono solo chiavi localizzate, stati e valori temporali validati. La configurazione Joomla mostra il riferimento ambientale, non il valore segreto.
- **Lifecycle/cache:** il provider risolve il segreto per le operazioni server-side e non lo memorizza in una cache statica o nel descrittore. La regressione cambia il valore del resolver tra richieste e verifica che la nuova richiesta usi il lifecycle corrente; descrittori e diagnostica non contengono il valore risolto.
- **Errori e log:** errori del trasporto e risposte remote sono convertiti in codici stabili, senza corpi, URL tokenizzati, intestazioni o messaggi remoti. `PublicLearningError` registra solo operazione fissa, correlazione, codice, tipo e riga, mai il messaggio o lo stack dell'eccezione.
- **Evidenza:** `tests/cloudflare.php` controlla risoluzione ripetuta e redazione degli errori; `tests/doc07-configuration-diagnostics.php` verifica che le proiezioni omettano sia il valore del segreto sia il riferimento; `tests/sec-p1-cross-surface-gate.py` mantiene il controllo statico del confine di logging. La suite quiz esistente continua a verificare la minimizzazione delle risposte.

Fonti: `libraries/jlms/src/Security/EnvironmentSecretProvider.php`, `plugins/jlmsvideo/cloudflarestream/src/Provider/Provider.php`, `component/administrator/src/Application/DashboardProviderStatus.php`, `ConfigurationDiagnostics.php`, `PublicLearningError.php`, `tests/cloudflare.php`, `tests/doc07-configuration-diagnostics.php`, `tests/sec-p1-cross-surface-gate.py` e `tests/quiz-attempts-http.py`.

## Verifica e limiti

La CI completa 6/6 del candidato `33b4bbcd4309d0fec5508ec39f2b37e45dc54f19` è superata nel [run 48060395984](https://github.com/jeckodevelopment/jd_learn/actions/runs/48060395984); il [gate CSV 48059953748](https://github.com/jeckodevelopment/jd_learn/actions/runs/48059953748) è superato. La sincronizzazione di questi esiti nei registri canonici richiede un nuovo passaggio della matrice sul candidato aggiornato prima del merge. Il runtime/provider reale e i test descritti in AC-49 e AC-53 restano collaudo manuale da eseguire sul sito Joomla di prova; non sono dedotti dalla CI.
