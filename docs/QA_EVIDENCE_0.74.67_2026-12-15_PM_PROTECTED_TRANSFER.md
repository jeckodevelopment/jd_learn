# Collaudo Joomla: consegna protetta e ricollocazione nativa

- 15 dicembre 2026; JD Learn 0.74.67-dev, runtime della PR #1703, commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10`.
- Joomla 6.2.2, clone locale isolato per il trasporto HTTP e istanza temporanea separata Atum/Cassiopeia per amministrazione e asset. Solo contenuto sintetico; SMTP Joomla disattivato, nessuna nuova riga in coda, nessuna modifica al core né a siti di produzione.

## MAT-05 — file riservati via PHP

1. Il gestore carica dal form Materials un TXT sintetico da 12 MiB, un PDF e un PNG, tutti privati. Il clone isola lo storage fuori dalla document root. L’edizione è pubblicata con le normali transizioni JD Learn e le notifiche sono tutte disattivate. Il discente entra da Joomla, preme **Enroll and start**, e apre i link effettivamente resi nell’aula.
2. **Download** del TXT restituisce 12.582.912 byte, uguali all’originale, SHA-256 `aa946c4cbf251b5706410141d8e3a2518da8c3a160b34c6bec4e6db103e2c34f`; tipo `text/plain`, nome dell’allegato e `Content-Disposition: attachment`, `nosniff`, cache `private, no-store`. HEAD espone lunghezza ed ETag senza corpo. Il trasferimento termina senza Nginx o delega ad altro storage.
3. Il range 65.534–131.073, a cavallo dei blocchi, con l’ETag corrente produce 206 e l’intervallo atteso byte per byte; con un ETag obsoleto si ottiene 200 e lo stesso file integrale. L’ospite che apre il link normalmente ottenuto dall’aula riceve 401 senza il contenuto.
4. I link **View inline** del PDF e del PNG rendono gli originali con MIME corretto, disposizione inline e cache non memorizzabile. Gli stessi link non restituiscono i file all’ospite. Nessun link di anteprima inline per il TXT; non si tratta di un lettore universale. Il conteggio della coda sul clone non aumenta dopo pubblicazione, iscrizione e download.

**Esito:** superati `protected_stream`, `headers`, `large_file` nel perimetro applicativo 1.0.0. Per AC-101 non si assumono verificati prestazioni, limiti di upload, proxy/cache CDN o configurazioni Apache/LiteSpeed di altri siti. Le copie già scaricate restano fuori dal controllo del componente. Il controllo accessi e le finestre di lezione sono nel verbale MAT-04 e in quello corrente a supporto.

## LIFE-02 — ricollaudo, nessuna nuova accettazione

Categoria QA provvisoria con un corso e un’iscrizione preesistente. Joomla **Trash → Delete** nega l’eliminazione definitiva: resta la categoria con un riferimento. **Category dependencies → Reassign references** verso la categoria originale mostra conferma e conteggio 1→0; la sorgente ora vuota si può eliminare. L’iscrizione rimane attiva sulla versione V1, alla stessa edizione, con progresso 75%. Nessuna altra categoria eliminata.

## CORE-21 — prova parziale

Su due viste della candidata installata il catalogo rende `essential.css` e `site.css`, e la diagnostica `admin-dashboard.css`, dal manifest WAM di JD Learn. Le intestazioni private e il diniego ospite sono osservati sullo stesso link Materials, senza manipolarlo. Non è un audit HTTP delle altre viste personali, di tutte le identità o delle configurazioni reverse proxy/CDN e cache effettive.
