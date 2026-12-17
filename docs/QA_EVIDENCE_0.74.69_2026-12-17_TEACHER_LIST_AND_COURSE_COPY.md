# Verbale supplementare: elenco Docenti, riordino e copie di corso

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo account e contenuti di collaudo; posta disattivata.

## Elenco Docenti e operatore delegato

**AUT-01 / SCR-13, AC-130; CORE-04 (supplementare).** Sette righe sintetiche, **Title** discendente, limite cinque: pagine 5+2 senza duplicati. Ricerca `lIsTa` restituisce sei righe e torna a pagina 1; ricerca combinata con **Published** e **Registered** trova solo Bravo. **Clear** ripristina sette righe. Conteggio/collegamento dei corsi associati del docente #1 apre **Courses** filtrato sul docente e mostra l’unico corso atteso.

Un operatore nel gruppo figlio di Manager, con **Access Administration Interface** e **Manage teachers** concessi temporaneamente sul componente e altre azioni ereditate, apre elenco, modifica e filtri e segue lo stesso collegamento al corso. Non compare un collegamento **Course enrolments**. **Publish** di Charlie porta a revisione 2, **Unpublish** a revisione 3. Ripristinate entrambe le deleghe a **Inherited**. Nessuna prova del ruolo inferiore o di due autori distinti.

## Apertura del programma e riordino con mouse

**AUT-01 / CORE-20 / SCR-13, AC-126/127 (supplementare).** Il sottomenu nativo **Save and open curriculum** apre la bozza V6 del corso #1. Con trascinamento reale via mouse si ottiene Quiz/Text/Video anche dopo ricarica; trascinando indietro si ripristina Text/Quiz/Video. Modificata solo V6 bozza, V5 intatta. Prova separata dal riordino senza script e con tastiera.

## Copie indipendenti di corso e tentativi

**AUT-01 / AC-96 (supplementare).** **Duplicate course** su V5 crea il corso #2 isolato, bozza V1 non pubblicata, con tre moduli, cinque lezioni, docente/categoria e due righe di metadati dei materiali. Nessuna iscrizione nella copia a filtri rimossi; le sei iscrizioni originali restano, comprese quelle al 100% e 33%.

Il corso sorgente V4, con iscrizione #4 e tre tentativi (**#3 Expired 1/1**, **#2 Submitted 0/1**, **#1 Expired 1/1**), viene duplicato nel corso #5, con stessi moduli/lezioni. Pubblicata solo la copia sintetica; lo stesso discente #153 viene iscritto manualmente e separatamente a #5: **Not started** a 0%, nessuna riga di tentativo. I tre tentativi originali restano invariati. Nessun gruppo assegnato e nessuna posta automatica esercitata.

## Revisione editoriale e attestato nella copia

**AUT-01 / AC-96; CORE-15; CERT-02 (supplementare).** Il corso #3, copiato dalla vecchia V1, si apre con **Save and open curriculum**. **Send for review** blocca l’editing; **Return to draft** lo ripristina e **Approve and publish** porta V1 a Published. Il discente sintetico #152 si iscrive e completa da 0% a 100% con override attestato corso Yes. In amministrazione esiste un solo attestato ID 1 con seriale, stato **PDF pending**.

Copia #4 da #3: nessuna iscrizione e il registro contiene ancora soltanto l’attestato originale ID 1, con seriale invariato. Nessun PDF pronto o confronto byte dichiarato. L’anteprima selettiva di recupero per gli ID esatti 1..1 mostra zero; nessun job accodato (directory attestati non inizializzata rilevata in diagnostica). Nessun trasferimento reale.

Nessuna nuova accettazione: totale invariato, 120/234.
