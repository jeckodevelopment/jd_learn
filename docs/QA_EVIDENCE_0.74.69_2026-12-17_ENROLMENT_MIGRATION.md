# Verbale Joomla del 17 dicembre 2026: iscrizioni e anteprima migrazione

Joomla 6.2.2, Atum e Cassiopeia, dati sintetici su istanza isolata. Candidata 0.74.69-dev, [artefatto CI #1846](https://github.com/jeckodevelopment/jd_learn/actions/runs/50021369678/artifacts/17101685147), installato dopo confronto SHA-256 interno.

## REP-02: filtri delle iscrizioni

| Prova | Riscontro |
|---|---|
| Aprire **Course enrollments** per Fondamenti. | Tre iscrizioni sintetiche **Active**: V1 al 100%, V2 e V3 allo 0%. |
| Applicare con Invio i filtri **Active** e **Learning progress: Completed**. | Solo la V1 al 100%. |
| Aggiungere **Teaching version: V2**. | Nessun record; messaggio **No enrollments match these filters**. |
| Impostare V2, **Active** e **In progress**. | Solo la V2 allo 0%. |
| Rientrare dal collegamento nativo **Course enrollments**. | Di nuovo le tre iscrizioni originali, invariate. |

Sola lettura; riscontro supplementare su REP-02, già accettato.

## AUT-04: anteprima migrazione e ricalcolo

- Anteprima nativa V2 → V3: nessun completamento trasferibile.
- Anteprima V1 → V3: zero trasferimenti iniziali. Il testo completato resta nello storico sorgente; l’editor offre una sola equivalenza per il testo, non per il quiz.
- Impostata l’equivalenza, appare l’avviso di riepilogo non aggiornato e **Confirm migration** è disabilitato. **Refresh preview** con Invio mostra un solo stato mappato e riabilita la conferma.
- Rimossa la mappatura e aggiornato il riepilogo: zero esplicito, conferma abilitata. Non compilati casella o motivazione e non azionato **Confirm migration**.
- Tornando alle iscrizioni, le tre restano **Active**, sempre nelle versioni originali, con 100%, 0% e 0%. Nessuna migrazione o nuova scrittura didattica.

Ricollaudo supplementare [#1800](https://github.com/jeckodevelopment/jd_learn/issues/1800) / [#1842](https://github.com/jeckodevelopment/jd_learn/pull/1842); AUT-04 era già accettato. Nessuna nuova accettazione.
