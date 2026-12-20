# Video locali HTML5 — requisiti per la versione 1.0.0

## Obiettivo

Consentire l'uso dei video locali su hosting Joomla tradizionali senza installare ffprobe o predisporre una directory esterna alla web root. Le autorizzazioni e il completamento restano gestiti da JD Learn.

## Requisiti e criteri di accettazione

| ID | Requisito | Verifica prevista |
|---|---|---|
| LV-01 | ffprobe facoltativo per nuovi caricamenti | Caricare un MP4 valido senza ffprobe né proc_open. Ripetere con ffprobe configurato. |
| LV-02 | Metadati dal contenitore MP4 | Il lettore PHP ricava la durata da mvhd e controlla le descrizioni delle tracce AVC e MP4A, i limiti e la struttura. Rifiutare file troncati e strutture non supportate. |
| LV-03 | Storage gestito predefinito | Lasciare vuoto il percorso esterno. Verificare creazione della directory gestita, cifratura autenticata e assenza di contenuto leggibile via HTTP diretto. |
| LV-04 | Consegna autorizzata | Verificare GET, HEAD, Range, ripresa, revoca accesso e anteprima docente. Alterare un blocco cifrato e verificare il rifiuto della lettura. |
| LV-05 | Compatibilità | Conservare il supporto alle directory esterne già configurate e ai blob esistenti. Il cambio di percorso non trasferisce i file. |
| LV-06 | Progresso | Verificare durata del browser rispetto alla durata registrata e mantenere i controlli server sulla copertura. Provare seek, ripresa e completamento. |
| LV-07 | Diagnostica | L'assenza di ffprobe e del percorso esterno non impedisce l'uso. Segnalare problemi reali di storage, chiave e consegna. |

## Configurazione

Abilitare il plugin HTML5 e la consegna PHP nelle opzioni del componente. Lasciare vuoto il percorso video per usare `media/com_jlms/private/videos`. La directory eredita il blocco HTTP dello storage gestito. I file sono cifrati con AES-256-GCM in blocchi da 64 KiB, con chiave derivata dal segreto Joomla. Conservare segreto e file nei backup. Il cambio del segreto rende il contenuto cifrato illeggibile senza la chiave precedente.

Il percorso esterno assoluto rimane disponibile per gli impianti esistenti. I video in tale percorso mantengono il formato precedente. La directory deve essere esterna alle radici pubbliche note e scrivibile. Non cambiare percorso senza pianificare la migrazione.

## Metadati e limiti

Il lettore PHP usa le strutture ISO BMFF di MP4 non frammentati e salta i dati multimediali tramite seek. Accetta una traccia AVC e al massimo una traccia MP4A. La verifica delle descrizioni non dimostra che ogni frame sia decodificabile né certifica il profilo dei pixel o il codec audio effettivo. Con ffprobe eseguibile configurato, i nuovi file sono sottoposti anche alla verifica avanzata dei codec e del formato pixel. Il browser deve supportare il file. Non viene effettuata transcodifica.

Durata ammessa da 1 secondo a 8 ore. Restano applicati i limiti di upload PHP e del componente, la scansione antivirus se richiesta e i controlli di accesso. La durata del browser viene confrontata con quella registrata. Il completamento conserva i controlli server sulla copertura.

## Collaudo

I test automatici includono metadati malformati, lettura cifrata per intervalli e manomissione. Restano da verificare su hosting reale la consegna HTTP diretta, il player nei browser, il carico, la scansione antivirus e il ripristino da backup. I criteri sopra richiedono evidenze prima dell'accettazione completa.

Il collaudo senza ffprobe deve includere un file MP4 reale con traccia audio e uno senza audio.
