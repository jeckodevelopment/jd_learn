# Collaudo dei selettori colonne e del contratto DOM/CSS (0.74.67-dev)

- Data: 15 dicembre 2026.
- Joomla 6.2.2 di prova; Chromium, Atum, Cassiopeia e template indipendente temporaneo `tpl_jdqa_contract` 1.0.0. Ruoli: amministratore, discente sintetico e ospite.
- Pacchetto 0.74.67-dev ricostruito dal sorgente 3aed6a3cfa9524e987c478e601bdd0c70b7bca10 (PR #1703), SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Nessuna modifica al core, all'ambiente di produzione o al feed.

## QA-UI-07467-CERTIFICATE-COLUMN-GROUPS

- In **Certificates**, dati sintetici con una riga di attestato emesso e due completamenti senza attestato. Entrambi i selettori erano presenti: **5/5 Columns** e **4/4 Columns**. I due menu hanno ID distinti e ciascun `aria-controls` puntava soltanto al proprio menu; nessun ID duplicato nel documento.
- Aperto ciascun menu con Invio; disattivata e riattivata **Course** con Spazio. La colonna è scomparsa soltanto dall'elenco associato, in entrambe le direzioni. Ripristinate tutte le colonne.
- Ricollaudo puntuale di #1637 riuscito; non costituisce accettazione integrale UI-02.

## QA-CERT-07467-HISTORICAL-ISSUANCE-PREFERENCE

- Corso di test con attestati ereditati dalle opzioni e versione di completamento senza attestati previsti. Con **Enable completion certificates** su **No** la riga proponeva **Issue certificate**; motivo valido e conferma esplicita causavano la pagina Joomla **409 The certificate is not available for this operation.** Nessun attestato inserito in questo passo; aperta #1714 per il comando non applicabile e la gestione UX, non per aggirare il rifiuto.
- Con l'opzione globale temporaneamente su **Yes**, stesso completamento e stessa conferma: “Historical certificate issued and action recorded.” Una riga **PDF pending** ha riportato la data del completamento già osservata. Nel dettaglio, Course version ID rimaneva 8 (V1 storica), data di emissione coincidente con Completed on e riga di audit historical_recovery presente. Non si attesta la generazione del PDF per questo caso. Opzione globale e selettori ripristinati; l'outbox conservava esattamente due righe sintetiche pregresse, Pending, zero tentativi, task disabilitato e ultima esecuzione Never. Nessuna email inviata.

## QA-UI-07467-NATIVE-MODULES-AND-TEMPLATE-CSS

- Con Cassiopeia e due istanze native Login sulla stessa pagina, il discente registrato aveva 26 ID nel catalogo, 28 nella scheda e 32 nell'aula; duplicati e riferimenti `for`, `aria-controls`, `aria-labelledby`, `aria-describedby` senza destinazione: zero. L'accordion **Search and filters** si è aperto e chiuso con Invio.
- Per l'ospite con i due moduli Login, cinque ID SVG Passkey risultavano duplicati. Stesso esito sulla home Joomla nativa senza JD Learn; gli SVG erano nei due form distinti dei moduli Login. Disattivato soltanto il modulo sintetico: home senza duplicati. Non è attribuito al componente e non è stata modificata la piattaforma.
- Con il template indipendente e un solo modulo Login, catalogo: 36 ID, scheda corso: 38 ID, zero duplicati e riferimenti mancanti. Stessi ID radice contrattuali. Il template ha applicato due regole distinte: nel catalogo raggio effettivo della card 16 px dalla variabile `--jlms-radius: 1rem` e superficie dichiarata `#eef5f7`; nella scheda `--jlms-color-primary: #124e59` e larghezza dichiarata 68 rem. Caricati i CSS JD Learn essential e site; accordion filtri apribile e richiudibile con Invio; CTA guest **Sign in to start**. Ripristinato Cassiopeia e verificata la stessa scheda senza il wrapper temporaneo.
- Evidenza parziale UI-02/UI-07. Non copre tutte le viste, gli override PHP, i provider, mobile o assicurazione completa di accessibilità.

## QA-LCM-07467-FINDER-ARCHIVE-RESTORE

- **Smart Search → Indexed Content:** il corso con catalogo Public e contenuto Registered era assente. Passando temporaneamente il livello del contenuto a **Public**, il salvataggio ha inserito una riga di tipo Course, puntata alla scheda del corso. Nessun aggiornamento manuale dell'indice fra le successive verifiche.
- **Archive course** sulla V2 pubblicata: stato **Archived**, la ricerca esatta dell'indice ha restituito **No Matching Results**. **Restore course** ha riportato lo stato **Published** e reinserito la riga della scheda.
- Ripristinato il livello iniziale Registered: riga di nuovo assente. Il caso verifica il ciclo nell'indice reale Joomla ed esclude il catalogo promozionale riservato. LCM-05 resta parziale: non copre ACL di tutti i ruoli, migrazione, attestati, SEO esterno o un nuovo test diretto dell'aula mentre il corso è archiviato.
