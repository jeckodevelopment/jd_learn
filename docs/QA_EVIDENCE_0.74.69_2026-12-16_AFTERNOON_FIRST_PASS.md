# Collaudo Joomla: nuova installazione, revisione e completamento testuale

16 dicembre 2026, 12:30–12:40 UTC. Joomla 6.2.2, Atum/Cassiopeia e pacchetto JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Installazione pulita ospitata e dati sintetici.

## Revisione e pubblicazione

Installazione mediante **System → Install → Extensions → Upload Package File**: messaggio Joomla **Installation of the package was successful**. Aperta la dashboard di JD Learn. Creata una categoria nativa, un corso con descrizione completa, un modulo e due lezioni testuali obbligatorie. In **Curriculum → Preliminary checks** non risultavano blocchi strutturali. Con **Send for review → Execute transition**, V1 è passata **In review**, ancora **Unpublished**; l'interfaccia indicava che il programma non era modificabile e non presentava i comandi di modifica delle lezioni. **Return to draft → Execute transition** ha ripristinato **Draft**. **Approve and publish → Execute transition** ha reso V1 **Published**. La sequenza non verifica altri ruoli, gli aggiornamenti o la distribuzione stabile. La dicitura amministrativa **1 modules · 2 lessons** riappare: già tracciata in [#1760](https://github.com/jeckodevelopment/jd_learn/issues/1760).

## Percorso di uno studente sintetico

Account Joomla nel solo gruppo **Registered**. Dalla voce pubblica di catalogo il corso pubblicato risulta visibile; **Enroll and start** apre l'aula allo 0% senza completare l'attività al solo ingresso. **Mark lesson as completed** sulla prima lezione porta a 50%; **Next lesson** apre la seconda, mostra ancora 50% e offre **Previous lesson**. Dopo il comando sulla seconda lezione e il reload, progresso 100%, entrambi gli elementi **Completed** e messaggio **Course completed. Your result has been saved.** Non verificati video, quiz, rete interrotta o dispositivi distinti.

## Preferenze e posta

Voce Joomla **JD Learn preferences** con accesso **Registered**, titolo browser distinto da un H1 unico. A 1363 CSS px non si rileva overflow orizzontale. Il modulo principale non contiene campi nome o email; unica scelta facoltativa separata dai messaggi operativi. Spazio seleziona e deseleziona la casella; Invio su **Request subscription** a casella vuota lascia il focus sul controllo e segnala valore richiesto. Non richiesta la sottoscrizione positiva: nessuna email di conferma generata. Impostato **Send Mail** su No prima di installare e disattivati gli eventi operativi JD Learn prima dell'iscrizione. **Email outbox** mostra **Messages: 0**, task/plugin disattivati, **Last execution: Never** dopo il completamento. Salvataggio positivo, persistenza del consenso e copertura viewport restano distinti. Non promosse accettazioni integrali in questo lotto.

## Pubblicazione V2 e due iscritti separati

Da V1 pubblicata, **Edit curriculum** apre V2 Draft con una copia delle due lezioni. Modificati titolo e contenuto della prima lezione solo in V2. Prima della pubblicazione, il primo discente ricarica l'aula e mantiene la V1 al 100%, senza la modifica. **Review programme update** confronta V1 e V2, indica **Lessons: 0 added / 1 modified / 0 removed** e mostra un'iscrizione che resta su V1. Dopo conferma esplicita e **Publish update**, l'aula storica rimane al 100% con la V1, mentre un secondo discente Registered entra via **Enroll and start** allo 0% vedendo titolo e testo modificati della V2. Non provati migrazione esplicita, attestati, quiz né tutti gli oggetti editoriali.
