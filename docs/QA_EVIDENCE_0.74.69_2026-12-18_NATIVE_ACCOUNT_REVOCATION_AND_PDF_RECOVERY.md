# Verbale Joomla 0.74.69-dev – Blocco account e recupero PDF mirato

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Blocco Joomla durante un quiz

Sul secondo tentativo cronometrato del discente V2 è stata salvata Four, con conferma e scadenza annotata. L'amministratore ha bloccato l'account sintetico soltanto dalla lista Joomla Users. Nell'aula ancora aperta, l'ordinario salvataggio di Five ha restituito «Quiz access is unavailable. Reload the page after access is restored»; Five è rimasta nel form, Save e Submit disabilitati, nessun messaggio di successo. Dopo lo sblocco, il reload della vecchia sessione ha richiesto una nuova autenticazione; il nuovo login ripristinava Four, identico contatore 2/2 e stessa scadenza. La prova è stata completata regolarmente 4/4 entro il timer, con l'esito precedente 1/4 ancora visibile. Nel registro V2 Completed 100%, V3 0%, V4 50%, senza nuove iscrizioni o migrazione. Nessuna prova per tutte le route, token esterni o dispositivi.

## Recupero PDF selettivo su un attestato già disponibile

Con attestati temporaneamente abilitati ed evento di disponibilità disabilitato, emessi eccezionalmente due documenti sintetici con consenso e motivazione espliciti, mantenendo le date storiche. Site Send Mail No, task posta Disabled/Never. Il primo titolare vedeva il solo suo documento ed eseguiva Generate PDF. Nel registro ID1 era Available, ID2 ancora PDF pending. Bulk Full regeneration nell'intervallo 1..1 ha trovato un solo documento dopo la prima generazione; confermato il job 0/1, un'esecuzione di una attività Joomla Manual Execution con massimo 1 ha completato 1/1.

I normali download del titolare prima e dopo il job erano identici byte per byte e SHA-256, entrambi PDF 1.4 da una pagina e 1.579 B (SHA-256 `f6a951345b736542c1a7e7336320bb65e6cfacd7b6e97f04d87c9320772fed57`). ID1 conservava data originaria e Available; ID2 era ancora Pending. Disabilitata la sola attività temporanea, ripristinati opzioni attestati e notifica e sito con invii spenti. Nessun test di crash, cron, backup o SMTP; nessuna correzione di [#2007](https://github.com/jeckodevelopment/jd_learn/issues/2007).

## Due documenti, una unità per esecuzione

Ad opzioni globali già ripristinate, il secondo titolare ha generato il proprio PDF storico dal normale My Certificates. Entrambi disponibili, la nuova anteprima per 1..2 ne contava due. Job separato accodato a 0/2; stessa attività manuale riabilitata temporaneamente, massimo uno: prima esecuzione Queued 1/2, seconda Completed 2/2, terza Completed 2/2 invariato. Nessuna nuova emissione. Il PDF 1.4 di ID2 prima/dopo era di una pagina e 1.580 B, identico byte per byte (SHA-256 `3d5d24bbc1b14f7764139ace6ab2ef5a5bb87638d344cca4f72380c4bee12aa1`). Attività temporanea nuovamente disabilitata, posta Disabled/Never, filtro evento certificate.available senza righe. Nessuna deduzione su batch interrotti o crash.
