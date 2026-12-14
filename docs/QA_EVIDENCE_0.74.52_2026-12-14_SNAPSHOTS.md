# Collaudo Joomla – storico di quiz e attestati dopo cambio configurazione

14 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici.

## CFG-02: tentativi e attestati

- Il registro iscrizioni conferma il primo discente assegnato alla V1, completato al 100%, e il secondo assegnato alla V2, allo 0%; il filtro versione li separa, All li mostra entrambi.
- Nella V3, la domanda banca v1 ha Alpha corretta; quiz con soglia 80%, due tentativi, 720 secondi. Il terzo discente salva Alpha e consegna: superato, 1/1, un tentativo su due. Dopo aver salvato Beta corretta in banca, il tentativo V3 mostra ancora Alpha e 1/1. La copia V4 inizialmente mantiene la revisione v1 pur offrendo v2 nell'editor. Aggiornata esplicitamente a v2, soglia 90%, un tentativo, 180 secondi, e pubblicata senza migrare. Il tentativo V3 conserva esito, risposta, soglia, durata e numero di tentativi.
- In una V5 con attestato abilitato, il quarto discente completa due lezioni e supera il quiz aggiornato con Beta: 1/1, 100% di corso. Appare un solo attestato in stato PDF pending, legato alla V5. Dal menu privato My certificates, Generate PDF produce un PDF valido a una pagina; dopo ricarica è disponibile Download PDF. Cambiato il titolo globale del modello e verificata persistenza del nuovo valore; il download del PDF già prodotto resta identico byte per byte, SHA-256 `01a4640ca67fcfa6c44d1746dca4fa67c1cf908cfa6a0d003947d0f505bdf0c2`. Ripristinato il titolo globale e ricontrollato.

Esito parziale: attesta conservazione dopo aggiornamento editoriale e cambio del titolo nel modello globale. Non è stato eseguito un aggiornamento del pacchetto Joomla su questo insieme di tentativi e attestati né una rigenerazione del PDF sotto il nuovo modello. Nessun invio o accodamento intenzionale; le notifiche del corso sono disabilitate.
