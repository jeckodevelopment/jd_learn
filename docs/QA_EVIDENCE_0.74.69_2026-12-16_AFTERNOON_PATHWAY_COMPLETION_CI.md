# Verbale: percorso completato, storico e diagnosi CI

16 dicembre 2026. Joomla 6.2.2, Atum e Cassiopeia, candidato [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431) da `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Utenti, iscrizioni e contenuti sintetici. Nessun invio o accodamento di posta; nessuna modifica al core, alla produzione o al rilascio.

## QA-07469-AFTERNOON-PATHWAY-FULL-PROGRESS — SCR-04 / PRO-03 / LCM-05

1. Il percorso mostra in ordine D (già completato, 100%) e A (versione V2, 0%): aggregato iniziale 50%. Dalla scheda corrente, il discente riprende la propria V2: due lezioni di testo richieste, non il programma V3 di sette lezioni con Vimeo.
2. Dopo la prima lezione il corso è al 50% e il percorso al 75%. Dopo la seconda, l'aula e la scheda del percorso confermano 100%; il dato resiste alla ricarica. Il registro del corso indica V2, stato Active, Completed 100%, data di completamento 14:20:14 UTC. Un'altra utenza sintetica iscritta ai due corsi vede 0% sullo stesso percorso.
3. Dalla normale interfaccia amministrativa, sospesa soltanto l'iscrizione V2 appena collaudata, con motivo sintetico e conferma esplicita. Il percorso scende al 50%, senza cancellare il risultato storico. La riattivazione restituisce il 100% a entrambi i corsi. Non si attesta una nuova verifica di tutti gli endpoint o di ogni ruolo.

## QA-07469-AFTERNOON-PATHWAY-EDITORIAL-HISTORY — CORE-16 / EDGE-11 / LCM-05 / CERT-04

1. Con titolo temporaneo e ordine invertito, il frontend mostra il cambiamento sullo stesso percorso e conserva il 100%. Dal pannello nativo **Versions**, ripristinata la revisione delle 13:48:11 UTC e verificati titolo originale, stato Published, ordine D → A e 100% dopo ricarica. Il comando Compare è risultato disponibile ma il popup non è stato verificato.
2. L'area **My Certificates** conserva un solo attestato del corso D e non crea un attestato del percorso o del corso A, non configurato per emetterlo. Scaricato il PDF posseduto dopo il ripristino: una pagina, 1.586 byte e SHA-256 `ce98014161241bab2787f6d1ec7df5f55ae22d02babcdb39cf10c25ca0862bbf`, identico al primo download della stessa sessione.

## QA-07469-AFTERNOON-DOC09-CI-DIAGNOSIS — DOC-09 / DOC09-CI

1. Il pacchetto Joomla della candidata si installa usando lo ZIP interno, non il contenitore scaricato da GitHub Actions.
2. Applicata la procedura del manuale IT/EN per distinguere [run annullato](https://github.com/jeckodevelopment/jd_learn/actions/runs/49817821632), [preflight fallito](https://github.com/jeckodevelopment/jd_learn/actions/runs/49817822195) e job PHP/Chromium saltati. Primo errore utile: nel verbale mancavano il risultato esplicito e il formato riconosciuto per i casi. Dopo la correzione, [secondo run](https://github.com/jeckodevelopment/jd_learn/actions/runs/49818376041): il controllo documentale ha individuato la serializzazione CSV non canonica; corrette le sole virgolette non necessarie.
3. [Il run di correzione](https://github.com/jeckodevelopment/jd_learn/actions/runs/49818899205) ha eseguito Candidate, Chromium e quattro combinazioni PHP/database; [integrità CSV](https://github.com/jeckodevelopment/jd_learn/actions/runs/49818899375) riuscita. Tutti e sette conclusi con successo sul commit `84f930ba20cb85672b42e842bcc77fea15203a5f` e base effettiva `143dc4215406c6de0eeae28287ddd39e1321ef75`.

Restano fuori da questa prova il trasporto SMTP, l’effettiva riproduzione sui provider e le prove integrate di storage/scanner. DOC-09 passa a Parziale; nessuna nuova accettazione integrale.


## QA-07469-AFTERNOON-JOOMLA-IFRAME-VIEWPORT — UI-08 / UI-27 / JOO-02

1. Wrapper nativo Joomla con accesso Registered e voce nascosta, limitato a pagine dello stesso clone. Misurato il viewport interno Chromium: 360, 768 e 1280 CSS px, con spazio effettivo che può essere ridotto di 15 px dalla barra verticale.
2. Catalogo, area personale e aula caricati a tutte e tre le larghezze. Contenitore del componente senza overflow orizzontale misurato; controlli dopo stabilizzazione. Il programma reagisce a Invio a larghezze 360/768/1280. A 360, dall'aula del secondo corso si apre e si legge il risultato del quiz, poi si ritorna alla lezione da tastiera mantenendo il 14% precedente.
3. Area personale e aula a 360 px anche in Cassiopeia Extended, risorse del tema figlio effettivamente caricate. Ripristinato il template predefinito e disattivata la sola voce QA Wrapper. È un viewport a larghezza reale dentro Chromium desktop, non una prova su dispositivo fisico, al 200% o con lettore di schermo.