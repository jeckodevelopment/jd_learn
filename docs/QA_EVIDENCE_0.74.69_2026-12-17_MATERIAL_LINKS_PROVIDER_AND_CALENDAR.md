# Verbale supplementare: materiali, ruoli, anteprima e calendario

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo dati sintetici; invio Joomla e notifiche operative disattivati.

## Riutilizzo e sostituzione di un materiale

**MAT-02 (parziale).** In V6 bozza, **Link existing material** associa il TXT del corso (ID 5) alla prima lezione testuale dal titolo univoco. Nuova riga ID 18 con nome, MIME e dimensione originali (42 byte), totale 16. Ripetendo il collegamento ordinario: 409 **This file is already linked to the selected scope.**, 16 righe. **Replace File** sull’originale conserva ID 5 con nuovo nome e 56 byte; ID 18 conserva nome e 42 byte originali. Rimuovendo solo ID 18 si torna a 15 righe, inclusi ID 5 e gli altri materiali. Nessuna prova di download, cancellazione dal filesystem o configurazioni storage.

## Separazione autore e impostazioni video

**ACL-DET-02 / AC-53 (parziale).** Cloudflare Stream, disabilitato, non presenta un campo per il valore della credenziale: solo riferimento. Un valore di prova non conforme è respinto con messaggio contestuale e il campo resta vuoto; un riferimento fittizio di formato valido può essere registrato senza attivazione remota e non compare nella diagnostica.

Un operatore sintetico nel gruppo Manager riceve temporaneamente solo **Access Administration Interface** su JD Learn. Le azioni per Opzioni e plugin video non compaiono e i permessi di configurazione restano ereditati, non concessi. L’editor video V6 non espone il riferimento. Abilitato temporaneamente YouTube con accesso esterno ancora Blocked: l’autore può salvare e riaprire titolo, durata dichiarata 597 s nella modalità Manual fallback e soglia 5%, senza configurare il provider. Ripristinata la delega a **Inherited**, la dashboard prima accessibile restituisce 403 senza dati. Ripristinati plugin, riferimento e impostazioni di partenza. Nessuna prova di risoluzione di credenziali, rotazione o log in caso di guasto provider.

## Anteprima annuncio e visibilita del corso

**MAIL-03 / MAIL-06, #1888 (parziale).** Corso #1 Published e promozione Public, fruizione Registered: la scheda è visibile all’ospite, ma l’anteprima annuncio la descrive come non pubblicata o non visibile a catalogo pubblico. Modificando solo la fruizione in Public, l’anteprima HTML/testo funziona: zero destinatari e collegamento **Discover the course** alla rotta SEF corretta. Ripristinando Registered torna il messaggio improprio, mentre l’ospite vede ancora la scheda. Outbox disabilitata e vuota, nessun invio o accodamento.

## Singolare inglese nel conteggio materiali

**UI-11, #1889: osservazione linguistica.** Testati 0, 1 e 2: quantità corrette; la forma inglese del conteggio con un solo materiale non concorda al singolare. Nessuna conclusione per altre lingue o altri conteggi.

## Fine promozionale e didattica nello storico

**CAT-02 / UI-11 / CORE-03 (parziale).** Con sola fine promozionale UTC nel passato l’ospite non vede il corso nel catalogo; dal normale **My courses**, il discente V5 al 33% può ancora aprire **Resume** e ritrova V5 al 33%. Tolta la fine promozionale e impostata solo **Learning ends** nel passato, il nuovo utente non iscritto non ha il comando d’iscrizione. Lo studente già iscritto può riprendere la stessa V5 al 33%, secondo l’edizione già assegnata (si veda [CALENDAR.md](CALENDAR.md)). Per il discente V1 completato, la scheda pubblica omette **Review**, mentre **My courses** conserva Completed 100% e **Review** apre V1 con campo A. Rimosse entrambe le date, torna il comando Review sulla scheda pubblica per V1. Nessuna modifica alle edizioni pubblicate o allo storico dei discenti.

Nessuna nuova accettazione: totale invariato, 120/234. I ticket collegati restano aperti.
