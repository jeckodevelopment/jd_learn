# Collaudo Joomla: separazione autore/provider e disponibilità del corso

16 dicembre 2026, 13:58–14:06 UTC. Joomla 6.2.2, Atum/Cassiopeia, JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Tutti i dati e i riferimenti di prova sono sintetici.

## Autore e provider

Plugin Stream disattivato. Nel form nativo, un riferimento fittizio di formato non supportato è rifiutato con messaggio contestuale e non riproposto dopo il ritorno; sostituito temporaneamente con un riferimento ambientale ben formato, deliberatamente inesistente e senza alcuna chiave o token reale. Il riferimento persistito è presente nella configurazione autorizzata, non nella diagnostica.

Un autore Manager/Registered con la sola delega temporanea pertinente per aprire JD Learn vede dashboard e diagnostica; non vede **Options** né **Video plugins**, e il riferimento fittizio non è mostrato nelle due viste. Nel suo editor crea bozza, modulo e lezione video facoltativa con il riferimento pubblico del [video dimostrativo di Vimeo](https://vimeo.com/76979871); il selettore mostra Vimeo attivato temporaneamente ma non Stream, nessun campo credenziali, e salva correttamente. **Editorial preview**, con policy video bloccata, presenta la lezione senza iframe e senza dati di configurazione. Il campione di 18 eventi del log azioni Joomla filtrato sul solo autore non mostra il riferimento; non sono stati verificati log di trasporto, cache o rotazione di un segreto reale. Rimossi riferimento fittizio, attivazione Vimeo e delega temporanea; provider disattivati e coda vuota.

Con lo stesso autore, nel proprio corso già pubblicato, **Save and open curriculum** è offerto ma il salvataggio ritorna con l'avviso che non è stato possibile preparare il programma. Nel programma pubblicato non compare **Edit curriculum** e non è disponibile una transizione; una bozza nuova rimane invece modificabile. Tracciato [#1796](https://github.com/jeckodevelopment/jd_learn/issues/1796) senza dedurre che serva assegnare privilegi di pubblicazione.

## Iscrizioni ed erogazione: operazioni distinte

Su un corso pubblicato con due iscrizioni attive, **Course availability → Close admissions** mostra il conteggio impattato. Senza conferma il browser lascia il focus sul checkbox obbligatorio e non applica la modifica. Con conferma e motivo sintetico, un iscritto vede ancora **Resume**; un terzo discente non iscritto legge **New admissions are closed for this course** e non trova **Request enrollment**. **Open admissions** ripristina il comando senza inviare una richiesta.

Separatamente, **Suspend course** sospende l'erogazione senza chiudere le iscrizioni: il terzo utente vede ancora **Request enrollment**, mentre l'iscritto vede il corso in **My courses** con progresso 0% conservato e senza azione di ripresa. Con **Resume course** torna **Resume**; l'aula riapre nella stessa V2 e mantiene titolo e campo della lezione. Quattro transizioni, motivo e cronologia verificati. Ripristinate entrambe le condizioni originarie. Nessuna notifica inviata o accodata; nessuna prova di un tentativo quiz in corso o di ogni combinazione di accesso.
