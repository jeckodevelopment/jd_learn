# JD Learn 1.0.0 — Cookie, storage browser e integrazione CMP

**Stato: inventario statico aggiornato da codice (20 novembre 2026), protetto dal gate automatico `tests/privacy-storage-inventory.py`. Campione dinamico su tst documentato il 24 dicembre 2026; inventario e approvazione privacy del sito specifico da rivalutare.** Il documento è un supporto agli amministratori del sito; non è un'informativa privacy o cookie universale e non sostituisce la valutazione del titolare/consulente.

## Inventario preliminare e classificazione

| Elemento | Componente che lo gestisce | Tecnologia | Finalità | Persistenza | Categoria/consenso | Evidenza |
|---|---|---|---|---|---|---|
| `jdlearn.video.speed.v1` | JD Learn, `component/media/js/video.js` | `localStorage` dell'origine del sito | Preferenza di velocità del player | Persistente finché il browser/sito non la rimuove; non è impostata una scadenza applicativa | **Da valutare**: preferenza funzionale, non classificarla automaticamente come cookie tecnico/esente | `getItem` e `setItem` nel codice; `docs/VIDEO.md` |
| `jdlearn.video.language.v1` | JD Learn, `component/media/js/video.js`; lettura anche negli adapter YouTube e Cloudflare Stream | `localStorage` dell'origine del sito | Preferenza lingua dei sottotitoli/caption; codice lingua validato | Persistente finché il browser/sito non la rimuove o l'utente azzera la preferenza; nessuna scadenza applicativa | **Da valutare**: non presumere esenzione o consenso implicito | `getItem`, `setItem`, `removeItem` nel player; lettura dagli adapter e `docs/VIDEO.md` |
| Cookie di sessione e autenticazione Joomla | Joomla e configurazione del sito | Cookie HTTP | Sessione, autenticazione e protezione funzionale | Nome, attributi e durata dipendono dall'installazione Joomla | Generalmente necessari al funzionamento, da descrivere nell'informativa del sito | Responsabilità del core Joomla; da misurare su installazione concreta |
| Storage/cookie di YouTube, Vimeo, Cloudflare Stream | Servizi esterni, quando caricati | Cookie, storage e richieste esterne possibili | Funzionamento del player e trattamenti del provider | **Da verificare per provider, browser, paese e configurazione** | Valutazione e configurazione CMP del titolare; nessun automatismo basato solo su `youtube-nocookie.com` o `dnt=1` | `docs/VIDEO.md`; SDK/iframe provider |
| Sessioni e progressi, iscrizioni, consenso email | JD Learn lato server | Database, non cookie per definizione | Fruizione corsi e registrazione eventi/consensi | Secondo retention configurata o definita dal titolare | Trattamento dati personali da illustrare nella privacy policy, non presentare come cookie | `plugins/privacy/jdlearn/docs/README.md` e implementazione backend |

**Importante:** una ricerca di `setcookie` o `document.cookie` nel codice non è una prova che non siano emessi cookie. Joomla e SDK di terze parti possono aggiungerli. L'inventario è **provvisorio** fino a registrazione dei cookie effettivi, domini, valori, attributi `Secure`/`HttpOnly`/`SameSite`, durata e chiamate di rete.

## Configurazione del consenso video e integrazione con la CMP

JD Learn **non fornisce una cookie bar propria**. La gestione dei consensi è del sito Joomla e del relativo plugin/CMP; JD Learn prevede il comportamento `site_consent` per i video esterni. L'amministratore deve:
1. Configurare il provider video in JD Learn e scegliere `blocked` o `site_consent` nella policy dei video esterni. Evitare `embed` dove è richiesto un consenso preventivo.
2. Collegare la CMP al bridge JavaScript atteso da JD Learn: `window.JlmsConsent.isAllowed(providerKey)` e un evento `jlms:consent-changed` al cambio di autorizzazione. La CMP deve mappare in modo esplicito ciascun provider/servizio; **il bridge non è fornito automaticamente da qualunque CMP**.
3. Con consenso mancante o negato, verificare che SDK, iframe, richieste e cookie del provider **non** vengano caricati. Con autorizzazione, consentire il player; con revoca, distruggerlo e prevenire nuovi avvii. Le chiamate già effettuate non sono annullabili retroattivamente.
4. Rilevare il comportamento reale in browser desktop e mobile e verificare che sia coerente con la policy del sito e con la sua configurazione CSP. `youtube-nocookie.com` e `dnt=1` riducono alcuni trattamenti ma non costituiscono garanzia di assenza cookie o esenzione dal consenso.
5. Documentare nel banner/informativa i provider realmente abilitati e aggiornare la classificazione a ogni cambio di versione/configurazione.

La preferenza email di nuovi corsi con double opt-in è **distinta** dal consenso ai servizi video/cookie: non usarla come autorizzazione a caricare SDK esterni.

## Scheda per amministratori e sistemi di cookie management

Per ogni tecnologia censita nell'ambiente reale compilare: nome esatto, dominio e path, parte prima/terza, cookie HTTP o local/session storage, finalità, dati conservati, durata/scadenza, attributi, provider responsabile, categoria adottata nella CMP, base giuridica/necessità del consenso valutata, comportamento prima/dopo consenso e revoca, modalità di cancellazione, versione e data della prova. Fornire una tabella pronta per il copia-incolla nelle CMP, **non** presumere identici i nomi dei cookie sui diversi siti Joomla.

