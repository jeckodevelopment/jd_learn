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

Dopo l’upgrade #1864 sono stati creati e salvati in Joomla gruppi di campi per i contesti docente, corso e lezione. Nei tre gruppi la scheda **Permissions** mostra la sola azione nativa **Edit Custom Field Value**; per **Registered**, scelta **Inherited** ed esito calcolato **Not Allowed**. In questo passaggio non sono stati concessi permessi di gruppo né effettuate scritture come discente. Riscontro supplementare su CORE-10, senza nuova accettazione.
