# Verbale di collaudo ACL-DET-02 (AC-53) — 22 dicembre 2026

**Esito:** superata nel perimetro del requisito 1.0.0, cumulativamente alle prove manuali precedenti.

## Ambiente e identificazione

- Istanza Joomla ospitata JInstant temporanea fornita dal titolare per i collaudi (clone w4ded39aaj), Joomla 6.2.2, Atum en-GB, HTTPS. Esecuzione tra le 20:19 e le 20:28 UTC. Nessuna modifica alla produzione.
- Pacchetto **0.74.81-dev**, [artifact della PR #2235](https://github.com/jeckodevelopment/jd_learn/actions/runs/51153438754/artifacts/17586659312), head `d35c60c44af275e11d01d3ecbfffa31fca547cc0`; SHA-256 ZIP installabile `c1e5c75428ab9932fba7e475ad4e3116e95de065c8e203d49b770c794a82e9b9`, verificato rispetto a SHA256SUMS.txt. Installazione Joomla nativa riuscita; dashboard aperto.
- Categoria sintetica #9, corso #1, versione di insegnamento #1, modulo #1, lezione Stream #1; Super User e Manager sintetico #645. Joomla Manager: Access Administration Interface Allowed; Configure ACL & Options/Configure Options Not Allowed, Edit State/Delete Denied, Edit Allowed. Plugin Stream registrato; riproduzione disattivata e account/token/riferimento esclusivamente fittizi. Nessun token o password riportato.

## Casi effettivamente eseguiti

| Caso | Operazione | Risultato osservato |
| --- | --- | --- |
| 1 | Super User: System → Plugins → JD Learn - Cloudflare Stream, Account sintetico, Enable playback No; diagnostica nativa | Il campo Cloudflare Stream API token è di tipo password; prima della configurazione il form richiede Account valido. |
| 2 | Salvataggio credenziale di prova e riapertura Diagnostics | “Cloudflare Stream token saved. Remote verification has not yet been performed.” Stato “Backend credential stored; remote verification pending”; campo vuoto, valore non presente nel DOM di consultazione. |
| 3 | Input troppo corto e successiva sostituzione con secondo valore sintatticamente valido | Rifiuto “Check the account and paste a valid token without whitespace.” Stato stored ancora presente. Sostituzione riuscita; i due valori non restituiti. |
| 4 | Sessione separata del Manager: JD Learn Dashboard, Diagnostics e URL diretto Options | Dashboard/curriculum accessibili; Options non presente e URL diretto di com_config HTTP 403. La diagnostica è consultabile senza form Save or replace token/Remove stored token e senza valori. |
| 5 | Manager: nuova lezione Stream, ID sintetico, durata manuale 25 s; salvataggio e riapertura | “Curriculum updated.” Titolo, riferimento video e durata persistiti, provider Stream selezionato. Nessun token presente nei form. Anteprima editoriale del ruolo elenca la lezione; preview del materiale richiede permesso aggiuntivo, nessuna credenziale restituita. Pubblicazione non proposta al Manager. |
| 6 | Richieste HTTP manuali direttamente all'istanza ospitata, dal Manager autenticato con token CSRF nativo estratto dal proprio form curriculum | POST cloudflarecredential.replace e cloudflarecredential.remove entrambi HTTP 403 con Cache-Control no-store. Dopo ogni diniego la sessione Super User vede ancora stored; nessun valore di prova presente nelle risposte HTML. Ripetizione anche con credenziale assente: HTTP 403/403. |
| 7 | Super User prova GET replace e POST remove senza CSRF valido | HTTP 405 e HTTP 403 rispettivamente. Le risposte di diagnostica di entrambi i ruoli includono no-store. |
| 8 | User Actions Log nativo Joomla dopo il collaudo visuale | Righe di accesso del Manager, configurazione componente e plugin Stream con nomi leggibili, senza valori sintetici. Il precedente problema di etichette #2055 è chiuso; la nuova osservazione EN mostra il nome leggibile. Nessuna affermazione sui file log del server non accessibili dall'istanza. |
| 9 | Super User rimuove la credenziale sintetica da Diagnostics, poi ripete cleanup alla fine delle richieste dirette | Messaggio “Stored Cloudflare Stream token removed”; verifica successiva HTTP 200 senza stato stored. Nessun token reale coinvolto. |

## Riconciliazione del requisito

- `admin_gate`: accesso Manager realmente delegato, Options negato; revoca dell'accesso già provata sul precedente clone (`QA-07469-PROVIDER-REFERENCE-DELEGATE-REVOKE`).
- `provider_credentials`: autore modifica/conserva il normale riferimento video senza necessità di leggere il token; precedenti riferimenti indipendenti Vimeo e Stream non divulgati (`QA-07469-AFTERNOON-DELEGATED-PROVIDER-REFERENCE`, `QA-07469-DEC18-YYD-DELEGATED-VIMEO-REFERENCE-NO-CREDENTIAL`, `QA-07469-DEC18-KX-PROVIDER-REFERENCE-NO-CREDENTIAL`).
- `masked_secrets`: form write-only; valori assenti nelle consultazioni native e risposte HTML di entrambi i ruoli; dinieghi server-side con CSRF valido.
- `secret_lifecycle`: salvataggio, validazione, sostituzione, rimozione e dinieghi verificati su Joomla reale; Cache-Control no-store e assenza dal registro azioni visibile. Il registro precedente `QA-07469-DEC18-YYD-NATIVE-LOG-PROVIDERS` aveva segnalato una chiave di lingua, non fuga del segreto. La persistenza cifrata e redazione server-side sono tracciate separatamente nel registro implementativo; nessuna ispezione diretta del database è attribuita a questo collaudo.

L'accettazione riguarda esclusivamente il confine ACL/credenziali di ACL-DET-02: non dichiara grant, playback o rinnovo su account Cloudflare reale, pen test indipendente, accesso ai log hosting, ACL-DET-04, CORE-20 o SCR-13 integralmente superati. Non sono stati aggiunti test alla CI; le richieste sono state eseguite nel clone effettivo, non in un ambiente CI.

Registro: `QA-20261222-ACLDET02-JINSTANT-CREDENTIALS-FULL`.
