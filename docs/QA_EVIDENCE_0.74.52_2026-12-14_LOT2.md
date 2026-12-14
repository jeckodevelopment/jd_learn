# Secondo lotto di collaudi Joomla su 0.74.52-dev

Ambiente: Joomla 6.2.2, Cassiopeia e Atum, istanza di prova, JD Learn 0.74.52-dev (pacchetto Actions #49187020045, artifact 16706218570). Nessun invio email. Tutti i record sono sintetici.

## CORE-16: ripristino di un percorso con due corsi

Versione A: titoli e relazioni di due corsi A e B pubblicati, posizioni configurate 1/3, ordine dopo il salvataggio A,B. Modifica: posizioni 9/1, ordine dopo il salvataggio B,A. Ripristino della revisione precedente da Versions di Joomla: conferma esplicita, titolo precedente, associazioni originali e ordine A,B. Pubblicato il percorso, aperto dal menu nativo con un discente sintetico. La scheda mostra A prima di B, A completato al 100%, B non iscritto. La funzione Compare nativa di Joomla ha mostrato le due revisioni con titolo diverso e i due ID corso invertiti, mantenendo le posizioni normalizzate 0/1. Evidenza parziale; non attesta concorrenza, ruoli delegati o tutti i campi aggiuntivi.

## Salvataggio del corso con docente ritirato

Assegnato al corso A pubblicato un docente sintetico pubblicato. Ritirato il docente dalla pubblicazione, riaperto il corso, mantenuta nel selettore l'assegnazione preesistente segnalata indisponibile. Modificata la breve descrizione e salvato senza errori. Riapertura: descrizione aggiornata e medesima assegnazione ancora presente. Non verificata selezione di un diverso docente non disponibile.

## CORE-17: messaggio nel registro nativo

Dopo la pubblicazione del corso A, nel User Actions Log di Joomla compare la riga di transizione con riferimento corso/versione/workflow, colonna Name con l'operatore corrente, nessun segnaposto letterale. Solo backend inglese e questa transizione; restano altri eventi, italiano e ruoli.

## EDGE-01: azione di ripasso dopo la fine didattica

Iscrizione sintetica, completamento manuale della lezione di testo, frontend al 100%; la scheda pubblica espone Review. Impostata la fine della finestra didattica e superata l'ora registrata in UTC: la scheda resta visibile e Review non viene più offerto. Non implica blocco generalizzato delle consultazioni storiche: il collegamento dell'aula già noto continua a mostrare il risultato al 100%; nessun nuovo invio di completamento effettuato. Ripristinata la finestra senza scadenza per gli altri casi.

## UI-16: preferenze dalla voce nativa e riscontro di validazione

Come discente Registered con voce di menu JD Learn preferences: titolo H1 personalizzato; label della checkbox e separazione esplicita fra messaggi opzionali e operativi. Space seleziona e deseleziona. Con campo non selezionato, richiesta bloccata dal controllo nativo, focus sul checkbox e URL invariato. Nessuna prova del consenso positivo per il vincolo di coda/posta disattivate. Il titolo della scheda non usa l'impostazione Browser Page Title se distinta dal Page Heading: registrato in #1609, valori verificati anche dopo riapertura backend.
