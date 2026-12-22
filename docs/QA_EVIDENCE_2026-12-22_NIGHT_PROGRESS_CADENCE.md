# JD Learn — Verbale dei collaudi notturni del 22 dicembre 2026

## Stato
- Accettazioni complete: **178/234 (76,07%)**, invariate.
- 26 parziali, 30 non eseguite, 0 fallite; copertura del collaudo 204/234 (87,18%). Dashboard e matrice confermate allineate.
- Candidata di laboratorio: [0.74.80-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50896481907/artifacts/17479152474), SHA-256 dello ZIP installabile `6a4980cf0b3388c5ba4ca3dae49f6a1a2d6bf9877b40d7c2a07dcc39168c4541`. Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, cloni con dati sintetici e mail disattivata. Istanza tst: Joomla 6.2.2, JD Learn 0.74.78-dev. Browser Chromium cloud e, ove indicato, profilo mobile Pixel 7 emulato (non telefono fisico). Non è stato utilizzato il Mac di Luca. Nessun deploy o intervento sulla produzione.

## STU-05 — preferenze riproduzione
[Verbale integrato con PR #2230](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/QA_EVIDENCE_2026-12-21_STU05_PLAYER_PREFERENCES.md), controlli pertinenti verdi, merge su main. Su HTML5: preferenze 1,5× e sottotitoli in aula isolate per contesto browser; anteprima a 0,5× e 2× con sottotitoli e Off, senza salvataggi del progresso. Anche con storage locale negato la preferenza vale nella visita e al reload ritorna il default. Ulteriore riscontro: en-GB seleziona la traccia en, fr-CA senza traccia e preferenza invalida tornano a Off. Su tst Vimeo: riproduzione fino a 4,97 s a 0,75×; playhead 3,93 s a 1,5×, campione senza tracce. Stream: riproduzione e pausa a 0:11/0:25; dopo un avviso di accesso, la ricarica torna a 0:11, il menu nativo mostra Speed: 1x, poi ricompare l'avviso; cambio preferenza non verificato. YouTube: entrambi i campioni non avanzano nel browser di prova; il primo non avanza neppure direttamente sul sito del provider. Non si attribuisce il problema a Joomla. Mancano ancora prove effettive di preferenza e riproduzione dei provider remoti.

## PRO-06 e regressione #2182 — iscrizione, progresso, attestato
- [#2182](https://github.com/jeckodevelopment/jd_learn/issues/2182): tre nuovi discenti (uno isolato, due concorrenti con identità distinte) hanno usato Enroll and start. Aula con lezione effettiva nonostante lesson_id=0 nel percorso di ingresso, MP4 H.264/AAC sintetico 25 s, storage gestito, PHP bounded, ffprobe non configurato. Tutti al 100%, sei HTTP 200 video.save. Due righe dei discenti concorrenti: completed, 25.000 ms ciascuna. Non riprodotto il difetto intermittente storico su hosting; la issue resta aperta.
- Lo stesso account in due sessioni indipendenti Chromium desktop e Pixel 7 emulato ha usato contemporaneamente i form Enroll and start e riprodotto il video in entrambi i contesti. Entrambi 100%; DB: una iscrizione, una riga di progresso, 25.000 ms unici, completed. In questo primo test gli attestati erano disattivati.
- Secondo collaudo con attestati attivi e pubblicazione che congela certificate_enabled=true. Entrambi i contesti dello stesso discente 100%; My certificates mostra una scheda per quel corso per ciascuna sessione. Due download in parallelo: entrambi PDF validi, 1.563 byte e stesso SHA-256 `896a18f1fb99de82d96a2003fde1d269bdc377bb9403a9c7d1717581c68b909b`. DB: una iscrizione, una riga completed di 25.000 ms, un attestato e un documento ready, non due emissioni.
- Non sono stati verificati tutti i provider e la matrice di dispositivi e reti reali di AC-07/37/81.

## PERF-05 — frequenza e retry delle mutazioni
Tre cloni indipendenti con MP4 locale da 65 s. Configurazioni 15, 20, 30 s. Tempi dal Play delle sole richieste video.save, non grant o media:

| Cadenza nominale | Tempi degli invii (s) | Esito |
|---|---|---|
| 15 s | 16,210; 32,954; 48,676; 64,859; 65,856 | 5 × HTTP 200 |
| 20 s | 19,232; 39,188; 57,794; 65,009; 66,009 | 5 × HTTP 200 |
| 30 s | 28,669; 57,485; 65,020; 66,014 | 4 × HTTP 200 |

14 invii HTTP 200 complessivi, al massimo 30 eventi per batch, corpo massimo 4.778 byte; niente invio per ogni timeupdate. Gli ultimi invii ravvicinati coincidono con la fine del video.

**Mobile emulato, video HTML5 e rete interrotta.** Offline a circa 12 s; il player si ferma. Sequenza 1 e corpo identico (15 eventi, 2.452 byte) a 12,031 e 14,172 s: non consegnati; HTTP 200 al ripristino, 19,018 s. Dopo riapertura, ripresa a 12,016 s e DB covered_ms=resume_ms=12016, stato started; nessun doppio accredito osservato.

**Quiz desktop.** Tre risposte selezionate in rapida successione; un solo salvataggio aggregato di tre risposte a 21,129 s, HTTP 200. 25 s a risposte immutate senza nuovi quiz.save. Dopo la disconnessione, cambio della prima risposta e Salva: tentativi a 46,296 e 47,309 s non consegnati, HTTP 200 a 49,311 s dopo ripristino. Corpo e UUID identici. Ricaricata la pagina, tutte e tre le risposte attese correttamente selezionate. Non verificati in questa sessione scadenza, invio esplicito, revoca e altri provider. Non è un benchmark di capacità hosting.

## Residui e prossimi passi
- STU-05 / VID: completare i provider e le tracce effettive della matrice supportata.
- PRO-06 / PERF-05: integrare i riscontri su browser, provider e reti effettivi; non ripetere i casi già positivi del clone.
- Aggiornamento reale e ripristino: prova sul pannello di tst rinviata a richiesta di Luca.
- I riscontri notturni restano parziali e non cambiano la matrice.

## Ripresa del collaudo, 22 dicembre mattina
- ACL-DET-02: sul pacchetto ufficiale sopra indicato, in clone isolato, ciclo nativo di inserimento, sostituzione, rimozione e mascheramento di due marcatori sintetici di credenziale Stream; alla riapertura l'input password è vuoto. Due sessioni autore limitate con accesso nativo alle viste ma senza controllo credenziali; creazione di corso, modulo e lezione video bozza con riferimento sintetico, durata dichiarata 45 s, pubblicazione non concessa. Log e cache del clone non contengono i marcatori. Non effettuate chiamate a provider reali, nessuna credenziale vera utilizzata e AC-53 resta parziale.
- LES-02: su clone identico, salvataggi nativi con ruolo Manager, editor standard. Presentazione corso e lezione testuale applicano la policy comune dei collegamenti; la domanda e la spiegazione della banca domande conservano un parametro segnaposto che gli altri editor rimuovono. Difetto tracciato in [#2231](https://github.com/jeckodevelopment/jd_learn/issues/2231). Nessun traffico esterno o diffusione frontend osservati. Resta non eseguita l'accettazione integrale.
- Nessun cambiamento alla matrice, 178/234. Il controllo di accesso del browser cloud a tst non ha ottenuto una decisione nei tentativi della mattina; non è stato attribuito alcun guasto al sito.
