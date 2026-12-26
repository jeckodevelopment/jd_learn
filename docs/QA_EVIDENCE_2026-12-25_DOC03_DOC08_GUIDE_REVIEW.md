# DOC-03 / DOC-08 — riesame manuali e copertura documentale

25/12/2026. **Riscontro parziale.** Riesame interno dei manuali IT/EN rispetto alle etichette del pacchetto ufficiale .87 e della provenienza del bundle candidato 1.0.0. Non è stato svolto un nuovo walkthrough con utenti non sviluppatori e soli manuali.

- Quattro manuali docente/discente, IT ed EN, presenti; i precedenti D1/D2/S1/S2 hanno riscontri Joomla positivi nel [verbale dei ruoli](QA_EVIDENCE_2026-12-19_SUZ_LOCAL_ROLE_SCENARIOS.md). Quattro illustrazioni SVG con ruolo immagine, titoli/descrizioni e alternative testuali nel Markdown; schemi dichiarati, non screenshot reali. Titoli interni SVG in italiano; ALT EN disponibile.
- V1: prove reali cumulative su Safari, iPhone, VoiceOver, tastiera e zoom 200% in [frontend real devices](QA_EVIDENCE_2026-12-24_FRONTEND_REAL_DEVICES.md), [DOC-06](QA_EVIDENCE_2026-12-24_DOC06_VOICEOVER.md) e [ACC-01](QA_EVIDENCE_2026-12-25_ACC01_PERF05_NATIVE.md); non sostituiscono il walkthrough guidato bilingue delle quattro viste.
- Confronto delle quattro guide con etichette Joomla .87: correzioni puntuali delle diciture Programma didattico, Iscritti al corso / Course enrollments, La mia formazione / My learning e relativa istruzione del testbook D2. Il sito può rinominare la voce di menu; nessuna modifica runtime.
- DOC-08: tutti 27/27 flussi documentati hanno ora almeno un riscontro funzionale integrale nel registro, ma i 27 walkthrough documentali manuali e le catture reali restano da verificare. Il bundle dry-run #4, [run 51817882327](https://github.com/jeckodevelopment/jd_learn/actions/runs/51817882327), ha 27/27 guide primarie e 34/34 collegamenti diretti per ruolo, distinto dall'esito DOC-P5. Non si equiparano disponibilità, prova funzionale e verifica indipendente della comprensibilità dei manuali.
- Non è stato acquisito un nuovo screenshot D1/D2/S1/S2; le catture .87 del quiz/caption/reflow sono già nel perimetro ACC-01, non attribuite ai flussi mancanti. Non risultava un clone .87 riutilizzabile nel momento del riesame e non è stata modificata nessuna istanza.

DOC-03 e DOC-08 restano parziali: da acquisire walkthrough con persone non sviluppatrici utilizzando solo i manuali, catture accessibili e accettazione documentale puntuale, non inferita né autocertificata. Nessuna promozione dei due requisiti e REL-01 invariato.


**Aggiornamento 26/12:** [walkthrough interno su tst e correzioni dei manuali studente IT/EN](acceptance/DOC03_DOC08_INTERNAL_WALKTHROUGH_2026-12-26.md). S1/S2 verificati; i riscontri storici restano riutilizzabili senza ripetere i test funzionali. I due requisiti e il gate documentale restano parziali/in attesa delle verifiche documentali residue.
