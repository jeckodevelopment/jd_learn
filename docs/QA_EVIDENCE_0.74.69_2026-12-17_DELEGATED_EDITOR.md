# Verbale Joomla del 17 dicembre 2026: separazione delle capacità amministrative

Joomla 6.2.2, Atum, dati sintetici su istanza isolata. Candidata 0.74.69-dev, [artefatto CI #1846](https://github.com/jeckodevelopment/jd_learn/actions/runs/50021369678/artifacts/17101685147), installato dopo confronto SHA-256 interno.

## Prova AC-49

| Passo | Riscontro |
|---|---|
| Accedere al backend con l’utente Registered sintetico nel gruppo di prova: solo accesso locale all’amministrazione e ingresso nel componente. | Nessuna riga nella vista **Courses**, nessuna scorciatoia alla banca domande. |
| Concedere soltanto **Edit** sui due corsi del campione, senza **Edit State** né **Manage enrolments**. Aprire il corso clone dedicato. | La V1 **Draft** è visibile, ma l’editor non offre **Execute transition** e mostra il diniego esplicito di cambio stato. Un amministratore approva solo il clone, che passa a V1 **Published**. |
| Aprire il quiz pubblicato V3 dell’altro corso come editor delegato e confrontare con l’amministratore. | Il quiz è visibile all’editor, senza collegamenti a revisione tentativi, tempo aggiuntivo o iscrizioni. Nell’accesso amministratore il tentativo sintetico resta **Submitted**, 1/1, **Counts: Yes**; non viene modificato. |
| Come amministratore, mettere nel cestino soltanto il duplicato inutilizzato della domanda. Come delegato, aprire la banca con **Manage quizzes** e **Edit** della categoria di prova, con **Delete** ereditato. | La riga **Trashed** è visibile, ma senza **Delete** o **Restore**. Nella stessa riga l’amministratore usa **Delete**, conferma e Joomla mostra **Question deleted**. Il duplicato non compare più e la domanda originale resta **In use**. |

I passi sono stati esercitati nella UI ordinaria, non tramite richieste dirette o costruite manualmente. Ripristinati **Edit: Inherited** sui due corsi (effettivo **Not Allowed**) e sulla categoria, **Manage quizzes** e accesso amministrativo al componente su **Inherited**, nonché il login amministrativo globale su **Inherited**. Il clone resta pubblicato nell’istanza di prova.

Dopo il ripristino l’outbox mostra gli stessi cinque eventi precedenti, tutti in attesa con zero tentativi; task e plugin disabilitati, ultima esecuzione **Never**. Nessun invio o nuovo accodamento.

## Evidenze precedenti e limiti

- [Docente assegnato senza capacità amministrative implicite](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/QA_EVIDENCE_0.74.69_2026-12-16_LOCALIZATION_ACL.md) (QA-ACL-07469-ASSIGNED-TEACHER-ROLE): osservazioni su profilo, gruppi e report dei permessi Joomla; non copre tutte le azioni amministrative.
- [Roster limitato al corso](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/QA_EVIDENCE_0.74.69_2026-12-16_MVC_AND_OVERRIDES.md) (QA-ACL-07469-COURSE-SCOPED-ROSTER): accesso al roster del corso delegato, 403 sull’altro corso; non copre ogni azione su quiz, pubblicazione e banca.
- [Cestino con selezione mista](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/QA_EVIDENCE_0.74.69_2026-12-16_AFTERNOON_COURSE_BULK_AND_CATEGORY_ACL.md) (QA-07469-AFTERNOON-COURSE-BULK-ACL-ROLLBACK): rollback integrale per due corsi con autorizzazioni distinte, non esteso a percorsi, docenti o banca domande.

**ACL-DET-01 resta Parziale.** Il campione conferma la separazione delle operazioni ordinarie nella UI. Rimane il criterio 1.0.0 sulla verifica lato server delle azioni dirette e il completamento della matrice ruoli/asset prevista da [AC-49](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/QA_TESTBOOK.md). Report avanzati, export e rettifiche amministrative non fanno parte del perimetro core 1.0.0. Nessuna nuova accettazione.

## Conteggi nella lista docenti

Upgrade con Joomla **Upload Package File** riuscito, usando [artefatto CI #1855](https://github.com/jeckodevelopment/jd_learn/actions/runs/50041070570/artifacts/17109017578); SHA-256 del pacchetto `ce34cf0c4135290ef1f6afe0f67cbb40eece3b2fe4098beb6c29cc5e4e825e03`.

- Nella lista amministrativa docenti, confermati **0 courses assigned**, **1 course assigned**, **2 courses assigned** e, in italiano, **0 corsi assegnati**, **1 corso assegnato**, **2 corsi assegnati**.
- Il docente senza corsi apre un elenco senza risultati. Per il docente con due assegnazioni, il collegamento apre i soli due corsi attesi, incluso il clone e non il corso di sola consultazione.
- Rimossa l’assegnazione temporanea del clone; con lingua amministrativa italiana, verificato il singolare e aperto il collegamento con Invio: l’unico risultato è il corso ancora assegnato. Inglese ripristinato.

Riscontro mirato SCR-13; nessuna accettazione integrale.

## Anteprima amministratore e iscrizione sospesa

- Sulla build #1846, prima dell’upgrade, aperto come amministratore il selettore destinatari: l’iscrizione sintetica V2 attiva compare tra i tre iscritti. Sospendendola con la procedura ordinaria, non compare più nel selettore.
- Anteprima di un solo altro iscritto attivo: soggetto composto dal segnaposto, senza indirizzi reali mostrati. Riattivando V2 e riaprendo il selettore, l’iscrizione ricompare. Nessuna pressione dei comandi di invio o accodamento.
- Anche dopo l’upgrade #1855, outbox con gli stessi cinque eventi precedenti per indirizzi sintetici, **Pending**, zero tentativi; task e plugin disabilitati, ultima esecuzione **Never**.

Riscontro supplementare MAIL-07, ancora parziale: non provati dispatch o invii reali.
