# Profili e associazioni docente

Creare un profilo, collegare facoltativamente l’account Joomla e associarlo ai corsi dalla sezione **Docenti** nella scheda **Corso** dell’editor. Per un corso nuovo salva prima il corso. Il form non espone una categoria: per i nuovi profili il server usa il contenitore tecnico predefinito; i profili esistenti conservano la categoria tecnica e le relative ACL. La lista non offre filtro, colonna o ordinamento per categoria. I campi si gestiscono da JD Learn → Campi aggiuntivi nella sidebar: il filtro contesto nativo di com_fields include Docenti (`com_jlms.teacher`) oltre a Corsi e Lezioni.

La segreteria può definire campi testo, email o altri tipi installati, con lingua, accesso e ACL native. La presentazione di base, la foto e il sito rimangono disponibili. La pubblicazione dei valori aggiuntivi rispetta le ACL dei campi. Il docente collegato può modificare il proprio profilo con core.edit.own e i valori dei campi autorizzati con core.edit.value. La segreteria conserva jlms.teachers.manage e i normali permessi core. Dal frontend la biografia è in testo semplice: salva gli a capo, ma rimuove la formattazione dal testo incollato.

Le nuove voci di menu Pagina docente e Corsi di un docente usano il profilo selezionato. I corsi elencati sono solo quelli visibili all’utente corrente. La pagina completa include presentazione, foto e campi aggiuntivi. Le associazioni preesistenti e le categorie tecniche restano conservate per compatibilità.

Le schede pubbliche mostrano il profilo corrente. Gli snapshot delle versioni didattiche già pubblicate rimangono congelati per lo storico degli iscritti.


## Gestione amministrativa e conteggio corsi

Dopo **Non pubblicare**, la lista mostra i profili non pubblicati mantenendo la ricerca corrente. **Ripristina** è disponibile nel Cestino: il profilo ripristinato diventa non pubblicato e scompare dal Cestino.

La lista Docenti usa Search Tools e toolbar Joomla. La colonna Corsi conta le associazioni ai corsi che l’utente può gestire; il collegamento apre Corsi con il filtro Docente selezionato. La lista Corsi offre lo stesso filtro, combinabile con ricerca e filtri esistenti. I risultati restano limitati ai corsi gestibili dall’utente e le etichette della vista sono tradotte nella lingua amministrativa. La prova completa è in [QA_TESTBOOK.md, scenario #377](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/QA_TESTBOOK.md#issue-377--vista-docenti-stato-e-conteggio-corsi).

## Schermata illustrativa accessibile

L’illustrazione schematica seguente mostra un profilo docente pubblico con presentazione e corsi visibili. I dati sono fittizi; il collegamento **Modifica il profilo** compare nella UI solo agli utenti autorizzati. La descrizione alternativa esplicita i contenuti principali.

![Illustrazione del profilo pubblico docente con presentazione, collegamento di modifica condizionato all’autorizzazione e corsi accessibili.](assets/doc03/teacher-profile.svg)

La vista pubblica mostra solo i campi e i corsi accessibili al visitatore. Il docente collegato può modificare il profilo solo nei limiti dei permessi Joomla assegnati.


Il router distingue i due layout nativi del docente anche quando il profilo selezionato ha lo stesso ID. Il cambio lingua conserva il layout corsi o pagina completa, non l'Itemid sorgente. Verificare entrambi i menu in IT/EN con SEF attivo/disattivo, accesso ospite e accessi diretti; la vista corsi non mostra presentazione/campi.

## Elenco, profilo e modifica frontend

Il menu Elenco docenti consente foto, sintesi, conteggi e ricerca configurabili. I conteggi derivano dalla proiezione autorizzata del catalogo, l'ordinamento è alfabetico e la ricerca del nome è letterale. Il profilo completo e il layout Corsi per docente mostrano le card comuni senza ripetere il docente corrente, con eventuali co-docenti pubblicabili. Le opzioni menu controllano foto, conteggio, ricerca, cover e sintesi dei corsi. Per la modifica frontend il form Joomla include nome pubblico, biografia, immagine/alt, sito e campi nativi autorizzati: i dati di account, alias, stato, lingua, livello di accesso e tag si gestiscono solo in amministrazione. La foto è selezionata tramite il campo media nativo e convalidata dal server; l'anteprima mostra il ritratto corrente. Salvataggio e annullamento usano POST con CSRF. La biografia mantiene il campo nativo e il filtro server; nessun esito di collaudo AC-149–151 è anticipato.
