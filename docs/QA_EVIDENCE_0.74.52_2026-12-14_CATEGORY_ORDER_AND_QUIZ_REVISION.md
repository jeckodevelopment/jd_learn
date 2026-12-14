# Categorie, riordino e revisione del quiz in aula — 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici.

## CORE-01: categorie e riordino

1. Creata una seconda categoria radice nel contesto Question bank, con accesso Registered. La categoria esistente resta Public.
2. In Ordering ascending, spostata la nuova categoria sopra l'esistente con la maniglia Joomla. L'interfaccia conferma «Success»; al ricaricamento ordine e accessi persistono.
3. Ricollocata soltanto la copia di una domanda. I due filtri applicati con Search mostrano la sola copia nella nuova categoria e il solo originale nella precedente; il riepilogo categorie mostra una domanda Unpublished per ciascuna.
4. Rinominata la nuova categoria. ID, alias e accesso Registered restano invariati; la banca domande mostra il nuovo nome, e il filtro restituisce ancora la stessa domanda con la stessa revisione.
5. Il link del conteggio Unpublished, provato prima della ricollocazione, apre la vista amministrativa `view=questions` e risponde HTTP 404 «JERROR_LAYOUT_PAGE_NOT_FOUND». Il conteggio era corretto e Question bank funziona dal proprio menu. Difetto [#1675](https://github.com/jeckodevelopment/jd_learn/issues/1675).

## QUI-02: dalla banca domande all'aula

1. Pubblicata la copia v6 e lasciato in bozza l'originale. Il selettore del quiz sintetico propone la v6, non l'originale in bozza. Salvato un quiz obbligatorio con una domanda, modalità Graded, soglia 70%, tre tentativi e peso 1.
2. Modificata un'opzione della domanda pubblicata: la banca produce la revisione v7 e mostra «In use». Riaperto il quiz dalla versione in bozza: v7 disponibile, v6 ancora selezionata.
3. Compilata la descrizione completa, impostate su No tutte le 15 notifiche del corso, con Joomla Send Mail già su No. Pubblicata la prima versione del corso.
4. Un discente Registered si iscrive dal catalogo con Enroll and start. In aula, Open quiz → Start a new attempt presenta ancora «Answer A (duplicate only)» della v6, non il testo v7 modificato nella banca. Scelta la risposta, Submit attempt e conferma: «Passed: 1/1», risposta corretta v6 visibile nel feedback. Dopo ricarica risultato invariato.
5. Back to the lesson indica «Course completed. Your result has been saved» e progresso 100%. My courses → Completed mostra il nuovo corso al 100%, separato dal precedente corso allo 0%. Review riapre aula e risultato 1/1, con 1/3 tentativi registrati; nessun tentativo avviato automaticamente. Il successivo avvio esplicito da Review ha creato il tentativo n. 2, consegnato con una risposta errata: «Not passed: 0/1». Lo storico distingue i due tentativi, «Best result: 1/1» permane e tornando in aula il corso resta Completed al 100%.
6. Email outbox audit: 0 messaggi, esecuzione automatica disattivata, Never.

Prove supplementari: non coprono l'intero CORE-01, non estendono l'accettazione 1.0.0 di QUI-02 ad altri scenari e non dimostrano l'estrazione casuale.
