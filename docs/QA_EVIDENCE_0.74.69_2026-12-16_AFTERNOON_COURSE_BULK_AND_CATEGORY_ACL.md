# JD Learn 0.74.69-dev — azioni massive di corso e configurazione ACL delle categorie

16 dicembre 2026 · Joomla 6.2.2, Atum; dati e ruoli sintetici su istanza temporanea. Candidata di #1759, commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`.

## Cestino massivo: il diniego a un corso non cambia nessun record

- Caso: `QA-07469-AFTERNOON-COURSE-BULK-ACL-ROLLBACK`; riferimenti: CORE-04, ACL-DET-01.
- Esito: superato per il caso osservato. Manager sintetico con accesso al componente: due corsi non pubblicati, Edit State Allowed sul primo e Denied/Not Allowed verificato alla riapertura sul secondo. Selezione mista con Trash: 403, entrambi ancora Unpublished. Solo il corso autorizzato: Trash e Restore riusciti, secondo invariato. Permessi temporanei dei corsi e del componente ripristinati. Non esteso alle operazioni massive di percorsi o docenti.

## Scheda Permessi senza azioni nelle categorie corsi e percorsi

- Caso: `QA-07469-AFTERNOON-CATEGORY-PERMISSIONS-EMPTY`; riferimenti: CORE-01, CORE-04.
- Esito: non superato sulla candidata. Come amministratore, nelle categorie native JD Learn di corsi e percorsi la scheda Permissions mostra gruppi e intestazioni ma nessuna azione impostabile. Controllo nella categoria Articoli sulla stessa installazione: Create/Delete/Edit/Edit State/Edit Own presenti. #1809; CORE-01 torna Parziale sulla candidata corrente; conservati gli esiti della 0.74.67-dev. Nessuna deduzione di accesso non autorizzato.

Il controllo iniziale con ACL ereditata risultava consentito su entrambi i record e non è il caso di diniego. Il controllo finale è eseguito con una regola negata verificata prima dell’azione. Nessuna cancellazione permanente, file di produzione o modifica al core. CORE-04 resta parziale per le altre selezioni e i ruoli/scenari non coperti. Nessuna nuova accettazione integrale.
