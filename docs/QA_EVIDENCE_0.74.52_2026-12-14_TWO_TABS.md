# Collaudo Joomla: due schede, un tentativo e un completamento

14 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.52-dev. Istanza isolata, discente sintetico iscritto a V5 di un corso con due lezioni testuali obbligatorie e un quiz a un solo tentativo. Invio globale disabilitato e notifiche esplicite del corso su No.

## PRO-06: progressi, quiz e completamento con due schede

1. Aprire la prima lezione in due schede dello stesso browser al 0%. Usare **Mark lesson as completed** in entrambe, senza aggiornare la seconda prima del secondo clic. Entrambe mostrano 33%, senza attribuire credito alla seconda lezione.
2. Aprire il quiz in entrambe con **Attempts: 0 / 1**. Usare **Start a new attempt** in entrambe, inizialmente ancora aperte. Entrambe arrivano ad **Attempt 1**, stessa riga in **Recent attempts**, stesso termine e conteggio 1 / 1.
3. Salvare la risposta QA con **Save answers** nella prima; ricaricare la seconda e verificare la selezione. Usare **Submit attempt** da entrambe, confermando ciascun dialogo. Entrambe mostrano **Passed: 1/1**, lo stesso tentativo e nessun nuovo tentativo disponibile.
4. Le due schede aprono l'ultima lezione al 66%. Confermare il completamento in ciascuna senza aggiornare preventivamente la seconda. Entrambe mostrano 100% e **Course completed. Your result has been saved.**. In **My Certificates** compare un solo attestato per quella iscrizione.

Esito positivo per questa ripetizione da schede dello stesso browser; non prova richieste realmente simultanee su due dispositivi, recupero dopo errori di rete o avanzamento/ripresa video con provider reale. Non registra accettazione integrale.

## CORE-10 e CORE-16: ripristino di un campo nativo con copia di lavoro aperta

1. Creare un campo Joomla **Text** nel contesto **Courses**. Salvare nell'editor del corso pubblicato i valori `Snapshot A` e `Snapshot B` in revisioni distinte.
2. Da **Versions**, ripristinare la revisione A. In **Custom fields** torna `Snapshot A`.
3. Aprire **Edit curriculum** e aggiungere un modulo sintetico soltanto alla copia di lavoro V6, senza pubblicarla. Tornare all'editor, salvare un nuovo valore B e ripristinare nuovamente la revisione con il valore A.
4. Il campo torna ad A anche con la bozza aperta. Nel programma V6 rimane **Draft** e mantiene il nuovo modulo. Lo stato del corso rimane **Published** e il discente già completato continua a vedere un attestato.

Esito positivo limitato al campo testo e al ripristino da amministratore. Non sono stati verificati campi multipli, ruoli delegati, snapshot dei campi sulle diverse versioni pubblicate, check-in concorrente o permesso di modifica del campo.

### Campo lista multiplo con un unico valore

Creare un campo lista Joomla con **Multiple = Yes** e due opzioni. Sul corso salvare prima solo A e poi solo B. Ripristinare da **Versions** la revisione con A. Nell'editor **Custom fields** A è l'unico valore selezionato; B rimane un'opzione non selezionata. Prova svolta da amministratore, con la bozza V6 ancora aperta.
