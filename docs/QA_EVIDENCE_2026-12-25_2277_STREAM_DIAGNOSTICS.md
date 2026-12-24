# #2277 — Ricollaudo della diagnostica Cloudflare Stream

25 dicembre 2026, ore 00:34 CET. Build locale **JD Learn 0.74.87-dev** dal sorgente esatto della [PR #2279](https://github.com/jeckodevelopment/jd_learn/pull/2279), commit `99bf729eda83c65729b64cea1946f72f22677aa1`; archivio sorgente SHA-256 `f6e03c4e91a94d76ad8a2bc42a9e69e9a090debced0fd586077e0423a331ba74`. ZIP installabile costruito con `tools/build.py --release-date 2026-12-24`, SHA-256 `39f78819f8b59467b2a8e6e19e5236c0611af703c72479cb6c2904fcebd12d00`, verifica di `SHA256SUMS.txt` e integrità ZIP superate. Non è l'artefatto CI ufficiale. Installazione Joomla nativa da ZIP: **Extension installed successfully**, manifest del componente 0.74.87.

Ambiente: Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9 / Chromium 156.0.8078.79; clone loopback isolato, dati esclusivamente sintetici e invio e-mail disabilitato. Autenticazione nativa dell'amministratore in Chromium; lettura HTML effettivo della pagina **Component Diagnostics** attraverso la stessa sessione autenticata; invio dei form nativi con CSRF della sessione. Gli stati del solo plugin sintetico sono stati impostati nella copia locale delle estensioni, non su un sito reale del titolare. Nessuna credenziale Cloudflare reale utilizzata.

| Configurazione locale | Lista provider | Verifiche di configurazione | Protezioni remote |
| --- | --- | --- | --- |
| Plugin disabilitato | Disabled, badge grigio | Warning | Not checked remotely, Warning |
| Plugin e playback attivi, parametri completi, token assente | Playback not yet available, giallo | Warning | Not checked remotely, Warning |
| Token sintetico salvato nel form nativo write-only; record presente per account | Configured, **bg-success verde** | **OK** | Not checked remotely, Warning |
| Token rimosso tramite form Joomla; record assente | Playback not yet available, giallo | Warning | Not checked remotely, Warning |
| Riferimento ambiente formalmente valido, valore non risolto | Configured, **bg-success verde** | **OK** | Not checked remotely, Warning |
| Riferimento valido ma host locale invalido | Playback not yet available, giallo | Warning | Not checked remotely, Warning |
| Plugin attivo con playback disattivato | Playback not yet available, giallo | Warning | Not checked remotely, Warning |

**7/7 esiti attesi** nel ricollaudo locale. In tutte le risposte HTML controllate non compaiono né il valore del token sintetico né il riferimento ambiente; il campo password, quando presente, è vuoto. Il browser non ha tentato richieste HTTP a host non-loopback (0), e non è stata richiesta alcuna operazione di riproduzione o connessione a Cloudflare. Il badge verde indica soltanto configurazione locale rilevata: non attesta validità del token, raggiungibilità del servizio o protezioni remote. Nel periodo di prova non si sono modificati il sito tst, la produzione, contenuti remoti o il feed stabile. Il plugin della copia sintetica è stato riportato a disabilitato e il token sintetico rimosso. I problemi preliminari del binario/scroll headless sono stati risolti usando Chromium portatile e le risposte HTML autentiche, senza modifiche software.

Il difetto #2277 è corretto nel candidato esatto del ricollaudo locale; il controllo sul pacchetto ufficiale installato in tst resta un riscontro distinto, da allegare se effettuato. Nessuna nuova accettazione funzionale conteggiata dal solo ricollaudo del bug.
