# Collaudo di template e token CSS nativi

Joomla 6.2.2, JD Learn 0.74.52-dev, 14 dicembre 2026. Solo istanza di collaudo, nessuna modifica al pacchetto distribuito.

1. Joomla Templates crea un figlio dedicato di Cassiopeia. In **Create Overrides → Components → com_jlms → courses**, il core copia il layout della vista catalogo. Nel solo file figlio si inserisce un marcatore HTML inerte e nascosto, senza cambiare servizi, accessi o programmazione.
2. Assegnato il figlio soltanto alla voce **QA PM Catalogue**. Le due schede restano identiche al template standard. Il DOM rende il marcatore e mantiene gli ID/classi nativi. Con Enter si espande **Search and filters**, una ricerca produce il solo corso atteso; la rotta dettaglio punta alla stessa voce di menu. **Clear filters** da tastiera ripristina le due schede.
3. Il solo CSS del figlio imposta sul catalogo `--jlms-radius: 23px` e `--jlms-grid-gap: 31px`. La scheda ha effettivamente bordo 23 px e la griglia gap 31 px, con due link di titolo ancora presenti. Home non carica questo CSS e non mostra il marcatore.
4. Riportata la voce QA su **Use Default**: marcatore assente, stesse due schede, bordo 8 px e spaziatura 20 px. Nessun template predefinito modificato. Il figlio resta non assegnato nell'istanza temporanea.

Evidenze parziali CORE-05, UI-03 e UI-05. Non dimostrati tutti i layout/componenti, topologie, viewport o template indipendenti.
