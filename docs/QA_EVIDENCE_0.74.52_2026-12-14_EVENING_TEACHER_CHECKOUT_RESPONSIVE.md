# Due editor effettivi sul profilo docente · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo profilo e account sintetici, amministratore e frontend con identità distinte.

- Sul laboratorio, creato un gruppo temporaneo figlio di Registered, assegnato al solo account collegato al docente. Concesso soltanto Edit Own nel componente per quel gruppo. Il docente sul frontend vede Edit profile.
- Aperto il profilo nel backend con l'amministratore, senza modifiche. Sul frontend il titolare prova Edit profile: Joomla mostra il fallimento del checkout ma apre il form con campi modificabili e Save abilitato. Una modifica sintetica della biografia, provata una volta, viene rifiutata con un diniego generico; ricaricato il profilo, resta la biografia originale. Rilievo UX [#1661](https://github.com/jeckodevelopment/jd_learn/issues/1661). Il blocco effettivo contro la sovrascrittura è verificato.
- Con Cancel nel backend, il titolare riapre senza errore, modifica e salva la biografia di prova (messaggio Teacher profile saved. e nuovo testo visibile), poi ripristina la biografia originale con un altro salvataggio verificato.
- Ripristinato Edit Own a Inherited, confermato che Edit profile non appare più al titolare. Rimosso il gruppo aggiuntivo dallo stesso account (Registered resta) ed eliminato solo il gruppo di prova ormai vuoto. Nessuna modifica ad account o permessi estranei.
- Evidenza parziale CORE-16, integrativa UI-24. Non verificato il restore di revisioni con record in checkout, né il blocco concorrente per tutti i tipi di entità e ruoli.

---

# Quattro viste Joomla in viewport stretto · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev, Cassiopeia en-GB, dati sintetici.

- Wrapper Joomla di sola prova, accesso Registered, larghezza effettiva del frame 390 px. Lo spazio utile misurato nel documento è 375 px (scrollbar verticale), corpo e scrollWidth 375 px, contenitore main 343 px. Nessun overflow orizzontale nelle quattro viste ispezionate.
- Catalogo: tre schede sintetiche con stesso allineamento orizzontale (una colonna) e titolo visibile. Enter sul titolo apre la scheda corso nello stesso frame, con titolo H1, programma e azione di iscrizione.
- My courses: due schede, una al 50% con Resume e una completata al 100% con indicazione esplicita che la finestra dell'aula è terminata, senza CTA Review. Da tastiera Resume apre l'aula accessibile del primo corso.
- Aula: progresso 50%, lezione documento, navigazione ed extra materiali leggibili. Enter su Show curriculum porta aria-expanded da false a true, espone i due collegamenti di lezione e non aumenta scrollWidth. Nessuna azione di completamento eseguita durante la prova di layout.
- Wrapper non pubblicato dopo la prova; sparisce dal menu senza toccare quello del catalogo. Non verificati dispositivi fisici, zoom, lettori di schermo, contrasti, template alternativi, altre viste o lingua italiana. UI-27 parziale, supplemento STU-02/UI-11.

## Quinta vista: tentativo e risultato quiz

- Copia separata del corso quiz sintetico, con notifica disattivata in tutti 15 campi, finestra della sola lezione quiz rimessa aperta e timer a 180 secondi. Il discente ha completato il prerequisito da tastiera, aperto Open quiz, avviato il primo tentativo. Timer e scadenza UTC esposti insieme, domande e pulsanti nel frame.
- Da tastiera scelte e salvate due risposte, conferma «Answers saved.» visibile. Submit attempt con la normale conferma del browser restituisce «Passed: 2/2». Tentativo e risultato hanno entrambi clientWidth/scrollWidth 375 px (frame 390, main 343), senza overflow orizzontale.
- Ripristinata la condizione del laboratorio: copia del corso e voce Wrapper non pubblicate; non compaiono nel catalogo/menu. Non testati contrasto, zoom, altri template, lettori di schermo o condizioni di errore nel quiz.
