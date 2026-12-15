# Candidata 0.74.67-dev · banca domande e validazione della pubblicazione

15 dicembre 2026 · Joomla 6.2.2 Atum / Cassiopeia, istanza di prova. Pacchetto in [verbale di installazione](QA_EVIDENCE_0.74.67_2026-12-15_INSTALL_LOGOUT_LIFECYCLE.md). Attività svolte su account e contenuti sintetici.

## CORE-01 — navigazione dal contatore nativo (#1675, #1673)

1. In **Question bank → Categories** creare una categoria pubblicata. In **Question bank → New** creare nella categoria una domanda sintetica **Single choice** con due opzioni e una sola corretta.
2. **Save & Close** torna a **Question bank** con conferma e unica riga attesa; la domanda nuova è **Unpublished**.
3. Dalla categoria aprire il conteggio **1** delle domande non pubblicate: il collegamento nativo Joomla con `view=questions` apre la banca domande senza 404. La categoria e lo stato **Unpublished** sono selezionati; compare la sola domanda attesa. Il requisito CORE-01 rimane parziale: non provate qui le altre combinazioni.

## AUT-03 — blocco coerente fra checklist e conferma (#1658), senza retroattività

1. Dalla V1 pubblicata e già completata da un discente, **Edit curriculum** apre la bozza V2. Aggiungere una lezione facoltativa disponibile subito e salvare l'unica lezione **Required lesson** con **Days after enrollment starts = 2**.
2. Il preflight mostra **At least one required lesson must release on day 0 so a student can start the course.** Aprire il confronto con **Execute transition**, confermare e usare **Publish update**: la validazione finale mostra lo stesso motivo e lascia **Version 2 · Draft**.
3. Riportare la lezione richiesta a giorno 0; la checklist non mostra più il blocco. Ripetere confronto, conferma e **Publish update**: **Curriculum updated**, V2 pubblicata. Lo stesso discente rientra nell'aula V1 al **100%** senza la nuova lezione facoltativa nello storico. AUT-03 rimane parziale per i casi non provati.

## Consegna disattivata

**Send Mail** era su **No** e il task di consegna JD Learn disabilitato (**Last execution: Never**). Nel primo giro, iscrizione e completamento avevano creato due righe sintetiche **Pending**, entrambe con zero tentativi; nessuna mail inviata. Prima di aprire la V2, impostati su **No** tutti e 15 gli eventi nella scheda **Email notifications** del corso e verificato il salvataggio riaprendo la scheda. Dopo il confronto e la pubblicazione della V2, la coda resta di due elementi e il task non risulta eseguito. Non forzato alcun invio.

## CORE-06 — etichette specifiche in inglese (#1608)

Creata una categoria per percorsi e salvato un percorso sintetico con **Save & Close**: la conferma è **Learning pathway saved.**, non **Course saved.** Nell'editor del corso senza docenti assegnati, aprire **Teachers**: opzione vuota **None**, senza chiave `JNONE`. Non verificata qui la controparte italiana né la totalità dei form.

In **System → Maintenance → Database**, JD Learn mostra **No Problems**, versione manifest **0.74.67**, senza correzioni manuali del database.

## SCR-03 — ritratto da Contatti (#1647)

Preparare un contatto Joomla Public e Published con il file locale `joomla_black.png`, poi un docente Public e Published con lo stesso account sintetico, senza foto propria. Assegnare il docente al corso. La pagina del corso e il profilo docente mostrano il ritratto del contatto: immagine effettivamente caricata (225 px), alt vuoto decorativo. Impostando il solo contatto su **Unpublished**, il profilo rimane visibile ma perde l'immagine ereditata; riportandolo a **Published**, l'immagine torna. Non provati template e lingue ulteriori.

Dopo la V2, nell'aula storica rimasta al 100%, **Mark lesson as completed** non è più visibile: non si propone di completare nuovamente la lezione già salvata (#1656).

## AUT-03 — documento privato mancante (#1630)

Nella bozza V3 aggiungere **Lesson document** obbligatoria senza file, con introduzione sintetica. Il preflight richiede un documento pronto; dopo confronto e conferma, il rifiuto finale dice **Attach at least one ready private document to lesson “QA Document Required” before publishing.** e la V3 resta Draft. In **Extra materials** caricare il PDF sintetico sulla sola lezione: **ready · Private material**. Il blocco scompare e lo stesso flusso di conferma pubblica V3. Antivirus non configurato, nessuna attestazione di scansione.

## MAIL-08 — anteprima HTML in sola lettura (#1659, #1706)

Impostare temporaneamente su **Public** l'accesso didattico del solo corso fittizio già pubblico a catalogo, poi **Preview announcement email**. Zero destinatari confermati; oggetto e HTML non contengono i token letterali di #1659. Restano descrizione duplicata ed etichette durata/avvio prive di valore: [#1706](https://github.com/jeckodevelopment/jd_learn/issues/1706). Non provati testo semplice e consegna. Accesso didattico riportato a Registered; **Last execution: Never**, due righe Pending preesistenti, nessun nuovo accodamento per la preview.
