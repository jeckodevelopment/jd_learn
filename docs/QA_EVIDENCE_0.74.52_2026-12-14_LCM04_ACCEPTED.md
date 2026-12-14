# Accettazione LCM-04: ciclo di vita dei docenti in Joomla

14 dicembre 2026. Candidata JD Learn 0.74.52-dev. Solo contenuto sintetico; nessuna operazione di produzione o invio.

| Criterio 1.0.0 | Riscontro |
| --- | --- |
| Cestinazione e ripristino conservativo | Joomla 6.2.2, backend en-GB: creato e pubblicato il solo profilo sintetico senza associazioni, portato a **Unpublished** con **Unpublish**, poi in **Trashed** con **Trash**. **Restore** lo riporta a **Unpublished**, con stesso ID, accesso Public e zero corsi. Il ricollaudo con profilo collegato e filtro salvato è in [QA del 14 dicembre](QA_EVIDENCE_0.74.52_2026-12-14.md). |
| Protezione di corsi, snapshot e account | [QA del 13 dicembre](QA_EVIDENCE_0.74.41_2026-12-13.md) verifica rifiuto con collegamento corrente e con zero assegnazioni correnti ma snapshot pubblicato ancora riferito; profilo e versione restano intatti. Il [ricollaudo su 0.74.47-dev](QA_EVIDENCE_PROVIDER_REGISTRY_AND_EDITORIAL_2026-12-13.md) verifica anche l’account Joomla protetto finché il profilo risulta collegato, e lo stesso account conservato dopo scollegamento esplicito e purga del solo profilo. |
| Purga del solo profilo senza riferimenti | Su Joomla 6.2.2 il nuovo profilo senza corsi né account torna in **Trashed**. Selezionato unicamente quel record, **Delete** e conferma esplicita rimuovono la riga; il cestino torna **No Matching Results**. Non modificato il profilo collegato già presente. |
| Dipendenza dichiarata da estensione esterna | In un clone Joomla nativo 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, aggiornato con la stessa candidata, la tabella sintetica di integrazione dichiara una FK al profilo con **ON DELETE CASCADE**. Il modello Joomla dei docenti rifiuta la purga, mantenendo identici profilo/revisione e riga esterna. Ripristino su Unpublished e nuova cestinazione mantengono il vincolo; rimuovendo solo la riga esterna sintetica, la purga riesce. Nessuna variazione alla coda mail. La prova è stata eseguita sul clone, non dedotta dalla CI. |

Coperti i quattro criteri nel perimetro 1.0.0. La protezione automatica delle integrazioni riguarda i riferimenti dichiarati come FK SQL; schemi opachi, ID memorizzati in JSON o estensioni non presenti in collaudo restano verifiche specifiche del sito che le adotta.
