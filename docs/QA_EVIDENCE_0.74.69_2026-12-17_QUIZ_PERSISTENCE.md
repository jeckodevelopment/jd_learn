# Verbale Joomla del 17 dicembre 2026: persistenza del quiz dopo il logout

- Finestra di prova: 10:03–10:14 CET.
- Joomla 6.2.2, Atum (amministrazione) e Cassiopeia (sito).
- JD Learn 0.74.69-dev, [artefatto CI](https://github.com/jeckodevelopment/jd_learn/actions/runs/50001132000/artifacts/17092011303) della #1845: checksum interno verificato.
- Dati sintetici: discente Registered; edizione V1 pubblicata con lezione di testo e quiz obbligatori, una risposta singola. Nessun invio o accodamento di email.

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
