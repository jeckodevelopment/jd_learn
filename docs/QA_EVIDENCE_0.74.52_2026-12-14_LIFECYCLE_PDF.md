# Collaudo Joomla – separazione delle identità e rigenerazione del PDF storico

14 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici.

## LIFE-03: riuso dei recapiti senza passaggio dello storico

Il secondo discente ha riaperto l'iscrizione V2 e completato una delle due lezioni, al 50%. Dopo il logout, eliminato il solo utente sintetico tramite Joomla Users e ricreato con lo stesso nome utente e la stessa email sintetica, ma con un identificativo Joomla diverso. La nuova identità vede zero attestati e l'azione Enroll and start, non Resume. L'iscrizione crea una riga distinta V5 allo 0%; il registro conserva separatamente la vecchia riga V2 al 50%. Esito parziale: non è una rimozione o anonimizzazione tramite Joomla Privacy e non attesta autorizzazioni delegate o altre politiche di conservazione.

## CFG-02: rigenerazione sotto un modello globale diverso

Preso l'attestato sintetico della V5 già disponibile. Modificato temporaneamente il titolo nel modello globale e verificato il valore salvato. Dal dettaglio amministrativo, Regenerate certificate PDF con motivazione e conferma ha prodotto il messaggio di successo e una riga admin_regenerate nel registro. Codice, soggetto, corso, data e versione sono invariati. Il PDF conserva il titolo originale e ha lo stesso SHA-256 già riscontrato nell'emissione iniziale: `01a4640ca67fcfa6c44d1746dca4fa67c1cf908cfa6a0d003947d0f505bdf0c2`. Ripristinato il titolo globale e ricontrollato. Non è stato eseguito un aggiornamento del pacchetto in questo scenario.
