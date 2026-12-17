# Collaudo Joomla 9K: profilo, asset locali, cache e pool del quiz

17 dicembre 2026, 23:02–23:08 UTC. Istanza temporanea, Joomla 6.2.2, tema di serie Cassiopeia, utenze sintetiche. [Candidata JD Learn 0.74.69-dev #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Quattro riscontri parziali; nessuna nuova accettazione o modifica alle issue.

## Profilo utente nativo

1. Creare la voce temporanea Joomla **Users » Edit User Profile** (#127), accesso **Registered**. Come discente #257, cambiare soltanto il nome visualizzato e salvare. Il saluto e la vista profilo mostrano il nuovo nome dello stesso account.
2. Aprire **My Courses** dal menu normale: A al 66%, B al 100%, C in sola consultazione senza percentuale.
3. Ripristinare il nome originale e verificarlo. Togliere la pubblicazione alla sola voce temporanea; nell'elenco Joomla riappare il comando **Publish Item**. Username, email, password, MFA e gruppi non modificati. Non sono stati collaudati registrazione, ripristino dell'account o IdP.

## Asset locali nel DOM

Con l'utenza #257, **Catalogue**, **My Courses**, **My Learning** e **My Certificates** dichiarano `essential.css` e `site.css` una sola volta ciascuno, senza JS del componente, iframe o elementi video. Da **Resume** su A l'aula mostra il JS locale versionato `classroom-outline.js` e i CSS versionati, senza player sulla lezione quiz. Da **Open quiz**, su un tentativo già consegnato, la vista mostra il solo JS del componente `quiz.js`, locale e versionato, e i CSS versionati, senza iframe/video. Campione DOM, non misura peso, rete, cache o tempi.

## Cache conservativa e attestati

1. In **Global Configuration**, portare soltanto **System Cache** da **OFF** a **ON - Conservative caching** (15 minuti mostrati). Salvare.
2. Nel medesimo browser, #254 apre **My Certificates** dal menu nativo: un solo documento, di sua proprietà, con **Download PDF**. Logout dal normale modulo Joomla e login come #257: dalla stessa voce menu, zero attestati e nessun link PDF.
3. Riportare **System Cache** a **OFF** e confermare riaprendo la configurazione. Le osservazioni distinte di **My Learning** (A 33% per #254, 66% per #257) risalgono alla configurazione **OFF** e non estendono l'esito con cache attiva. Non sono stati verificati cache di pagina, CDN o traffico di rete.

## Validazione del pool in bozza

1. In A V7 **Draft**, partire dal quiz a selezione fissa: una domanda rev2 da 1 punto, valutato, 3 tentativi, 1 minuto. Scegliere **Draw from selected pool**: appare il campo del numero di domande.
2. Provare a salvare 2 domande su un pool da 1. Il salvataggio è rifiutato nel form con `Number of questions to draw: enter a number between 1 and the number of questions in the pool`. Restano visibili valore 2, modalità e revisione.
3. Correggere a 1, salvare e riaprire: modalità, conteggio e revisione persistono. Ripristinare **All selected questions**, salvare e riaprire: il conteggio è nuovamente nascosto dopo l'inizializzazione, tempo 1 minuto, 3 tentativi e domanda rev2 invariati.

Nessuna pubblicazione o estrazione effettiva a runtime. A V6, B V2 e C rimangono rispettivamente al 66%, 100% e in consultazione per lo stesso discente.
