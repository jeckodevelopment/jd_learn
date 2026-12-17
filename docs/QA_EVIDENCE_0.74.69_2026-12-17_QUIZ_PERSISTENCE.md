# Verbale Joomla del 17 dicembre 2026: persistenza del quiz dopo il logout

- Finestra di prova: 10:03–10:14 CET.
- Joomla 6.2.2, Atum (amministrazione) e Cassiopeia (sito).
- JD Learn 0.74.69-dev, [artefatto CI](https://github.com/jeckodevelopment/jd_learn/actions/runs/50001132000/artifacts/17092011303) della #1845: checksum interno verificato.
- Dati sintetici: discente Registered; edizione V1 pubblicata con lezione di testo e quiz obbligatori, una risposta singola. Invio Joomla disabilitato; nessun invio. Le azioni ordinarie hanno registrato automaticamente eventi in attesa per indirizzi esclusivamente sintetici; task di invio disabilitato, zero tentativi.

## STU-03: ripresa dopo nuova autenticazione

| Passo | Riscontro |
|---|---|
| Aprire il corso come discente e scegliere **Enroll and start**. | Iscrizione riuscita; avanzamento iniziale 0%. |
| Nella lezione di testo scegliere **Mark lesson as completed**. | Avanzamento al 50%. |
| Nel quiz scegliere «Confermata» e **Save answers**. | Riscontro live **Answers saved**. |
| Effettuare il logout dal quiz. | Logout riuscito; la destinazione torna al quiz protetto e mostra 401. Anomalia distinta [#1847](https://github.com/jeckodevelopment/jd_learn/issues/1847). |
| Tornare manualmente alla home, autenticarsi e riaprire lo stesso quiz. | La risposta salvata risulta ancora selezionata nella nuova sessione dello stesso browser. |
| Consegnare il quiz e scegliere **Back to the lesson**. | Risultato 1/1; aula al 100%, entrambe le attività completate. |

**Esito:** QA-STU-07469-QUIZ-REAUTH-SAME-BROWSER supera il campione di persistenza con nuova sessione. STU-03 resta **Parziale**: nessun cambio di dispositivo, perdita di rete, retry o ripresa da posizione video. Il 401 segue l’uscita riuscita, non dimostra perdita della risposta. Nessuna nuova accettazione o modifica applicativa.

## CORE-10: campo nativo di lezione e versioni

Finestra del supplemento: 10:14–10:18 CET, stessa build e stessa installazione.

| Passo | Riscontro |
|---|---|
| Aprire **Curriculum → Lesson fields** e creare un campo testuale Joomla nel contesto `com_jlms.lesson`, **Published**, accesso **Registered**. | Il campo era disponibile in **Custom fields** nell’editor della lezione V2 in bozza; salvato un valore sintetico. |
| Scegliere **Approve and publish** e leggere il riepilogo prima di confermare. | **Lessons:** 0 aggiunte, 1 modificata, 0 rimosse; una iscrizione mantenuta in V1. |
| Confermare **Publish update**, quindi aprire il corso come discente già iscritto su V1. | V2 pubblicata; il discente su V1 resta al 100% e non vede il valore introdotto su V2. |
| Iscrivere un secondo discente Registered distinto e aprire la stessa lezione. | Il nuovo discente su V2 vede etichetta e valore del campo, con progresso iniziale 0%. |

Completato entro le 10:21 CET anche il controllo dei campi testuali pubblici dei contesti corso e docente:

| Contesto | Riscontro |
|---|---|
| Corso | Creato un campo testuale nativo **Public**. Valore salvato nella scheda **Custom fields**; la presentazione del corso mostra etichetta e valore sia a un discente Registered autenticato sia a un ospite dopo il logout. Il valore della lezione V2 non appare sulla presentazione pubblica del corso. |
| Docente | Creato un campo testuale nativo **Public**. Un profilo docente sintetico, pubblicato e pubblico, include biografia e valore del campo. Come ospite, aperti l’elenco docenti e il profilo: biografia, etichetta e valore visibili. |

Supplemento multilingua (10:23–10:28 CET). Installato il pacchetto ufficiale it-IT sull’istanza di prova, pubblicata la lingua contenuto nativa e attivato il plugin Joomla **System - Language Filter**.

| Contesto | Riscontro |
|---|---|
| Corso e docente, ospite | Aperte le stesse entità con lingua del documento `it-it` e `en-gb`. I campi testuali con lingua **All** sono visibili in entrambe; i campi **it-IT** solo in italiano. Il valore della lezione V2 resta assente dalla presentazione pubblica del corso. |
| Lezione: preparazione V3 | Il form amministrativo V2 rimasto aperto dopo un aggiornamento editoriale concorrente chiede di ricaricare. Dopo la ricarica, copiato lo snapshot V2 in bozza V3 e valorizzato il campo testuale Registered it-IT. Pubblicata V3 mantenendo le assegnazioni di V1 e V2. |
| Lezione: aula V3 | Un terzo discente sintetico Registered si iscrive a V3 allo 0%. Nella stessa aula, con lo stesso account, il campo Registered **All** è visibile sia in EN sia in IT; il valore it-IT compare solo nell’aula in italiano. Il progresso resta 0%. |

**Esito:** QA-CORE-07469-LESSON-FIELD-V2-OLD-NEW supera il campione di pubblicazione e visualizzazione del campo nativo su due versioni. CORE-10 resta **Parziale**: non sono stati esercitati casi negativi di accesso, azioni da ruoli delegati o tutti i tipi di campo. I riscontri multilingua coprono il campione IT/EN descritto, non tutte le combinazioni.
