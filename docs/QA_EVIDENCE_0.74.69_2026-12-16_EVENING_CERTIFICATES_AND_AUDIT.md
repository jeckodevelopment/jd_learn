# JD Learn 0.74.69-dev — attestati e accesso alla coda in sola lettura

16 dicembre 2026 · Joomla 6.2.2, Atum/Cassiopeia, istanza di collaudo con identità e file sintetici. Candidata di #1759, commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`.

## Abilitazione sul corso e generazione dall’area personale

- Caso: `QA-07469-EVENING-CERTIFICATE-PENDING-READY`; riferimenti: CERT-01, CERT-02, CERT-05.
- Esito: superato per il caso osservato. Con default globale No e override esplicito Yes sul corso sintetico, il completamento al 100% crea un attestato Pending. Il titolare usa Generate PDF e ottiene Download PDF; l’altro discente non vede attestati. Nessun invio.

## Rigenerazione conservativa con audit e PDF identico

- Caso: `QA-07469-EVENING-CERTIFICATE-REGENERATE-SNAPSHOTS`; riferimenti: CERT-04, CERT-08.
- Esito: superato per il caso osservato. Dopo la prima emissione, cambiati temporaneamente nome corrente del corso e del discente. L’operatore ha confermato la sola rigenerazione, con motivazione e voce admin_regenerate. PDF precedente e rigenerato byte-identici (SHA-256 c2e1847563ac8efa53a22b5db5f4efaa0004676aa1e645906628e144beeafba5); nomi originali, data e codice preservati. Nomi correnti ripristinati.

## PDF en-GB esplicito e fallback italiano per lingua Tutte

- Caso: `QA-07469-EVENING-CERTIFICATE-LANGUAGE-ALL`; riferimenti: CERT-03, CORE-06.
- Esito: superato per il caso osservato. Con la stessa UI en-GB, lo stesso utente e il modello predefinito non personalizzato, il PDF del corso esplicitamente en-GB usa etichette inglesi, mentre quello del corso con Language All usa italiano. Il controllo esplicito è positivo; comportamento del fallback tracciato in #1815, senza assimilare All a un’attestazione in inglese.

## Coda notifiche: delega audit, filtro e mascheramento

- Caso: `QA-07469-EVENING-OUTBOX-AUDIT-GRANT`; riferimenti: ACL-DET-04, MAIL-10.
- Esito: superato per il caso osservato. Manager sintetico con accesso al componente ma senza View audit: link assente e URL ordinario del report restituisce 403. Con View audit esplicito: report leggibile con due destinatari mascherati, Pending 2 / Sent 0, tentativi zero, nessuna azione su righe in attesa. Permessi del componente ripristinati a Inherited e operatore disabilitato. Solo questo sottoinsieme AC-61; nessun export, verifica SMTP o revisione indipendente di sicurezza.

ACL-DET-04 passa a Parziale: è registrato un esito reale sul solo report coda; nessuna accettazione integrale aggiunta. Le due notifiche a indirizzi sintetici erano già in attesa: invio e task disabilitati, zero spedizioni o nuovi invii in questa prova. Nessuna modifica applicativa, rilascio, core o produzione.
