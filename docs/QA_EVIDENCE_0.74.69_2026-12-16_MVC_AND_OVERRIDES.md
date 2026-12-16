# Collaudo Joomla — confini MVC e override

16 dicembre 2026, installazione isolata Joomla 6.2.2, Atum e Cassiopeia en-GB, candidata [0.74.69-dev, PR #1759](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431), head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Ruoli e dati sintetici. Nessuna modifica al core, pubblicazione, invio o accodamento.

## SECDEV-01 / AC-110 — accettazione integrale dei confini MVC nel pacchetto

| Criterio | Revisione del candidato e riscontro Joomla |
| --- | --- |
| `criterion_01` MVC Joomla | Nel sorgente esatto della candidata, `component/administrator/services/provider.php` registra MVCFactory, dispatcher e router Joomla; `CoursesModel` è un ListModel e le viste scheda corso e programma sono HtmlView Joomla. Sul pacchetto installato le normali voci menu nativo aprono catalogo, scheda, area personale e programma; il registro e le schermate Atum rispondono tramite il componente. |
| `criterion_02` Servizi condivisi nel container | Riviste le registrazioni dei servizi applicativi in `component/administrator/services/provider.php` e la loro esposizione dal componente. Gli esiti reali delle operazioni del pacchetto supportano il percorso: pubblicazione e migrazione del programma, persistenza del tentativo quiz e consegna PDF condizionata alla configurazione (verbali [quiz/percorso](QA_EVIDENCE_0.74.69_2026-12-16_QUIZ_PATHWAY.md) e [configurazione](QA_EVIDENCE_0.74.69_2026-12-16_SAFE_SETUP.md)). Non si inferisce l'iniezione dal solo browser. |
| `criterion_03` Presentazione separata da query e decisioni | La [CI della candidata](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/job/152963529823) riporta il controllo dei 55 template del pacchetto, 40 classi model e 37 controller. Nel Joomla reale, un Manager sintetico con accesso backend e **Manage enrolments** concesso solo sull'asset del corso A apre il suo registro, con lo storico 100% visibile; il normale URL del registro B restituisce 403. Ripristinate entrambe le deleghe e bloccato l'account. Il template indipendente ha effettivamente caricato gli otto override nativi indicati sotto; nel quiz rimane la risposta salvata e la tastiera opera l'indice dell'aula senza modificare le regole applicative. |
| `criterion_04` Nessun bootstrap MVC parallelo | Nel manifesto del candidato l'estensione è un componente Joomla; il provider passa al componente i factory/dispatcher nativi, senza un secondo motore per i percorsi verificati. La candidata è stata installata da **Extensions → Install** e amministrazione, menu, template e frontend sono stati esercitati nella stessa applicazione Joomla, senza bootstrap aggiuntivi. |

AC-110 riguarda il confine MVC del pacchetto 1.0.0. Non certifica la sicurezza di override di terze parti, una matrice ACL esaustiva, assessment indipendenti, pen test, WCAG o hosting di destinazione.

## Riscontro complementare JOO-02, UI-16 e UI-27 (parziale)

In Joomla è stato installato il template di prova indipendente `tpl_jdqa_contract`, ZIP SHA-256 `7deb7e3481d7baebc960ccca85267cc73f230b6d38a41f18aecb44b46b58ed5a`. In Cassiopeia il catalogo desktop mantiene titolo e card; con il template di prova, i marcatori di caricamento nel DOM attestano i singoli override PHP di catalogo, corso, aula, percorso, docente, preferenze, dashboard e quiz.

- **80 render effettivi** di queste otto viste in Chromium: 32 a 320/360/768/1280 CSS px, 24 con due fogli del template agganciati al Web Asset Manager a 360/768/1280, e 24 nelle stesse tre larghezze con solo `essential.css`. Nei campioni non si osservano overflow orizzontale o ID duplicati.
- A 360 px, Invio sul comando dell'indice dà `aria-expanded` false → true → false; nell'area preferenze, invio con casella richieste lasciata vuota mantiene il focus sul controllo con etichetta e non avvia il consenso. Il quiz visualizza ancora la risposta selezionata sotto i due CSS.
- Il template di prova è rimasto installato ma inattivo. Ripristinato **Cassiopeia - Default**, verificato l'assenza del contenitore QA sul catalogo. Non collaudati qui zoom 200%, lettori di schermo, dispositivi fisici o salvataggio positivo del consenso. Non attribuite ulteriori accettazioni per JOO-02, UI-16 o UI-27.
