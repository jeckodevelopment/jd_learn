# Collaudo Joomla — storico con due editor e campi nativi

15 dicembre 2026, 13:47–14:03 UTC. Joomla 6.2.2, Atum/Cassiopeia, PHP 8.4.28 x86_64, MariaDB 11.4.12, Chromium. Candidata 0.74.67-dev dal commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10` (#1703); pacchetto SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Dati sintetici. Send Mail No, 15 notifiche del corso su No; Outbox senza messaggi, Task or plugin disabled, Last execution: Never. Nessuna modifica al core, alla produzione o al feed.

## CORE-16 — check-out, check-in e revisioni native

- **Corso:** l'amministratore lascia in check-out il record di prova. Il Manager dotato di Access Administration Interface ed Edit entra nel medesimo editor ma vede avviso di check-out, campi disabilitati e nessun pulsante di salvataggio. Il proprietario chiude normalmente l'editor; i due risultati storici V1 e V2 restano 100% con assegnazioni distinte.
- **Percorso:** creato un percorso pubblicato con due corsi e ordine A,B. Modificato l'ordine in B,A; con Manage pathways il Manager accede al form durante il check-out altrui. Il form lascia attivi Title e Save ma il normale salvataggio di un titolo sintetico è rifiutato, senza modifica persistita. **Versions → Restore** da parte dell'amministratore ripristina A,B. Dopo **Cancel**, il medesimo Manager salva correttamente un titolo temporaneo, poi ripristinato. La discrepanza dell'interfaccia è in [#1730](https://github.com/jeckodevelopment/jd_learn/issues/1730); i permessi del Manager sono stati riportati a Inherited.
- **Docente:** creato profilo pubblicato, associato a una nuova versione del secondo corso, confermata la conservazione di un'iscrizione V1. La biografia cambiata è visibile sul profilo pubblico. Il ripristino della revisione nativa riporta la biografia originaria nell'editor e nel profilo pubblico. Il registro del secondo corso distingue ancora V1 con progresso 0% dalla versione corrente; i due risultati del primo corso rimangono al 100%. Non si deduce da questa prova la conservazione di tutto il profilo docente congelato dopo un aggiornamento di pacchetto.

**Esito:** parziale; concorrenza editoriale verificata nei limiti sopra, senza certificare tutte le combinazioni di ruolo, versione, campi e conservazione richieste.

## CORE-10 — campi di corso, docente e lezione

- In **JD Learn → Custom fields**, i contesti nativi Corsi, Docenti e Lezioni mostrano elenchi distinti. Creati campi sintetici: due liste Multiple: Yes (corso/docente) e un campo testo per le lezioni.
- Nel corso, le due revisioni distinguono Alfa+Beta da Gamma. Dopo due ripristini nativi, ritornano prima entrambe le selezioni, poi solo Gamma. La definizione resta Multiple anche con una scelta. Nel registro si mantengono le assegnazioni V1/V2 e il 100% di entrambi gli iscritti.
- Nel docente: ripristinati Uno+Due nella prima revisione e solo Tre nella seconda, sempre come multiselezione. Il campo è stato provato con etichetta esplicita.
- Nella lezione testuale V3, il campo si salva e riappare riaprendo l'editor. Dopo pubblicazione, il discente V1 continua a non vedere il nuovo valore; un nuovo Registered approvato viene assegnato alla V3 e vede etichetta e valore in aula, senza progressi ereditati. La legenda del gruppo nel backend en-GB mostra una chiave, tracciata nella [#1731](https://github.com/jeckodevelopment/jd_learn/issues/1731).

**Esito:** parziale. Restano combinazioni di lingua e autorizzazione, verifica operatore delegato per i campi e un riscontro riservato da chiarire prima dell'accettazione. Nessuna nuova accettazione integrale.
