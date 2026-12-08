# PRIV-CONSENT — Integrazione consensi JD Learn con Joomla Privacy (1.0.0)

Stato: **integrazione com_privacy ed export/erasure nel software, test di integrazione Joomla disposable in estensione; verifica dei consensi nel registro core, policy del titolare e accettazione Joomla ancora distinte**. Separare la chiusura implementativa dal collaudo manuale Joomla.

## Risultato dell'analisi del core

Il backend Joomla offre **Utenti → Privacy → Consensi**, una lista di consensi registrati nel core, **Privacy → Funzionalità delle estensioni**, per le capacità dichiarate dai plugin, e richieste di **esportazione/rimozione** governate dagli eventi `onPrivacyExportRequest`, `onPrivacyCanRemoveData` e `onPrivacyRemoveData`. Non esiste un'aggregazione automatica di qualsiasi tabella consensi delle estensioni. Il registro nativo è principalmente progettato per i consensi all'informativa del sito. L'integrazione di consensi applicativi addizionali richiede una verifica delle **API pubbliche supportate** sul minor Joomla target e su quello corrente; non utilizzare le tabelle private del core come contratto di integrazione.

Riferimenti: https://guide.joomla.org/help-pages-references/privacy/privacy-consents ; https://guide.joomla.org/user-guide/privacy/privacy-privacy-setup ; https://docs.joomla.org/J3.x:Integrate_Extensions_with_the_Privacy_Component/en (documentazione storica degli eventi, verificare le firme Joomla 6).

## Stato attuale JD Learn

- `component/administrator/src/Application/CourseAnnouncementConsent.php` è l'autorità per il consenso MAIL-11 in `#__jlms_mail_consents`: richiesta `pending`, conferma double opt-in `confirmed`, revoca `revoked`, origine, versione testo e timestamp. La richiesta successiva può sostituire la riga precedente: **non** è uno storico immutabile completo.
- `plugins/privacy/jdlearn/src/Extension/Jdlearn.php` dichiara il dominio nei capabilities, esporta `state`, `origin`, `policy_version`, `requested_at`, `confirmed_at`, `revoked_at`, verifica i blocchi alla rimozione ed elimina `#__jlms_mail_consents` durante la rimozione.
- Il plugin gestisce token, blocchi delle code attive, anonimizzazione terminale e dipendenze di audit come documentato nel registro SEC-P3; verificare sul sito eventuali copie esterne e applicare le retention approvate dal titolare.
- Il core Joomla gestisce il consenso generale della privacy policy; **non sostituirlo** con il consenso facoltativo MAIL-11, né equipararli. Quest'ultimo non è consenso cookie/video.

## PR implementative proposte

| ID | Priorità | Deliverable | Criterio di accettazione |
|---|---|---|---|
| PRIV-C1 | P0 | Verifica Joomla 6 delle API supportate per registrazione/consultazione di consensi aggiuntivi e del comportamento del registro `Privacy → Consensi` | Prova su Joomla target, conclusione ADR con compatibilità; nessuna modifica core |
| PRIV-C2 | P0 | Visibilità admin del consenso MAIL-11 corrente e delle evidenze disponibili, tramite integrazione supportata se esiste; altrimenti vista JD Learn dedicata e collegamento dagli strumenti privacy, se consentito | Utente, finalità, stato, origine, versione informativa e timestamp visibili con ACL adeguata; nessun accesso anonimo |
| PRIV-C3 | P0 | Review e completamento esportazione, anonimizzazione/rimozione dati correlati (token revoca, campagne/outbox/audit) con idempotenza e retention documentata | Test reali su account con stato pending/confirmed/revoked e code pendenti, senza token segreti nell'export |
| PRIV-C4 | P1 | Guida amministratore IT/EN su Joomla Privacy, consensi JD Learn, limiti, revoche, gestione retention e risoluzione blocchi | Manuale verificato, link dalla guida contestuale; differenza consenso privacy sito, MAIL-11 e cookie |
| PRIV-C5 | P0 | Test upgrade, doppie operazioni, revoca dopo esportazione e autorizzazioni, compatibilità plugin Joomla e accuratezza della consultazione | Testbook e CI per ogni caso, accettazione manuale Joomla registrata |

## Regole tecniche

