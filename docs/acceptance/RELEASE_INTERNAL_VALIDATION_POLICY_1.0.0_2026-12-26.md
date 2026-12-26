# JD Learn 1.0.0 — politica di validazione interna per il rilascio

**Decisione del titolare del prodotto, 26 dicembre 2026, ore 16:44 CET.** Il titolare ha scelto «Sì, adotta la validazione interna» per la 1.0.0, dopo aver già approvato l'accettazione interna di DOC-03/DOC-08, SEC-P5 e REL-01. Questa decisione definisce la modalità di riesame della release; non è il GO alla pubblicazione.

## Ambito approvato

- DOC-08: accettazione documentale interna cumulativa, con verifica delle guide IT/EN, raccordo dei 27 flussi alle prove funzionali effettive, sessione con il titolare e catture rappresentative; non equivale a 27 nuovi walkthrough indipendenti. [Verbale](DOC03_DOC08_INTERNAL_ACCEPTANCE_2026-12-26.md).
- SEC-P5: assessment tecnico interno automatizzato, riesame umano dei risultati, degli advisory, delle mitigazioni e delle riprove pertinenti. Non si dichiara un penetration test indipendente, una certificazione o assenza assoluta di vulnerabilità. [Verbale](../QA_EVIDENCE_2026-12-25_SECP5_AUTOMATED_INTERNAL_ASSESSMENT.md).
- REL-01: accettazione funzionale cumulativa su candidata, con parità del runtime e prove residue documentate. [Verbale](REL01_CUMULATIVE_ACCEPTANCE_2026-12-26.md).
- Si applica alla 1.0.0, non autorizza implicitamente deroghe per versioni successive, non riscrive né invalida i verbali storici.

## Condizioni che rimangono obbligatorie prima della pubblicazione

La policy interna non elimina i controlli effettivi né accetta finding sconosciuti o bloccanti. Rimangono obbligatori il riesame delle evidenze della specifica candidata finale, i risultati della CI e l'integrità del package e del bundle, le verifiche di sicurezza, dei componenti/piattaforma e del deployment pertinenti, il trattamento documentato dei finding, il controllo DOC-08 e l'approvazione umana del titolare sul candidato esatto. I due finding di deployment del [registro SEC-P2](../SEC_P2_FINDINGS_1.0.0.json) devono essere verificati e le eventuali condizioni pericolose corrette prima del GO; non sono dichiarati risolti da questa decisione.

Le [condizioni esecutive di pubblicazione](../SEC_P5_RELEASE_DECISION_1.0.0.md) restano fail-closed: nessuna approvazione inventata, nessun bypass del gate, nessun segreto o flag di pubblicazione modificato. La decisione NO-GO storica rimane tale. L'allineamento dei registri/check di pubblicazione distingue esplicitamente le modalità interna e indipendente; le attestazioni mancanti non vanno simulate. La modalità interna SEC-P5 cambia l'identificazione dell'assessment richiesto, non il numero dei controlli, né i vincoli sui finding e sulle evidenze. Restano necessari i riferimenti effettivi del riesame finale.

## Checklist di preparazione, 26 dicembre

| Controllo | Evidenza e stato |
| --- | --- |
| Sviluppo e accettazione prodotto | 811/811, 234/234; [dashboard](../RELEASE_DASHBOARD.md), REL-01. Conclusi. |
| DOC-08 | 27/27 flussi raccordati e due manuali; accettazione documentale interna approvata. La matrice di pubblicazione registra esiti nel perimetro interno cumulativo, non walkthrough indipendenti. Il gate continua a richiedere evidenza per tutti i flussi, per le guide IT/EN e per il riesame complessivo. |
| SEC-P5 | Assessment interno approvato come modalità; dossier finale esatto e riscontro di storage/piattaforma ancora da completare. |
| Candidata | Dry run [#5](https://github.com/jeckodevelopment/jd_learn/actions/runs/51963364925); ZIP 1.0.0 installato e verificato su tst. Identità e digest della build effettivamente pubblicabile da ricontrollare dopo il consolidamento della policy. |
| Capacità e backup del target | #2296 e #1575 restano verifiche operative distinte da accettazione software; nessun nuovo carico pianificato. Registrare limiti, responsabilità e riscontri effettivi. |
| GO e pubblicazione | Non autorizzata da questa decisione. Dopo completamento positivo delle verifiche pertinenti, decisione esplicita sul candidato esatto e normale pubblicazione protetta GitHub/feed. |

Nessuna variazione al codice Joomla, alle percentuali di accettazione o ai risultati storici. Nessuna produzione modificata.

## Addendum 26 dicembre 2026, 17:46 CET — distribuzione del prodotto e singolo hosting

Il titolare ha chiarito che le versioni e le patch di ogni ambiente sono gestite dal relativo operatore, e ha autorizzato la correzione del perimetro del controllo di pubblicazione. Questo addendum non trasforma in risolti i finding del deployment né certifica gli hosting. Per la sola distribuzione 1.0.0, il record interno di pubblicazione può usare schema 4 con il riesame della piattaforma di riferimento effettivamente collaudata, le versioni Joomla, PHP e database, gli advisory pertinenti e le evidenze di compatibilità con webserver, trasporto email e servizi video supportati. Le informazioni non esposte dai servizi esterni sono dichiarate come limiti, non inventate; per i servizi opzionali non utilizzati si conserva la documentata non applicabilità. La manutenzione, le patch e il dimensionamento del singolo hosting rimangono nel registro operativo, con responsabilità e riscontro documentati, indipendenti dalla pubblicazione del pacchetto.

Restano invariati i controlli fail-closed sul candidato esatto, i risultati CI, il riesame interno, i finding del prodotto e i due ID bloccanti del registro storico (che richiedono risoluzione e riprova oppure motivata non applicabilità, mai omissione o promozione automatica). Il controllo dell'hosting di destinazione non è una certificazione implicita. Il titolare aveva autorizzato il rilascio condizionato ai gate alle 17:34 CET; questa correzione non abilita automaticamente la pubblicazione, non imposta secret, non cambia required reviewers e non produce un record GO sulla nuova candidata.
