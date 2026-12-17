# Verbale Joomla del 17 dicembre 2026: recupero editoriale, PDF e video sintetico

Joomla 6.2.2, Atum e Cassiopeia, istanza di prova con dati esclusivamente sintetici. JD Learn 0.74.69-dev dal [pacchetto CI #1864](https://github.com/jeckodevelopment/jd_learn/actions/runs/50060571013/artifacts/17120067265), SHA-256 `cf2c032473ef90932e5d200385e183e672f9ae115d9635e9c83530739d412641`. Nessun invio di posta.

## AUT-01 e SCR-13: input conservati dopo il rifiuto

- Aperto lo stesso corso in due schede. Salvando A, il successivo invio da B riceve il rifiuto di revisione obsoleta ma conserva descrizione e **Version Note** nella scheda B. La descrizione sorgente viene ripristinata da A.
- In V4, una finestra non valida viene rifiutata e il form conserva il valore del campo di lezione e le due date. Date e campo vengono corretti nella sola bozza; V4 non è pubblicata e i cambiamenti non si propagano alla V3.

Campioni AUT-01 (`course_editor`, `corner_cases`) e SCR-13 (`criterion_02`): recupero degli input in due casi, non la combinazione completa di regole, ruoli e viste.

## CERT-08 e PERF-08: recupero selettivo a lotti

- Nel task Joomla dedicato al recupero degli attestati, selezionati due certificati di prova e impostato il massimo di un elemento per esecuzione. Avvio manuale; il contatore passa da 0/2 a 1/2, poi a 2/2. Un’ulteriore esecuzione lascia 2/2. Al termine il task è disabilitato.
- I due PDF restano byte-identici agli originali. PDF del discente V2, SHA-256 `d4650d52286885c43a87416fedbf4ed5b2801f000bd8ccfcad702c75b2e4c8a0`; PDF del discente V3, SHA-256 `d1fba512509bee5685881af109feca75c40846cf6a02ec0af360e228bf161bc8`.

Ricollaudo CERT-08 (`selective_bulk_recovery`, `immutability` per l’identità dei PDF) e campione PERF-08 (`large_reports`, avanzamento del recupero a lotti). Nessuna prova di invio, cron, carico, concorrenza, lease, retry o storage remoto.

## VID-03, PRO-04 e VID-06: playback del provider sintetico

Fixture generata di 25 secondi con player HTML5 e sorgente same-origin, usata esclusivamente sull’istanza di prova. Non si tratta del video locale protetto di Joomla né di un provider remoto.

1. Un riferimento sorgente non valido è respinto. Con fallback manuale di 25 secondi il preflight strutturale è superato; con **External video consent policy: Blocked** la pubblicazione è impedita. Impostazione **Show player** usata soltanto per la prova sintetica.
2. Il nuovo iscritto parte allo 0%. **Playback speed** a 0,75× e 1,5× modifica la velocità effettiva del video. Dopo pausa a 4,073 s e ricarica, la posizione torna a 4,073 s, la velocità resta 1,5× e il progresso è ancora 0%.
3. Dopo visione della parte rimanente senza salti, risultano 100% e **Completed**, anche dopo un’ulteriore ricarica.
4. Ripristinato il valore originario **Blocked**. Dopo ricarica e stabilizzazione del DOM, nell’aula non è presente alcun elemento `video`; 100% e **Completed** rimangono invariati. Al termine, il corso video sintetico è stato rimosso dalla pubblicazione e il plugin di prova disabilitato. La politica originale resta **Blocked**.

Dopo il ripristino, nella V2 in bozza la lezione viene convertita in un **Text** completo. Con plugin sintetico disabilitato e policy **Blocked**, il preflight passa; il normale aggiornamento con revisione riporta una lezione modificata e una iscrizione storica preservata. La V2 viene pubblicata: il discente storico V1 vede ancora la lezione **Video** al 100%; l’iscrizione manuale di prova sulla V2 parte allo 0%, senza notifica o assegnazione di gruppi Joomla. Il corso viene nuovamente rimosso dalla pubblicazione. Supporto puntuale al criterio VID-08 `resource_identity`, senza inferenze su provider reali, equivalenze o migrazione di progresso.

Campioni VID-03 (`resume` e percorso positivo di `watched_intervals`), PRO-04 (velocità e pausa/ripresa) e VID-06 (`consent_gate` limitato al player sintetico). Non provati sovrapposizioni di intervalli, evento fine senza copertura, altri browser/dispositivi, sottotitoli, gestore consensi, provider remoti, CDN o storage protetto. Nessuna nuova accettazione.

## CORE-04: modifica del proprio profilo

- Docente sintetico collegato al proprio profilo e appartenente a un gruppo di prova figlio di Registered. Con **Edit Own: Allowed** temporaneo, apre il proprio profilo dal collegamento standard della scheda corso e vede **Edit profile**.
- Nella stessa sessione apre da una voce di menu nativa un secondo profilo pubblicato non collegato al suo account. Il profilo è leggibile, ma **Edit profile** non compare.
- Ripristinato **Edit Own: Inherited** sul componente. Ricaricando il proprio profilo nella stessa sessione, il collegamento di modifica sparisce. La voce di menu temporanea e il profilo secondario sintetico sono poi impostati **Unpublished**.

- Nello stesso editor proprietario, aperto il form in due schede. Il salvataggio della biografia in A riesce; B riceve il rifiuto della revisione obsoleta conservando il testo esatto non salvato. Il messaggio usa il nome errato dell’entità: **The course was changed elsewhere. Reload before saving.**, tracciato nella [#1869](https://github.com/jeckodevelopment/jd_learn/issues/1869). Ripristinata la biografia di base prima del ripristino di **Edit Own: Inherited**.

- Dopo l’upgrade dall’[artefatto CI #1868](https://github.com/jeckodevelopment/jd_learn/actions/runs/50070971345/artifacts/17124792680), la prova in italiano con due schede ripete l’errore testuale **Il corso è stato modificato altrove**. Ripristinata la biografia originale. Questa osservazione precede la correzione.
- Ricollaudo dopo upgrade nativo riuscito dal [pacchetto CI #1870](https://github.com/jeckodevelopment/jd_learn/actions/runs/50074231963/artifacts/17126876770), SHA-256 `7345669f8530739d01580e2f45a3c97e93d30b3ed5d48c9ef4daba48d36e2fa6`, checkout CI `f4bf360a0738afadc6f1bd62b9d7013e73e92af4`. Due schede in amministrazione IT e, separatamente, nell’editor frontend EN del docente collegato con **Edit Own** temporaneo: in entrambi i casi A salva, B obsoleta conserva il testo digitato e il messaggio identifica ora **profilo docente / teacher profile** e invita a riaprire; il primo salvataggio rimane valido. Ripristinate biografia e **Edit Own: Inherited**; nella stessa sessione **Edit profile** non compare più. [Riscontro #1869](https://github.com/jeckodevelopment/jd_learn/issues/1869#issuecomment-7809254313).

Campione AC-123 sulla distinzione del proprietario, solo da UI ordinaria. Non sono state eseguite richieste dirette di modifica, selezioni massive miste, transizioni delegate o tutte le prove ACL. CORE-04 resta parziale.

## MAT-02: sostituzione del file in bozza

- In **Extra materials** della V4 **Draft** del corso, caricato un TXT sintetico privato a livello corso, con titolo e descrizione e anteprima pubblica **No**. Compare una sola riga **Ready**, tipo `text/plain` e 47 B.
- **Replace file** precompila titolo e descrizione e lascia disabilitato il selettore dell’ambito. Scelto il nuovo TXT sintetico valido: ancora una sola riga **Ready**, con lo stesso identificativo e tipo, ora di 66 B. Titolo, descrizione, ambito corso, stato privato e anteprima pubblica **No** invariati.
- Nella V3 **Published** l’elenco materiali resta vuoto; V4 non è stata pubblicata. Con **PHP material delivery: Yes** temporaneo, l’amministratore autorizzato scarica dal comando nativo **Download file** il TXT sostitutivo byte-identico (SHA-256 `0912debd62694e3a5e99d44bae44d658c7fdc416e041f5350f5c324ea529ce2f`). Ripristinato **No**, non compaiono link di download; resta la stessa riga privata **Ready**. Nessuna prova scanner o storage.

Campione della sostituzione ordinaria superato. MAT-02 resta parziale.

## AUT-03: prima pubblicazione dopo la rimozione del prerequisito

- Creato un corso sintetico con descrizione breve e lunga compilate, prima bozza V1, un modulo e due lezioni **Text** non vuote. Nella modalità tracciata predefinita, salvato un vero prerequisito sulla seconda lezione e riaperto il form per confermare che fosse selezionato.
- Nel listbox nativo, deselezionato il prerequisito tramite **Ctrl+Spazio** e salvati entrambi i testi come **Text · Optional**. Salvata poi la modalità **Consultation only**.
- Lo snapshot mostra **Consultation only** e **No basic structure blockers**. **Approve and publish** riesce e porta la prima V1 a **Published**. È la prima pubblicazione, non un aggiornamento. Il corso sintetico è stato poi riportato **Unpublished**.

[#1763 non riprodotta nel nuovo campione](https://github.com/jeckodevelopment/jd_learn/issues/1763#issuecomment-7808466626). La causa originale non è accertata e l’issue resta aperta. Ricollaudo puntuale; stato AUT-03 preesistente invariato.

## DOC-06: campi e aiuti condizionali della lezione

- In una bozza V4 non pubblicata, nella vista **Video** selezionati **Manual fallback** (37 s) e **Available from** (24 dicembre 2026, 10:00:00). Passando a **Text** i controlli video spariscono e restano data e input; tornando a **Video** ricompaiono modalità e durata 37, oltre alla stessa data.
- Passando a **Audio**, il form mostra l’aiuto **Audio transcript**. Inserito testo sintetico senza salvare; **Text** nasconde il campo e tornando ad **Audio** ricompaiono testo inserito e data. **Cancel** torna alle due lezioni precedenti, senza salvare una nuova lezione.

- Installato sull’istanza il language pack Joomla ufficiale **it-IT 6.2.2.1** e cambiata soltanto la lingua dell’amministrazione per la prova, senza modificare la lingua predefinita del sito. Ripetendo il caso in italiano, in **Video** si imposta **Inserimento manuale di ripiego** a 39 s e una data di disponibilità; **Text** nasconde i controlli video ma mantiene il calendario; tornando a **Video** si ritrovano modalità/durata e data. In **Audio** compare l’aiuto localizzato della trascrizione facoltativa. **Annulla** torna alle due lezioni V4 senza salvare.

Campione condizionale DOC-06 secondo il QA Testbook, svolto in inglese e italiano su desktop tramite la UI nativa. Non verificati screen reader o altri dispositivi. DOC-06 resta parziale.

## LIFE-09: anteprime privacy senza cancellazione

- In diagnostica, **Preview retention** con i valori predefiniti mostra tutte le categorie **Not configured**.
- **Preview account erasure** per il discente sintetico con iscrizione V2 risulta bloccata: la schermata riporta 1 attestato, 1 iscrizione e 1 soggetto; le altre voci sono a zero. Il secondo account sintetico di confronto presenta tutte le voci a zero, senza avviso di blocco. Non è stato eseguito alcun comando di cancellazione.
- Dopo entrambe le anteprime, **Check integrity** mostra 2/2 PDF **Intact** e dati e risorse storici **Verified**. Outbox a zero righe; task di invio disabilitato e mai eseguito, task di recupero PDF disabilitato.

Campione diagnostico in sola lettura a supporto di LIFE-09, che resta parziale. Nessuna attestazione di export privacy, cancellazione/ripristino effettivi o policy di conservazione configurata. Il controllo finale dei PDF non estende l’accettazione CERT-08.

## MAIL-07: ripresa dopo il cambio dei destinatari

Upgrade nativo in-place riuscito da [artefatto CI #1868](https://github.com/jeckodevelopment/jd_learn/actions/runs/50070971345/artifacts/17124792680), SHA-256 `e3b33a95e60f1f30198c7ee7d04b31d361b5533c69d7650fcb98781ff969fe77`. Ricollaudo [#1866](https://github.com/jeckodevelopment/jd_learn/issues/1866#issuecomment-7808899243).

- Docente assegnato sintetico con la temporanea delega sul solo corso. Aperto il modulo, selezionato un iscritto e compilati oggetto e corpo. L’iscrizione selezionata viene sospesa da amministrazione prima della normale azione **Preview**.
- Il modulo mostra un avviso senza accodare nulla; oggetto e corpo personalizzati sono conservati. Il sospeso sparisce, le due alternative valide sono entrambe non selezionate, e non sono disponibili la vecchia anteprima né i comandi di test o **Queue**.
- Selezionato esplicitamente un solo secondo iscritto: nuova anteprima per esattamente un destinatario, nessun invio. Riattivata l’iscrizione iniziale e ripristinate le sole impostazioni e la delega temporanee a livello corso; azione docente assente e outbox a zero.

MAIL-07 resta parziale: il ricollaudo non esegue invio, prova di invio, accodamento o dispatch e non attesta l’intera matrice autorizzativa.

## CORE-02: profilo Joomla e storico

Con il pacchetto #1870, per un discente sintetico autenticato e una voce Joomla **User Profile** temporanea a livello **Registered**, modificato il solo nome da **Edit Profile** (com_users). La modifica compare sia nel saluto nativo sia nel profilo Joomla. Il corso JD Learn resta al 100%; il nome del docente nella pagina pubblica non dipende dal nome visualizzato dell’account Joomla.

In **My certificates** l’attestato proprietario conserva il codice originale e il download autorizzato restituisce il PDF storico byte-identico, SHA-256 `d1fba512509bee5685881af109feca75c40846cf6a02ec0af360e228bf161bc8`. Il nome originario viene salvato di nuovo e la voce di menu temporanea è rimossa dalla pubblicazione.

Campione profilo/storico CORE-02, che resta parziale. Non verificati registrazione, recupero, MFA o invio email.
