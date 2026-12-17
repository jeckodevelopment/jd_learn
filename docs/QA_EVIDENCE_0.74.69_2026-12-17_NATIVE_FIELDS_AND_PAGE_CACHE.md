# Verbale supplementare: campi nativi e revoca con cache di pagina

17 dicembre 2026, sessione pomeridiana separata. Installazione pulita su Joomla 6.2.2 di JD Learn 0.74.69-dev, [candidata #1878, artifact 17134401775](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo account, corso e valori sintetici. **Send Mail** e tutte le 15 opzioni operative JD Learn impostate su **No** prima dei collaudi. Nessun invio o accodamento esercitato.

## Campi Joomla di corso e lezione

**CORE-10 / AC-129, riscontro supplementare.** Dalla dashboard JD Learn, il collegamento ai campi dei corsi apre il gestore com_fields nel contesto `com_jlms.course`; dal programma didattico, il collegamento ai campi delle lezioni apre `com_jlms.lesson`. Nel campione il corso ha il campo testuale #2 `CORSO-A` e la lezione il campo #1 `CAMPO-A`.

- Il primo discente completa V1 al 100%. V2 viene pubblicata da revisione nativa e il riepilogo conferma un’iscrizione conservata su V1. Il primo discente conserva `CAMPO-A` e 100% senza la nuova lezione facoltativa; il secondo, iscritto a V2, vede `CAMPO-B`, la nuova lezione facoltativa e progresso 0%.
- Un operatore sintetico in un gruppo figlio di Manager, con il solo **Access Administration Interface** temporaneamente concesso sul componente e senza gestione com_fields, non vede i collegamenti di gestione campi. Nel normale form del corso il valore non è modificabile in assenza del permesso specifico.
- Concesso separatamente **Edit Custom Field Value** sui singoli campi corso e lezione. L’operatore salva il valore del corso nel form ordinario e il valore della lezione solo nella bozza V3; entrambi persistono alla riapertura. Il secondo discente continua a vedere `CAMPO-B` e 0% su V2.
- Ripristinati `CORSO-A` e `CAMPO-B` nella bozza V3 e i due permessi campo su **Inherited**. Dopo nuovo login, entrambi i valori restano ma non sono modificabili. Rimessa anche la delega JD Learn su **Inherited**.

Solo UI Joomla ordinaria, nessun invio POST costruito a mano e nessuna generalizzazione ad altri ruoli, campi o lingue. CORE-10 resta parziale.

## Revoca nella stessa sessione con cache di pagina

**PERF-06 / AC-38; CORE-21, CORE-03, ISC-07: riscontri supplementari.** Abilitato temporaneamente **System - Page Cache**, prima **Disabled**, con cache del browser su **No**.

- Il secondo discente, nel gruppo Registered, vede il proprio corso a 0% su **My learning**. Da amministrazione viene spostato al gruppo temporaneo figlio di Public, con il solo **Site Login** consentito. Nella stessa sessione frontend rimane autenticato (saluto V2), ma la presentazione segnala il livello autorizzato necessario; lo stesso URL noto della propria aula restituisce 403.
- Riassegnando Registered attraverso l’amministrazione Joomla, nella stessa sessione torna **Resume**. Con il primo discente in una sessione separata, lo stesso URL di **My learning** mostra solo la sua riga completata al 100% e non quella a 0% del secondo.
- Plugin riportato a **Disabled**, permesso Site Login del gruppo temporaneo rimesso su **Inherited** e secondo discente nuovamente Registered.

Il campione riguarda la cache nativa Joomla e il solo corso osservato; non copre due lingue, proxy/CDN, tutti i flussi protetti o l’intera matrice dei ruoli. Nessuna nuova accettazione o anomalia registrata per questi due casi. Totale invariato: 120/234.