1. **Una sola fonte di verità:** `#__jlms_mail_consents` fino a migrazione esplicitamente approvata. Non inviare email in base a copie sincronizzate/denormalizzate nel registro Joomla. Solo `confirmed` abilita MAIL-11; la revoca deve fermare gli invii successivi anche se esistono log storici.
2. **Registro core:** dopo test delle API pubbliche, scegliere tra proiezione compatibile o pannello JD Learn. Non inserire direttamente righe in `#__privacy_consents` presumendone stabilità né sovrascrivere i record del consenso generale del sito.
3. **Storico e retention:** distinguere l'evidenza corrente dallo storico degli eventi; definire minimizzazione e periodo di conservazione col titolare del sito. Eventuali registri immutabili non devono causare consenso persistente dopo revoca.
4. **Export e removal:** includere la prova corrente pertinente, rimuovere o dissociare i token e gli identificativi compatibilmente con le dipendenze; evitare export di token/hash/sessioni; documentare eventuali blocchi legittimi e la loro risoluzione.
5. **Privacy e sicurezza:** usare event subscriber Joomla, query parametrizzate, ACL server-side, no PII in log, niente modifica del core, test su database e Joomla reali.

**Da eseguire nella fase SEC-P3 e prima della 1.0.0.** La stesura del piano non incrementa la percentuale globale né conferma la compatibilità della proiezione nel registro nativo.

## SEC-P3 — Implementazione e verifiche (21/11/2026)

La fonte di verità MAIL-11 rimane `#__jlms_mail_consents` senza duplicazione nel registro del consenso generale del core Joomla. Il plugin Privacy gestisce export del consenso corrente e metadati di consegna, blocchi su dipendenze, rimozione dei token e anonimizzazione terminale; la suite disposable esercita stati pending/confirmed/revoked e due identità indipendenti. Le procedure per amministratore IT/EN e il registro delle retention sono in [SEC_P3_PRIVACY_OPERATIONS_1.0.0.md](SEC_P3_PRIVACY_OPERATIONS_1.0.0.md). Le prove manuali della UI amministrativa, dei permessi di consultazione e delle politiche del titolare restano obbligatorie. Una voce aggiuntiva nel registro interno `#__privacy_consents` non viene forzata né sincronizzata senza API documentata.

## PRIV-C2 — Registro consensi MAIL-11 consultabile (0.64.19-dev)

Nel backend JD Learn → Coda email, il pannello richiudibile **Consensi alle notifiche sui nuovi corsi** rende visibile la sola riga corrente di `#__jlms_mail_consents`: ID utente Joomla, stato, origine, versione dell'informativa e date di richiesta, conferma e revoca. Filtro per ID utente e paginazione 25 record; nessun dato di contatto, token, email o payload. L'accesso usa congiuntamente `core.manage` e `jlms.audit.view` su `com_jlms`, rivalutati per ogni lettura. È una proiezione read-only, senza nuove tabelle e senza scritture nel registro interno del consenso alla privacy policy Joomla. In questa fase **non** viene conservato uno storico immutabile del consenso facoltativo: mostra lo stato corrente, e va descritto così. Test strutturale e verifica DB Joomla disposable nel testbook; collaudo su UI reale e ruoli delegati ancora da effettuare.

## PRI-01/02 — candidata in preparazione

Il preflight nativo Privacy restituisce le categorie di impedimento effettivamente presenti per l'account e il numero di record per categoria, senza identificativi di altri utenti. Il controllo è condiviso con la rimozione transazionale; non autorizza alcuna cancellazione in deroga. Lo storico esportato comprende anche metadati dei job di proprietà, dei token di revoca (mai il token/hash), delle campagne richieste e delle azioni di audit degli attestati svolte dall'interessato. Le soglie distinte, l'anteprima individuale, il dominio operativo e l'inventario delle classi dati completano il perimetro software PRI del candidato; la CI completa precede il merge. Le policy del titolare e il collaudo manuale rimangono separati.

## PRI-03 — comportamento fail-closed del ponte CMP

Aula e rilevamento dei metadati in authoring trattano come diniego il ponte mancante, malformato, che solleva eccezioni o restituisce un valore diverso da `true` booleano. I tre provider esterni restano bloccati, senza richieste di grant o import del modulo, e la locandina locale resta disponibile. Il test Node ripete la matrice per ogni provider; i browser, la CMP del sito e gli SDK remoti reali rimangono collaudo manuale.
