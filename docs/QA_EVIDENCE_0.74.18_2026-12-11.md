# JD Learn — Collaudo Scheduler della 0.74.18-dev

**Data:** 11 dicembre 2026. Joomla 6.2.2, interfaccia inglese, installazione pulita. Candidata `b8870b68c2bbaa6df7c7eabf4391081ac03338dd`; SHA-256 del pacchetto `4095421f894e8384a687b67423f904c87b62bb9d0949436107fea78d527bff9c`. Installazione confermata da Joomla.

| Scenario | Esito | Verifica |
| --- | --- | --- |
| QA-SCHED-07418-DISCOVERY · Registrazione attività | **Superato, parziale per JOO-04** | In **System → Scheduled Tasks** è presente la voce preinstallata per l'invio della coda email, disabilitata. In **New** si vedono i quattro tipi JD Learn: email, chiusura quiz scaduti, pulizia allegati orfani e recupero attestati. |
| QA-SCHED-07418-EXPIRE-SAVE · Configurazione della scadenza quiz | **Fallito, [#1392](https://github.com/jeckodevelopment/jd_learn/issues/1392)** | Per **JD Learn: close expired quizzes**, con **Interval, Minutes** pari a **5** e stato **Disabled**, Joomla risponde **Invalid field: Interval in Minutes**. Il campo era valido prima dell'invio. Un nuovo task nativo **Global Check-in** con le stesse impostazioni è stato salvato e lasciato disabilitato. |

Nessun task eseguito. Non verificati la chiusura effettiva di un tentativo scaduto, l'invio di email, operazioni di pulizia, recupero PDF o diagnostica a seguito di esecuzione. Il collaudo di estrazione dei tipi e il difetto di configurazione non chiudono JOO-04.

## Percorsi formativi, categorie native, riservatezza e progressi

| Scenario | Esito | Verifica |
| --- | --- | --- |
| QA-PATH-07418-EDITOR · Categoria, pubblicazione e ordine | **Superato nel perimetro osservato** | Create in Joomla categorie distinte per corsi e percorsi. Salvato un percorso pubblico con due corsi pubblicati. Il corso inserito per secondo e con priorità numerica più bassa risulta primo dopo riapertura, con categoria e stato conservati. |
| QA-PATH-07418-GUEST · Lista e dettaglio come ospite | **Superato nel perimetro osservato** | La voce Joomla **Learning pathways** pubblicata mostra il percorso e la sua categoria. La lista conta un solo corso visibile. Nel dettaglio tramite URL SEF, allo step 1 c’è un segnaposto senza titolo, identificativo o link del corso riservato. Il corso pubblico mantiene il numero 2; nessun progresso personale è mostrato all'ospite. |
| QA-PATH-07418-LEARNER · Accesso registrato e aggiornamento selettivo | **Superato nel perimetro osservato** | Come studente soltanto **Registered**, entrambi i corsi compaiono nell’ordine editoriale, inizialmente **Not enrolled**. È possibile iscriversi al corso allo step 2 e completarlo senza aver iniziato lo step 1. Dopo il ritorno al dettaglio, solo lo step 2 mostra **Completed** con **100%**. |
| QA-PATH-07418-PUBLICATION · Ritiro e ripubblicazione | **Superato nel perimetro osservato** | **Unpublish** rimuove il percorso dalla lista, che mostra lo stato vuoto. **Publish** lo ripristina; ordine, associazioni e stati didattici osservati ritornano invariati. |

Non eseguiti: copertina, filtri e paginazione con molti record, categoria con ACL propria, endpoint del percorso non pubblicato, URL non SEF, secondo discente, sospensione e archivio corsi, IT e test responsive/accessibilità. L'ordine editoriale non è un vincolo didattico; la percentuale osservata appartiene al singolo corso, non al percorso intero.

## Quiz valutato e banca domande

| Scenario | Esito | Verifica |
| --- | --- | --- |
| QA-QUIZ-07418-BANK · Creazione, categoria e duplicazione in banca domande | **Superato nel perimetro osservato** | Categoria Joomla dedicata; domanda a scelta singola con due opzioni e spiegazione, pubblicata e ritrovata in elenco. Duplicate crea un record distinto in bozza senza mutare l’originale collegato al quiz. Cancellazione non eseguita. |
| QA-QUIZ-07418-PUBLICATION · Pubblicazione di un quiz in una nuova versione del programma | **Superato nel perimetro osservato** | Quiz obbligatorio con introduzione e revisione v1 della domanda. La versione di lavoro passa da V2 Draft a V2 Published previa schermata di impatto e conferma; il nuovo iscritto apre la versione con il quiz. Non verificata la conservazione di tentativi di iscritti preesistenti in questo caso. |
| QA-QUIZ-07418-SAVE-RESUME · Salvataggio confermato, ricarica e tentativo invariato | **Superato nel perimetro osservato** | La pagina introduttiva mostra 0/3 senza consumare un tentativo. Dopo Start a new attempt appare 1/3; Save answers conferma il salvataggio. La ricarica ripristina la risposta nello stesso tentativo e conserva lo stesso istante di scadenza UTC. Non provati errore di rete o cambio di fuso. |
| QA-QUIZ-07418-FAIL · Risposta errata, feedback differito e progresso non concluso | **Superato nel perimetro osservato** | Il primo tentativo dà Not passed: 0/1, feedback non disponibile e un nuovo tentativo è consentito. Tornando all’aula, il progresso resta al 50%. |
| QA-QUIZ-07418-TIMED-PASS · Chiusura a scadenza e feedback dopo il superamento | **Superato nel perimetro osservato** | Secondo tentativo: salvata la risposta corretta. Senza consegna manuale, alla scadenza risulta superato con 1/1; la correzione è disponibile e il corso arriva al 100%. Prova con la pagina aperta; non attesta l’elaborazione del task Scheduler. |

Non eseguiti: cancellazione della domanda, tentativi simultanei, perdita di rete o accesso, cambio di fuso, limite esaurito, proroga, scadenza con browser chiuso o lavoro dello Scheduler.
