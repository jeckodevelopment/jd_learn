# #2219 — Registro iscritti su Joomla: selettore discente limitato alla pagina

21 dicembre 2026. Joomla 6.2.1 / Atum / PHP 8.4.28 / MariaDB 11.8.9, clone su loopback con dati sintetici e invio email disattivato. Base 0.74.75-dev di `7321182490d90a694cd6f537ede16691b0d70f28`, SHA-256 `74e6b644a3f39d4d26c47dfa324a090c39efe50b7a88505363abfd6450b10504`. Candidata di sviluppo locale sullo stesso sorgente con la sola correzione, SHA-256 `4e1442d7ef4e6549eed26ac0f27f5b89c1b87980cb211a772ab90a55645ef342`; installata sopra la base usando l'installer Joomla nello stesso clone e sullo stesso dataset.

Il corso contiene 10.003 utenti distinti, inclusi 10.000 nuovi dati sintetici. Login ordinario con Super User di prova. Il registro conserva l'unico modulo GET nativo Joomla, il filtro esatto per utente, i criteri e la paginazione. La ricerca esistente nel registro per nome o username opera su tutto il corso e rende disponibili nel selettore gli iscritti mostrati nella pagina. Per una scelta esplicita ancora applicata ma non mostrata nelle righe, la correzione effettua una sola lookup per ID con appartenenza al corso, riutilizzando le autorizzazioni esistenti. Nessun endpoint, JavaScript o permesso nuovo. Non si carica il selettore globale utenti Joomla, che non è filtrato per corso.

| Caso | Base | Candidata |
|---|---:|---:|
| Prima pagina, offset 0 | 20 righe, 10.004 opzioni, 852.573 byte HTML | 20 righe, 21 opzioni, 74.815 byte HTML |
| Seconda pagina, offset 20 | 20 righe, 10.004 opzioni, 852.792 byte HTML | 20 righe, 21 opzioni, 75.033 byte HTML |

Le pagine sono non sovrapposte. Le opzioni includono «Tutti». La riduzione delle dimensioni della risposta non compressa è circa il 91%, non una misura dell'hosting. Con la candidata, la ricerca di un nome assente dalle due pagine restituisce la sua sola riga e la relativa unica scelta. L'ID selezionato persiste con una riga e anche a zero riscontri dopo il filtro di stato «Sospeso»; scegliendo «Tutti» tornano 20 righe. Con il limite a una riga, il selettore ha due opzioni. Tutte le risposte erano HTTP 200 con private/no-store. Il controllo HTTP segue la stessa navigazione del form senza dipendenza JavaScript.

Il log SQL del clone distingue la rotta base (SELECT DISTINCT dell'elenco completo) dalla candidata (nessuna esecuzione della SELECT completa). EXPLAIN sulla query di selezione esplicita: utenti per PRIMARY come `const` (1 riga stimata), iscrizioni per `ix_dashboard` come `ref` (1 riga stimata), appartenenza al corso verificata prima di emettere la scelta. Il test di regressione HTTP del progetto ora controlla che entrambe le pagine mantengano il numero di opzioni legato alle righe correnti e che il valore selezionato persista.

**#2219 corretto nel clone, non integrato. PERF-04 rimane parziale:** resta la prova completa su hosting di riferimento, con quiz/tentativi e contesa a carico approvato. Nessuna attività su un sito reale.

Ripetizione sulla candidata di consegna 0.74.76-dev, SHA interno `d0eefe9cfc9c26b0e74e50cedceead3dc2e9323d6f30734c30738d56d67ea9be`: installazione nativa riuscita; ripetuti i due conteggi (21 opzioni e rispettivamente 74.815 e 75.033 byte), ricerca fuori pagina, selezione, stato senza risultati, ripristino Tutti e limite a una riga. I log della ripetizione confermano assenza della query globale e piani PRIMARY/ix_dashboard.
