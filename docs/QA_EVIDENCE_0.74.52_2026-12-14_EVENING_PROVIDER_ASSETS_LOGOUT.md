# Registrazione nativa di un provider Joomla separato - CORE-23 / PBASE-03
14 dicembre 2026; JD Learn 0.74.52-dev su Joomla 6.2.2, sola istanza di prova.
- Creato un ZIP non distribuito dai quattro file immutati dell'esempio documentale docs/examples/video-provider-contract/plugin. Manifest 0.1.0, gruppo jlmsvideo, componente/estensioni core invariati. ZIP controllato: SHA-256 275821b467b359bce49386283fde7fd874be6a1da547df08caf6813114a4cee2.
- Installato con System > Install > Extensions via Upload Package File. Joomla conferma l'installazione; in Plugins c'è un solo exampleprovider, disabilitato per default. Abilitato soltanto questo campione. Diagnostica JD Learn mostra il provider registrato e «Not verified without a connection»; i quattro provider distribuiti rimangono Disabled.
- In una bozza del corso sintetico, Add Video mostra solo il provider di esempio nel selettore, laddove tutti i quattro standard sono disabilitati. Annullato il form senza salvare, non pubblicato, non chiesto il rilevamento remoto. Lo scheletro non fornisce un player e non è un fornitore operativo.
- Disabilitato e poi disinstallato soltanto il plugin di esempio. Joomla conferma il successo e non trova più il campione; Diagnostica torna ai quattro provider core. Nessuna credenziale, sorgente o impostazione dei provider core modificata.
- Esito parziale: verificato install/lifecycle nativo e riconoscimento del registro in una vera Joomla, non un SDK/provider esterno, playback, ruolo delegato o evento workflow personalizzato.

---

# Asset frontend per vista - PERF-09 (campione Joomla)
14 dicembre 2026; JD Learn 0.74.52-dev, Joomla 6.2.2, Cassiopeia, browser desktop. Ispezione del DOM dopo navigazione normale, singolo discente; non è un benchmark.
- Catalogo, scheda corso e My courses: i soli asset sotto media/com_jlms del campione sono essential.css e site.css, entrambi con parametro di versione. Non appaiono script di aula o player, elementi video o iframe esterni nelle regioni principali. Nel catalogo, l'immagine decorativa del campione usa loading=lazy.
- Aula di lezione testuale: agli stessi due CSS si aggiungono soltanto gli script versionati classroom-outline.js e lesson-progress.js; nessun iframe esterno o player video. Le quattro pagine non mostrano overflow orizzontale a layout stabilizzato nel viewport provato.
- Limiti: non misurati byte o cache su CDN, primo caricamento, tutte le viste, player effettivi o budget end-to-end.

---

# Logout da pagine JD Learn e destinazione nativa Joomla
14 dicembre 2026; JD Learn 0.74.52-dev su Joomla 6.2.2, Cassiopeia, modulo Joomla Login Form. Utente Registered di prova.
- Con Logout Redirection Page vuota, da My courses raggiunto tramite una voce Registered, Log out interrompe la sessione ma lascia l'URL invariato e mostra la pagina Joomla 404. Osservato due volte; nessun contenuto personale mostrato; dal catalogo pubblico si torna alla normale schermata Login. È una variante di UX distinta dal 401 dell'aula in #1639.
- Nel modulo Login Form impostato per prova Logout Redirection Page su una voce di menu effettivamente Public (catalogo). Ripetuto login/uscita da My courses e da una lezione aula di altro corso: entrambi tornano al pubblico come ospite senza 401/404. È un workaround di configurazione Joomla, non un fix del fallback predefinito.
- Ripristinata l'opzione vuota con Clear e save Joomla. Nessuna modifica al componente, alle destinazioni di login o al menu pubblico. Il collaudo non prova ogni combinazione di accesso/routing.
