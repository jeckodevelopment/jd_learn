# Collaudo Joomla — check-out e pannelli di revoca

16 dicembre 2026, circa 09:45–09:58 UTC. Joomla 6.2.2, Atum/Cassiopeia e tema indipendente, Chromium, JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; istanza e identità sintetiche.

## Percorso: retest di #1730

1. Manager sintetico con accesso all'amministrazione di JD Learn, ma senza **Manage pathways**: vista percorsi negata 403. Con delega specifica apre la lista.
2. L'amministratore titolare apre **QA Percorso vita 1216** e non rilascia il check-out. In sessione Manager separata, il percorso resta consultabile ma **Title** è disabilitato, non compare **Save & Close** e il messaggio spiega che un altro utente sta modificando il percorso.
3. **Close** da Manager non rilascia il check-out: riaprendo, il record è ancora in sola lettura. Dopo **Cancel** da parte del titolare, il Manager riapre e può salvare e chiudere. Il percorso sintetico resta pubblicato; al salvataggio senza modifiche l'editor porta la revisione da 10 a 11.
4. Ripristinate entrambe le deleghe su **Inherited**, account Manager bloccato. Esito puntuale positivo per CORE-16, non un upgrade o una matrice ACL completa.

## Docente: #1661 ricollaudato, verso opposto #1776

- Con **Edit Own** sul proprio profilo sintetico temporaneamente consentito, se il backend detiene il check-out, **Edit profile** da frontend torna al profilo con avviso chiaro; non mostra il form né Save. Rilasciato il check-out del titolare backend con Cancel, il frontend riapre con titolo e Save disponibili. Annullato senza modifica.
- In direzione opposta, con check-out tenuto dal docente frontend, il backend mostra il diniego ma lascia campo **Title** modificabile e **Save & Close** disponibile. Nessun salvataggio tentato sotto lock e nessuna mutazione osservata; [#1776](https://github.com/jeckodevelopment/jd_learn/issues/1776).
- Rilasciati entrambi gli editor con **Cancel**, ripristinato **Registered → Edit Own → Inherited** e verificata assenza di **Edit profile**. CORE-16 resta parziale.

## Revoca: 36 rese reali, UI-25 resta parziale

- Predisposto il solo consenso di un account sintetico già esistente, senza avviare opt-in o email. Il servizio nativo crea due link distinti; uno dei due è scaduto nella fixture. Le prove inviano esclusivamente il normale **POST** Joomla con token di sessione del form. Non sono registrati URL sensibili o token.
- **36 verifiche del pannello**: conferma, successo e avviso in IT/EN, per Cassiopeia e tema indipendente, ciascuno a 360/768/1280 CSS px. Il primo gruppo inglese Cassiopeia è stato aperto da utente sintetico autenticato; gli altri tre gruppi da visitatore. Nessun overflow nei campioni: a 360 e 768, `scrollWidth = clientWidth` 345 e 753; a 1280, Cassiopeia 1280/1280 e tema indipendente 1265/1265. Il layout rimane compatto e il nome della regione coincide con l'intestazione.
- Visite GET ripetute della conferma non consumano il link; il successivo POST valido riesce. Il link scaduto dà un avviso e offre Corsi/Preferenze. Un link già usato dà lo stesso avviso; `done=1` senza esito di sessione non finge successo. Il redirect positivo non include il token, né il pannello nomina l'identità di prova. Da pulsante conferma, Tab raggiunge il collegamento Corsi; focus visibile verificato in Cassiopeia.
- Difetto riprodotto nelle due combinazioni di tema: il componente inserisce un `main` dentro il `main` del tema. L'albero di accessibilità mostra entrambi i landmark; tracciato [#1777](https://github.com/jeckodevelopment/jd_learn/issues/1777). Non si dichiara UI-25 accettato integralmente.
- Ripristinati tema **Cassiopeia - Default** e lingua Site **English (United Kingdom)**; fixture disinstallata con successo. **Email outbox audit:** tutti i filtri su All, nessun messaggio, attività disabilitata, **Last execution: Never**.
