# Verbale Joomla 0.74.69-dev – Ripristino dell'erogazione e percorso

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Pubblicazione distinta da erogazione e ammissioni

Dopo Restore e Approve and publish, il corso era nuovamente Published V6, ma né erogazione né ammissioni erano riaperte automaticamente. Eseguite le due operazioni native distinte e verificate le corrispondenti righe di storico. Il discente ha recuperato Resume della propria V5 al 50%, senza una nuova iscrizione. Prova circoscritta alla separazione dei tre stati.

## Percorso con due edizioni già assegnate

Nuovo percorso sintetico con categoria e voce Joomla pubblica, composto da due corsi in ordine #2→#1. Quando il secondo corso non era fruibile, il percorso del discente mostrava 0%; dopo la sola riattivazione dell'erogazione del corso, l'aggregato era 25%, media di 0% E9 V2 e 50% E6 V5. Entrambi i Resume attivati da tastiera aprivano l'aula e la versione corrette con percentuali conservate; link dalla prima tappa alla scheda con H1 corretto. Nessuna iscrizione automatica. Da ospite due tappe e link canonico senza percentuali o Resume; autenticato meta robots noindex,nofollow.

Archive rev2 rimuoveva il percorso dalla lista e la pagina legittimamente già visitata restituiva 404; Publish rev3 ripristinava la pagina. Trash dalla toolbar rev4 produceva lo stesso 404; Restore → Unpublished rev5, poi Publish rev6 riportava la stessa pagina con entrambe le tappe. Nuovo controllo dello stesso discente: 25%, due edizioni e valori precedenti immutati. Nessun test di upgrade, Finder, CSRF, CDN o copertura integrale; nessuna richiesta costruita a mano.

## Plugin Vimeo disabilitato dopo un completamento

Discente già iscritto a E6 V5, video Vimeo da 162,4 s, lezione Completed e corso 50%. Con SDK Yes, plugin Enabled e policy Show player, un solo iframe e Play reale fino a circa 4,8 s. Disabilitato solo il plugin, senza cambiare policy: reload con zero iframe e senza azione implicita di completamento, storico lezione Completed e corso 50%. Riabilitando il plugin, l'iframe tornava e Play avanzava a circa 5,2 s, sempre 50%. Non si misura la ripresa della posizione al secondo e non si estende agli altri provider. SDK No, plugin Disabled e policy Blocked ripristinati.

## YouTube: metadati reali e alternativa senza credito video

Nel secondo corso V3, nuova lezione con il campione pubblico della [documentazione ufficiale IFrame API](https://developers.google.com/youtube/iframe_api_reference) (M7lc1UVf-VE), SDK e Show temporaneamente attivi. Detect again a lezione salvata rilevava 1.344 s e Save & Close conservava il valore. Preflight positivo; revisione mostrava una lezione aggiunta e una iscrizione per V1 e V2 conservata.

Nuovo discente V3 E10 a 0%: player in aula presente ma a 0:00, readiness 0 all'avvio, con Retry. Il controllo indipendente sulla pagina pubblica dello stesso campione nel browser era anch'esso fermo a 0:00 nonostante i 1.344 s disponibili. Non si conclude che sia un guasto di JD Learn né che la riproduzione funzioni. L'alternativa testuale era raggiungibile: Mark da tastiera ha portato il corso al 50% lasciando il video In progress, senza credito video implicito. Contesti V1/E8 100%, V2/E9 0%, V3/E10 50%. Ripristinati SDK No, plugin Disabled e policy Blocked: nessun iframe, 50% e alternativa ancora disponibili. Nessuna issue nuova o accettazione piena.
