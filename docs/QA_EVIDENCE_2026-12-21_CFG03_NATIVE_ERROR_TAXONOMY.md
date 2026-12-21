# CFG-03 — validazione Joomla e tassonomia pubblica degli errori

21 dicembre 2026. **Superata nel perimetro core 1.0.0**, criteri `http_messages` e `error_taxonomy`. Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, installazione nativa del [pacchetto CI 0.74.71-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50704394331/artifacts/17398017110) (ZIP interno SHA-256 `bbfe1f4a04162fe79717e03fd6f33b64c83bb505131eb11560b5c9e88dedb929`). Richieste locali contro i normali MVC nativi con sessioni Joomla e fixture sintetiche. Posta disattivata, nessuna modifica in produzione.

## Validazione iscrizioni

Nel controller Joomla di iscrizione amministrativa, verifiche native HTTP eseguite con operatore delegato, ospite e discente distinti. La selezione di un discente non idoneo conserva la selezione con un messaggio, senza offrire conferma. In una selezione idonea l'anteprima privata mostra l'impatto senza creare righe o esporre note private, dati di sessione o autorizzazioni. Form senza conferma **400**; motivo obbligatorio lasciato vuoto **422**; entrambe le risposte non modificano iscrizione/soggetto/ricevute/audit. Conferma valida: una sola ammissione, una ricevuta consultabile dall'operatore e un evento di audit. Invio identico dalla stessa pagina non duplica e conferma obsoleta con motivo diverso risponde **409**, senza cambiare lo storico. Il discente vede e riprende il proprio corso, senza vedere il motivo interno. **24 asserzioni di questo flusso superate.**

Per la richiesta frontend rifiutata, il [verbale di Joomla 6.2.2](QA_EVIDENCE_0.74.69_2026-12-16_AFTERNOON_PREREQUISITES_ADMISSIONS_CONTACT.md) prova la gestione della scheda obsoleta: ritorno al corso con avviso, senza duplicazione, esposizione del motivo interno o accesso all'aula. Distinto il percorso operatore con decisione obsoleta, **409** e una sola ammissione già confermata nel [verbale dedicato](QA_EVIDENCE_2026-12-19_SUZ_LAB_EDITOR_ADMISSIONS_HISTORY.md); l'osservazione sul ritorno alla vista non è un via libera per quell'aspetto UX.

## Errori pubblici e correlazione

Su una lezione HTML5 con MP4 caricato dall'editor nativo, con identità sintetica e normale form di iscrizione, confermato il percorso di successo (grant, download integro, ripristino dopo errori). Esiti live:

| Risposta | Condizione osservata |
| --- | --- |
| 400 / 413 / 422 | Campo lezione vuoto, limite dimensionale del normale batch video, durata incompatibile. Messaggi localizzati e categorie diverse, senza riportare valori. |
| 401 / 403 / 404 | Copia del link della lezione senza una sessione autenticata, consenso non dato, riferimento sintetico non esistente. Nessun dettaglio privato; 404 neutro. Prerequisiti e finestre: [prova nativa precedente](QA_EVIDENCE_0.74.69_2026-12-18_NATIVE_PREREQUISITES_AND_LEARNING_WINDOWS.md). |
| 405 / 409 / 429 | Metodo non previsto (GET su apertura JSON), revisione video non più corrente, limite di 32 sessioni ordinarie aperte per la stessa lezione. Il rifiuto non aggiunge una 33ª sessione e non altera il completamento. |
| 416 | Richiesta Range oltre il file noto del titolare, con `Content-Range: bytes */…` e identificativo `X-JLMS-Request-Id`; nessun media consegnato come successo. |
| 503 | Solo sul clone, asset privato temporaneamente indisponibile: JSON con codice storage e consegna raw negata con identificativo nella risposta d'errore. Con il file ripristinato si ottengono di nuovo gli esatti byte. L'errore distinto del provider si aggiunge nei [collaudi PVD-05](QA_EVIDENCE_2026-12-21_PVD05_PROVIDER_FAILURES.md); non è un'affermazione di guasto esterno reale. |
| 500 | **Guasto iniettato nel solo DB effimero**, simulando indisponibilità temporanea della tabella delle sessioni, ripristinata immediatamente: JSON con messaggio generico e codice consentito, senza classe, query o stack trace al discente. Non si segnala un difetto spontaneo del prodotto. |

Per tutti gli errori JSON campionati: risposta di errore, soli `code` e `request_id` nei dati, testo comprensibile in inglese e intestazione privata `no-store`. Per i tre 5xx di prova (JSON storage, errore della consegna raw e guasto interno) tre ID distinti, ognuno presente una sola volta nel log Joomla dedicato. Il log riportava solo operazione fissa, ID, codice consentito, classe e riga: nessuna query, nome file/path privato, payload, identità o token di prova. Il ritorno alla risorsa ripristinata non ha richiesto nuovi privilegi.

Il risultato copre il contratto di status, messaggi minimizzati e correlazione della [tassonomia CFG-03](CFG_01_04_CONFIGURATION_CONTRACT.md#cfg-03--tassonomia); non sostituisce la revisione indipendente di sicurezza o il requisito sui messaggi specifici di ogni adapter video, né attesta tutti i proxy, tutte le lingue o guasti di ogni ambiente.
