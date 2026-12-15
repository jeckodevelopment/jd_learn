# Collaudo della consegna audio e del recupero delle revisioni (0.74.67-dev)

- Data: 15 dicembre 2026.
- Ambiente: istanza Joomla 6.2.2 di prova; Atum e Cassiopeia, browser Chromium, amministratore e discente sintetico. Nessun ambiente di produzione o servizio esterno.
- Pacchetto 0.74.67-dev, sorgente 3aed6a3cfa9524e987c478e601bdd0c70b7bca10 (PR #1703), SHA-256 del pacchetto ricostruito: `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Non è il digest dell'archivio GitHub Actions.
- Riferimenti: #1668; LES-01, SCR-06.

## Caso QA-AUDIO-07467-PROTECTED-DELIVERY-RECOVERY

1. Pubblicato un corso sintetico con una sola attività obbligatoria di tipo audio, trascrizione opzionale e materiale OGG privato `ready` (41.813 byte; tono sintetico di circa 8 secondi), senza notifiche abilitate per il corso.
2. Il discente ha effettuato l'iscrizione dall'interfaccia. Con **Enable PHP material delivery** su **No**, l'aula ha mostrato “The audio file is unavailable” e il progresso è rimasto a 0%.
3. Dopo l'attivazione temporanea della consegna PHP e il ricaricamento dell'aula, il lettore ha mostrato durata 8,0065 s e disponibilità del file; l'avviso non è rimasto visibile. La trascrizione si è aperta con Invio. Il tono è partito senza avviso e il progresso è rimasto a 0% durante la riproduzione.
4. Al termine è stato usato **Mark lesson as completed**. L'aula ha mostrato la lezione **Completed**, il corso al 100% e “Course completed. Your result has been saved.”
5. Ripristinata la configurazione di consegna PHP. L'outbox conservava le due righe sintetiche pregresse, ancora **Pending** con zero tentativi; task di invio disabilitato, **Last execution: Never**. Nessuna email inviata.

**Esito:** regressione #1668 superata sul caso osservato; LES-01 e SCR-06 rimangono parziali. Il caso non convalida la ripresa della posizione audio tra dispositivi, lo streaming video o provider esterni.

## Caso QA-HISTORY-07467-PUBLISHED-COURSE-RECOVERY

1. A corso pubblicato e con un discente al 100%, l'amministratore ha salvato il titolo editoriale temporaneo “QA Audio Course Editorial Revision”. **Versions** ha elencato la revisione corrente e quella precedente. Il **Restore** nativo ha restituito “QA Audio Course”, senza ripubblicare il programma. Frontend al 100%, programma V1 ancora pubblicato.
2. **Edit curriculum** ha creato V2 in bozza da V1. La modifica del titolo della lezione a “QA Audio Lesson V2” è stata salvata solo nella bozza. **Review programme update** mostrava una lezione modificata, zero aggiunte/rimozioni e un'iscrizione che conservava V1. Dopo **Publish update**, l'editor mostrava V2 pubblicata con il nuovo titolo e il discente continuava a vedere il titolo V1 e il 100%.
3. Da **Teaching versions**, aperta V1 e usato **Recover as a new draft** con conferma esplicita. Il messaggio ha confermato il recupero senza sostituzione del programma attivo. V3 è rimasta **Draft**, con la lezione originale obbligatoria e il materiale privato copiato e visibile nel suo ambito lezione; il discente vedeva ancora V1 al 100%. V3 non è stata pubblicata.

**Esito:** parziale per CORE-16, EDGE-11 e LES-01. Evidenza puntuale per revisioni, versioni e materiale audio; non copre tutti i ruoli, tipi di media, casi di checkout concorrente o hosting.
