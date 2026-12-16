# Collaudo Joomla — aula e consultazione dopo la fine didattica

16 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia e tema indipendente, Chromium, 0.74.69-dev. Unicamente dati e identità sintetici; task email disabilitato, nessun invio o accodamento in questa prova.

## QA-07469-EVENING-CLASSROOM-REVIEW

| Criterio UI-11 / AC-138 | Evidenza Joomla |
| --- | --- |
| `visual_01` | L’intestazione e la regione di avanzamento sono distinte e mantengono il 100% dopo ricarica. Nel [collaudo della stessa versione di sviluppo con player tracciato](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_VIDEO_VERSION.md), posizione e velocità del video non valgono completamento; la visione sufficiente porta il solo progresso didattico al 50%. Nel [verbale lezioni](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_LESSONS_AND_SCHEDULER.md), il progresso manuale 0/33/66/100% è distinto dalla semplice riproduzione audio. |
| `visual_02` | Joomla reale in tema indipendente: 360 (345 utili) e 768 (753 utili) senza overflow orizzontale, programma inizialmente chiuso. Invio apre il programma a 360. A 1280 (1265 utili) il programma parte aperto e resta sticky. In Cassiopeia desktop il contenuto si estende quando il programma viene chiuso con Invio (da circa 673 a 986 px). A 360, in iframe della fixture con script disabilitati, il programma resta visibile e il collegamento Previous lesson funziona da tastiera. |
| `visual_03` | Due moduli reali: aprendo la lezione del secondo, il primo si chiude e il corrente è aperto; Previous e Next hanno destinazioni coerenti, senza attribuire completamento (0%). Il [collaudo aula](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_LESSONS_AND_SCHEDULER.md) copre prerequisito bloccato, attività scaduta, alternativa di ripresa e sospensione dell’iscrizione. |
| `visual_04` | Lezioni testuali, documento con PDF, audio con MP3, materiali a livello corso e lezione protetti, e quiz aperto con risposta salvata sono coperti dai [verbali](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_LESSONS_AND_SCHEDULER.md) [precedenti](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_PUBLICATION_AND_EDITORS.md). Video sintetico tracciato e stato senza player consentito sono verificati nel [verbale video](QA_EVIDENCE_0.74.69_2026-12-16_EVENING_VIDEO_VERSION.md); il test non accredita provider terzi non riprodotti. Due sessioni sintetiche, rientro e navigazione coerenti con l’iscrizione. |
| `visual_05` | Il completamento da tastiera dell’obbligatoria porta a 100% e persiste. Per la sola fixture del discente, bloccate le connessioni client con CSP: l’aula resta leggibile, il riscontro reale di errore mantiene `role=alert` e `aria-live=assertive`, senza presentare un salvataggio riuscito. Riaperta la normale aula, l’errore scompare e il 100% è invariato. Si tratta di trasporto bloccato nel browser di prova, non di una disconnessione fisica. Il retest #1786 è descritto sotto. |

### Finestra didattica e sola pubblicazione

La copia ha una lezione testuale obbligatoria e una facoltativa. Completata la sola obbligatoria, il corso è al 100%; la facoltativa aperta è in corso. Terminata soltanto la finestra didattica, la normale consultazione conserva testo, stato e 100% senza offrire **Mark lesson as completed**, con avviso specifico. Una scheda ancora aperta, al tentativo ordinario dopo la chiusura, restituisce 403 e il successivo caricamento mostra la facoltativa ancora in corso. Ripristinando la finestra didattica e terminando la sola pubblicazione, il comando torna disponibile. Date, tema Cassiopeia e opzioni temporanee ripristinati.

Il difetto #1786 è ricollaudato sul percorso manuale. UI-11 resta parziale: il retest non estende la decisione al tracciamento di tutti i provider/CMP in aula storica, ai guasti fisici di rete o alla certificazione WCAG. Nessun test di riproduzione presso provider terzi attribuito a questo retest.

Candidata di sviluppo [#1828](https://github.com/jeckodevelopment/jd_learn/pull/1828), commit runtime `761eebb75c510f13636905a89c513865d43d2613`, SHA-256 del pacchetto Joomla `1f522361bf1c409b690cdf3ce2c23889a30a5a98ac5666c8b78eb4a5c52f3490`.
