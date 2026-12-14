# Collaudo multilingua su Joomla 6.2.2, JD Learn 0.74.52-dev

Collaudo del 14 dicembre 2026 in un'istanza Joomla di prova con template Cassiopeia e dati sintetici. Nessuna email inviata o accodata durante le prove.

## AUT-05: traduzioni dei corsi con iscrizioni indipendenti

| Criterio 1.0.0 | Riscontro in Joomla |
| --- | --- |
| Interfaccia traducibile e contenuto con lingua assegnata | In amministrazione i due corsi pubblicati sono assegnati a en-GB e it-IT. Dal frontend la scheda inglese mostra «Full description» e «Course information», la scheda italiana mostra «Descrizione estesa» e «Informazioni sul corso», con il testo editoriale proprio del corso. |
| Associazioni native delle traduzioni | Da Associazioni multilingua di Joomla il corso italiano, aperto come riferimento, carica il corso inglese esistente come target. Nel [ricollaudo precedente](QA_EVIDENCE_0.74.52_2026-12-14_ASSOCIATIONS.md) era già stato verificato il salvataggio del target italiano a partire dal riferimento inglese. Dal modulo core Language Switcher si passa dalla scheda EN a quella IT e viceversa. |
| Iscrizioni indipendenti | Il registro del corso inglese mostra un'iscrizione attiva del discente sintetico con 100% e stato Completed. Il registro del corso italiano, senza filtri restrittivi e dopo l'associazione, non mostra iscrizioni: non sono stati trasferiti né l'iscrizione né il completamento. |

Esito: **Superata** per AUT-05 nel perimetro 1.0.0 (AC-20, AC-48). Non si testa una condivisione di progresso tra traduzioni, che è fuori dal perimetro. Il passaggio di lingua è stato provato da visitatore; il confronto fra i registri delle iscrizioni è stato svolto dal backend.

## CORE-07: menu delle schede corso nelle due lingue

Con due home per lingua e due voci native «Course details» distinte, il selettore porta a `/index.php/it/qa-1214-corso-it` dalla scheda inglese e torna a `/index.php/en/qa-1214-course-en` dalla scheda italiana: il titolo e il contenuto corrispondono alla destinazione, non alla voce di partenza. Joomla 6.2.2, URL amichevoli con `index.php`, due corsi pubblicati visibili nel catalogo a visitatori. CORE-07 resta **Parziale**: oltre a questa prova non sono state eseguite tutte le varianti di alias, SEF, categorie, visibilità o fallback.
