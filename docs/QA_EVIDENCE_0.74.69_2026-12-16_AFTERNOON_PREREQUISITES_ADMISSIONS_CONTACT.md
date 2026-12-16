# Verbale: prerequisiti, iscrizione rifiutata, attestato e Contatti

16 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, candidato [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431) da `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Tutti i dati e gli account sono sintetici; nessuna produzione, rilascio o modifica core. Invio di posta disabilitato.

## QA-07469-AFTERNOON-TEXT-PREREQUISITES-CYCLE — EDGE-03 / EDGE-01 / DAT-02 / SCR-06

Su V3 in bozza impostato il secondo testo obbligatorio con la prima lezione come prerequisito. Il tentativo di aggiungere il collegamento inverso nella prima lezione è rifiutato con **Prerequisites cannot contain cycles.**; l’editor resta aperto con i valori modificabili. Annullata la modifica respinta e verificato che il prerequisito valido della seconda lezione persista. Dopo pubblicazione con confronto, un nuovo iscritto riceve V3: aula a 0%, seconda lezione senza link di fruizione e con invito ad aprire il prerequisito. Prima lezione completata → 50% e seconda navigabile. Seconda completata → 100% anche dopo ricarica. Il backend conserva V2 degli altri discenti a 0%/50% e i risultati storici V1 Migrated/100%. Nessuna prova negativa su endpoint o accessi forzati.

## QA-07469-AFTERNOON-DECLINED-REQUEST-STALE-TAB — ricollaudo #1388

Con utente solo Registered e due schede dello stesso corso, **Request enrollment** genera una richiesta in attesa, visibile al backend. Rifiutata con motivo interno sintetico. La scheda rimasta aperta prima della decisione permette il vecchio invio, ma torna alla scheda del corso con **A decision has already been made on this request**, senza la vecchia pagina Joomla 409. Dopo una lettura fresca, compare **Your enrollment request for this course was declined** senza `Request enrollment`, accesso all’aula o motivo interno. La sola nuova utenza è stata disabilitata a prova conclusa. Non è stato eseguito alcun invio di email.

## QA-07469-AFTERNOON-CERTIFICATE-DURING-ARCHIVE — CERT-04 / LCM-02 / LCM-05

Archiviato temporaneamente il corso sintetico che contiene l’attestato V1 del discente già migrato. Nel percorso il passo archiviato e la percentuale complessiva non sono esposti. Il proprietario continua a scaricare l’unico attestato storico con lo stesso SHA-256 `ce98014161241bab2787f6d1ec7df5f55ae22d02babcdb39cf10c25ca0862bbf`. Ripristinato il corso, il percorso torna al 50% per lo stesso discente e il registro conferma tutte le versioni e i progressi precedenti.

## QA-07469-AFTERNOON-NATIVE-CONTACT-PORTRAIT — ricollaudo #1647

Contatto nativo Joomla Public e pubblicato, associato allo stesso account sintetico del docente e con immagine preesistente del Media Manager (225 px naturali). Da ospite, corso e profilo mostrano il ritratto. Il profilo non espone l’indirizzo dell’account associato, il ruolo libero del contatto né collegamenti `mailto:`. Ritirato il solo contatto QA, il ritratto non viene più utilizzato, ma restano la scheda pubblica del docente e il suo collegamento nel corso. Contatto di prova lasciato non pubblicato.

Evidenze supplementari. Nessuna nuova accettazione integrale e nessuna modifica alle percentuali.
