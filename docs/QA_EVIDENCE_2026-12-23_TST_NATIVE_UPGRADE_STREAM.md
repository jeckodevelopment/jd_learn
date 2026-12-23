# Collaudo hosted 23 dicembre — aggiornamento nativo e Stream (.81)

**Ambiente:** clone autorizzato tst, Joomla 6.2.2, JD Learn 0.74.78-dev → 0.74.81-dev, package CI [artefatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51153438754/artifacts/17586659312), sorgente `d35c60c44af275e11d01d3ecbfffa31fca547cc0`, SHA-256 dello ZIP installabile `c1e5c75428ab9932fba7e475ad4e3116e95de065c8e203d49b770c794a82e9b9`.

## Upgrade nativo sul sito di prova (AC-14/76/93/117)
- Prima dell'installazione: backend Joomla raggiunto e 13 estensioni JD Learn alla .78; 9 corsi sintetici, 8 righe attestati, 38 righe outbox e registri dei corsi #3, #5, #6, #7, #8 (2+1+4+2+1 iscrizioni).
- Installazione del pacchetto esatto via form upload del gestore estensioni Joomla: HTTP 200, messaggio nativo «Installation of the package was successful.». Tutte le 13 estensioni risultano alla .81.
- Confronto delle righe restituite dai modelli nativi prima/dopo: nove corsi, dieci iscrizioni con progressi e timestamp, otto attestati, 38 righe outbox e sette opzioni (policy video, intervallo salvataggio, limite video, modalità consegna, limite materiali, consegna materiali e abilitazione attestati) identici. Nessuna spedizione mail, nessuna modifica dei parametri o dei contenuti.
- Un HTTP 503 temporaneo ha interrotto la prima lettura del registro dopo l'upgrade; la verifica completa in una nuova sessione ha restituito tutte le righe identiche. Non attribuito a un difetto JD Learn. Questa prova non attesta byte dei PDF o uno snapshot completo del DB.
- Non è stato alterato il feed stabile. L'upgrade è avvenuto tramite ZIP, non via feed HTTPS di staging. Ripristino coordinato DB/file/configurazione sul target non eseguito. CORE-22, REL-02, REL-03 e SECDEV-08 restano parziali; #1575 resta aperta.

## Anteprima editoriale Stream con account reale (AC-28/29)
- Dopo l'upgrade, il corso sintetico #7, versione #8, lezione #8 offre l'anteprima nativa; il POST JSON `coursepreview.playback` autorizzato restituisce HTTP 200, `Cache-Control: private, no-store`. Le quattro chiavi delle opzioni sono `domain`, `token`, `autoplay`, `renew_after_seconds`; il grant temporaneo riportava 898 s residui e non autorizzava il download. Nessun campo di credenziale API/cloud o chiave di firma restituito nel payload. Non si conservano token, identificatori remoti o URL firmati.
- Due POST autenticati con relazione corso-versione-lezione incoerente e con lezione mancante: HTTP 404 in entrambi i casi, `private, no-store`, solo codice e request ID; nessun descriptor. Non sono state modificate lezioni, impostazioni Cloudflare, token o registri didattici.
- La richiesta diretta del manifest HLS dal computer di test non ha ottenuto una risposta (timeout del tunnel di rete prima degli header). Il server Joomla aveva già rilasciato il grant reale; il timeout non dimostra un errore Cloudflare o JD Learn. Non si attribuiscono decodifica, playback, download negato effettivo, scansione dei log o revoca/buffer da questo giro. VID-04 resta parziale.
- Il sito ha scanner materiali disattivato; nessun collaudo di scanner reale o carico effettuato.

Nessuna nuova accettazione integrale; **194/234** invariati. Nessuna modifica runtime o test CI.
