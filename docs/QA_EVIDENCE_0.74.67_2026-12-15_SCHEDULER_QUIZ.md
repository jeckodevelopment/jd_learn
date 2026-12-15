# Candidata 0.74.67-dev · Scheduler e quiz temporizzato

15 dicembre 2026 · Joomla 6.2.2, Atum / Cassiopeia en-GB, soli corso e discente sintetici. Pacchetto in [verbale di installazione](QA_EVIDENCE_0.74.67_2026-12-15_INSTALL_LOGOUT_LIFECYCLE.md). Send Mail No, consegna JD Learn disabilitata, 15 eventi del nuovo corso su No.

1. In **System → Scheduled Tasks → New**, scegliere **JD Learn: close expired quizzes**. Salvare con **Interval, Minutes = 5** e **Status = Disabled**. Riaprire: entrambi persistono; non si riproduce #1392.
2. Pubblicare un corso sintetico con una lezione testuale obbligatoria e un quiz a valutazione con una domanda pubblicata, un minuto, soglia 70% e tre tentativi. Dal frontend aprire il quiz come Registered e **Start a new attempt**. Uscire dalla pagina senza risposte, lasciare trascorrere il minuto. Non riaprire l'aula prima di lanciare il task.
3. Nello Scheduler lanciare **Run Task** soltanto sulla riga del quiz; risultato **Completed**. Tornare al quiz: **Time expired.**, **Attempt 1 · Expired · 0/1**. Dal collegamento esplicito alla lezione testuale, completarla e verificare **50%**.
4. Avviare il tentativo n. 2, rispondere correttamente, **Submit attempt**, confermare. Si vedono **Passed: 1/1**, **Attempt 2 · Submitted · 1/1** e lo storico del primo tentativo. L'aula mostra **100%**. Ripetendo il solo task quiz lo storico rimane a due righe con gli stessi risultati. **Execution History** conferma due righe dell'attività, entrambe con **Executed: 0**. Task quiz disabilitato per l'esecuzione automatica, coda email invariata a due righe sintetiche preesistenti e consegna mai eseguita.

Esito puntuale positivo per JOO-04 e CORE-19: salvataggio, persistenza, esecuzione manuale di un tentativo effettivamente scaduto e ripetizione. Non attesta cron esterno, altri tipi di task o ruoli delegati.

Rilievo separato [#1707](https://github.com/jeckodevelopment/jd_learn/issues/1707): nel form quiz **Save & Close** salva (compare **Quiz saved.**) ma resta nell'editor. Riprodotto su creazione e modifica della copia in bozza; **Curriculum** torna al programma. Nessuna correzione di codice in questo verbale.

## AUT-04 / MAT-04 — migrazione esplicita e download privato

Nel roster del primo corso, dalla vecchia iscrizione completata usare **Migrate to current version**. Preview V1 → V3: inizialmente zero trasferimenti. Mappare soltanto la lezione di testo omonima, **Refresh preview** indica un completamento e nessun dato quiz, certificato o copertura trasferito. Inserire il motivo e confermare. Il roster mostra due righe: V1 **Migrated / Completed · 100%**, V3 **In progress · 50%**. **Resume** nel frontend apre la V3 sulla lezione documento, con il testo come **Completed**.

Il PDF sintetico Ready e privato della lezione, nel frontend dell’iscritto, mostra **Download file** con consegna PHP disabilitata: restituisce 503, rilievo [#1709](https://github.com/jeckodevelopment/jd_learn/issues/1709). In **Options → Extra materials** abilitare temporaneamente **Enable PHP material delivery**: il titolare scarica 1378 byte identici al documento originale (SHA-256 `efa7853ac15dc26e58325c1435b4eb9f6860074640121bcd2646d2eeb367dc96`), rimanendo al **50%**. Ripristinare **No**. Riscontro supplementare su AUT-04 già accettato; MAT-04 non promosso, non provati gli altri ruoli/politiche o Range in questa sessione.

## CORE-06 — etichette del backend in italiano (#1608)

Installare Italiano (it-IT) da **System → Install → Languages**; impostarlo temporaneamente come predefinito solo per l'amministrazione. In **Corsi**, aprire il corso senza docenti: **Docenti** propone **Nessuna**, non JNONE. Nel percorso sintetico **Salva & Chiudi** restituisce **Percorso formativo salvato.**, non il messaggio del corso. Casi inglesi nel [verbale precedente](QA_EVIDENCE_0.74.67_2026-12-15_QUESTION_BANK_PREFLIGHT.md). Ripristinato en-GB predefinito; non provati tutti i form/plugin/modelli.
