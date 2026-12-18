# Collaudo Joomla: punteggio esercitazione, attestato e validazione banca

Joomla 6.2.2, Atum/Cassiopeia, Chromium, clone isolato e account sintetici, invio email Joomla disattivato. Runtime `e14f437`, candidata [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo prove ordinarie da interfaccia. Nessuna modifica applicativa.

## Punteggio esatto e limite dei tentativi

Nella V4 pubblicata del corso sintetico, quiz Practice facoltativo con soglia 70%, feedback dopo l'invio, massimo tre tentativi. Domanda singola: scelta Blue, peso 1; multipla: Alpha e Beta corrette, Gamma distrattore, peso 3.

| Tentativo | Risposte osservate | Esito |
|---|---|---|
| 1 | Blue e solo Alpha | Not passed, 1/4; la multipla vale 0/3. |
| 2 | Blue, Alpha e Beta | Passed, 4/4; la multipla vale 3/3 e il migliore diventa 4/4. |
| 3 | Blue, Alpha, Beta e Gamma | 1/4 e multipla 0/3; il migliore rimane 4/4. |

Il terzo tentativo è iniziato dopo il superamento precedente e a corso completato, tramite **Review** e nuova autenticazione nello stesso browser. Il contatore passa da 2/3 a 3/3 già all'avvio. Dopo l'invio non compare più **Start a new attempt**. Il corso rimane 100%. Non provati tentativi annullati/scaduti, quiz valutati o lo svolgimento di una domanda vero/falso.

## Attestato dopo le attività obbligatorie

Con attestati esplicitamente attivati sulla V4, i primi due tentativi Practice lasciano il corso a 0%. Il discente completa le sole attività didattiche obbligatorie, testo e audio marcato manualmente: 50% poi 100%. Il registro nativo mostra un solo documento per il corso e il discente, emesso al completamento del corso, non al superamento dell'esercitazione. Dopo il terzo tentativo: stesso documento, stesso identificativo e stessa data, senza duplicazione o revoca. In questa fase il PDF era pendente; il download del proprietario è stato verificato separatamente più tardi (vedi sotto). Il default facoltativo resta separatamente tracciato in [#1978](https://github.com/jeckodevelopment/jd_learn/issues/1978).

## Vero o falso: cardinalità e messaggio

Con due opzioni e nessuna corretta, il form mostra un avviso in contesto e conserva l'input. Con una scelta corretta e una terza opzione non vuota, il server rifiuta, ma la vista resta una pagina Joomla 422 con **Enter 2 to 20 options; true/false requires exactly 2.** e non salva il record non valido. Una nuova prova con esattamente due opzioni e una sola corretta salva la bozza. [#1979](https://github.com/jeckodevelopment/jd_learn/issues/1979) traccia la discrepanza dell'interfaccia, non un'accettazione di cardinalità invalida.

## Risposta multipla senza distrattore

Un quesito sintetico a risposta multipla con due opzioni distinte entrambe marcate corrette è stato salvato come bozza e poi pubblicato. L'elenco mostrava effettivamente Published V2 senza alcuna opzione errata. Ripristinato subito a Unpublished V3, mai usato in un quiz. È il difetto distinto [#1980](https://github.com/jeckodevelopment/jd_learn/issues/1980), non una smentita del calcolo a insieme esatto sul quiz valido.

## Download attestato e menu dedicato ai corsi

Con le voci native Joomla per **My Courses**, **My Certificates** e **Preferences**, il titolare vede l'unico attestato V4, lo genera e ne scarica un PDF 1.4 valido, una pagina, 1.586 byte. Un altro Registered, limitandosi alla propria lista, vede zero attestati e nessuna azione di generazione: nessun tentativo diretto su un documento altrui. Da **My Certificates** e da **Preferences**, il link **My courses** apre in entrambi i casi la voce dedicata con il titolo e il proprio corso attesi, non il catalogo ([#1937](https://github.com/jeckodevelopment/jd_learn/issues/1937)). Nessuna modifica alle preferenze.

Esiti puntuali, non promozioni integrali di EDGE-06 o EDGE-07. Consegna PHP e opzioni video ripristinate; account sintetici nuovamente bloccati.
