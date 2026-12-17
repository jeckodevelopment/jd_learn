# Collaudo Joomla 9K — progressi, autoiscrizione e materiali versionati

17 dicembre 2026 UTC. Istanza usa e getta, Joomla 6.2.2, Atum/Cassiopeia en-GB, JD Learn 0.74.69-dev ([artefatto #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`). Corso sintetico #1, categoria #9 e voci menu #114 (catalogo) e #115 (login). Riscontri puntuali, non accettazioni complete. Nessuna prova del core Joomla, del feed stabile, dell'invio/accodamento email, di SMTP o di provider esterni.

## Completamento della stessa lezione in due schede

1. Pubblicare V1 con due lezioni testuali obbligatorie e autoiscrizione. Aprire l'aula in due schede dello stesso browser con lo stesso account sintetico Registered (#251).
2. Usare il normale comando di completamento sulla prima lezione da entrambe le schede. Entrambe le operazioni riescono; le due schede mostrano 50%.
3. Terminare anche la seconda lezione e verificare entrambe le schede e il registro: 100%, una sola iscrizione #1 a V1 con un'unica data/ora di completamento osservata (20:57:54 UTC).

Riscontro PRO-06/HTTP-04 limitato a due schede nella stessa sessione e ai comandi normali per lezioni testuali. Non prova richieste simultanee controllate, dispositivi distinti, video, quiz o tutte le condizioni di retry.

## Anteprima pubblica del PDF limitata alla versione pubblicata

1. Nella bozza V2 caricare il PDF sintetico #1 di 1388 byte con titolo, descrizione e flag anteprima pubblica. Il PDF risulta `application/pdf`, `Ready`. Attivare temporaneamente la consegna PHP. Prima della pubblicazione, il materiale non compare né all'ospite né al discente V1.
2. Confermare esplicitamente **Publish update** per V2. L'ospite vede e scarica il PDF marcato come anteprima pubblica dalla scheda corso. Contenuto identico alla sorgente (SHA-256 `f10b433d7aa2000b2a7fc303e910fd62ea4db5c2ff891e0a72f424c791a44ddd`).

Riscontro MAT-02/SIC-02/HTTP-04: pubblicazione e accesso osservati per questo PDF via PHP, senza estendere l'esito ad altri tipi, storage, scanner o percorsi di consegna.

## Autoiscrizione da due schede dopo la pubblicazione V2

1. Con V2 pubblicata, aprire la scheda corso in due schede con un secondo account sintetico Registered (#252) e usare il normale pulsante **Enroll and start** da entrambe.
2. Entrambe arrivano in aula. Nel registro c'è una sola nuova iscrizione (#2, V2, 0%); l'iscrizione #1 resta su V1 al 100%, con completamento invariato.
3. Il logout dal modulo nativo in aula riporta alla stessa pagina pubblica del corso, dove l'ospite vede l'accesso, non una pagina 401/403.

Riscontro PRO-06/HTTP-04: un solo record risultato dai due avvii osservati; non prova tutte le modalità d'iscrizione o un carico concorrente controllato.

## Revoca dell'anteprima e accesso privato in V3

1. Nella bozza V3, la copia del PDF ha ID distinto #2, stessi byte e descrizione. Impostare il flag di anteprima a No e l'ordine a 7; le modifiche persistono. Fino alla pubblicazione di V3, resta visibile la precedente anteprima V2.
2. Confermare la pubblicazione di V3. L'anteprima sparisce per l'ospite; il precedente collegamento pubblico, aperto come ospite, restituisce 404 (`Resource not found…`) senza servire il PDF. L'aula storica di V2 non mostra l'elemento di sola anteprima.
3. Un terzo discente sintetico si iscrive a V3 (#3), apre con **Enter** il pannello dei materiali del corso e scarica il file privato; SHA-256 identico alla sorgente. Il registro conserva esattamente #1 V1 al 100%, #2 V2 allo 0% e #3 V3 allo 0%.

Riscontro MAT-02/SIC-02/HTTP-04: cambio esplicito di pubblicabilità, accesso privato e conservazione delle coorti osservati; non è accettazione integrale dei tre requisiti.

## Dimensione del PDF mostrata all'ospite

Nell'anteprima pubblica V2, il PDF da 1388 byte era mostrato come `0.00 MiB`. Il download riusciva e il contenuto era integro; il difetto riguarda la presentazione della dimensione. [Issue #1917](https://github.com/jeckodevelopment/jd_learn/issues/1917) registrata, nessuna correzione in questo verbale.
