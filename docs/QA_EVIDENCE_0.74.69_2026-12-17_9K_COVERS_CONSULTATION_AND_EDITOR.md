# Collaudo Joomla 9K: copertine, sola consultazione ed editor nativo

17 dicembre 2026, 22:46–22:54 UTC. Istanza effimera Joomla 6.2.2 con Atum/Cassiopeia e soli dati sintetici. [Candidata 0.74.69-dev, PR #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775). Sei riscontri parziali; nessuna nuova accettazione, 120/234 invariate. Nessuna modifica alla produzione, al canale stabile o al core Joomla.

## Copertina informativa e fotografia di versione

Il PNG sintetico 160×96 salva titolo alternativo informativo e appare subito nel dettaglio; la griglia del catalogo rimane sul segnaposto con Show cover Use Global (Yes). La revisione V2→V3 conserva un iscritto per V1 e V2 ma non mostra la modifica della copertina. Dopo pubblicazione V3, il catalogo rende lo stesso PNG, stesso alt e loading=lazy. Nessun iscritto V3. I due completamenti V1/V2 restano al 100% e con orari invariati. Differenza di tempi e anteprima annotata in #1940.

## Copertina decorativa e ripristino

Impostato Decorative Yes con testo alternativo precedente: il valore si normalizza vuoto e il dettaglio rende alt="". Rimossi copertina e alt, ripristinato Decorative No; V4 pubblicata, dettaglio senza copertina e catalogo nuovamente con segnaposto. Le coorti V1/V2 non sono migrate; il PNG innocuo resta nel laboratorio perché referenziato da V3.

## Prima pubblicazione in sola consultazione

Nuovo corso C sintetico con un modulo, due lezioni testuali non vuote e facoltative, nessun prerequisito o quiz. Consultation only supera il controllo preliminare e la prima pubblicazione nativa V1. Il discente Registered #257 usa Enroll and start e legge i due contenuti; non compaiono barra di avanzamento o comando di completamento. Roster: un solo record Active #10 V1 senza completamento o percentuale. Retest positivo circoscritto; non spiega né chiude #1763.

## Ammissioni e ripresa in sola consultazione

Close new admissions con conferma nativa: un iscritto e zero quiz. Il non iscritto #251 aggiorna normalmente la scheda pubblica e vede New admissions are closed, senza Enroll and start; l’iscritto #257 conserva Resume sulla seconda lezione. Rimane il solo record #10 Active. Open admissions ripristina l’opzione iniziale; audit visibile e outbox 0. My courses mostra In progress, Classroom available e Progress not applicable; My learning riprende la seconda lettura senza barra di progresso. Nessun invio o tentativo su moduli obsoleti.

## Anteprima testuale ospite pubblicata e ritirata

V2 in bozza: abilitate le anteprime pubbliche, selezionata solo Reading One; l’ospite vede i due titoli ma non Open preview. Dopo revisione con una lezione modificata e coorte V1 conservata, la V2 pubblicata mostra Open preview solo accanto a Reading One. Il clic normale presenta il testo originale e il login, senza iscrizione, progresso o completamento; roster ancora soltanto #10 V1. In V3 rimosse l’opzione generale e la spunta di lezione: dopo pubblicazione, il corso resta pubblico e il collegamento sparisce. Nessuna verifica di URL precedenti o percorsi nascosti.

## Toggle Editor e confronto con Joomla nativo

Nei campi Full description di JD Learn e corpo della lezione, Toggle Editor rende il textarea visibile e utilizzabile con tabindex=0, ma rimane aria-hidden=true e manca dallo snapshot di accessibilità. Controllo indipendente con un nuovo articolo non salvato in Content → Articles: stesso comportamento sul textarea nativo; Cancel lascia Articles vuoto. Riscontro annotato su #1941; non attribuisce la causa al componente, non certifica il comportamento con tecnologia assistiva reale e non cambia lo stato dell’issue.
