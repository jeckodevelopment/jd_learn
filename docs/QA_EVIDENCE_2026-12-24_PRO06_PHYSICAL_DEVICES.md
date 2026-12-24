# PRO-06 — Concorrenza e attestato unico su dispositivi fisici

24 dicembre 2026, Joomla ospitata tst 6.2.2/PHP 8.5.14, JD Learn 0.74.85-dev dal [pacchetto #2266](https://github.com/jeckodevelopment/jd_learn/actions/runs/51631404084/artifacts/17786009837), merge `c357e63bd562767235c9d4766a0fa73fe15e10df`. Safari Mac e iPhone fisici, lo stesso account sintetico QA Player, corso #10 YouTube. Prove guidate dal titolare, senza modifica di produzione e senza conservare seriali, dati account, URL privati o token.

## Nuova prova utente (CET)

- 22:35:08: il titolare conferma la stessa lezione non completata su entrambi i dispositivi prima della visione.
- 22:36:17: iPhone, già aperto, parte dalla vecchia posizione. 22:36:42: al primo tentativo il titolare riferisce che Mac, dopo ricarica, riparte dalla posizione iPhone. Non sono stati raccolti i tempi esatti o il corpo delle conferme server; non è possibile assegnare questa singola osservazione a una sovrascrittura server, al mancato ACK del Mac o all'inizializzazione player. Non annulliamo il riscontro iniziale.
- Richiesto ricontrollo della ripresa; 22:53:13 «tutto corretto, a posto». Si registra la conferma positiva del titolare, non un trace inedito di `resume_conflict`.
- Richiesta prova della conclusione delle lezioni obbligatorie, completamento finale dai due dispositivi, 100% dopo refresh e un unico attestato in My Certificates, con il medesimo seriale su entrambi. 22:56:10 «confermo». Conferma complessiva, senza acquisire il seriale, conteggio DB, risposta HTTP o tempi di sovrapposizione di questa singola prova.

## Riscontri precedenti su Joomla installata

- [PRO-04 concorrente HTML5 .71](QA_EVIDENCE_2026-12-21_PRO04_VIDEO_COVERAGE.md): due browser reali indipendenti (mobile emulato), sovrapposizione 16.024 e 24.030 ms di copertura, secondo ACK `resume_conflict=true`, ripresa autorevole invariata 16.025 ms; copertura unita e salto non accreditato, dopo visione valida 100%. Prova precisa sul server, non su Safari fisico.
- [PRO-06 conflitto snapshot MariaDB](QA_EVIDENCE_2026-12-21_PRO06_SNAPSHOT_CONFLICT.md) e [ricollaudo PR #2223](https://github.com/jeckodevelopment/jd_learn/pull/2223): 95/95 prove Joomla con conflitto reale ER_CHECKREAD 1020/HY000; 3/3 primi salvataggi browser sulla candidata .78 esatta, un solo attestato e una sola riga notifica. 10/10 primi salvataggi nella coorte del fix isolato precedente. Le richieste originali e il replay non duplicano l'accredito. Prova di concorrenza HTTP controllata distinta dal riscontro fisico odierno.
- [Vimeo due schede](QA_EVIDENCE_0.74.69_2026-12-18_NATIVE_LABELS_ACL_AND_VIDEO_TABS.md) e [intervalli disgiunti](QA_EVIDENCE_0.74.69_2026-12-18_TEACHER_FIELDS_PROFILE_AND_INTERVALS.md): sorgente reale, sovrapposizioni non duplicate, unione valida, unica iscrizione completata; [quiz e testo a due schede](QA_EVIDENCE_0.74.52_2026-12-14_TWO_TABS.md): completamento 100% e unico attestato. [STU-03 su dispositivi fisici](QA_EVIDENCE_2026-12-20_STU03_CROSS_DEVICE_RETRY.md): riconnessione, ripresa e salvataggi conservati su Safari Mac/iPhone, Chrome Android.

## Esito complessivo

| Criterio | Evidenza cumulativa |
|---|---|
| retry_idempotency | Regressione nativa e salvataggi HTTP Joomla dopo conflitto reale/retry, senza doppio credito. |
| resume_conflict | ACK server di sessione obsoleta con posizione conservata nella prova HTML5 .71; ripresa reale Mac/iPhone ricontrollata positiva dal titolare, con limite di misura sopra specificato. |
| cert_no_duplicates | Casi nativi testo/quiz/video concorrenti con attestato/riga evento unica; titolare conferma corso completato e attestato unico su entrambi. |
| multi_device | Due dispositivi reali nella stessa iscrizione, integrati dalle prove native e di rete precedenti. |

**Accettazione PRO-06: superata cumulativamente 4/4 nel perimetro del requisito.** Non attesta misurazioni di throughput, matrice cartesiana di ogni device/provider, recapito SMTP o assenza universale di regressioni. Il primo riscontro non strumentato rimane documentato. Non è un nuovo test CI, nessuna modifica runtime.
