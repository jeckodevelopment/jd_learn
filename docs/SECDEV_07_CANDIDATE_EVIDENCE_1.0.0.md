# SECDEV-07 — Riesame delle evidenze della candidata

La chiusura del software non è un via libera alla pubblicazione. Il riesame
dell'ambiente e l'assessment finale restano da verificare sulla candidata. Per la sola 1.0.0 il titolare ha approvato una [modalità interna esplicita](acceptance/RELEASE_INTERNAL_VALIDATION_POLICY_1.0.0_2026-12-26.md), non un assessment indipendente: il record schema 3 mantiene ogni verifica strutturata di piattaforma e finding, e richiede evidenza e limiti del riesame interno. Il percorso schema 2 indipendente resta disponibile e non è attestato.

## Controllo implementato

L'approvazione SEC-P5, già richiesta nel normale job di pubblicazione stabile,
passa allo schema 2 (indipendente) o 3 (perimetro interno 1.0.0). Il campo `security_review` è associato al digest esatto di
`RELEASE_CANDIDATE_EVIDENCE.json`. Deve indicare revisore, data non successiva
alla decisione e riferimento al rapporto di scansione e advisory.

- `platform`: dichiarare Joomla, PHP, database e web server, con versione
  effettiva, motivazione e riscontro. SMTP, ClamAV, ffprobe e provider video
  vanno comunque elencati; per un'integrazione non usata è ammesso
  `not_applicable` con motivazione e riscontro.
- `findings`: per ogni ID, classificare gravità e blocco di rilascio, stato
  (`fixed`, `open`, `false_positive`, `not_applicable`), motivazione ed evidenza.
  Per un finding corretto serve anche il riferimento alla riprova. Non sono
  ammessi ID duplicati, finding critici/alti o di gravità ignota ancora aperti,
  né altri finding aperti classificati bloccanti.
- I blocchi noti del [registro SEC-P2](SEC_P2_FINDINGS_1.0.0.json) devono essere
  tutti presenti e risultare risolti con riprova oppure motivatamente non
  applicabili al deployment verificato. Il valore generico zero del record GO
  da solo non basta. I falsi positivi richiedono comunque evidenza e motivazione.

Il validatore opera sui riferimenti e non controlla che un rapporto esterno
sia veritiero; questo compete al revisore. Non accede all'hosting, non chiama
scanner esterni, non stampa il record e non crea una nuova pipeline.
Dry run, pacchetto di sviluppo e gate Joomla restano invariati. Non si apre
alcuna approvazione reale: resta valido il NO-GO già registrato.

## Debito statico

Ruff 0.14.6 segnalava un errore del proprio parser in `tools/check_status.py`
(in seguito a più istruzioni su una riga). Il controllo passa ora senza errori
su quel file; l'albero sintattico Python resta equivalente a parità di ordine
degli import. Il totale dei finding sulle regole esistenti E4/E7/E9 scende da
1.402 a 1.388 senza nuove violazioni. Le restanti segnalazioni sono debito di
stile, da valutare senza scambiarle per vulnerabilità o attestazioni.

## Verifiche ancora necessarie

Il collaudo AC-116, le versioni e gli advisory dell'ambiente effettivo,
le verifiche sui segreti dell'hosting, il rapporto dell'assessment indipendente
e la decisione sulla candidata non sono eseguiti. Il rapporto finale va
conservato fuori dal repository, senza credenziali o dati degli studenti.

## Addendum: ambito distribuzione del prodotto (schema 4, solo 1.0.0)

Nel riesame interno di distribuzione si documentano le versioni effettivamente collaudate di Joomla, PHP e database e si riesaminano gli advisory pertinenti. Il webserver, SMTP e provider video possono essere registrati come integrazioni di compatibilità verificate, se i servizi non espongono la propria versione: indicare integrazione effettivamente provata, comportamento verificato, riferimento al riscontro e limiti sulla versione. Non è ammesso omettere il webserver o sostituire le versioni del core con riferimenti generici. L'inventario include anche le integrazioni opzionali, con non applicabilità motivata dove non usate. Il record deve dichiarare esplicitamente lo scope della piattaforma di riferimento e la responsabilità operativa di manutenzione delle singole installazioni con evidenza della procedura. Questo non è un audit o un attestato delle patch di ogni hosting.

I finding del software e gli ID bloccanti del registro restano soggetti agli stessi vincoli, incluso riesame, motivazione, riprova e divieto di finding critici/alti o ignoti aperti nel perimetro del prodotto. Gli schema 2 e 3 mantengono i requisiti originari; schema 4 è circoscritto alla 1.0.0 secondo la policy autorizzata. Nessuna pubblicazione è autorizzata dal solo addendum.
