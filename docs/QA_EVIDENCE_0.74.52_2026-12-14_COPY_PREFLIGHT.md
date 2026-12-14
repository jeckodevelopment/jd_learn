# Collaudo Joomla: copia editoriale e correzione in preflight

14 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.52-dev. Istanza di prova e dati sintetici. Invio globale disabilitato. La copia non è stata pubblicata.

## AUT-01: copia senza storico degli iscritti

Dalla versione 6 pubblicata di un corso sintetico, aprire **Duplicate course**, indicare un titolo distinto e confermare la copia. La copia ha un nuovo identificativo, **Version 1 · Draft** e gli stessi due moduli e quattro lezioni. Il registro della copia indica **Matching enrollments: 0**. Il catalogo del discente mostra l'originale e non la copia. Il registro originale conserva cinque iscrizioni; il discente controllato resta assegnato alla V5 con 100%. Non attestati permessi ereditati, copia dei docenti o dei materiali (assenti nella fixture).

## AUT-03: modulo incompleto, correzione e anteprima

Aggiungere un terzo modulo vuoto alla copia. **Preliminary checks** mostra **Items to fix before publication** con **Each module must contain at least one lesson.** Salvare una lezione testuale nel modulo. La condizione scompare e rimangono gli avvisi facoltativi; il programma conta tre moduli e cinque lezioni e rimane **Draft**. Aprire **Editorial preview**, selezionare la lezione nuova e leggere il contenuto. Nessuna azione di completamento presente; il registro dopo l'anteprima mostra ancora zero iscrizioni. Non è stato eseguito il controllo finale di pubblicazione su questa copia.

## Controllo dell'edizione originale

Nella V6 originale è stata aggiunta una lezione a un nuovo modulo. La revisione di pubblicazione indica esplicitamente V5 → V6 e preserva le assegnazioni; dopo **Publish update**, l'editor mostra **Version 6 · Published**. Il discente con assegnazione V5 accede tramite **Review**, rimane a 100% con il quiz storico e senza la nuova lezione, e conserva il suo unico attestato con lo stesso codice. Il registro azioni Joomla mostra la transizione di pubblicazione per la V6. Questo non è un aggiornamento del pacchetto.

## LIFE-02 e CORE-01: cancellazione nativa dopo ricollocazione esplicita

Creare una categoria temporanea nativa Joomla e spostarvi soltanto la copia in bozza. Cestinare la categoria, filtrare **Trashed**, selezionare solo tale categoria e chiedere **Delete**. Dopo la conferma, il sistema mostra **The category or one of its subcategories has JD Learn references. Explicitly reassign the content before deleting it.** e conserva categoria, copia e associazione. Ripubblicare la categoria, aprire **Access and publication** della copia e scegliere esplicitamente la categoria originale. Tutti i contatori della categoria temporanea sono zero; cestinarla e cancellarla. Joomla mostra **Category deleted.**; nella lista Corsi restano entrambi i corsi nella categoria originale. Collaudo limitato alla dipendenza con un corso in bozza; non attesta gerarchia, ACL delegati, profilo docente e PDF storico.

## DAT-01: input ai limiti nel normale editor Joomla

Sulla sola copia in bozza, salvare un titolo composto da spazi: JD Learn rifiuta il salvataggio. Ripristinare il titolo e provare una descrizione breve di 501 caratteri con marcatore finale: errore esplicito, testo completo ancora nel form, marcatore incluso. Una variante di 500 caratteri si salva integralmente. Impostare durata -1: salvataggio rifiutato, valore rimane nel form. Ripristinare descrizione originale e durata vuota, salvare con **Save & Close**. Non testati alias, filtri di sanitizzazione o vincoli server per opzioni assenti dal form.

## LCM-01: archiviazione e riapertura esplicita

Dalla versione 6 pubblicata dell'originale usare **Archive course**. La scheda non compare più nel catalogo; dal profilo del discente l'attestato resta reperibile. Usare **Restore course**: torna lo stato Published e il catalogo rende di nuovo visibile la scheda, ma indica che l'aula non è attualmente disponibile. In **Course availability** leggere l'impatto (cinque iscritti, zero tentativi aperti in questa prova), poi eseguire **Resume course** e **Open admissions** con motivazioni distinte e conferma. Entrambe le azioni compaiono nel registro operativo. Il discente torna nell'aula V5 da **Review**, a 100% e con il quiz storico, senza lezione aggiunta alla V6. La prova non copre tentativi aperti, cache o ruoli delegati.
