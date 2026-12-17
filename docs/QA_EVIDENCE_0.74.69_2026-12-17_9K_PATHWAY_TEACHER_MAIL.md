# Collaudo Joomla 9K: percorso, docente, opzioni e template email

17 dicembre 2026 UTC. Istanza isolata, Joomla 6.2.2 con Atum e Cassiopeia, dati sintetici; [candidata 0.74.69-dev, #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Evidenze circoscritte; nessuna nuova accettazione né chiusura di issue.

## Accesso promozionale e progresso

1. Nel percorso pubblico #1, categoria **QA 9K Pathways** e voce menu nativa #116, salvare B con ordine 9 e A con ordine 1. La vista mostra A, poi B. Lo stesso Registered sintetico #254 vede A al 33%, B al 100% e riepilogo del percorso al 66%.
2. Portare soltanto l'accesso promozionale di B a **Special**. Lo stesso discente vede A al 33% e un segnaposto senza il titolo di B, senza percentuale aggregata. La sua aula B preesistente resta accessibile e al 100%.
3. Rimettere B a **Public**. Tornano entrambi i passi e il 66%.

## Archivio, cestino e ripristino

1. Archiviare il percorso. La scheda scompare dall'elenco e l'URL precedente restituisce 404; gli accessi storici B/C osservati restano invariati.
2. Cestinare il percorso. Da editor nativo, con amministratore autorizzato, impostare **Published** e salvare: la transizione resta rifiutata e compare l'indicazione esplicita di recupero via **Unpublished** prevista dalla correzione [#1835](https://github.com/jeckodevelopment/jd_learn/issues/1835).
3. Ripristinare come **Unpublished**: il percorso resta assente dal frontend. Pubblicarlo separatamente: tornano ordine A/B e 66%. Riscontro sul normale flusso editoriale, senza cambiare lo stato dell'issue.

## Aiuto nelle opzioni

Aprire le otto schede native **Options**. I 21 riferimenti distinti `aria-describedby` esaminati risolvono ciascuno il relativo aiuto (2 + 2 + 4 + 1 + 2 + 3 + 2 + 5). Campionati aiuti su finalità e limiti delle impostazioni; chiusura senza salvataggio. Non copre tutte le viste e lingue, né un lettore di schermo.

## Docente collegato e modifica propria

1. Il profilo #1 è pubblico e collegato all'account sintetico #252. Dopo approvazione della V2 di B si vede l'associazione nel catalogo; l'iscrizione storica del discente #254 a B rimane su V1.
2. L'account #254 vede titolo, biografia e corso associato, ma non il comando di modifica né l'email dell'account. Anche #252, solo perché collegato, non vede il comando.
3. Attribuire soltanto **Edit Own** al gruppo nativo QA #10 e aggiungervi #252. Nella stessa sessione appare **Edit profile**. Il form mostra i campi pubblici, non collegamento account, stato o accesso; la modifica della biografia si salva.
4. Ripristinare appartenenza al gruppo e stato ereditato di **Edit Own**. Il comando scompare e il profilo resta pubblico.

## Website non visualizzato

Un URL HTTPS sintetico su example.org viene salvato ed è presente nel backend, ma nel profilo pubblico manca il relativo link. L'URL non è stato seguito. Difetto [#1925](https://github.com/jeckodevelopment/jd_learn/issues/1925), non corretto in questo passaggio.

## Template email italiano e reinstallazione

1. In **Mail Templates → Options**, cambiare temporaneamente **Mail Format** da **Plaintext** a **Both**, con trasporto ancora disabilitato. Aprire `com_jlms.enrollment.confirmed` in it-IT; sono presenti oggetto, testo, HTML e tag.
2. Salvare tre valori sintetici distinti con segnaposto. Reinstallare lo stesso ZIP verificato con l'installer Joomla, senza disinstallare o cambiare versione. Tutti e tre i campi coincidono esattamente con i valori salvati.
3. Ripristinare e salvare oggetto, testo, HTML originali e **Mail Format: Plaintext**. **Outbox Messages: 0**, task di dispatch disabilitato e **Never**, **Send Mail: No**. Nessun invio, accodamento o prova SMTP. Integra la prova EN di #1916; non è un aggiornamento tra versioni diverse.
