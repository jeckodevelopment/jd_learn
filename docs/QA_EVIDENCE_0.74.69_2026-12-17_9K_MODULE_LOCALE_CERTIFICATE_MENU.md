# Collaudo Joomla 9K: struttura, lingua, domanda, attestato e menu

17 dicembre 2026, circa 22:29–22:37 UTC. Istanza isolata, Joomla 6.2.2, Atum/Cassiopeia, dati sintetici, [candidata JD Learn 0.74.69-dev #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Riscontri circoscritti; nessuna nuova accettazione o modifica alle issue.

## Spostamento della lezione tra moduli

Nella bozza V7 di A, creare il modulo vuoto #10; con tastiera aprire le azioni e l'anteprima **Move to another module**, quindi indicare la destinazione. Spostare la lezione facoltativa **Document** #23 da #9 a #10. I moduli mostrano 3+1 lezioni; ID e stato facoltativo invariati. Da scheda indipendente verificare il collegamento del PDF pronto, privato, 1388 B (#10 → lezione #23) e il TXT di corso #11, 56 B. Riportare **Document** al quarto posto originario. Rimuovere il solo modulo vuoto #10 con la sua conferma e verificare V7 **Draft**, un modulo, quattro lezioni e gli stessi due metadati. Nessuna pubblicazione o verifica di byte o ACL di consegna.

## Duplicazione e dipendenze

Duplicare **Document** dal comando nativo, indicando un titolo sintetico univoco. L'originale #23 resta collegato al PDF #10; la copia #25 ha il proprio collegamento privato #12, anch'esso pronto da 1388 B, con il TXT #11 invariato. Il normale tentativo confermato di eliminare la copia con #12 ancora presente viene rifiutato: `The resource is still referenced. Remove its dependencies first.` Le due lezioni restano. Rimuovere soltanto il collegamento #12 da bozza, verificare indipendentemente #10 e #11, poi confermare la rimozione della sola lezione #25. Al ricaricamento: V7 **Draft**, un modulo, quattro lezioni, originale #23 e soli materiali #10/#11. Nessun confronto dei byte o pubblicazione.

## Controlli in italiano

In una sola sessione amministrativa it-IT, le viste iniziali di diagnostica, corsi, iscritti, docenti e attività pianificate non mostrano chiavi grezze visibili dei prefissi esaminati (`COM_JLMS`, `JGLOBAL`, `JACTION`, `JFIELD`, `PLG_TASK_JLMS`). Il filtro corso mostra **Seleziona docente**, l'ACL del record **Modifica stato**. Da tastiera, aprire il filtro nativo **Stato** nei Percorsi, scegliere **Sospeso** e **Cerca**: il percorso pubblicato scompare; **Pulisci** ripristina lo stesso record rev5. Presenti i comandi localizzati di apertura/chiusura ammissioni e lo storico della ripresa. Nei widget docente del corso e categoria/accesso del percorso, il nome accessibile **Remove item** resta inglese ([#1936](https://github.com/jeckodevelopment/jd_learn/issues/1936)). Nessuna prova con lettore di schermo o attribuzione al core. Ripristinata la lingua di sessione predefinita en-GB senza cambiare account o default Joomla.

## Conflitto sulla copia di una domanda

Duplicare il quesito #1 **Published** v2 **In use**: la copia #2 è **Unpublished**, non referenziata. Due schede dello stesso amministratore partono dalla stessa revisione della copia. La prima salva punti 2 tramite **Save & Close**; la seconda prova punti 4 e ottiene 409 generico `The course was changed elsewhere. Reload before saving.` In una terza scheda #2 è ancora **Unpublished**, punti 2. Nessuna sovrascrittura, ma nessun recupero contestuale, coerente con [#1910](https://github.com/jeckodevelopment/jd_learn/issues/1910). Cestinata solo la copia e verificata la sorgente ancora **Published** v2 **In use**.

## Completamento V2 senza attestato

Il discente sintetico #257 entra in B V2 dall'iscrizione #8, con avviso che la versione non prevede attestato. Completa l'unica lezione testuale obbligatoria (0→100%, **Completed**, 22:32:26 UTC). **My certificates** mostra zero attestati e nessun PDF. Il backend conserva il solo documento V1 del discente #254, **Available**; fra i corsi completati senza attestato, V2 #257 riporta il motivo atteso di emissione disabilitata, senza comando **Issue** disponibile. L'iscrizione V1 #5 conserva 100% e completamento 21:24:31 UTC. Nessuna emissione forzata o verifica di PDF esterni.

## Contesto menu da My certificates

Come #257, con SEF, premere Invio su **My courses** dentro **My certificates** #124: percorso `/qa-9k-my-certificates/mycourses`, H1 **My courses**. Da voce **My courses** Registered #123, stessa azione: `/qa-9k-my-courses`, H1 configurato **QA 9K My Courses**. Entrambe mostrano A **In progress** 33% e B **Completed** 100%, senza 404. [#1937](https://github.com/jeckodevelopment/jd_learn/issues/1937) riguarda il contesto menu preferito, non perdita di dati; nessuna correzione o copertura di tutte le lingue. Con SEF temporaneamente disattivato, il collegamento dal menu attestati usa `view=mycourses&Itemid=124`, la voce dedicata usa `Itemid=123`; stessi progressi. Ripristinato SEF: **Yes**.
