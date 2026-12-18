# Verbale Joomla 0.74.69-dev – Scheduler nativo e scadenza quiz

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Scheduler prima e dopo la scadenza

Sul sito appena installato, la diagnostica distingueva plugin disponibili da attività configurate. Unica attività già registrata: posta JD Learn, Disabled/Never. Creata soltanto un'attività sintetica per scadere i tentativi quiz, con regola Manual Execution. Dopo un ordinario salvataggio della prima risposta, l'esecuzione manuale prima della scadenza ha restituito Completed ed exit 0 senza chiudere il tentativo; ID, contatore 1/2, risposta e scadenza invariati. In una seconda scheda della stessa sessione si vedevano lo stesso tentativo e la stessa risposta, non un nuovo tentativo.

Chiusa la seconda scheda e lasciato il quiz in quella principale. Eseguita l'attività a scadenza ormai passata, prima di riaprire l'aula dal discente. Il registro amministrativo riportava come attività la scadenza esatta, iscrizione ancora Active/In progress 0%. Tornando dal normale percorso dell'aula, un solo tentativo risultava Expired 1/4, il contatore era ancora 1/2 e l'attesa impostata era rispettata. Una terza esecuzione manuale ha lasciato identici esito, ID e contatore. Disabilitata la sola attività sintetica. Nessuna prova di cron, errore storage, rete o dispositivi separati.

## Riscontro in sola lettura della coda

L'attività di posta preesistente è rimasta Disabled/Never, invio Joomla disabilitato. La coda aveva tre righe sintetiche mascherate Pending con zero tentativi; filtro course.completed mostrava una sola riga. Non eseguiti invio, worker o retry SMTP.

## Anteprima dei materiali nelle tre versioni

Con consegna protetta PHP temporaneamente attiva, nella V1 la scheda ospite non mostrava i due allegati sintetici. Nella V2 in bozza reso esplicitamente pubblico solo B e abilitata la regola di anteprima; ospite ancora senza link. Pubblicata V2 dopo conferma delle due assegnazioni V1 preservate: scheda ospite con il solo B, scaricato dal link nativo e confrontato byte per byte con il TXT sintetico da 60 B. A non elencato.

Il nuovo discente V2 vedeva invece la sola risorsa privata A nei materiali del corso e ha scaricato 51 B identici alla fixture dal collegamento nativo; progresso 0%. Nella V3 in bozza tolto il flag pubblico solo a B: fino alla pubblicazione l'ospite vedeva ancora B della V2. Dopo pubblicazione V3 la scheda ospite non mostrava più link; nuovo login dello stesso discente V2 riapriva l'aula già assegnata, 0%, con A ancora scaricabile e identico. Le due iscrizioni V1 e quella V2 sono rimaste assegnate. Ripristinata la consegna PHP disabilitata: il link privato non era più disponibile, metadati preservati. Nessun test scanner, cloud, URL costruito a mano o accettazione piena.

## Azione di anteprima etichettata Save

Atum in inglese, pagina Category dependencies, categoria con un solo corso. Il pulsante di selezione sorgente mostra «Save», ma sia da tastiera sia con il puntatore l'azione nativa apre soltanto l'anteprima tramite GET. La ricollocazione dei riferimenti è una seconda azione distinta, «Reassign references», non eseguita durante questa prova. Nessuna modifica persistente. Difetto di etichetta, non un errore di ricollocazione ([#2003](https://github.com/jeckodevelopment/jd_learn/issues/2003)).

## Iscrizioni per edizione e schede indistinguibili

Il medesimo discente sintetico aveva già un'iscrizione V2/E2 Active 0%. Dall'anteprima nativa di iscrizione amministrativa è stata offerta e confermata una sola nuova iscrizione V3/E3; il registro è passato da tre a quattro righe, entrambe le assegnazioni di quel discente Active 0%. Ripetendo il controllo dello stesso utente e della stessa E3 compare «already enrolled», senza Confirm, conservando assegnazioni/progressi e senza duplicati.

In Cassiopeia, sotto Not started, My courses presentava due schede indistinguibili: stesso titolo, 0%, Classroom available e Start senza etichetta di edizione/versione o titolo/etichetta accessibile distintivi. Aperte entrambe con tastiera, una andava effettivamente all'aula V3, che mostrava A/B privati, l'altra alla V2 con A soltanto. Consegna PHP disabilitata. La separazione era corretta nel registro e nelle due aule; il difetto riguarda la scelta nel frontend ([#2004](https://github.com/jeckodevelopment/jd_learn/issues/2004)).
