# Verbale Joomla 0.74.69-dev – Profili, ricollocazione e intervalli Vimeo

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici su installazione di prova autorizzata. Pacchetto 0.74.69-dev, runtime `e14f43728cd7559d01b430628f6b2d3cbd8c4d1e`. Nessuna modifica runtime o accettazione piena.

## Campo del profilo docente

Sul profilo pubblico di un docente sintetico, un nuovo campo Joomla Text nel contesto Teacher era invisibile a guest con Access Registered. Cambiando solo Access a Public, comparivano etichetta e valore. L'impostazione nativa «Do not automatically display» risultava salvata e riapribile, ma il profilo pubblico continuava a visualizzare entrambi. La rimozione dalla pubblicazione li ha fatti sparire; accesso ripristinato a Registered. Il problema riguarda la visualizzazione automatica, non il filtro di accesso ([#1995](https://github.com/jeckodevelopment/jd_learn/issues/1995)).

## Profilo Joomla del discente

Da una voce Registered di tipo Edit User Profile, il discente sintetico ha salvato una modifica del solo Name e ha visto il nuovo saluto. I due corsi e le azioni Resume/Review, i progressi 0%/100% e l'unico certificato proprio con Download PDF sono rimasti invariati. Non rigenerato il PDF. Nome ripristinato dall'editor nativo, accesso terminato, voce non visibile come ospite e ritirata; utente bloccato. Non esercitati recupero, MFA, IdP o posta.

## Ricollocazione e conflitto di alias

Due corsi non pubblicati e una collisione con un alias già nella categoria di destinazione. Applicando il normale flusso di ricollocazione Joomla ha mostrato una pagina di errore generica. Un elenco ricaricato indipendentemente confermava che entrambi i corsi erano ancora nella categoria sorgente e il corso di destinazione invariato. Ripristinati gli alias e le categorie delle fixture; nessuna eliminazione. [#1993](https://github.com/jeckodevelopment/jd_learn/issues/1993#issuecomment-7838571138).

## Vimeo: intervalli distinti

Nuova iscrizione V3 di un discente sintetico, lezione obbligatoria di 596,458 s, soglia 5% (circa 29,8 s). Prima scheda Chrome: Play da zero a circa 19,61 s, pausa, corso 0%. Seconda scheda dello stesso account e login: posizione salvata circa 19 s, slider nativo fino a circa 79,6 s senza credito. Dopo un reload ordinario il Play ha percorso 79,625–97,155 s. Ciascun tratto guardato era sotto soglia, ma insieme circa 37,14 s unici: corso e lezione completati al 100%. Reload della prima scheda conferma 100% e backend una sola iscrizione V3 Completed 100%. Nessuna prova di sessioni o dispositivi indipendenti né MP4 privato. Utente bloccato e policy Blocked, SDK No e plugin Disabled ripristinati.

## Logout con destinazione esplicita

Solo durante la prova impostata la Logout Redirection Page nativa sul catalogo pubblico di test. Da My Courses, My Certificates e Preferences, con tre login distinti dello stesso discente sintetico, logout diretto a quella esatta voce pubblica e visualizzazione come ospite, senza 401. Impostazione riportata vuota e riaperta per verifica. È un workaround della configurazione, non un esito positivo con l'impostazione predefinita vuota ([#1986](https://github.com/jeckodevelopment/jd_learn/issues/1986#issuecomment-7837643928)).

## Guida docente D1

Profilo docente sintetico pubblicato, account Joomla collegato e solo Edit Own temporaneamente consentito. Seguendo la guida docente inglese e l'accesso nativo, l'utente ha modificato la sola biografia testuale: «Teacher profile saved» e testo aggiornato. Vedeva l'altro docente pubblico ma non il relativo Edit profile; da ospite il testo salvato era ancora visibile, senza azione di modifica. Ripristinato Edit Own a Inherited, utente bloccato, profilo sintetico ritirato e verificato assente dalla directory mentre l'originale restava presente. Non è DOC-P5 con utenti indipendenti né un'accettazione DOC-03.

## Policy video legacy e provider non disponibile

Su un'iscrizione V3 sintetica allo 0% e una lezione Vimeo obbligatoria, la policy Blocked indicava il blocco esplicito, senza accredito. «Explicit load (legacy; external videos blocked)» risultava salvata nell'amministrazione, ma in aula restava correttamente il messaggio di blocco, senza azione Load, iframe o accredito. Poi Show player con plugin Vimeo ancora Disabled è passato da «Opening video…» a «The video is unavailable. Reload the lesson to try again.»: nessun iframe/video, nessun Mark, corso ancora 0%. Ripristinata la policy Blocked e verificato di nuovo il messaggio iniziale; logout da catalogo pubblico e utente bloccato. Non è un test CMP, di un guasto reale del fornitore o una rimozione della funzione.
