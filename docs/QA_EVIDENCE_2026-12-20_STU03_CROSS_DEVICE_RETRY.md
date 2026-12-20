# STU-03: ripresa tra dispositivi e recupero dopo la perdita di rete

## Accettazione integrale STU-03

Caso `QA-20261220-STU03-CROSS-DEVICE-RETRY-FULL`, 20 dicembre 2026. Joomla 6.2.2, pacchetto [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50633110120/artifacts/17369365996), commit `0f96d9a9572369438bb675917d0b0476182b16ce`. Istanza Joomla di prova, corso sintetico #3, versione #3, account Registered sintetico. Video pubblico Vimeo di circa 162 s. Prove eseguite dal maintainer sui dispositivi reali e confermate in sessione di collaudo.

| Prova | Riscontro |
| --- | --- |
| AC-03/91 — ripresa su secondo dispositivo | Mac Safari in pausa a 0:20; iPhone Safari riparte da 0:20 con lo stesso account. |
| AC-52 — errore di salvataggio | Wi-Fi disattivato a 0:40, il video continua dal buffer e viene messo in pausa a 0:59. Avviso “Saving interrupted. Playback paused; pending data will be retried.” Dopo la riconnessione l'avviso sparisce senza pulsante manuale; sul telefono il punto resta 0:20. Scomparsa dell'avviso non contata come salvataggio. |
| AC-52/91 — retry isolato e persistenza | Chiusa la scheda su iPhone e riaperta la lezione su Mac prima di ripetere il caso. Con Wi-Fi disattivato pausa a 1:28, poi riconnessione e scheda Mac mantenuta aperta in primo piano senza reload. iPhone Safari e Android Chrome ripartono da 1:28. |

- `account_progress`: i [riscontri precedenti sull'area personale](QA_EVIDENCE_0.74.41_2026-12-13.md#ricollaudi-delle-preferenze-e-dellarea-personale) e sul [quiz con nuova sessione](QA_EVIDENCE_0.74.69_2026-12-17_QUIZ_PERSISTENCE.md#stu-03-ripresa-dopo-nuova-autenticazione) documentano progressi e risposta associati all'account.
- `video_resume` e `cross_device`: riscontri su browser desktop, Safari iOS e Chrome Android, con errore visibile e persistenza dopo il ripristino della rete.
- Il [verbale sulle revisioni concorrenti](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_QUIZ_VIDEO.md) documenta il conflitto del quiz in due schede senza perdita della risposta confermata. La [regressione video](../tests/video-player.mjs) copre nuova trasmissione dello stesso batch dopo un errore e conferma server. Non sono stati contati i tentativi HTTP interni o ispezionate scritture del database nel collaudo manuale.
- Nessuna fruizione offline promessa: il nuovo punto è stato verificato dopo il ritorno della rete. Questa accettazione non si estende al collaudo di tutti i provider o al benchmark PERF-05.
