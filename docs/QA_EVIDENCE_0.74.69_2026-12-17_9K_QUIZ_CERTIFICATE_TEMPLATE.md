# Verbale Joomla supplementare: quiz, permessi, attestato e template

17 dicembre 2026, circa 21:16–21:29 UTC. Joomla 6.2.2 su istanza temporanea, JD Learn 0.74.69-dev, [artefatto candidato #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Dati sintetici. Tutti i riscontri sono parziali; nessuna nuova accettazione (120/234).

## Banca domande e conferma di pubblicazione

In amministrazione italiana, creata una categoria di domande e una domanda a scelta singola. La revisione v1 sospesa non era selezionabile nell’editor quiz. Pubblicata la domanda tramite il normale editor, v2 era selezionabile ed è stata usata nel quiz della V4 del corso #1. La lista italiana espone il tipo grezzo `single · v2` ([#1924](https://github.com/jeckodevelopment/jd_learn/issues/1924)).

La V4 ha conservato le assegnazioni precedenti V1/V2/V3. Rimuovendo dalla bozza il solo collegamento al materiale in quarantena #4, il controllo di pubblicazione si è sbloccato; il PDF privato pronto #3 è rimasto. Pubblicazione esplicitamente confermata. Avviso al singolare errato nelle verifiche EN su V2/V3 (`1 enrollments retain...`) e IT su V4 (`1 iscrizioni manterranno...`), [#1923](https://github.com/jeckodevelopment/jd_learn/issues/1923). Nessuna correzione o chiusura dei ticket.

## Timer e Scheduler manuale

Discente Registered #254, iscrizione #4, corso #1 V4, lezione #9: una domanda v2, soglia 70%, 60 secondi, tre tentativi. Il primo tentativo è iniziato alle 21:17:45 UTC con scadenza alle 21:18:45. Selezionata la risposta corretta **Tre**, confermato **Save answers**, poi il discente è tornato alla scheda del corso, senza riaprire il quiz prima dello Scheduler.

- 21:18:02: task nativo #5 eseguito manualmente prima della scadenza, codice 0; revisione amministrativa `#1 Open —/1`.
- Dopo le 21:18:45, prima della seconda esecuzione, la revisione era ancora Open. L’esecuzione manuale successiva ha restituito codice 0 e chiuso il solo tentativo in `#1 Expired 1/1` sulla risposta già salvata.
- Ripetizione circa alle 21:18:58: stesso tentativo e punteggio, consumo 1/3. Tornando al quiz comparivano **Passed 1/1**, **Time expired** e storico **Expired**.

Task #5 riportato a Disabled. Il task email #4 è rimasto disabilitato con ultima esecuzione Never; invio globale disattivato e nessun invio. Non verificati cron, altri motori di scheduling, SMTP o storage.

## Editor video e separazione dei permessi

Gruppo sintetico #11 figlio di Manager: concesso temporaneamente solo **Access Administration Interface** per JD Learn, senza concedere ACL, Options o altri permessi aggiuntivi. Operatore #255, Registered e membro del gruppo sintetico, non Super User. In amministrazione inglese ha aperto la dashboard e l’editor della lezione video nella bozza V5. Selettore non attivo e aiuto accessibile con tutti i provider disabilitati; nessun campo segreto, password o token nell’editor. Il pulsante Options non appariva e l’apertura ordinaria della pagina nativa Options restituiva 403. Diagnostica consultabile limitata ai riepiloghi sanificati di provider e task; nessuna credenziale o dettaglio di coda/storage visibile.

Concessione riportata a Inherited. Rimosso il gruppo dall’account #255 e bloccato l’account; la lista mostrava solo Registered e l’azione Unblock. Nessun provider abilitato o riferimento a segreti cambiato; non provati segreti reali, provider attivi, cache o log.

## Attestato storico dopo rinomina

Corso #2 V1, una lezione richiesta, attestati globali disattivati e override del corso attivo. Iscrizione sintetica #5 al 100%; in **My certificates** una riga con titolo originale accentato e codice, quindi **Generate PDF** e **Download PDF**. Rinominato il corso e disabilitata l’emissione nell’override. La riga storica dell’intestatario ha mantenuto titolo e codice originari. PDF di una pagina, 1.589 byte, identico prima e dopo, SHA-256 `848d94a902d29dda7cbab547ec911af397fcae8567786fb2c288a811f909f2e4`; l’estrazione testuale ha conservato accenti, titolo originale e nome. Nessuna prova di nuova emissione dopo il cambio.

## Template indipendente e tastiera

Template sintetico indipendente, stile #13, temporaneamente predefinito. Chromium desktop, iframe CSS da 320/360/390/768/1280 px; sei viste: catalogo, scheda corso, aula, revisione quiz, dashboard personale, preferenze. In tutte le 30 combinazioni: un H1, nessun overflow orizzontale di documento o body, nessun pulsante o link visibile oltre il bordo destro. Una barra verticale può ridurre la larghezza interna fino a 15 px.

A 320 px, nell’aula il programma inizialmente chiuso si è aperto con Invio senza overflow e richiuso con Spazio. Quiz invariato (1/3, **Passed 1/1**, **Time expired**), senza avviare tentativi. Nelle preferenze, due toggle con Spazio hanno lasciato la casella vuota; nessun invio del modulo. Ripristinato Cassiopeia #11 come predefinito per tutte le pagine; stile #13 non assegnato e menu nativo nuovamente visibile. Non sono prove su dispositivi reali, zoom browser, lettori di schermo, conformità WCAG o conferma/revoca del consenso.
