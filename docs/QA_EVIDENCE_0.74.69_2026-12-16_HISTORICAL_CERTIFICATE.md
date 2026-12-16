# Collaudo Joomla: emissione storica e blocco dell’account

16 dicembre 2026, 11:24–11:34 UTC. Joomla 6.2.2, Atum/Cassiopeia, PHP 8.4.28 e MariaDB 11.4.12. JD Learn 0.74.69-dev, head `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`; istanza, corsi e discenti sintetici.

## Modulo di emissione storica aperto prima del cambio

Ricollaudo [#1714](https://github.com/jeckodevelopment/jd_learn/issues/1714). In **Certificates → Completed courses without a certificate**, con emissione globale su No, due righe mostrano **Certificate issuance disabled in global or course preferences** e non offrono un comando di emissione. Abilitata temporaneamente l’opzione sulla sola istanza; aperto il form della riga QA con completamento storico. In una seconda scheda ripristinato No e verificato che nella vista fresca il pulsante non compaia. Dal modulo già aperto, con ragione sintetica e conferma, il normale comando torna alla lista con l’avviso **Certificate issuance disabled in global or course preferences.**; non compare una pagina 409 e il completamento resta tra quelli senza certificato. Nessuna emissione effettuata. Configurazione finale No.

## Account Joomla bloccato, aula/PDF e integrità storica

Il discente sintetico titolare di un certificato Ready è stato bloccato dalla normale gestione utenti Joomla mantenendo la scheda iniziale. Il collegamento già noto all’aula non mostra più contenuto; il normale collegamento al PDF già emesso mostra la pagina Joomla con 401, senza consegna del documento. Ripristinato lo stato iniziale dell’account, la sessione frontend precedente non torna attiva senza un nuovo accesso. Dopo un nuovo login con lo stesso account sintetico il discente rientra al 100% e nella lista personale ritrova il certificato con lo stesso codice e il relativo comando di download. La lista amministrativa conserva lo stato Available. Dopo il nuovo accesso, Download PDF nella pagina My certificates scarica un file identico byte per byte alla copia originaria. Non verificati proxy, altre configurazioni di hosting o l’intera catena EDGE-01. Nessuna accettazione integrale aggiuntiva.

## Verifiche di ripristino

In Joomla User Actions Log sono registrate separatamente le operazioni native di blocco e sblocco dell’account sintetico. La configurazione Joomla **Send Mail** è rimasta No; il task di invio e quello manuale sintetico di scadenza quiz risultano disattivati. Non sono stati esportati log né lette credenziali.
