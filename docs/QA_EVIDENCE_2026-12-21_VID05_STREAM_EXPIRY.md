# VID-05 — revoca e scadenza del token Stream

**Esito: superato nel perimetro 1.0.0 (AC-25/29).** Prova del 21 dicembre 2026 in ora italiana, con orari della tabella in UTC. Joomla 6.2.2 su tst, sola iscrizione sintetica n. 9 al corso n. 7, lezione n. 8 e clip di test privata configurata con URL firmati. Runtime della correzione #2184. Nessuna modifica in produzione, a Cloudflare o alla sua configurazione di sicurezza.

| Ora UTC del 20/12 | Verifica del flusso ordinario | Esito |
| --- | --- | --- |
| 23:25:05 | Manifesto HLS del nuovo token, emesso da JD Learn con TTL di prova 90 s | Cloudflare 200 e manifesto M3U8 valido; scadenza dichiarata 23:26:34 UTC. |
| 23:25:17 | Sospensione nativa nell’amministrazione Joomla | Iscrizione sospesa e storico conservato. Il token aveva ancora 77 s nominali. |
| 23:25:45 | Stesso manifesto, stesso token già emesso, dopo la sospensione | Cloudflare 200, senza chiedere una nuova autorizzazione. |
| Circa 23:26:02 | Richiesta ordinaria di rinnovo con la medesima sessione Joomla sospesa | JD Learn 403, `COM_JLMS_LEARNING_DENIED`; nessuna nuova autorizzazione. |
| 23:26:27 | Stesso token, 7 s prima della scadenza | Cloudflare 200 e manifesto valido. Ultimo campione positivo a 70 s dalla sospensione. |
| 23:26:37 | Stesso token, 3 s dopo la scadenza | Cloudflare 401, nessun manifesto. Primo campione negativo a 80 s dalla sospensione. |
| 23:26:43 | Riattivazione nativa dell’iscrizione sintetica | Stato Active; data di completamento invariata e storico 1/1. Ripristinati e verificati TTL 900 s e anticipo 120 s. |

In una prova precedente sullo stesso runtime, l’aula riaperta durante la sospensione negava il nuovo accesso con 403 senza creare il player; dopo la riattivazione riprendeva con storico al 100%. Un rinnovo autorizzato reale aveva già preservato la posizione ([verbale ISC-07](QA_EVIDENCE_2026-12-20_ISC07_ACCESS_RENEWAL.md)).

Il campionamento non attribuisce al CDN un istante esatto del rifiuto: lo colloca tra gli ultimi due campioni. I 77 s rappresentano il residuo nominale di questo singolo grant, non un TTL universale. Il buffer già ricevuto può continuare e non è revocabile a distanza; restrizioni di incorporamento Vimeo e protezioni dei player non impediscono da sole la condivisione di una sessione valida o la ripresa dello schermo. Il collaudo non attesta VID-04, VID-06, cache/proxy di altri ambienti o protezione dalla copia.

Non sono registrati URL firmati, token, cookie o risposte contenenti credenziali.
