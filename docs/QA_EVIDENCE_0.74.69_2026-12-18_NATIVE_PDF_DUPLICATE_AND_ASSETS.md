# Verbale Joomla 0.74.69-dev – Recupero PDF concorrente e asset frontend

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Due conferme normali, un solo job

Due schede dello stesso amministratore hanno calcolato indipendentemente un'anteprima Full di due documenti sintetici, stesso intervallo 1–2 e motivo. La conferma in A ha accodato un solo job (0/2). La conferma già aperta in B ha restituito «A certificate recovery job is already active.», senza secondo job.

Attività nativa Manual Execution con massimo uno: prima invocazione Queued 1/2, seconda Completed 2/2. Attività temporanea riportata Disabled; posta sempre Disabled/Never. Check integrity indicava due Intact PDF Verified. I download admin degli stessi ID riportavano 1.579 e 1.580 B, identici ai precedenti (SHA-256 `f6a951345b736542c1a7e7336320bb65e6cfacd7b6e97f04d87c9320772fed57` e `3d5d24bbc1b14f7764139ace6ab2ef5a5bb87638d344cca4f72380c4bee12aa1`). Nessun altro documento o emissione. Non sono stati verificati crash, lease, multi-nodo o SMTP.

## Asset locali nel campione Cassiopeia

Dodici superfici normali JD Learn: catalogo, quattro dettagli corso, aula e consultazione, My courses, My certificates, elenco e dettaglio percorsi, docente. Nel DOM, CSS locali versionati e nessun ID jlms duplicato; con policy Blocked nessun iframe di provider. Entrambe le aule caricavano classroom-outline.js e lesson-progress.js versionati. Le viste pubbliche, di profilo e liste personali osservate caricavano soltanto i due CSS. Joomla Home e Finder senza percorsi asset JD Learn nel campione. Nessun budget rete, cache esterna, proxy o CDN misurato.

## Dati non salvati persi dai comandi della toolbar

In una V2 sintetica rimasta in bozza, l'editor della lezione A mostrava il normale avviso se, dopo una modifica del solo corpo in TinyMCE, si provava a passare alla lezione B con Invio. Annullando, il corpo digitato e l'editor A restavano intatti: è il controllo positivo del comportamento già ricollaudato in #1896.

Con una modifica del solo corpo, clic su Back to course ha invece lasciato subito l'editor senza avviso. Riaprendo A, il marcatore era perso. Una seconda prova con solo suffisso nel Title e Back to course da tastiera ha dato lo stesso esito. Con solo Title modificato, Teaching rules ha aperto il pannello senza avviso; dopo Cancel e riapertura di A, il titolo digitato non era recuperabile. Titolo e corpo persistiti e stato V2 immutati, nessun salvataggio o pubblicazione. Non ci si basa sul tasto Indietro del browser. [#2027](https://github.com/jeckodevelopment/jd_learn/issues/2027) e [ricontrollo Teaching rules](https://github.com/jeckodevelopment/jd_learn/issues/2027#issuecomment-7845615495).

AC-127 richiede conservazione del contesto e input recuperabile nel programma contestuale. Il perimetro AUT-01 include i flussi nativi della toolbar; la precedente prova positiva sulla navigazione tra lezioni, sul riordino e sulla validazione resta conservata come riscontro storico. Solo AUT-01 torna Parziale; SCR-13 e CORE-20 erano già Parziale. Nessuna modifica runtime.

## Preiscrizione senza livello di accesso e ripristino nativo

Sulla V1 di consultazione, solo Learning content access impostato sul livello Joomla temporaneo; promozione invariata. Un nuovo discente soltanto Registered non soddisfaceva il livello e il normale controllo manuale senza flag non creava alcuna assegnazione. Con Allow preassignment without current access, l'anteprima dichiarava che non avrebbe assegnato gruppi o accesso alle lezioni. Conferma esplicita: esattamente una nuova E22; l'area personale la mostrava Not started, autorizzazioni richieste e progresso non applicabile, senza Start/Resume. Scheda promozionale ancora visibile.

Con la sola aggiunta al gruppo Joomla del livello, nella stessa sessione appare Start e si apre proprio E22 V1, in sola lettura. Rimosso soltanto il gruppo, il reload ordinario dell'aula restituisce 403 e non mostra il testo. Registro ancora con due assegnazioni (E20 ed E22), timestamp delle attività conservati e nessun completamento. Ripristinando Registered nel corso, stessa sessione e E22 di nuovo fruibile; ripristinate le configurazioni iniziali. Non è verifica di abbonamento, invio, token o hosting.

## Regole consultazione e video senza durata verificata

Nella V2 sintetica, rendere Required un testo prima opzionale dava preflight «All lessons must be optional in consultation mode.»; Review/Publish nativi lasciavano Draft, con avviso specifico ancora visibile. Ripristinato Optional, aggiungere un prerequisito fra le due lezioni provocava rifiuto esplicito in pubblicazione fino alla rimozione; le due assegnazioni V1 rimanevano. Tolta la dipendenza, aggiunto soltanto un Vimeo pubblico facoltativo senza durata verificata: avviso facoltativo, pubblicazione V2 riuscita dopo conferma delle precedenti assegnazioni.

Il nuovo discente V2 ha riprodotto davvero circa 34 s senza barra o Mark, senza variazione del timestamp nel roster attraverso Play/Pausa, Completion vuota e reload a 0. Nella distinta V3 in bozza, Learning with completion prima di salvare un nuovo edit mostrava blocchi per durata mancante e nessuna attività obbligatoria. Il successivo salvataggio marcando il video Required rilevava automaticamente la durata; non si è verificato il rifiuto server finale di una durata mancante in V3. V2 restava consultabile, V3 non pubblicata. Ripristinati Blocked, SDK No, plugin Disabled e logout. Nessuna deduzione su telemetria database o modifica alle regressioni #2020/#2021.
