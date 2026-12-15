# SCR-03 — scheda corso, azioni, autorizzazioni e ritratto nativo

15 dicembre 2026, installazione isolata Joomla 6.2.2, Atum/Cassiopeia e template QA indipendente, PHP 8.4.28 x86_64, MariaDB 11.4.12, Chromium. Candidata 0.74.67-dev dal commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10` (#1703); ZIP SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Dati sintetici; Send Mail No, eventi corso No; nessuna modifica al core, alla produzione o al feed.

## Presentazione e materiale pubblico (AC-40/41)

- Il corso approvazione mostra presentazione, descrizione, obiettivi, destinatari e prerequisito dichiarativo salvati. Il programma elenca i due titoli e l'obbligatorietà; non mostra il valore del campo di lezione visibile al proprietario dell'iscrizione V3 in aula. La completabilità e l'assenza di attestato sono spiegate nella scheda.
- La [prova del programma video pubblico](QA_EVIDENCE_0.74.41_2026-12-13.md#programma-pubblico-e-protezione-del-tracciamento-video) verifica che nell'anteprima promozionale non compaiano URL video o iframe, a differenza dell'aula autorizzata. Sul pacchetto attuale, la [prova delle soglie](QA_EVIDENCE_0.74.67_2026-12-15_PM_CONFIGURATION_PRECEDENCE.md) conferma l'esposizione promozionale della sola regola, non della risorsa. Verbale distinto per l'[anteprima ospite di testo e documento](QA_EVIDENCE_0.74.18_2026-12-11.md) e per i CTA, stima, anteprima e attestato nella [scheda italiana](QA_EVIDENCE_0.74.41_2026-12-13.md#scheda-italiana-pulsanti-stima-anteprima-e-attestato).
- Installata la lingua italiana ufficiale Joomla 6.2.2.1; stessa scheda osservata in `en-gb` e `it-it`. Nel template alternativo di QA, assegnato solo al menu Catalogo, il token del colore del componente passa a `#124e59` e Obiettivi, Destinatari, Programma, ritratto e azione mantengono il significato. Tolta l'assegnazione temporanea, torna Cassiopeia; ripristinato il sito in inglese. La resa responsive delle schede è coperta separatamente da UI-09/UI-10; nessuna dichiarazione su tutte le combinazioni di template e viewport.

## Azione contestuale (AC-42)

- Ospite: **Sign in to start/Accedi per iniziare**, senza informazioni di iscrizione o progresso. La presentazione resta visibile quando **Learning content access** passa da Registered a Special. Da Registered senza livello richiesto, il soggetto vede “Per il contenuto è richiesto un livello di accesso abilitato”, senza Riprendi. Il ripristino di Registered riattiva Riprendi sul medesimo record; non è stata attribuita una nuova iscrizione.
- Il [verbale di prima installazione](QA_EVIDENCE_0.74.67_2026-12-15_PM_FIRST_START.md) registra Enroll and start e separazione ospite/altro Registered. Il [verbale iscrizioni](QA_EVIDENCE_0.74.67_2026-12-15_PM_VERSIONED_PROGRESS.md) registra Request enrollment, pending senza Start, rifiuto senza accesso, approvazione e Start allo 0%.
- Sul template indipendente in italiano, sospendendo il discente V3 scompaiono Riprendi e ogni azione di nuova iscrizione. La scheda comunica che l'aula non è disponibile e rimanda all'area personale; la nota interna non compare. Riattivando, torna Riprendi. Completate le due lezioni nell'aula autorizzata: 0→50→100%; la scheda passa a **Rivedi**. Il [verbale sulla finestra conclusa](QA_EVIDENCE_0.74.52_2026-12-14_LOT2.md) conferma che la presentazione resta visibile ma perde Review quando l'aula scade, senza annullare il risultato.

## Docente e ritratto Joomla Contatti

- Contatto Joomla Published/Public, categoria Uncategorised, collegato a un account sintetico e senza indirizzo email configurato; immagine locale Joomla `joomla_black.png`. Il docente collegato allo stesso account non ha foto propria. Ospite: scheda e profilo mostrano il ritratto caricato (larghezza intrinseca 225 px); il link docente apre il profilo. Il ritratto accanto al nome è decorativo.
- Rendendo il solo contatto Unpublished sparisce il ritratto derivato sia dalla scheda sia dal profilo, ma resta il link al docente pubblicato. Ripubblicando il contatto torna il ritratto. Il retest funzionale di [#1647](https://github.com/jeckodevelopment/jd_learn/issues/1647) ha esito positivo.
- Impostando temporaneamente il docente su Special, l'ospite continua a vedere la scheda del corso ma perde il link al profilo. Ripristinando Public torna il link. Non sono stati stabiliti o cambiati privilegi per l'account collegato.

**Esito:** SCR-03 superato sui cinque criteri 1.0.0, scenari AC-40/41/42. Non certifica la riproduzione video, un CMS terzo o la consegna di attestati/SMTP.
