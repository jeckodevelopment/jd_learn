# Verbale Joomla del 17 dicembre 2026: snapshot della lezione, attestato e gruppi di campi

Joomla 6.2.2, Atum e Cassiopeia, istanza di prova con dati esclusivamente sintetici. Installazione pulita di JD Learn 0.74.69-dev da [artefatto CI #1861](https://github.com/jeckodevelopment/jd_learn/actions/runs/50052798468/artifacts/17116905551), SHA-256 `c8c6d19c5c19b6d282c79a741c97e8f36c6c75d48feaa5fb2ae89c38ac7e2c8b`. Upgrade nativo riuscito dal [pacchetto CI #1864](https://github.com/jeckodevelopment/jd_learn/actions/runs/50060571013/artifacts/17120067265), SHA-256 `cf2c032473ef90932e5d200385e183e672f9ae115d9635e9c83530739d412641`. Invio Joomla e tutte le 15 opzioni operative di posta disabilitati.

## AC-65: snapshot e PDF storico

| Passo | Riscontro |
|---|---|
| Prima pubblicazione di un nuovo corso in sola consultazione, V1 con due testi facoltativi. | Il discente Registered legge i due testi senza barra di progresso o comando di completamento. L’indice mostra **In progress** dopo la visita, osservazione distinta dal progresso. [#1763](https://github.com/jeckodevelopment/jd_learn/issues/1763) non riprodotta in questo campione. |
| Pubblicare V2 con un testo obbligatorio e valore di campo lezione **A**. | Il discente V1 continua a vedere la sola consultazione e il testo originari. Un secondo discente, assegnato alla V2, completa il corso al 100%; viene emesso un solo attestato PDF. |
| Dopo l’upgrade, creare V3 da V2 e modificare soltanto il campo della lezione da **A** a **B**. | La conferma riporta una iscrizione conservata per ciascuna versione V1 e V2. V3 **Published**. |
| Accedere come titolare dell’iscrizione V2. | Aula ancora al 100%, mostra **A** e non **B**. Il PDF resta lo stesso per emissione e codice; i byte prima e dopo upgrade più V3 coincidono: 1588 B, SHA-256 `d4650d52286885c43a87416fedbf4ed5b2801f000bd8ccfcad702c75b2e4c8a0`. |
| Iscrivere un terzo discente sintetico alla V3. | Il nuovo discente vede **B** con progresso 0%. |

Campione AC-65 superato. CORE-10 resta parziale; nessuna variazione allo stato di accettazione e nessuna generalizzazione del ricollaudo sulla sola consultazione.

## Gruppi di campi nativi

Dopo l’upgrade #1864 sono stati creati e salvati in Joomla gruppi di campi per i contesti docente, corso e lezione. Nei tre gruppi la scheda **Permissions** mostra la sola azione nativa **Edit Custom Field Value**; per **Registered**, scelta **Inherited** ed esito calcolato **Not Allowed**. In questo passaggio non sono stati concessi permessi di gruppo né effettuate scritture come discente. 
### Ereditarietà e revoca sul gruppo docente

| Passo | Riscontro |
|---|---|
| Profilo docente sintetico collegato al proprietario V3. Gruppo di prova figlio di Registered, senza accesso amministrativo né permessi generali. Concesso solo **Edit Own** sul componente. | Il proprietario apre l’editor frontend della biografia, ma l’URL nel gruppo **Riferimenti docente** e il campo di testo fuori dal gruppo restano disabilitati. L’email privata dell’account non compare sul profilo pubblico. |
| Impostare **Edit Custom Field Value: Allowed** soltanto sul gruppo di campi docente, per il gruppo di prova. Il permesso individuale dell’URL resta **Inherited**. | Il calcolo del campo URL è **Allowed (Inherited)**. Nel profilo si può modificare solo l’URL; il campo testuale fuori gruppo rimane disabilitato. Il salvataggio normale rende visibile il nuovo URL sintetico nel profilo pubblico e lascia invariato il testo. |
| Impostare **Denied** esplicito solo sul campo URL. | Il calcolo passa a **Not Allowed**; dopo ricarica l’URL è disabilitato, ma il valore salvato rimane. |
| Ripristinare **Inherited** sul campo con il gruppo ancora autorizzato; salvare il valore URL originario. | URL originale e campo testuale ripristinati o invariati, rispettivamente. |
| Ripristinare prima il permesso del gruppo su **Inherited**, poi **Edit Own** sul componente. | Prima della revoca sul componente, l’editor si apre con entrambi i campi disabilitati e il gruppo dà **Not Allowed**. Dopo la revoca, nella stessa sessione sparisce **Edit profile**; i due valori restano intatti e l’email privata non compare. |

Solo controlli Joomla ordinari. Nessuna richiesta costruita a mano. Riscontro supplementare su CORE-10, ancora **Parziale**: questo esercizio riguarda il gruppo docente e due campi di prova, non tutte le combinazioni dei campi corso/lezione o degli altri ruoli.

