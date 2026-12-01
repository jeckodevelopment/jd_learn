# Dashboard amministrativa JD Learn

La voce radice **JD Learn** apre la dashboard amministrativa: quattro pannelli Atum (Didattica, Persone e valutazione, Comunicazioni, Configurazione e strumenti), con quick icon native Joomla e due riquadri per riga quando lo spazio lo consente. I link di creazione rapida sono visibili soltanto con i permessi della destinazione; le azioni sono comunque controllate dal controller competente. Nessun menu o toolbar aggiuntivi.

Nel sottomenu laterale di **JD Learn**, la prima voce **Dashboard** riapre la pagina principale; **Corsi** segue subito dopo; **Percorsi formativi** è visibile solo con il permesso dedicato. Il plugin di sistema `plg_system_jlmsmenu` filtra anche il sottomenu nativo per i permessi specifici: Banca domande richiede `jlms.quiz.manage`; Categorie e Campi applicano i permessi Joomla nativi e quelli del contesto JD Learn; Plugin video richiede `core.manage` su `com_plugins`. Le altre voci JD Learn richiedono `core.manage` su `com_jlms`. I controlli d’accesso di Joomla e del componente restano attivi sugli URL diretti. Il plugin viene attivato all’installazione del pacchetto e un aggiornamento conserva l’eventuale scelta di disattivarlo.

**Campi aggiuntivi** apre il gestore Joomla sul contesto Corsi. Il selettore consente di passare a Docenti e Lezioni, ciascuno con il proprio elenco di campi. Il plugin del menu mantiene l’URL allineato al contesto scelto.

Le quick icon Plugin video, Coda email e Attività pianificate usano gli stati Atum success, warning e danger in base alle verifiche locali esistenti, con descrizione accessibile. I provider opzionali disattivati o assenti non sono errori. La configurazione locale pronta non certifica la connettività remota o la consegna email. Attività pianificate apre una pagina diagnostica separata che conserva stati scheduler, provider, controlli configurazione e procedure sicure, sempre in sola lettura e con ACL esistenti.

## Collaudo manuale

Su Joomla 6 di prova, con account autorizzato e account con permessi limitati:

1. Aprire **Componenti → JD Learn**. Atteso: appare la dashboard, non l'elenco corsi.
2. Verificare che i riquadri mostrino icone, etichette tradotte e destinazioni Corsi, Categorie corsi, Docenti, Banca domande, Campi aggiuntivi e Plugin video.
3. Verificare nell’ordine Corsi, Percorsi, Categorie corsi, Categorie dei percorsi, Banca domande, Docenti, Campi aggiuntivi e Plugin video. Nella pagina diagnostica accessibile da Attività pianificate verificare lo stato di ogni estensione: disattivare temporaneamente un provider, poi riattivarlo e verificarne la configurazione.
4. Usare un account con accesso al componente ma privo di `jlms.quiz.manage`: il riquadro Banca domande non deve apparire e l'URL diretto deve essere negato. Verificare analogamente i permessi per categorie e campi.
4. Verificare l'uso da tastiera, layout a finestra stretta e quick icon con stati Atum, accesso alla diagnostica separata e azioni rapide.
6. Cambiare lingua amministrativa fra italiano e inglese e verificare tutte le etichette.
7. Su un sito aggiornato dalla 0.41.23-dev, fare clic sulla voce radice JD Learn: deve aprire la dashboard. Verificare inoltre che i link dei riquadri si aprano senza `&amp;` letterale e che l'introduzione sia pertinente in entrambe le lingue.
8. Nel sottomenu JD Learn verificare che **Dashboard** sia la prima voce, preceda **Corsi** e apra la dashboard.
9. Registrare separatamente le voci del sottomenu visibili all'account limitato: il filtraggio per permesso specifico non è ancora implementato.

Registrare ogni esito in `docs/QA_TESTBOOK.md`, scenario issue #113 / AC-132.
