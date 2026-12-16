# Verbale: fine pubblicazione, guide delegate e ritratto riservato

16 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, candidato [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/49662192830/artifacts/16936918431) da `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Istanza isolata, dati e account sintetici. Nessuna modifica al core, alla produzione o al rilascio, nessuna email inviata.

## QA-07469-AFTERNOON-PUBLICATION-END-CTA-DIVERGENCE — UI-14 / #1805

Con corso Published e iscrizioni attive, zona Europa/Roma, fine pubblicazione 16:00 e fine didattica 17:00 intorno alle 16:15 locali, il corso scompare dal catalogo pubblico. Due discenti (Not started / In progress) vedono erroneamente **Classroom access is currently unavailable** nella scheda personale, senza pulsante. Se si toglie solo la fine pubblicazione, Ricompare **Resume**; se la si reintroduce, lo stesso collegamento già raggiunto dell’aula resta fruibile all’iscritto. L’accesso applicativo e la CTA divergono. Ripetuto con zona globale UTC, date didattiche vuote e soltanto fine pubblicazione passata: stessa divergenza. Rimosse le date di prova e ripristinati i valori originali. [Issue #1805](https://github.com/jeckodevelopment/jd_learn/issues/1805).

L’esito positivo precedente di UI-14 sulla 0.74.38-dev rimane come evidenza storica; per la candidata corrente **AC-141 non è più integralmente superato** finché l’area personale non offre l’azione effettivamente autorizzata anche quando termina la sola pubblicazione.

## QA-07469-AFTERNOON-ROME-CALENDAR-VALIDATION — STA-01

Selezionata la zona Europe/Rome dall’editor. Una fine didattica prima dell’inizio viene rifiutata con indicazione esplicita, lasciando intatti i valori nel form. Riapertura dopo la correzione: zona e quattro valori locali persistenti. Ripristinati `Use global` (UTC), inizio originale e gli altri tre campi vuoti. Non attribuito un nuovo esito complessivo sul cutoff didattico per edizioni già assegnate: osservata l’aula, ma non verificata un’azione di completamento a finestra chiusa.

## QA-07469-AFTERNOON-DELEGATED-HELP-IT-EN — DOC-02 / DOC-08

Concessione temporanea al solo gruppo Manager del diritto di ingresso nell’interfaccia JD Learn, senza diritto aggiuntivo sulle opzioni o sulle iscrizioni. Login come Manager sintetico: le tre guide del Dashboard, Corsi e Programma del proprio corso sono leggibili; l’azione Opzioni non è disponibile. Nuovo login del medesimo account in italiano: i tre capitoli sono gli equivalenti locali it-IT, con titoli e selettori corretti. Ripristinato il permesso ereditato e rientrati come amministratore. Non equivale a walkthrough indipendente o collaudo con lettore di schermo.

## QA-07469-AFTERNOON-EMPTY-VIDEO-PROVIDER-HELP — DOC-06 / #1804

Con i provider disattivati, la nuova lezione Video mostra un selettore vuoto, ancora azionabile, senza `aria-describedby` e senza messaggio adiacente sul motivo o sulla configurazione necessaria. Riscontro sul DOM e sul form reso; non è una prova con lettore di schermo. [Issue #1804](https://github.com/jeckodevelopment/jd_learn/issues/1804). Nessuna nuova lezione o collegamento provider salvato.

## QA-07469-AFTERNOON-CONTACT-SPECIAL-ACCESS — CORE-13 / UI-24

Contatto nativo Joomla provvisorio, pubblicato con viewing level Special e stesso account sintetico del docente. Ospite e Registered vedono le iniziali, Manager autorizzato vede il ritratto. Il profilo rimane pubblico e non espone indirizzo o posizione del contatto per nessuno dei tre. Ripristinato il contatto di prova non pubblicato con livello Public. La prova riguarda la selezione del ritratto nella vista, non la protezione del file statico del Media Manager.

Nessuna nuova accettazione integrale in questo lotto; riaperta UI-14 per il difetto riprodotto.
