# PRI-03 / SEC-P4 — Consenso, traffico e storage su Joomla reale

24 dicembre 2026, tst Joomla 6.2.2/PHP 8.5.14, JD Learn 0.74.85-dev, PR #2266, merge `c357e63bd562767235c9d4766a0fa73fe15e10df`, [artefatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51631404084/artifacts/17786009837). Il titolare usa Safari macOS e iPhone, discente sintetico QA Player (Stream/YouTube/HTML5) e anteprima della bozza Vimeo. Solo test; nessun valore dei cookie, URL firmato, ID sorgente, token o dato di account raccolto.

## Matrice osservata (CET)

| Policy e provider | Origini rilevate da Resource Timing della pagina principale (oltre tst) | iframe esterni nel DOM principale | Esito |
|---|---|---:|---|
| Site consent integration, nessun CMP attivo, Stream | nessuna | 0 | Bloccato, consenso richiesto, conferma 23:01:15; console 23:04:27 |
| Site consent integration, YouTube | nessuna | 0 | Console 23:04:27 |
| Site consent integration, Vimeo in anteprima | nessuna | 0 | Console 23:06:38 |
| Site consent integration, HTML5 locale | non misurate in questa ripetizione | non contato in questa ripetizione | Video locale disponibile, conferma 23:01:15; precedente CMP reale zero iframe esterni |
| Site consent integration, Stream su iPhone | non misurate | non contato | Blocco corretto confermato 23:16:02 |
| Show player when the lesson opens, ripristino, Stream | dominio customer specifico dell’account sotto cloudflarestream.com, embed.cloudflarestream.com | 0 | 23:12:31, riproduzione/risorse effettive; 0 non significa assenza assoluta di iframe nested o shadow DOM |
| Show player when the lesson opens, Vimeo in anteprima | player.vimeo.com | 1 | 23:12:31 |
| Show player when the lesson opens, YouTube | www.youtube-nocookie.com, www.youtube.com | 1 | 23:12:31 |

Il ripristino di `embed` è autorizzazione da configurazione di test, **non** prova di consenso individuale né approvazione di tale configurazione per produzione. La precedente [CMP Klaro reale su tst .83](QA_EVIDENCE_2026-12-24_TST_PRIVACY_CMP.md) ha provato rifiuto, scelta selettiva e revoca in UI per tutti e tre i provider, con rimozione iframe, Stream reale in riproduzione, HTML5 indipendente, e fonte Stream invalida respinta. Il [poster privato reale .85](QA_EVIDENCE_2026-12-24_EDGE12_REAL_POSTER_AND_SIGNED_URLS.md) ha confermato 200 discente, 401 ospite, `private, no-store, no-transform`; [Stream aula .85](QA_EVIDENCE_2026-12-24_STREAM_RESUME.md) ha confermato no-store e altri riscontri di privacy. Non si assimila un DOM scan a un HAR integrale di sottodocumenti.

## Inventario effettivo del campione

Nei sei riscontri console pre/post dei provider: localStorage totale 4, chiavi JD Learn `jdlearn.video.language.v1`, `jdlearn.video.speed.v1`; nessuna chiave sessionStorage; `document.cookie` vuoto, che non dimostra l'assenza di cookie HttpOnly o cross-origin. A 23:17:57 il titolare ha confrontato Vimeo e la home: liste esattamente uguali, quattro chiavi `jdlearn.video.language.v1`, `jdlearn.video.speed.v1`, `tinymce-custom-colors-hilitecolor`, `tinymce-custom-colors-forecolor`; `sessionStorage=[]`, `indexedDB=[]`, `cacheStorage=[]` su entrambe le pagine nell'origine Joomla. Le due chiavi TinyMCE sono preferenze dell'editor e non chiavi JD Learn.

Web Inspector Safari dopo caricamento, 23:15:46: Stream e YouTube solo cookie del dominio Joomla; Vimeo anche tre cookie del servizio, elencati dal titolare 23:16:41. Osservati, non necessariamente creati dalla visita stessa; nessun valore o attributo effettivo raccolto.

| Nome | Ambito riportato | Scopo/durata documentata o limite |
|---|---|---|
| `jdlearn.video.speed.v1` | origine Joomla, localStorage | preferenza velocità; persistente fino a rimozione dal browser/sito, nessuna scadenza applicativa |
| `jdlearn.video.language.v1` | origine Joomla, localStorage | lingua sottotitoli; persistente fino a rimozione/azzeramento, nessuna scadenza applicativa |
| `tinymce-custom-colors-hilitecolor`, `tinymce-custom-colors-forecolor` | origine Joomla, localStorage | preferenze colori editor, non del componente; presenza identica in home |
| Cookie dominio sito | Joomla, Inspector | nomi/attributi/valori del sito non riportati; nessuna emissione diretta JD Learn dal contratto software |
| `__cf_bm` | Vimeo, infrastruttura Cloudflare | mitigazione traffico automatizzato; secondo [documentazione Cloudflare](https://developers.cloudflare.com/fundamentals/reference/policies-compliances/cloudflare-cookies/), durata nominale 30 minuti di inattività; durata effettiva non rilevata |
| `__cf_ob` | Vimeo, nome esatto riportato dal titolare | scopo e durata non confermati; non confondere con gli identificatori differenti documentati da Cloudflare |
| `cf_clearance` | Vimeo, infrastruttura Cloudflare | verifica client/challenge; durata configurabile secondo [Cloudflare](https://developers.cloudflare.com/cloudflare-challenges/concepts/clearance/); durata effettiva non rilevata |

Il controllo esegue GET same-origin senza cache e registra soltanto domini, conteggi, nomi delle chiavi e presenza header. La CSP non risulta presente sulle risposte rilette (`cspPresente:false`); configurarla/rivalutarla sul sito che distribuisce il servizio, non aggiungere una CSP globale dal componente né chiamare il sito guasto. Non sono stati verificati tutti gli attributi degli eventuali cookie Joomla e terzi, né cookie/storage delle origini cross-origin nelle singole partizioni. L'inventario esempio riguarda il campione Safari e la componente, non è un censimento universale di SDK/hosting.

## Accettazione cumulativa

| Requisito | Criteri | Esito |
|---|---|---|
| PRI-03 | video_consent, consent_matrix, no_external_telemetry | Superata: blocco reale, tre provider prima/dopo, mobile, CMP reale e poster protetto; nessuna nuova tecnologia di memoria propria oltre inventario dichiarato nel campione. |
| SEC-P4 | criterion_01..04 | Superata nel perimetro del componente: inventario IT/EN delle proprie tecnologie e campione del sito/provider, consenso e revoca reale precedente, assenza di origine remota prima del consenso osservata, istruzioni di manutenzione e limiti espliciti. |

La CMP va scelta e configurata dal titolare e la classificazione/consenso legale, gli attributi effettivi di ogni cookie di integrazione e la CSP dell'installazione di destinazione sono da rivalutare sul sito specifico; SEC-P3 e gate indipendenti di sicurezza/release restano distinti. Nessuna modifica al runtime o ai workflow CI.
