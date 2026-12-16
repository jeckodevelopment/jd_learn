# Collaudo Joomla — 16 dicembre 2026, prima tranche

- Ambiente: istanza JInstant isolata, Joomla 6.2.2, Atum e Cassiopeia, en-GB, esclusivamente utenti e contenuti sintetici.
- Build: [0.74.69-dev, pacchetto della PR #1759](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431), head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; SHA-256 del pacchetto interno `fb706320242ec19c1795b9a378333547d65acce0b3ca8d04632f3a7b03078e05`. Joomla ha confermato installazione riuscita. Non è stato usato un feed pubblico.
- Prima della configurazione didattica: **Send Mail = No**, impostazione salvata; quindici notifiche del corso su **No** prima dell'iscrizione. Dopo i test, Outbox senza messaggi, task/plugin disabilitato, ultima esecuzione **Never**.

| Caso | Esito osservato |
| --- | --- |
| #1743, ricerca docenti | **Search teachers** nel backend; ricerca corrispondente 1 risultato, ricerca assente 0, **Clear** di nuovo 1. Profilo sintetico non pubblicato. |
| #1711, scheda corso da menu | Voce nativa **Course details**, corso pubblicato, URL SEF; il titolo browser impostato è distinto dall'unico H1 configurato. Il nome del corso è H2 e il contenuto è visibile. |
| Iscrizione e completamento testuale | Da catalogo Joomla, studente Registered e consenso facoltativo non selezionato: **Enroll and start**, aula e 0%. **Mark lesson as completed** registra 100%, stato **Completed**, messaggio di corso completato e persistenza dopo ricarica. |
| UI-16, preferenze personali | Voce nativa **JD Learn preferences** con accesso Registered; titolo browser distinto dall'H1. A 1363 × 936 il documento non deborda orizzontalmente; un form POST e una casella facoltativa non selezionata, separata dai messaggi operativi. **Request subscription** a casella vuota riporta il focus alla casella. Non effettuati richiesta positiva/conferma/revoca o viewport stretti in questa prova. |
| #1706, anteprima annuncio | Corso sintetico pubblicato, accesso didattico temporaneamente Public e poi riportato a Registered; 0 destinatari confermati. In HTML e testo semplice la descrizione compare una sola volta e non compaiono le righe per durata o avvio non impostati. Nessun invio o accodamento. |
| #1760, singolari nel programma backend | Con un modulo e una lezione: `1 modules · 1 lessons` nel riepilogo e `1 lessons` nell'intestazione del modulo. La scheda pubblica riporta correttamente `1 module · 1 lesson`. |
| #1761, link nell'anteprima annuncio | **Discover the course**, sia HTML sia testo semplice, punta a `/administrator/index.php?option=com_jlms&view=course&id=1` invece della scheda pubblica raggiungibile. Non verificato in un messaggio consegnato. |
| #1726, livello didattico rimosso | Associato al corso un livello Joomla sintetico e poi eliminato. Il selettore conserva la voce non più esistente, selezionata e disabilitata, non Public. L’aula risponde con 404. Dopo selezione e salvataggio esplicito di Registered, l’aula riapre e il progresso rimane 100%; Registered persiste dopo riapertura admin. |
| #1749, opzioni dopo validazione | Due risposte corrette per una domanda a risposta singola: errore contestuale, entrambi i testi e le selezioni conservati. Togliendo la seconda spunta si pubblica una sola domanda v1. |
| #1737 e #1707, quiz Practice | Con Required lesson = Yes, il quiz Practice è respinto con indicazione specifica, titolo e domanda conservati. Con No, Save & Close torna allo stesso programma, corso 1, versione 2 Draft, con Quiz saved e quiz presente. La V2 non è stata pubblicata. |

Non si attribuiscono nuove accettazioni integrali in questa tranche; UI-16 resta parziale. Nessun intervento su produzione, Joomla core, feed pubblico o rilascio stabile.
