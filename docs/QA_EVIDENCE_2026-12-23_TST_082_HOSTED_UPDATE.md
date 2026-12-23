# Collaudo hosted .82 — feed HTTPS, upgrade nativo e conferma manuale

**Data:** 23/12/2026. **Ambiente:** tst, clone autorizzato Joomla 6.2.2, backend amministrativo reale nel browser Chromium. **Candidata:** 0.74.82-dev, PR #2254, head `788b5cf231d917bc54e8cd0d06d22d42fd5c9ea9`, merge `9419af6b148b6f772e577e9f4ba362b807fbb3a2`; [artefatto CI](https://github.com/jeckodevelopment/jd_learn/actions/runs/51322880918/artifacts/17659535176). SHA-256 dello ZIP Joomla interno: `370f83caf6f948927d8ff5531bc3f538baafc25e3930f233f948cbb97b5f6448`. ZIP integro, 12 costituenti, versione manifest 0.74.82. Nessun dato personale, segreto o URL di grant nel verbale.

## Upgrade da feed HTTPS di staging (AC-14/76/93/117, US-07)

1. Native Extensions: Manage: 13/13 estensioni JD Learn alla 0.74.81. Registrate le righe dei corsi, roster del corso Stream #7, attestati e outbox dalla UI reale.
2. Upload Package File: installato il vero ZIP CI .82, messaggio `Installation of the package was successful.` e 13/13 alla .82. Comparazione invariata dei quattro registri.
3. Isolamento: temporaneamente consentiti esclusivamente ZIP/XML nelle tre allowlist del Media Manager (controllo MIME e Restrict Uploads rimasti Yes); creato un folder QA esclusivo. Caricati lo ZIP CI esatto e i due XML di feed/changelog via Joomla Media. Tre conferme `Item uploaded.`. Ripristinate e ricontrollate tutte e tre le allowlist originali **prima** dell'upgrade.
4. Fixture .81: ZIP .81 originale con **soli** URL/nome nel manifest del package cambiati per il feed di staging distinto dallo stabile, identici i 12 ZIP figli. L'installatore Joomla ha riportato successo. 13/13 estensioni alla .81; Update Sites mostra una sola riga attiva per JD Learn, ID 4, URL HTTPS temporaneo sul clone.
5. Extensions: Update → Check For Updates: una sola riga JD Learn, Installed 0.74.81 / Available 0.74.82, con URL staging; nessun avviso di apertura del feed. Changelog aperto **prima di selezionare Update**: dialog `Changelog - JD Learn - 0.74.82`, nota di staging visibile. Nessuna installazione all'apertura del dialog.
6. Selezionato esclusivamente JD Learn; clic su Update. Joomla ha mostrato `Updating package was successful.`, nessun aggiornamento pendente. 13/13 estensioni alla .82. Il feed conteneva il SHA-256 dell'artefatto interno. Non è stato ripetuto su tst il caso deliberatamente errato del checksum già documentato in #1581; non si deduce un confronto byte indipendente dal solo messaggio di successo.
7. Confronti nativi riga per riga: 10 corsi sintetici, 3 iscrizioni del corso Stream #7 con stato/progresso/timestamp, 8 righe attestati e 39 righe outbox identiche a prima della campagna. Non si pretende uno snapshot completo del DB né una comparazione binaria dei PDF.
8. Update Sites mostra unicamente il feed originale attivo (ID 4); rimosso il folder temporaneo e il suo contenuto dal Media Manager, conferma nativa `Item deleted.`. Nessuna pubblicazione sul feed stabile, nessun invio email, nessuna modifica su produzione.

**Risultato:** prova live specifica di rilevamento, changelog e aggiornamento via HTTPS superata. #1575 resta aperta per il ripristino coordinato DB/file/configurazione sul target; pubblicazione/FTPS/feed stabile e gate di release restano distinti. CORE-22, JOO-01, REL-02, REL-03, SECDEV-08 restano Parziale (non accettazione integrale).

## Ricollaudo #2168 (MAIL-02 / ISC-01)

Sul corso #7 la pagina `Manual enrollment` della .82 installata descrive correttamente l'accodamento per ammissioni idonee in base alle preferenze effettive e l'assenza di conferma per preassegnazione senza accesso. Controllate anche le guide native installate `manualenrollment.html` EN/IT: entrambe riportano la stessa distinzione e il ruolo dell'attività email. Non è stata inviata una nuova richiesta né modificata la coda. La UI del form è stata verificata in inglese; la guida in entrambi gli idiomi. Esito puntuale positivo; nessuna variazione delle accettazioni già superate.

**Contatori:** 194/234 complete (82,91%), 21 parziali, 19 non eseguite. Nessuna modifica runtime o CI in questa PR.
