# Verbale Joomla supplementare: installazione nativa 9K e posta disattivata

17 dicembre 2026, 20:49–20:53 UTC. Laboratorio effimero nuovo: Joomla 6.2.2, Atum en-GB. [Candidata 0.74.69-dev, PR #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 del pacchetto Joomla `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Global Configuration → Server: Send Mail da Yes a No, salvato prima delle prove. Solo dati sintetici. Nessuna nuova accettazione: baseline 120/234.

## Inventario e reinstallazione

**JOO-01, JOO-03, PBASE-01.** Installato il pacchetto verificato. Extensions: Manage, ricerca JD Learn: 13 righe, tutte alla versione nativa 0.74.69. Package #264, componente #253, libreria contratti #252; abilitati Action Log, Menu Navigation, Privacy, Scheduled Tasks, Smart Search e User Consent; disabilitati YouTube, Vimeo, Cloudflare Stream e HTML5. Reinstallazione nativa dello stesso ZIP riuscita. In Update Sites prima e dopo era presente una sola voce JD Learn Site Package (#4), abilitata, su `www.jeckodevelopment.com/updates/jdlearn.xml`. Non sono stati verificati moduli opzionali, download stabile, lettura o scrittura del feed pubblico né aggiornamento a una versione diversa.

## Task e localizzazione

**JOO-04, MAIL-04.** Diagnostics mostra il task di posta disabilitato, mai eseguito, intervallo 5 minuti; gli altri tre task JD Learn risultano inizialmente Not configured. Scheduled Tasks mostra lo stesso task #4 prima e dopo la reinstallazione, disabilitato e mai eseguito. Il titolo memorizzato resta in italiano in amministrazione inglese, mentre il tipo di task è localizzato in inglese. [#1915](https://github.com/jeckodevelopment/jd_learn/issues/1915) aperta; non è stata eseguita alcuna correzione né avviato il task.

## Opzioni e modello mail

**MAIL-01, MAIL-05.** In JD Learn Options → Operational email notifications salvate tutte le 15 opzioni su No. Outbox: 0 messaggi e dispatch disabilitato, mai eseguito. In Mail Templates → Course completed (en-GB) salvati l’oggetto sintetico `QA 9K {COURSE_TITLE}` e un corpo di prova su più righe con `{USER_FULLNAME}`, `{COURSE_TITLE}` e `{DASHBOARD_URL}`. Dopo la reinstallazione dallo stesso ZIP, riaperto il template e verificati oggetto e corpo personalizzati. Valori originali ripristinati e salvataggio confermato. Nessun accodamento, invio, prova SMTP o verifica della variante HTML.
