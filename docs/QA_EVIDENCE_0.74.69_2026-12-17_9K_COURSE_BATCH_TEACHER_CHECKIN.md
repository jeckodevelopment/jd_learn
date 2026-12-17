# Collaudo Joomla 9K: operazioni miste sui corsi e sblocco dei docenti

17 dicembre 2026, circa 22:00–22:09 UTC. Istanza temporanea con dati sintetici, Joomla 6.2.2, Atum e Cassiopeia, JD Learn 0.74.69-dev ([candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`). Solo comandi ordinari Joomla. Nessuna nuova accettazione, nessuna cancellazione definitiva e nessuna modifica alle issue.

## Selezione mista dei corsi

1. Configurare l'operatore sintetico #255 con gruppo Joomla #11: **Access Administration Interface** ed **Edit State** per il componente. Impostare **Edit State: Denied** sul singolo corso A (#1) e riaprire il record per conferma. Non imporre lo stesso diniego su B (#2).
2. Come #255, nell'elenco nativo con A e B **Published**, selezionare entrambi e premere **Trash**. Esito 403.
3. Aprire l'elenco in una seconda scheda amministrativa dello stesso operatore: A e B sono ancora **Published**, nessun corso cestinato. Riscontro di rollback per la selezione mista su questa operazione ordinaria.

## Controllo positivo e ripristino

1. Come stesso operatore, selezionare solo B e premere **Trash**. B passa a **Trashed**; il normale **Restore** torna a **Unpublished** e conserva la V2 didattica pubblicata.
2. Come amministratore, usare **Approve and publish**. L'elenco indipendente mostra entrambi i corsi **Published**, B con stessa identità e V2. Questo riscontro di pubblicazione non implica riattivazione della didattica o delle ammissioni, rimaste rispettivamente sospesa e chiuse dopo il ripristino. Il registro conserva V1, iscrizione #5 attiva al 100% con timestamp precedente identico; V2, iscrizione #8 attiva allo 0%.
3. Ripristinare **Inherited** per **Edit State** sul record A e per entrambe le opzioni del componente nel gruppo temporaneo; verificare #255 bloccato e soltanto **Registered**. Sessione amministrativa originaria ripristinata.

CORE-04: verificato il sotto-scenario di ACL per record nella selezione mista dei corsi. Non accettato l'intero requisito: l'equivalente diniego reale sul singolo docente e le azioni dirette non sono stati collaudati.

## Docenti e Global Check-in

1. Il docente sintetico #2 (Bravo), senza corsi associati, parte **Published**, revisione 1. Il normale **Unpublish** lo porta a revisione 2, **Unpublished**; lasciato in quello stato. Nell'editor nativo erano disponibili stato e collegamento account Joomla, non un controllo ACL per record o per categoria. Nessun workaround.
2. Il precedente editor frontend del proprio profilo aveva lasciato esattamente un record in checkout. Da amministratore, in **Global Check-in** selezionare soltanto la tabella docenti JD Learn (conteggio 1). Joomla conferma **Item checked in**.
3. Riaprire in modo indipendente l'editor del docente #1: **Save** e **Cancel** disponibili, profilo ancora **Published**. Uscire con **Cancel**.

È un'osservazione circoscritta di manutenzione. Uno sblocco di checkout non verifica un diniego ACL per record.

## Ciclo dei prerequisiti in bozza V7

1. Nel corso in ordine libero, salvare **Step Two** come prerequisito di **Step One**, che in origine non aveva prerequisiti.
2. In **Step Two**, selezionare il prerequisito reciproco **Step One** e inserire un ritardo relativo di 2 giorni. Il server rifiuta il salvataggio con `Prerequisites cannot contain cycles.` nello stesso editor, conservando selezione e ritardo. In una scheda indipendente il record persistito ha ancora zero prerequisiti e ritardo vuoto.
3. Togliere la selezione reciproca con **Ctrl+Spazio** nel controllo nativo e salvare. Riaprendo in modo indipendente, **Step Two** ha 2 giorni e zero prerequisiti. Ripristinare il ritardo vuoto e rimuovere il prerequisito di **Step One**; riaprire entrambi e verificare che la V7 resti **Draft**.

Riscontro parziale AC-86/127 (AUT-01, SCR-13) sul salvataggio nell'editor. Nessuna nuova pubblicazione o verifica di preflight positivo, nessuna modifica alle versioni attive o allo storico.

## Asset frontend e sessione italiana

In Cassiopeia, nel DOM delle viste categoria, docente, percorsi e scheda del corso con attestato in inglese, `essential.css` e `site.css` sono dichiarati con un parametro di versione. Non si osservano riferimenti `com_jlms` duplicati, iframe, elementi video o asset chiaramente associati a un player.

In una sessione italiana distinta, il discente sintetico #253 trova gli stessi due CSS locali nella scheda corso e nel catalogo it-IT, senza frame o player. **Riprendi** sul corso A apre l'aula testuale V3 con progresso 50% e indicazione **Completata**. Rispetto alle viste precedenti, il DOM aggiunge i soli `classroom-outline.js` e `lesson-progress.js` versionati fra gli asset JD Learn, senza frame o player.

Riscontro parziale PERF-09/CORE-21 limitato alle dichiarazioni DOM: non misura richieste di rete, tempi, cache browser o CDN.

## Revoca e scadenza di un tentativo attivo

1. Con accesso didattico temporaneo concesso mediante gruppo nativo #10, il discente sintetico #257 apre il quiz Grade di A (V6), tentativo 1/3 da 60 secondi, scadenza 22:06:17 UTC. Salva normalmente la risposta volutamente errata **Quattro**, poi non la modifica più.
2. Rimuovere il gruppo #10 dalla stessa utenza. Il normale ricaricamento del suo tentativo restituisce 403. Riaggiungere il gruppo: riappaiono lo stesso tentativo 1/3, la stessa scadenza e **Quattro**, con progresso ancora 0%. Non sono state tentate scritture durante la revoca.
3. Riportare l'accesso ai contenuti di A a **Registered** e rimuovere nuovamente il gruppo #10 dall'utenza di prova. Dopo la scadenza, la normale pagina riporta un solo tentativo **Expired**, 0/1, stessa risposta, controlli non modificabili e nessun completamento. L'iscrizione #7 rimane **Active**, V6 allo 0%. Non avviato un nuovo tentativo.

Solo sessione e interfaccia osservate; non prova altri dispositivi, offline, accessi di altre utenze o test di scrittura durante la revoca.

## Orario Answers saved

Senza nuove modifiche alla risposta, il testo **Answers saved** ha riportato 11:05:24 PM, poi 11:05:36 PM e 11:05:41 PM dopo riaperture/ricaricamenti. Il valore mostrato cambia anche a risposta invariata: [#1933](https://github.com/jeckodevelopment/jd_learn/issues/1933). Nessuna correzione in questo verbale.
