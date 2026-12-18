# Verbale Joomla 0.74.69-dev – Ricollocazione, Finder e sottotitoli Vimeo

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici su installazione di prova autorizzata. Pacchetto 0.74.69-dev, runtime `e14f43728cd7559d01b430628f6b2d3cbd8c4d1e`. Nessun cambio software o nuova accettazione piena.

## Ricollocazione con riepilogo superato

Categoria sorgente con il solo corso B, non pubblicato. In una seconda scheda spostato nella sorgente anche A, mentre la revisione aperta continuava a mostrarne uno. Il normale Reassign references ha prodotto 409: A e B sono rimasti nella sorgente. Un'anteprima fresca ne mostrava due; applicata a entrambi, la ricollocazione ha lasciato la sorgente vuota e i due corsi non pubblicati nella destinazione. In una prova separata, dalla baseline con il solo B, B è stato spostato fuori e A dentro: il conteggio è rimasto a uno ma l'elemento è cambiato. La revisione aperta è stata respinta ancora con 409 e nessun nuovo spostamento. L'errore autorizzato offre solo «Return to Dashboard», non la riapertura contestuale della verifica ([#1990](https://github.com/jeckodevelopment/jd_learn/issues/1990#issuecomment-7838146832)). Ripristinate le categorie iniziali. Nessuna eliminazione definitiva.

## Ciclo del corso senza il plugin Finder

Un corso sintetico, temporaneamente pubblico anche per l'accesso didattico, disponeva di una voce Finder. Dopo aver disabilitato soltanto JD Learn – Smart Search, Archive ha persistito lo stato Archived della V2 e rimosso la scheda pubblica e la voce Finder. Restore ha ripristinato Published e la scheda pubblica senza ricreare la voce Finder. Riattivare il plugin non l'ha creata immediatamente; il normale Index l'ha ricreata. Riportato l'accesso didattico a Registered, la voce è stata rimossa. Ripristinate separatamente ammissioni ed erogazione; cinque iscrizioni e stato dei discenti storici invariati. Nessuna evidenza su cache esterne o CDN.

## Sottotitoli Vimeo

Nel campione pubblico Vimeo 776515940, riprodotto nell'anteprima editoriale per la lezione facoltativa, la durata effettiva era 162,4 s e «Detect again» ha rilevato e salvato 162 s. English attivava il controllo CC del player e rendeva visibile il testo dei sottotitoli. Il valore sopravviveva alla ricarica e tornava dopo il passaggio a un secondo video senza selettore lingua. Pubblicata V3 per i futuri iscritti soltanto, con V1/V2 e risultati precedenti invariati.

Un discente sintetico iscritto alla V3 ha osservato Off → CC disattivato, English → CC attivato e testo effettivo durante Play (a 4,07 s); preferenza conservata al reload e nel ritorno dalla lezione senza selettore. Corso 0%, coerente con la lezione facoltativa; storico precedente invariato. Al termine ripristinati Off, SDK No, plugin Disabled e policy Blocked; utente QA bloccato. Riscontro Vimeo/Chrome, da leggere insieme a QA-07469-DEC18-VIMEO-PLAYBACK-RATE. Non copre altri provider/browser, storage negato o capacità generalizzate.
