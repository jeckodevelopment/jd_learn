# DAT-01 e DAT-02 — riconciliazione implementativa

Candidata PR #1330, versione 0.73.22-dev. Il collaudo manuale Joomla (AC-80 e AC-96) resta da eseguire; nessun esito CI viene anticipato.

## Matrice di copertura

| Criterio | Evidenza implementativa |
|---|---|
| DAT-01/criterion_01 | CourseTable, CourseModel, CourseSchedule, CurriculumService: validazione editoriale al confine server; regressioni in tests/joomla-editor-access.php. |
| DAT-01/criterion_02–criterion_09 | Evidenze individuali già registrate nell'inventario funzionale; conservate senza alterazione. |
| DAT-01/criterion_10 | EditorialFieldValidation riusa i form, i filtri e le regole Joomla per i valori esplicitamente sottoposti ai modelli di corsi, docenti e percorsi e al servizio delle lezioni. |
| DAT-02/criterion_01 | CurriculumService: riordinamento, dipendenze, prerequisiti, integrità dei riferimenti. |
| DAT-02/criterion_02 | Duplicazione indipendente del corso, dei moduli e delle lezioni; nessun trasferimento dei risultati didattici. |

## Validazione nativa dei campi

Le scritture parziali senza campi personalizzati non cancellano i valori preesistenti. I valori esplicitamente inviati sono sottoposti alle definizioni correnti, al filtro e alla validazione del campo nativo Joomla; un valore obbligatorio vuoto viene respinto. Il recupero storico non forza il ripristino di campi ormai indisponibili o non autorizzati. Le revisioni didattiche pubblicate mantengono gli snapshot originari. Le regressioni Joomla verificano il rifiuto atomico di un valore obbligatorio non valido anche nel recupero storico e nella modifica delle lezioni.

## Collaudo manuale Joomla

- AC-80: con editor autorizzato, provare titoli limite, alias duplicati, date invertite, riferimenti inesistenti e valori obbligatori vuoti; verificare che una richiesta respinta non alteri dati o revisioni.
- AC-96: riordinare moduli/lezioni e duplicare un corso pubblicato; verificare nuovi identificativi e assenza di iscrizioni, tentativi e attestati nella copia.

La CI della candidata verifica il codice e la coerenza dei registri; non sostituisce il collaudo manuale.
