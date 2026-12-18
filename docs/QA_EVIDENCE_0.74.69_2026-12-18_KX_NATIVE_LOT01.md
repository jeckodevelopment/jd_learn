# Collaudo Joomla: installazione pulita e transizioni native

- Data: 18 dicembre 2026, 20:51–20:55 UTC.
- Joomla 6.2.2, Atum; installazione isolata; Send Mail No.
- JD Learn 0.74.69-dev, commit `e14f43728cd7559d01b430628f6b2d3cbd8c4d1e`, pacchetto della [build candidata](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218).

## Installazione pulita

L'installer Joomla ha confermato “Installation of the package was successful”; la dashboard del componente si è aperta dal menu Components. La categoria sintetica creata dal comando New course category era selezionabile nel form di un nuovo corso; Save & Close ha salvato il record nella categoria. Nessun aggiornamento dal feed, compatibilità con altri ambienti o disinstallazione verificati.

## Revisione e pubblicazione

Corso sintetico #1, versione 1: modulo con lezione di testo obbligatoria “Leggere il programma”. Send for review ha portato la versione da Draft a In review. In revisione il titolo della lezione era testo non interattivo, Add module e Add lesson non erano mostrati. Return to draft ha ripristinato gli stessi strumenti di modifica. Approve and publish ha pubblicato V1. Archive course ha archiviato la scheda lasciando V1 Published; Restore course ha riportato la scheda a Published con lo stesso programma. Prova svolta con amministratore, senza iscrizioni e con quindici notifiche del corso disattivate: non è una prova degli accessi dei ruoli delegati né dello storico del discente.

## Registro azioni

Nel registro nativo Joomla User Actions Log, una riga di JD Learn per ciascuna transizione del corso #1/versione 1: review (18), return (19), publish (21), archive (23), restore (25), con attore amministratore e orario. Non si verifica con questo campione la conservazione né il confronto con audit didattici o altri ruoli.
