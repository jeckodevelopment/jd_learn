# Collaudo Joomla: upgrade con dati bilingui e migrazione video esplicita

Joomla 6.2.2, build destinazione 0.74.69-dev da [artefatto CI](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218), SHA-256 `07b15ae672c6a716d739818862dc02bff74bac6ba7c7f8b51956bac735d7b3fa`. Dati sintetici; Send Mail No; nessuna distribuzione pubblica.

## Aggiornamento reale su copia locale

In un ambiente separato da JInstant, copiata un’installazione Joomla di laboratorio già popolata su JD Learn 0.74.47. Prima dell'upgrade erano pubblicate le lingue di contenuto it-IT ed en-GB. Due percorsi pubblicati per il rispettivo locale condividevano i medesimi corsi, in ordine inverso. Dopo l’installazione nativa tramite Joomla CLI, versione manifest 0.74.69; snapshot delle due lingue e delle sequenze visibili al discente, dell’iscrizione e del progresso al 100%, e delle chiavi/stati di dodici attestati storici e dodici documenti identico prima/dopo (`7a3ef6f0e0d075629b0effdda7874bd66c12d1c6d83faea7b6c8db6c90bce05e`). Non è un confronto byte per byte dei dodici PDF né una verifica di un feed pubblico. Le prove sull’interfaccia sono su JInstant, documentate separatamente.

## Migrazione esplicita del video

Sul clone JInstant, discente sintetico C con corso video V1 completato al 100%. Con V3 dopo sostituzione del riferimento, la migrazione mostrava zero completamenti trasferiti per impostazione iniziale. La scelta esplicita dell’equivalenza obbligava ad aggiornare l’anteprima: un completamento, senza copertura video. Dopo motivazione e conferma, origine V1 presente come Migrated al 100%, nuova V3 al 100% in registro e frontend. Altro discente su V2 fermo allo 0% invariato. Il riscontro non copre la sostituzione con MP4 locale né sessioni indipendenti sulla stessa risorsa.

## Pulsante dopo completamento

Nella stessa V3 manuale e con il player bloccato dalla policy, il comando Mark lesson as completed resta attivo in Review nonostante Completed e 100%. Ripetuto su due discenti distinti, uno completato usando il comando originale e uno completato per equivalenza esplicita. Non premuto una seconda volta; nessuna ulteriore mutazione verificata. Tracciato in [#2076](https://github.com/jeckodevelopment/jd_learn/issues/2076).
