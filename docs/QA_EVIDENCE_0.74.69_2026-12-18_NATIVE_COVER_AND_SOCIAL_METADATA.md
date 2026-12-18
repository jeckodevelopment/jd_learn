# Verbale Joomla 0.74.69-dev – Copertina e metadati social

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Copertina locale, testo alternativo e metadati

Nel Media Manager caricato un PNG sintetico 640×360. La conferma del selettore ha lasciato vuoto il percorso sia in JD Learn sia nel controllo separato di un nuovo articolo Joomla, annullato senza salvare. Nessuna attribuzione del comportamento a un bug JD Learn. Compilato il normale campo modificabile con il percorso locale effettivo: Save senza alt rifiutato, percorso conservato. Alt descrittivo accettato: immagine effettiva nella scheda con larghezza naturale 640 e alt esatto. Decorative Yes conservava l'attributo alt come stringa vuota.

Con accesso didattico Public, il documento conteneva og:title, og:type, og:url, og:image assoluta e canonical; con Registered, la scheda promozionale rispondeva ancora ma noindex,nofollow e senza social/canonical. Ripristinati Registered, copertina/alt vuoti e Decorative No; immagine e og:image assenti. Eliminato dal Media Manager soltanto il PNG di prova ormai non referenziato. Nessuna prova sulla cache delle anteprime esterne o CDN.

## Versione della domanda già assegnata e scelta esplicita

Una domanda sintetica Published e In use, V1. La modifica del solo testo ha creato V2 mantenendo lo stesso ID. Il quiz copiato nella V10 in bozza selezionava ancora V1 e offriva V2 come alternativa esplicita. Selezionata V2: l'estrazione di 3 con pool di 2 è stata respinta nel form conservando la scelta; correggere a 2 ha salvato. Revisione V9→V10: un quiz modificato e assegnazione V9 conservata. Dopo pubblicazione, il discente già assegnato E14 V9 leggeva solo il testo vecchio e ha effettivamente inviato 1/2 non superato, corso ancora 20%. Un nuovo discente assegnato E15 V10 leggeva il testo V2 e ha inviato Passed 2/2, corso 20%; la sua E13 V8 a 0% era separata e la E11 V4 Cancelled immutata. Logout e blocco dei due sintetici; fornitori esterni Blocked e Vimeo Disabled. Nessuna nuova promozione QUI-02, già accettata.

Sullo stesso form, Toggle Editor del campo Question text riproduceva il controllo visibile con aria-hidden e nome assente nello snapshot; i campi ordinari delle opzioni non lo mostravano. La nuova versione veniva comunque salvata. Riscontro supplementare [#2016](https://github.com/jeckodevelopment/jd_learn/issues/2016#issuecomment-7844134641), non prova con lettore di schermo.

## Compositore: destinatari e nuova anteprima senza invio

Nel compositore amministrativo del corso sintetico, solo tre destinatari idonei; esclusi bloccati e annullati. Anteprima di un destinatario risolveva COURSE_TITLE e mostrava il campione, nessuna conferma. Per il docente collegato e assegnato solo al secondo corso, l'associazione da sola non mostrava Message learners. Con la stessa autorizzazione temporanea Manage enrolments sui due asset, senza accesso backend, il docente vedeva compositore e tre candidati solo nel corso assegnato.

Dopo prima anteprima, bloccato l'account sintetico del destinatario selezionato. L'ordinario Preview again ha segnalato «The active recipient list changed… Nothing was queued», conservato oggetto e corpo, escluso il destinatario e lasciato nessun preselezionato. Selezionato un nuovo destinatario, nuova anteprima. Le 19 righe sintetiche già esistenti della coda erano invariate e mascherate, zero course.message e zero tentativi di invio. Non usati Queue, Send test o servizio SMTP. Ripristinati account e permessi; rimossa l'assegnazione temporanea, l'azione è scomparsa anche nella stessa sessione. Ricollaudo limitato di [#1866](https://github.com/jeckodevelopment/jd_learn/issues/1866), non una verifica di consegna o accettazione piena MAIL.
