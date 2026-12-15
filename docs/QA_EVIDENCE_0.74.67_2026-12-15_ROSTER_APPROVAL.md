# Candidata 0.74.67-dev · richiesta di iscrizione e ammissioni

15 dicembre 2026. Joomla 6.2.2, Atum / Cassiopeia en-GB, soltanto corso e account sintetici. Pacchetto e digest in [verbale di installazione](QA_EVIDENCE_0.74.67_2026-12-15_INSTALL_LOGOUT_LIFECYCLE.md).

1. Creare un corso sintetico con **Request with approval** e **Email notifications** tutte su No. Pubblicare con una lezione testuale richiesta. Da discente Registered scegliere **Request enrollment**. La pagina conferma la ricezione e mostra **Your enrollment request is awaiting approval**.
2. Nella pagina **Course enrollments** dell’amministrazione compare **Pending enrollment requests (1)** con **Approve enrollment**. In **Course availability** usare **Close admissions**, inserire motivo e confermare. Tornando al roster compare **New admissions are closed for this course**: la richiesta rimane l’unica pendente e **Approve enrollment** non è più visibile.
3. Nello stesso pannello usare **Open admissions** con motivazione e conferma. Dal roster approvare la richiesta originale. La pagina conferma **Enrollment request decision saved**, la riga diventa **Active** e dal frontend dello stesso discente il corso offre **Start**. Non testato il submit di un vecchio form già aperto.
4. Dal link **Start** si apre davvero **QA Approval Lesson** con progresso 0%. Chiudere nuovamente le ammissioni da **Course availability**: lo stesso iscritto attivo entra ancora nella lezione. Riaprire le ammissioni; motivazioni e operazioni restano nello storico.
5. **Email outbox audit** resta a 2 righe Pending preesistenti, nessun invio, **Last execution: Never**, task disabilitato.

Ricollaudo positivo del ramo UI di #1634; ISC-01 già Superata e conteggio invariato. Nessuna nuova accettazione complessiva.

## ISC-04 — anteprima pubblica con consegna attiva o spenta

1. Nella bozza V2 del corso sintetico, da **Extra materials** caricare un TXT di 52 byte in **Course materials**, **Available as a public preview** su Yes. Risulta **ready**. Pubblicare V2; il laboratorio non contiene materiale reale.
2. Con **Enable PHP material delivery** su No e sessione frontend terminata, riaprire la scheda pubblica: utente ospite, nessun link **Open or download preview** e nessun titolo del file. Il pannello amministrativo indica che le anteprime non sono offerte con consegna spenta.
3. Abilitare temporaneamente la consegna PHP. Da ospite riaprire la stessa scheda, ora con il titolo e il link della preview. Il TXT scaricato è identico all'originale: SHA-256 `45f3c45488f205f14b1157817d8c7937e257f4a678430cde0a1dc513eecc2f03`. Nessun login o procedura di iscrizione eseguita per scaricarlo.
4. Riportare la consegna su No e verificare che il link scompaia ancora. Nessun errore 503 raggiungibile dal pulsante nella configurazione predefinita. Il caso è un ricollaudo di #1649; il download privato in aula è distinto (#1709). ISC-04 resta parziale.
