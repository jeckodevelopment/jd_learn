# Collaudo Joomla — storico del corso e ripresa dopo sospensione

15 dicembre 2026, 13:29–13:41 UTC. Joomla 6.2.2, Atum/Cassiopeia, PHP 8.4.28 x86_64, MariaDB 11.4.12, Chromium. Candidata 0.74.67-dev, commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10` (#1703) e pacchetto SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Dati sintetici; Send Mail No, tutti i 15 eventi del corso a No. Nessun servizio esterno, modifica al core o invio di email.

## Storico editoriale e assegnazioni (CORE-16, esito parziale)

1. Il primo discente Registered completa l'unica lezione obbligatoria di V1 e vede 100%. L'amministratore apre **Edit curriculum**, ottiene una copia V2 e vi aggiunge una seconda lezione obbligatoria.
2. **Publish update** presenta l'impatto su un'iscrizione V1 e richiede conferma esplicita che le iscrizioni esistenti conservino la versione. Dopo la pubblicazione, l'iscritto storico conserva il 100% in V1, senza la lezione di V2. Un nuovo iscritto parte in V2 dallo 0% ed è al 50% dopo la prima delle due lezioni.
3. **Teaching versions** → V1 → **Recover as a new draft**: V3 resta Draft e contiene la struttura originale senza la seconda lezione. V2 resta Published. La classe del nuovo iscritto mostra ancora la seconda lezione e il 50%.
4. Cambio provvisorio del titolo del corso, poi Joomla **Versions** → **Restore** della revisione precedente: torna il titolo originario e l'iscrizione V2 resta al 50%. Nel registro entrambe le versioni rimangono assegnate. Il Manager sintetico con configurazione predefinita non accede all'editor: questo verifica il diniego predefinito, **non** il check-out concorrente di un Manager abilitato.

Non si conclude CORE-16: mancano i residui di concorrenza per editor abilitati e la verifica completa delle relazioni e dei risultati storici per tutte le entità.

## Area personale durante sospensione e riattivazione (STU-01, esito parziale)

1. In **Suspension and reactivation** per la sola iscrizione V2, anteprima **Active → Suspended** e progresso conservato **1/2**. Impostati motivo interno sintetico e conferma esplicita; transizione visibile nello storico.
2. **My courses** in inglese conserva **Course progress: 50%**, mostra **Enrollment suspended** e **Contact the course manager to review the suspended enrollment** senza azione **Resume** e senza esporre il motivo interno.
3. Dopo riattivazione esplicita torna **Resume** al 50%. Il link apre la lezione testuale precedente, già completata; **Next lesson** apre la seconda lezione. Il suo completamento porta l'aula e il registro all'esito **Completed · 100%**, preservando la distinta iscrizione storica V1 al 100%.
4. Prima della seconda iscrizione, l'area **My learning → Completed** del primo discente mostrava il corso al 100% con **Review** anche dopo logout/login.

Prova limitata a testo, en-GB e sospensione/riattivazione. Non dimostra che **Resume** apra direttamente la prossima lezione né tutte le cause di indisponibilità; non modifica le accettazioni già acquisite.

## Duplicazione e richieste di iscrizione (AUT-01 e STU-01, esiti parziali)

- Dalla V2 pubblicata, **Duplicate course** crea un nuovo corso V1 Draft, con una sezione e le due lezioni attese. Il registro del nuovo corso è vuoto; i due esiti del corso sorgente rimangono al 100%. La copia conserva le 15 notifiche su No, come verificato esplicitamente prima di submit e decisioni. Non essendoci quiz o attestati nella fixture, non si inferisce il loro comportamento.
- Sul nuovo corso impostato **Request with approval** e pubblicato, il discente usa **Request enrollment**. Nel backend compare una sola richiesta in **Pending enrollment requests (1)**, senza iscrizione attiva. In **My courses** è visibile **Enrollment requests awaiting approval**, con la scheda collegata e l'indicazione di attendere la decisione. L'altro corso completato rimane al 100%. Ricollaudo positivo della mancata presenza osservata in #1651.
- **Reject request** non crea una riga di iscrizione. La scheda comunica **Your enrollment request for this course was declined.** Un secondo account, autorizzato per il corso, chiede l'iscrizione e riceve il riscontro **Your enrollment request is awaiting approval**; la scheda non espone Start. **Approve enrollment** crea una sola iscrizione attiva al livello previsto. La scheda offre **Start** e l'aula apre la prima lezione e mostra **Course progress: 0%**.
- Rilievo tecnico distinto: un primo tentativo di duplicazione da pagina aperta prima di logout/login è stato rifiutato per token Joomla non valido (403), senza nuove righe. Aprendo normalmente la V2 nella sessione corrente, la stessa operazione riesce. Non è stato alterato alcun token o parametro e il comportamento non è registrato come difetto.
