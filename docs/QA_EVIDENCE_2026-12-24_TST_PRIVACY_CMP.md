# Collaudo JD Learn 0.74.83-dev — 24 dicembre 2026

**Esiti parziali, nessuna nuova accettazione integrale.** Joomla 6.2.2, 13/13 estensioni 0.74.83 confermate in Manage dopo il ripristino. Pacchetto [build ufficiale](https://github.com/jeckodevelopment/jd_learn/actions/runs/51377245297/artifacts/17681724065), SHA256 `d342ffc9c7e852f79547d3c609c73ff043f69322b8123a33c1fac3360a21ba50`.

## QA 24 dicembre 2026 – SEC-P3, export e retention su tst

Ambiente: https://tst.jeckodevelopment.com/administrator/, Joomla 6.2.2, sessione Super User verificata in dashboard. Prove circoscritte alla richiesta export #1 confermata dell’account sintetico #248. Nessun invio email né cancellazione eseguita.

1. Joomla Privacy → Requests → Export Data: XML reale 15.741 byte, dominio utente verificato come mailbox di test e username QA. Dieci domini JD Learn con cardinalità: enrollments 4, requests 2, progress 2, attempts 1, answers 1, certificates 1, announcement consent 1, mail deliveries 14, learning history 6, operational metadata 7. Nessun campo password o token API nei domini JD Learn. Il contenuto privato dell'XML non viene pubblicato.
2. Joomla Privacy → Capabilities: JD Learn dichiara categorie di dati, inclusi avanzamento/ripresa, identità attestato e consenso annunci.
3. JD Learn → Component diagnostics → Preview account erasure (#248): rimozione bloccata dal documento attestato (1); 4 iscrizioni, 2 richieste, 1 subject, 1 consenso, 0 token disiscrizione, 0 sessioni progresso, 1 risposta, 14 righe mail terminali. Anteprima non distruttiva.
4. Opzioni → Retention review: tutti i valori originari 0; impostati temporaneamente tutti a un giorno, salvati via Joomla. Preview retention: oltre soglia/protetti rispettivamente progressi 10/10, tentativi quiz 1/1, documenti attestato 1/1, audit attestati 0/0, notifiche mail 37/23. Ripristinati tutti i valori a 0 e verificato che ciascuno risultasse «Not configured» dalla diagnostica. Nessuna cancellazione automatica eseguita.
5. Ripetuta anteprima rimozione (identici conteggi) ed export originale stesso XML byte per byte, SHA256 1ea2243e59cea97527ab352ad10d52bed6a99f63e505b23775f6eb26d46086f4; tutti e dieci i domini identici. Nessun invio o scrittura dati personali causato dai test.

Esito: prove native export/retention/preview superate; si sommano al verbale locale del 23 dicembre di rimozione/ripristino/replay. L'accettazione integrale SEC-P3 non viene attribuita senza policy approvata dal titolare e verifica cookie/provider sul sito target. Nessuna modifica CI.

6. Email outbox → New-course notification consent → filtro ID 248: una sola riga, stato revoked, origine dashboard e versione policy 2026-11-13; nessun indirizzo/token/contenuto esposto nella tabella. Joomla Privacy → Consents: registro nativo vuoto, quindi non presenta il consenso MAIL-11 come consenso alla policy privacy del sito.


## QA 24 dicembre 2026 – consenso reale e anteprima nativa, tst

Ambiente: Joomla 6.2.2 su tst.jeckodevelopment.com, admin autenticato, course 7 v2 draft (iniziali tre lezioni), corso 10 v2 draft e corso 6 v1. Fixture temporaneo Joomla `JD Learn QA - Klaro test fixture` con Klaro 0.7.22 originale (SHA-256 e388fb66bcf9c945eb03df3225c9b5ef9373b9873086ce84112ea93a4fb0d733), asset prima parte e bridge documentato. Non è un plugin prodotto, non modifica JD Learn e non introduce test CI. Policy passata temporaneamente da Show player when the lesson opens a Site consent integration.

- Rifiuto reale da banner Klaro e scelta confermata: nei tre provider esterni la regione video mostra `Video consent is required.`; iframe e script esterni assenti da DOM, nessun player video. Nel test HTML5 locale, negato ogni consenso esterno, viene invece creato un video nativo, zero iframe e zero script esterni.
- Consentito solo Cloudflare Stream, gli altri interruttori restano Off: iframe sul dominio autorizzato Stream e SDK embed.cloudflarestream.com, video sintetico effettivo 25.00789 s; avanzamento misurato a 5.436599 s, readyState=4, paused=false. Revoca mediante preferenze reali durante la riproduzione: iframe/video rimossi e messaggio di consenso richiesto, dopo reload iframe e script esterni assenti.
- Vimeo: consentito da solo, sorgente QA preesistente del titolare, iframe/SDK player.vimeo.com e controlli mostrati; revoca, iframe rimosso. YouTube: consentito da solo, iframe youtube-nocookie.com e SDK www.youtube.com in DOM; revoca, iframe rimosso. Nessun playback positivo attribuito per YouTube.
- Editor Stream, rilevamento automatico con policy site_consent e rifiuto: `Automatic detection requires the site video policy and privacy consent to allow this provider.`; dopo consenso solo Stream, `Detected duration: 25 seconds.`; sostituzione temporanea non salvata con `not-a-valid-source`, `Invalid video source.`; annullata la modifica e verificata bozza originale.
- Editor YouTube, nuova lezione temporanea con clip pubblica esplicitamente senza audio (https://www.youtube.com/watch?v=iWaYP7FchGQ): rilevamento 4 secondi, salvataggio in bozza nativa, iframe mostra titolo coerente e player. Play selezionato ma browser riporta currentTime=0, duration=4, readyState=0, paused=false; riproduzione non verificata, causa non attribuita al prodotto o hosting. Revoca e rimozione della sola lezione QA #25; tornate 3 lezioni.
- Ripristinata policy originale, fixture prima disabilitato e poi disinstallato nativamente; successo Joomla e ricerca estensioni «No Matching Results». Verificata anteprima Stream di nuovo con iframe e Play, senza fixture. Iscrizioni del corso immutate (3: 0%, 0%, 100%).

Esito: rifiuto/consenso individuale/revoca reale e positiva riproduzione Stream su hosting di prova, metadati Stream validi e sorgente invalida distinta, HTML5 indipendente, player Vimeo e YouTube effettivi. Le evidenze DOM non sono una cattura integrale del traffico, dei cookie/storage o dei log hosting, e anteprima editoriale non sostituisce la prova discente. Restano le varianti provider, rete, browser/mobile, CSP e poster privati sul sito target. Non vengono attribuite accettazioni integrali VID-02, VID-04, VID-06, PRI-03, SEC-P4 sulla sola base di questo verbale. Nessuna CI modificata.


## Supplemento distinto su clone locale isolato, 23 dicembre

### SEC-P3 — supplemento di collaudo Joomla 0.74.83-dev, 23 dicembre 2026

**Parziale, non promuovere autonomamente l'accettazione.** Ambiente isolato Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, installazione nativa per aggiornamento del pacchetto ufficiale .83 (SHA256 d342ffc9c7e852f79547d3c609c73ff043f69322b8123a33c1fac3360a21ba50); solo account e dati sintetici, SMTP su loopback. Nessun aggiornamento o interazione con hosting produttivo.

- Richiesta Privacy nativa via discente autenticato, email di conferma raggiunta nel sink locale, conferma effettiva via UI/form.
- Richiesta pending respinta; due richieste con attestato trattenuto respinte, blocchi job e outbox isolati, consegne pending/retry/sending respinte senza alterazioni parziali.
- Rimozione autorizzata preserva progresso, storico e timestamp, redige risposta individuale e recapiti/payload terminali, impedisce la ripresa alle credenziali originarie; account distinto immutato.
- Ripristino coordinato DB/file da snapshot offline prima della rimozione, riapplicazione autorizzata della richiesta, esito riprodotto e numero di ricevute Privacy invariato.
- Su clone ulteriore .83: tre utenti sintetici con stati MAIL-11 pending/confirmed/revoked (stati predisposti nella fixture). Login amministrativo con Super User e Manager reali Joomla; osservazione HTTP nativa vista Coda email: visibilità e filtro dei tre stati, nessun username nella tabella, policy QA e cache privata/no-store; Manager HTTP 403, anonimo login HTTP 200 senza tabella; registro Joomla Privacy Consensi HTTP 200 privo della policy sintetica JD Learn. Nessun inserimento nel registro core.
- Esiti cumulabili con LIFE-09 e PRI-02 precedenti, non sostituiscono le verifiche di export e consensi in tutti gli scenari, le policy di retention approvate dal titolare, e la prova sul sito target. Nessuna decisione GO o accettazione piena attribuita.

## Controllo indipendente della sorgente YouTube

Stesso browser, pagina pubblica originale `https://www.youtube.com/watch?v=iWaYP7FchGQ`, senza Joomla o JD Learn: due letture del video HTML nativo confermano currentTime=0, duration=4, readyState=0, paused=false, ended=false, come nell'iframe. Il mancato avvio è quindi riproducibile anche fuori dal prodotto; non è evidenza di difetto JD Learn né di guasto generale di YouTube. Non viene attribuito playback positivo. Autoplay disattivato e scheda chiusa.
