# Verbale supplementare: programma, lingue e accessi nativi

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo dati sintetici, Send Mail e tutte le 15 opzioni operative JD Learn su No; nessuna prova di invio o accodamento.

## Copia e riordino del programma

**AUT-01, CORE-20, SCR-13 (parziale).** In V3 bozza, copiata una lezione facoltativa in un altro modulo (#5); duplicando il modulo, la copia della lezione ha un nuovo ID (#6). Il comando **Move up** attivato con Invio persiste dopo la riapertura: modulo principale, copia, secondo modulo. Il blocco dovuto a un modulo vuoto scompare dopo lo spostamento di una lezione valida. La revisione e pubblicazione nativa di V3 conferma il mantenimento delle iscrizioni V1/V2; il nuovo iscritto a V3 parte da zero. Non provati editor senza JavaScript, matrice dei ruoli o tutte le condizioni di salvataggio.

## Livello didattico e rotte SEF

**CORE-03 (parziale).** Applicato un livello di visualizzazione Joomla temporaneo solo alla fruizione, lasciando Public la visibilità del catalogo. Rimosso Registered dal livello, senza cambiare gruppo o sessione del discente: catalogo e scheda restano visibili, My learning conserva Completed e 100% ma non offre Review; lo stesso URL noto di Review restituisce 403. Ripristinato Registered nel livello, Review torna accessibile con V1 e 100% senza nuovo login. Riscontro ripetuto con SEF disattivato; SEF e livelli iniziali ripristinati. Nessun proxy/CDN esercitato.

## Campi bilingui e delega docente

**CORE-10 / AC-65/122/123; CORE-04 (parziale).** Con lingua contenuti italiana e filtro nativo Joomla, due voci catalogo IT/EN. Il campo corso EN/Registered appare al discente solo in inglese; il campo corso IT/Public appare in italiano anche all’ospite. In inglese l’ospite non vede nessuno dei due. Per la lezione, il campo passato a EN/Registered prima della pubblicazione V3 appare in inglese, non in italiano, allo stesso discente V3 a 0%. Lo storico V1 conserva invece il campo A e 100% in entrambe le lingue, perché lingua e accesso della definizione originale sono congelati nello snapshot.

Sul profilo docente pubblico, IT/Public è visibile al discente e all’ospite in italiano; EN/Registered solo al discente autenticato in inglese. In inglese l’ospite non vede alcun campo; l’indirizzo privato dell’account collegato non compare. Spubblicando il campo IT scompaiono valore ed etichetta, non il profilo.

Alla segreteria sintetica sono concessi temporaneamente **Access Administration Interface** e **Manage teachers** sul solo componente. Il collegamento ordinario **Teachers** apre il profilo #1; il salvataggio della biografia è visibile nel frontend, ma il campo EN è disabilitato. Concesso **Edit Custom Field Value** al solo campo EN: il valore di prova viene salvato e persiste alla riapertura, con account collegato invariato. Ripristinato il valore precedente, il permesso del campo e le due deleghe del componente su **Inherited**; dopo nuovo login e prima di rimuovere le due deleghe, il campo era nuovamente disabilitato. Nessun POST costruito a mano, nessuna copertura della matrice completa di ruoli o tipi di campo.

## Preferenze: titolo e consenso iniziale

**UI-16 (parziale).** La voce Joomla Registered apre la pagina con **Browser Page Title** e H1 distinti. Il consenso facoltativo parte deselezionato e separato dai messaggi operativi. Non usato **Request subscription** perché prevede conferma via email. Non attestati conferma, salvataggio positivo o persistenza.

## Opzioni omonime nel prerequisito del quiz

**SCR-13, osservazione di usabilità.** In **Add quiz → Lesson prerequisites**, due lezioni distinte, ID 7 e 8, appartenenti a moduli diversi, sono mostrate con la stessa etichetta. [#1881](https://github.com/jeckodevelopment/jd_learn/issues/1881) aperta per la leggibilità del selettore; nessun malfunzionamento backend attestato.

Nessuna nuova accettazione: totale invariato, 120/234.

## Quiz a tempo e due schede

**QUI-02, EDGE-08, SCR-07: riscontro supplementare.** In V4, con 60 secondi, l’allievo seleziona la risposta corretta e attende **Answers saved**. Alla scadenza naturale il frontend mostra **Passed: 1/1** e **Time expired**; il risultato sopravvive alla ricarica. In amministrazione: **#1 Expired 1/1 Yes**.

Sul secondo tentativo, in due schede ordinarie, la prima salva la risposta corretta; dalla scheda rimasta indietro compare **The attempt changed in another tab. Reload before continuing.** Ricaricata, mostra la risposta corretta salvata. Dalla revisione aggiornata l’allievo sceglie una risposta diversa, errata, e consegna: **Not passed: 0/1**; amministrazione **#2 Submitted 0/1 Yes**, miglior punteggio ancora 1/1. Nessuna prova offline, con altro dispositivo o con cron.

## Sostituzione di un materiale nella bozza

**MAT-02: riscontro supplementare.** Nella bozza V5, TXT innocuo di 54 byte: **ready · Private material · ID 1 · Course materials**. Con **Replace file**, TXT innocuo di 56 byte: stesso ID e descrizione, una sola riga. Con consegna disattivata non esercitato il download; nessuna attestazione sullo scanner. La V4 pubblicata resta invariata. In entrambi i selettori dei materiali le lezioni omonime mostrano etichette indistinguibili; riscontro aggiunto al perimetro di #1881, non un errore di persistenza.
