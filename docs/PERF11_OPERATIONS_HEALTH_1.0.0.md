# PERF-11 — Diagnostica operativa

## Perimetro e sicurezza

La diagnosi riguarda il solo core della 1.0.0. **Diagnostica del componente**
legge i dati senza avviare task, invii, recuperi o benchmark. Nessun segreto,
destinatario, nominativo, risposta, payload, errore grezzo o percorso di storage
compare nei nuovi pannelli o nei messaggi tecnici dei task.

## Correlazione delle esecuzioni

La tabella **Stato Scheduler** usa i quattro task Joomla
(`jlms.quiz.expire`, `jlms.materials.cleanup`, `jlms.mail.dispatch`,
`jlms.certificates.recovery`). Leggere stato, ID nativo (`JLMS-TASK-<id>`),
ultimo avvio/esito e prossima esecuzione in UTC. Il contatore di errori è
quello registrato nativamente, non una serie storica di incidenti. Con duplicati
il riferimento è la prima istanza per ID: verificare tutte le configurazioni
in Joomla e correggere manualmente.

Negli output dello Scheduler, correlare con lo stesso ID/ora dell'esecuzione:
i task registrano i contatori di risultato. Un'eccezione imprevista restituisce
un errore al task nativo e registra soltanto `JLMS-TASK-ERROR` e la routine;
non registra messaggio o traccia dell'eccezione. Segnalare ID del task,
ora UTC, codice di uscita e tipo di anomalia. Un esito tecnico valido non
dimostra che SMTP abbia consegnato i messaggi o che tutti i PDF siano integri.

## Code e storage

- **JLMS-MAIL:** email pronte/posticipate, invii in lavorazione, invii incerti
  (claim senza data o di almeno 15 minuti), errori terminali nelle ultime 24 ore.
  Correlare con il task mail e la coda autorizzata. Se la consegna è incerta,
  non ritentare senza una verifica: la ricevuta può aver preceduto il guasto.
- **JLMS-PDF:** recuperi pronti/posticipati, lease attivi o scaduti e job falliti
  nelle ultime 24 ore. Correlare con il task di recupero e lo storico autorizzato.
  Un lease scaduto è riprendibile dal task secondo la politica PERF-08; non
  occorre riavviare manualmente la generazione di ogni PDF.
- **JLMS-STORAGE-ASSETS / JLMS-STORAGE-PDF:** esito delle verifiche passive sui
  percorsi e sulle protezioni locali. Una cartella PDF assente non viene creata
  dalla Diagnostica. Per permessi o directory non disponibili, confrontare con
  **Verifiche di configurazione**, che include anche video locale, trasporto
  e provider configurati. Non vengono effettuate prove di scrittura,
  scansioni dei file, connessioni SMTP o richieste ai provider.

Il volume per categoria è limitato a 200, con `200+` oltre soglia. Una
lettura non disponibile non è visualizzata come zero. Sono letture indipendenti
su una coda attiva: i numeri possono cambiare tra categorie. L'accesso a
Diagnostica richiede il permesso di gestione del componente; i dati mail
richiedono anche l'accesso all'audit, quelli PDF la gestione attestati.
Non si aggiungono tabelle né si modificano i criteri di retry.

## Hosting e collaudo AC-36/73

Su un clone Joomla usare cron separato se previsto dall'hosting e verificare
grace period, ritardi reali, stabilità dei worker e smaltimento delle code.
Riprodurre SMTP incerto, storage indisponibile e lease PDF scaduto; confrontare
pannello, Scheduler e storico e provare un ruolo che non ha accesso alle code.
Verificare che un aggiornamento della vista non alteri i dati né generi nuove
esecuzioni. Su più nodi servono sessioni, cache, storage e lock condivisi e un
collaudo dedicato; la capacità di un piano condiviso non è garantita.

AC-36 richiede il rapporto effettivo della [campagna concordata](PERF09_10_FRONTEND_BENCHMARK_1.0.0.md).
Il [verbale PERF-11](QA_EVIDENCE_2026-12-21_PERF11_OPERATIONAL_DIAGNOSTICS.md) registra la diagnostica Joomla e i riscontri AC-73 osservati su installazioni di prova, con cron e servizi reali isolati. AC-36, dimensionamento sul target e deployment multi-nodo non sono attestati da questo verbale.
