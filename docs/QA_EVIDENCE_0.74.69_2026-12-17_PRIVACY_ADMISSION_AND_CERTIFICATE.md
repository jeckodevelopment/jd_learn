# Verbale supplementare: materiali, Privacy, iscrizione e attestato

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo account e dati sintetici. Nessuna email o operazione su produzione.

## Salvataggio obsoleto del materiale

**MAT-02, HTTP-04, [#1902](https://github.com/jeckodevelopment/jd_learn/issues/1902).** Due schede dello stesso amministratore sul materiale ID 3 della V6 bozza, TXT di 56 byte. La scheda B salva una nuova descrizione. Il normale **Save & Close** dalla scheda A obsoleta restituisce 409, **The course was changed elsewhere. Reload before saving.**, senza recupero contestuale. Riaprendo da una terza navigazione si vede solo la descrizione di B. Ripristinata la descrizione originale, stesso ID e file. La scrittura obsoleta non sovrascrive i dati; resta il problema di presentazione.

## Anteprima Privacy e integrita del PDF

**PRI-02, LIFE-09 (parziale).** Anteprima di cancellazione Privacy in sola lettura. Per #152: blocco per l’attestato, un documento, due iscrizioni e un interessato, nessun dato di risposta. Per #155: nessun blocco attestato, tre iscrizioni, una richiesta, un interessato, due sessioni di progresso e un dato di risposta; zero righe di posta. L’azione nativa **Check integrity** per il PDF riporta un elemento di uno **Intact PDF · Verified**. Nessuna esecuzione della cancellazione, esportazione o email.

## Iscrizione riuscita con risposta 403

**ISC-01, [#1903](https://github.com/jeckodevelopment/jd_learn/issues/1903).** Ripristinato il corso #3 alla V1 (ID 8), aperte solo le ammissioni con erogazione ancora sospesa. Il discente sintetico autenticato #155 usa **Enroll and start** e riceve 403, ma le iscrizioni passano da 1 a 2: la nuova è **Active**, **Not started**, 0%. Tornando separatamente al corso, il discente vede **Start** invece di una nuova iscrizione. Il 403 non equivale a rollback.

## Secondo attestato separato per discente

**CERT-02, CERT-04 (supplementare).** Lo stesso discente #155 completa il testo unico e raggiunge 100%. Nella sua area compare soltanto il nuovo attestato #2, inizialmente **Pending generation**, poi generato e scaricato. L’amministrazione conserva record distinti per #1 e #2 con ID e codici diversi. Il PDF #2 scaricato dall’amministratore coincide byte per byte con quello del discente: PDF 1.4, una pagina, SHA-256 `f39497f3cec42297c8daf172202c551a75850870d9da8b039b65de29cdc4df75`. #1 invariato. Nessuna revoca o email esercitata.

Nessuna nuova accettazione: totale invariato, 120/234.
