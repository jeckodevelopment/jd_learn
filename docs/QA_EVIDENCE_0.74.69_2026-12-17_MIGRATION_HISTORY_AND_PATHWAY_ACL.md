# Verbale Joomla del 17 dicembre 2026: migrazione e permessi dei percorsi

Joomla 6.2.2, Atum e Cassiopeia, dati sintetici su istanza isolata. Candidata 0.74.69-dev, [artefatto CI #1846](https://github.com/jeckodevelopment/jd_learn/actions/runs/50021369678/artifacts/17101685147), installato dopo confronto SHA-256 interno.

## AUT-04: migrazione sintetica e ripresa

- Nella migrazione esplicita di un solo discente di prova, ricalcolata l’anteprima e mappata la sola lezione testuale obbligatoria.
- Iscrizione storica V1 **Migrated / Completed**, 100%, con data di completamento originale. Nuova iscrizione V3 **Active** al 50%, senza data di completamento; le altre due iscrizioni V2 e V3 rimangono attive allo 0%.
- Il tentativo originale V1 resta **Submitted** (1/1), con indicatore **Counts: Yes**.
- Come lo stesso discente nella pagina pubblica del percorso: passo 1 (sola consultazione) **Not enrolled**, passo 2 (Fondamenti) **In progress**, 50% e **Resume**; nessun riepilogo aggregato mostrato. **Resume** apre l’aula della nuova iscrizione V3 sul quiz: testo **Completed**, quiz **Not started** e pulsante **Open quiz**. Non avviato un altro tentativo.
- L’outbox mostra gli stessi cinque eventi precedenti, tutti in attesa e con zero tentativi; task mai eseguito. Nessuna verifica degli attestati.

Ricollaudo supplementare AUT-04, già accettato. Il riscontro del percorso è parziale per LCM-05 e non modifica il suo stato.

## CORE-04: ereditarietà della categoria percorsi

| Prova | Riscontro |
|---|---|
| Aprire il debug permessi nativo Joomla per il gruppo sintetico Registered con il solo gruppo di prova da proprietario, senza Manager o Super Users. | Modifica **Forbidden** nei contesti componente, categoria percorsi, percorso figlio, corso e docente. |
| Impostare solo **Edit: Allowed** sulla categoria sintetica. | Consentito sulla categoria ed ereditato dal solo percorso figlio del campione; componente, corso e docente rimangono invariati. **Delete** e **Edit State** restano **Inherited**. |
| Ripristinare **Edit: Inherited**. | Il debug torna a **Forbidden** sia per la categoria sia per il percorso. Nessun login amministrativo abilitato né modifica da un operatore delegato. |

CORE-04 resta parziale. Nessuna nuova accettazione.