Esempi verificati staticamente: `jdlearn.video.speed.v1` conserva una velocità numerica; `jdlearn.video.language.v1` conserva la lingua caption in formato validato. Entrambi sono `localStorage` prima parte, senza scadenza applicativa, e non contengono identificativi studente, risposte a quiz o token. La classificazione privacy e la durata effettiva restano da verificare sul sito. Categoria, obbligo di consenso e durata effettiva su singolo dispositivo **da confermare**.

## Piano di verifica obbligatorio prima della 1.0.0

- Browser nuovo, senza account né consenso, eseguire scansione cookie/storage/network sull'homepage, catalogo, corso, aula e backend.
- Ripetere dopo login, riproduzione HTML5 locale e con ciascuno dei quattro provider abilitati, prima/dopo consenso e dopo revoca.
- Ripetere con CMP non installata, CMP compatibile, blocco di terze parti, mobile e lingue IT/EN. Assicurarsi che il fallback di consenso non consenta caricamenti remoti indesiderati.
- Confrontare con baseline Joomla senza JD Learn per attribuire correttamente i cookie. Misurare nomi, domini, scadenze e attributi reali.
- Verificare `localStorage`, `sessionStorage`, IndexedDB, cache e storage di SDK, non solo `document.cookie`.
- Salvare evidenze redatte (senza token, identificativi, sessioni o dati personali) nel testbook; riportare versione Joomla, browser, provider, policy e CMP.
- Validare classificazione e wording delle informative con il responsabile privacy del sito; prevedere manutenzione per aggiornamenti Joomla, JD Learn e SDK.

**Criterio di accettazione SEC-P4:** inventario completo e verificato, guida di configurazione CMP IT/EN, esempi pratici, nessuna tecnologia terza facoltativa avviata prima delle condizioni di consenso configurate, verifica della revoca e istruzioni di manutenzione. La presenza di questo documento **non** soddisfa da sola tale criterio.

## Manutenzione e guida bilingue

La [guida amministrativa inglese](PRIVACY_COOKIES_EN.md) descrive l'inventario e la configurazione CMP per i gestori di siti multilingua. Il controllo statico `python3 tests/privacy-storage-inventory.py` verifica che l'uso diretto di `localStorage` negli script distribuiti da componente e plugin video coincida con le due chiavi documentate in IT/EN. Non equivale alla scansione live dei cookie/SDK dei provider: conservare l'accettazione browser/consenso distinta.

**PRI-03 (PR #1337):** il gate statico censisce anche le chiamate di rete esplicite negli script distribuiti: richieste prima parte, adapter SDK/iframe dei tre provider esterni e media HTML5 locale. Nessun servizio analytics o invio telemetria di JD Learn a terzi è incluso. Le locandine video dell'aula sono materiali locali protetti. Ogni nuovo sink deve essere riesaminato; gli SDK di terzi e il traffico generato da Joomla, template o contenuti editoriali restano fuori da questa verifica del sorgente JD Learn e vanno verificati sul sito.

## SEC-P4 — regressione automatica Chromium

`tests/sec-p4-browser.mjs` usa Chromium reale, moduli player di produzione, fixture CMP a permessi per provider e intercettazione di tutte le richieste. Per YouTube, Vimeo e Cloudflare Stream, su viewport desktop e mobile, verifica assenza di grant, richieste esterne, iframe, accessi Web Storage e cookie prima del consenso, inclusi bridge assente, errore, risposta non booleana e consenso a un altro provider. Verifica avvio autorizzato, revoca e blocco di nuovi avvii. Le risposte SDK/iframe sono simulate, non viene contattato alcun servizio esterno. Le scansioni di un sito Joomla, della CMP e dei provider effettivi, incluse eventuali attività SDK dopo revoca, rimangono collaudo ambientale obbligatorio; nessuna classificazione legale è dedotta dalla fixture.

## Campione reale su Joomla ospitata (24 dicembre 2026)

[Verbale PRI-03/SEC-P4](QA_EVIDENCE_2026-12-24_PRIVACY_REAL_NETWORK_STORAGE.md), 0.74.85-dev, Safari macOS/iPhone: i tre provider esterni non hanno prodotto domini remoti osservabili nella pagina principale senza il ponte CMP; HTML5 resta disponibile. Dopo ripristino della policy di prova compaiono solo le origini previste. Home e anteprima Vimeo hanno le stesse quattro chiavi localStorage: le due JD Learn elencate sopra e due preferenze colore TinyMCE. SessionStorage, IndexedDB e Cache Storage same-origin vuoti nel campione. Inspector: cookie del sito soltanto per Stream/YouTube, Vimeo anche `__cf_bm`, `__cf_ob`, `cf_clearance`. Non sono cookie propri di JD Learn. `__cf_bm` e `cf_clearance` sono descritti da [Cloudflare](https://developers.cloudflare.com/fundamentals/reference/policies-compliances/cloudflare-cookies/); il nome esatto `__cf_ob` è riportato come osservato, senza attribuzione non verificata. Durate e attributi effettivi del sito/terze parti non acquisiti. CSP non presente nel campione; verificare la configurazione sul sito di destinazione. La precedente CMP reale .83 documenta scelte selettive e revoca. Non usare l'esempio come informativa universale: ripetere l'inventario delle integrazioni, incluse singole origini/partizioni, e la valutazione legale e tecnica per ogni installazione.
