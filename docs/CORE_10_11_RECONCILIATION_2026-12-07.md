# CORE-10 / CORE-11 — riconciliazione implementativa

## Esito

La verifica del codice e delle regressioni Joomla conferma il completamento software nel perimetro 1.0.0 per CORE-10 e CORE-11. Lo stato di accettazione Joomla rimane **In attesa** e non viene dedotto dalla CI.

## CORE-10 — campi Joomla nativi

I tre contesti implementati sono Corsi (`com_jlms.course`), Lezioni (`com_jlms.lesson`) e Docenti (`com_jlms.teacher`). Il componente usa i form, i plugin e i layout nativi `com_fields`; lingua, viewing access level e permesso `core.edit.value` vengono applicati nei percorsi pertinenti. La pubblicazione conserva uno snapshot didattico dei campi corso/lezione, mentre Content History resta una revisione editoriale distinta.

La regressione esistente copriva i valori singoli, i campi ripetibili e il valore singolo configurato come multiplo nel corso. Questa tranche estende il round-trip History ai campi multipli di docente e percorso e verifica che la restore mantenga ogni valore. Le prove su campi Editor pubblici/in aula e su lingua/accesso corso, lezione e docente sono già presenti in test Joomla separati.

Il supporto ai tipi di campo è delegato ai plugin e ai layout Joomla installati; non viene dichiarata compatibilità manuale con ogni estensione di terze parti. Restano da eseguire sul sito reale i casi AC-19/65/122/123/129, inclusi gruppi, ruoli, tipi di campo e accesso alla UI Content History.

## CORE-11 — eventi `onContentPrepare`

La matrice copre tutte le superfici documentate in `docs/AUTHORING.md` e `docs/PUBLICATION.md`:

| Contesto | Gate prima del dispatch | Verifica automatica |
| --- | --- | --- |
| Descrizione e campi Editor pubblici del corso | Proiezione catalogo, accesso e lingua dei campi | `tests/joomla-publication.php`, `tests/joomla-course-fields.php` |
| Biografia e campi Editor pubblici del docente | Profilo disponibile; filtri nativi lingua/viewing level | `tests/joomla-teachers.php` |
| Descrizione categoria | Servizio catalogo e visibilità pubblica | `tests/joomla-categories.php` |
| Descrizione percorso | Servizio percorso: pubblicazione, ACL, lingua e categoria | `tests/joomla-pathways.php` |
| Preview lezione | Corso/versione pubblici, flag e periodo validi | `tests/joomla-publication.php` |
| Aula: corpo, trascrizioni e campi Editor lezione | Iscrizione e lezione autorizzate; niente prerequisiti/calendario bloccanti | `tests/joomla-learning.php` |

Il helper applica l’allowlist HTML prima e dopo l’evento e inoltra solo ID e metadati editoriali minimi. Il gate statico controlla whitelist dei contesti, ordine tra autorizzazione e dispatch e blocco dei contenuti didattici non accessibili. `tests/secdev02-engineering-signoff.py` aggrega le regressioni per mantenere la copertura obbligatoria in CI.

Resta il collaudo AC-66 su Joomla con i plugin effettivamente installati, account e ruoli reali, markup consentito e rifiutato, anteprima non disponibile e aula con lezioni bloccate. Non restano contesti software documentati esclusi dalla matrice.

## Controlli della PR

- La matrice funzionale registra separatamente implementazione e accettazione Joomla.
- Build, controlli strutturali e integrità del registro vengono eseguiti localmente; i job PHP/database e browser sono affidati alla CI del candidato.
- Il merge è consentito solo dopo esiti verdi sulla testa finale della PR e verifica dell'artefatto corrispondente.
