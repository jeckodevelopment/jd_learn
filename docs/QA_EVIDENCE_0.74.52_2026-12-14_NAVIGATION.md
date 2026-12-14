# Collaudo Joomla – navigazione, registro operazioni e lingua dei modelli

14 dicembre 2026. Joomla 6.2.2, candidata JD Learn 0.74.52-dev. Solo fixture sintetiche, nessun invio o accodamento avviato.

## UI-02: riferimenti nelle viste pubbliche

Nella home catalogo, catalogo da menu dedicato, scheda corso EN, categoria EN, lista percorsi e dettaglio percorso non sono emersi ID duplicati nel documento né destinazioni mancanti dei riferimenti for, aria-controls, aria-labelledby e aria-describedby ispezionati nella radice di JD Learn. Nel catalogo dedicato, Search and filters si è aperto e richiuso con Invio; le 10 etichette dei filtri puntavano ai rispettivi elementi. Il dettaglio di un percorso con due corsi mostrava titolo, URL e ID di record per il corso disponibile e un segnaposto senza ID di corso per quello non disponibile. Esito parziale: non copre aula/quiz autenticati, tutti i template e le combinazioni di moduli e override.

## CORE-17: azioni nel registro nativo

Users → User Actions Log, Extension = JD Learn, Date = Today. Il registro mostrava quattro eventi di fixture già prodotti nella stessa sessione Joomla: tre pubblicazioni e un ritiro. Ognuno esponeva corso, versione, workflow, data e attore amministrativo. Verifica di lettura soltanto; non dimostra rollback, filtri di ruolo o assenza di eventi in operazioni respinte.

## MAIL-01: variante italiana

Dalla riga Course completed del registro nativo Joomla Mail Templates, il link della lingua italiana ha aperto Corso completato - it-IT con oggetto e corpo tradotti, incluso il tag COURSE_TITLE. Nessun salvataggio, invio o accodamento. Non prova preservazione durante upgrade o resa SMTP.
