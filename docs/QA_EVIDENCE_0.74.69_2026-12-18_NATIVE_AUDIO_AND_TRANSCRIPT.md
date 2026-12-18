# Verbale Joomla 0.74.69-dev – Audio, ripresa e trascrizione

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Audio privato e completamento manuale

Nella V5 del secondo corso, nuova lezione audio richiesta con trascrizione e MP3 sintetico privato della lezione, audio/mpeg, 224.487 B, Ready. Revisione: una lezione e un allegato aggiunti, iscrizioni precedenti preservate sulle quattro versioni esistenti. Ospite: titolo nel programma, nessun file/player. Nuovo discente soltanto Registered in E12 V5 a 0%.

Con consegna protetta PHP temporaneamente attiva, audio nativo della stessa origine da 28 s. Play→pausa a 18,319169 s; dopo reload, metadata pronti e posizione 18,319 s. Trascrizione espansa con Invio. Il naturale ended a 28 s lasciava corso 0% e lezione non completata. Il download nativo veniva confrontato identico byte per byte (SHA-256 `5731480c10fa1d5ba4a029eefa34ad761cc248857008570bdef8866b6f3326b1`). Solo Mark da tastiera portava la lezione a Completed e il corso al 25%.

Ripristinata la consegna PHP disabilitata: 25% conservato, nessun download, audio dichiarato indisponibile e trascrizione ancora presente. Logout e blocco del discente sintetico. Nessuna prova Range, proxy/CDN, lettore di schermo o esposizione pubblica del file; SCR-06 già accettata, nessuna variazione.

## Editor accessibile della trascrizione

Nell'editor amministrativo, Toggle Editor sulla trascrizione audio rendeva la textarea visibile e compilabile; il controllo aveva comunque aria-hidden=true e la textbox risultava senza nome nello snapshot accessibile. Come confronto, il campo visibile Content or introduction non aveva aria-hidden. Ripetuto prima e dopo Save; nel frontend la trascrizione pubblicata continuava ad aprirsi con tastiera. Difetto amministrativo [#2016](https://github.com/jeckodevelopment/jd_learn/issues/2016), non una verifica con lettore di schermo o una modifica alle autorizzazioni.

## Ricollocazione reale prima di rimuovere una categoria vuota

Solo il secondo corso sintetico è stato spostato temporaneamente nella categoria di prova B. Il pulsante «Save» della selezione apriva ancora soltanto l'anteprima: 1 Courses, 0 sottocategorie e zero altri riferimenti. Scelta la destinazione originale e usata l'azione distinta Reassign references: «Direct category references reassigned», sorgente a zero. La lista categorie confermava due corsi pubblicati nell'originale e nessun elemento in B. Cestino e successiva conferma Delete limitati a B, «Category deleted» e filtro vuoto. Il secondo corso ha conservato H1, percorso URL, V5 e cinque iscrizioni, tra cui E12 25%, E8 100%, E11 Cancelled. Controllo positivo LIFE-02, non una correzione dell'etichetta [#2003](https://github.com/jeckodevelopment/jd_learn/issues/2003) o prova multicontext/concorrenza.

## Regola e flag di anteprima pubblica

Nella V6 in bozza del corso sintetico, regola Public lesson previews No e flag Yes della sola lezione testuale. Il preflight proponeva entrambe le correzioni consentite; la normale review con Publish update rifiutava con lo stesso messaggio e conservava V6 Draft, mentre la scheda V5 ospite non offriva anteprima. Togliendo il flag spariva il blocco; provata poi la combinazione regola Yes e flag Yes e pubblicata V6 soltanto per la prova.

Da ospite, Open preview con tastiera mostrava H1 e testo sintetico, senza controlli di progresso o file audio/quiz; il registro restava di cinque iscrizioni, nessuna nuova V6. Pubblicata V7 con regola e flag No: scheda promozionale e programma restavano, il link Open preview era scomparso e il precedente indirizzo pubblico legittimamente visitato rispondeva 404. Cinque assegnazioni storiche conservate, nessuna nuova. Nessun bug segnalato o modifica produzione.

## Audio nella finestra didattica chiusa

Stessa iscrizione E12 V5 al 25%, lezione audio già completata. Con consegna PHP temporaneamente attiva e finestra didattica scaduta, la lezione di testo non completata era leggibile con messaggio esplicito, senza Mark. Nell'audio storico, stesso file e trascrizione; Play reale circa 6 s, pausa e reload nel periodo chiuso riportavano la posizione iniziale zero, con Completed e 25% invariati. Tolta solo la scadenza, Mark tornava sulla lezione incompleta. Consegna PHP ripristinata No, logout e blocco del discente, senza nuovo credito. Nessuna prova di eventi costruiti, CMP/provider esterni o mobile.
