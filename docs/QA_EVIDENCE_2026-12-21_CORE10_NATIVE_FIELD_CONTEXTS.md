# CORE-10 — Campi nativi Joomla: contesti, gruppi e navigazione delegata

21 dicembre 2026. Joomla 6.2.1 / Atum, PHP 8.4.28 e MariaDB 11.8.9, clone isolato con dati sintetici e invio disattivato. Base sorgente `d03734dcfcedb892e9a4a283685657ac6333aa05` (0.74.73-dev); candidata locale 0.74.73-dev con la correzione #2202 e il distinto reset Banca domande, archivio nativo SHA-256 `3613a5182b1e9b77e1085189c76fdb0cff217b922fb3a3dfc5599a3e8b197f67`. Nessuna modifica al core Joomla, a GitHub o ai siti ospitati.

## AC-129: verifica della discrepanza e ricollaudo

- Tramite il pannello nativo **Options → Permissions** di JD Learn, il Super User ha impostato per un Manager sintetico soltanto l'accesso e la modifica nel componente necessari al contesto di prova. Nessuna modifica ai permessi di `com_fields`, alle regole dei campi, ai valori o ai permessi predefiniti del pacchetto.
- **Base:** stessi account e dati, Dashboard e Programma HTTP 200. Al Super User i due accessi sono visibili, al Manager no. Entrambe le liste native permettono comunque al Manager autorizzato di aprire il proprio contesto (200).
- **Candidata:** dopo installazione nativa e nuova normale sessione Joomla, entrambi i ruoli vedono i collegamenti nella Dashboard (Corsi) e nel Programma (Lezioni), e le destinazioni native dei rispettivi contesti danno 200. Il controllo dei collegamenti segue il controllo del componente già applicato dalla destinazione; nessun cambiamento alle operazioni di configurazione o valorizzazione native.
- La configurazione provvisoria del Manager è stata rimossa dalla stessa schermata nativa; il valore ereditato è stato confermato dopo il reload.

## Prove cumulative nel perimetro 1.0.0

| Scenario | Riscontro |
|---|---|
| AC-19, AC-65 | [Definizione e categorie pertinenti, contesti distinti](QA_EVIDENCE_0.74.18_2026-12-11.md), [lingua IT/EN e livelli Public/Registered](QA_EVIDENCE_0.74.69_2026-12-17_BILINGUAL_FIELDS_AND_CURRICULUM.md#campi-bilingui-e-delega-docente), [gruppi nativi e permessi](QA_EVIDENCE_0.74.69_2026-12-17_SNAPSHOT_PDF_AND_GROUPS.md#gruppi-di-campi-nativi). Categorie e tag sono inoltre verificati separatamente nel loro perimetro nativo CORE-01/09. |
| AC-65, revisioni e storico | [Valori singoli/multipli e ripristino editoriale](QA_EVIDENCE_0.74.67_2026-12-15_PM_NATIVE_HISTORY_FIELDS.md), [istanza con corsi/lezioni e permessi puntuali di scrittura revocabili](QA_EVIDENCE_0.74.69_2026-12-17_NATIVE_FIELDS_AND_PAGE_CACHE.md#campi-joomla-di-corso-e-lezione), [snapshot assegnato e PDF storico dopo upgrade e pubblicazione](QA_EVIDENCE_0.74.69_2026-12-17_SNAPSHOT_PDF_AND_GROUPS.md#ac-65-snapshot-e-pdf-storico). V1/V2 e attestato esistente non si riscrivono. |
| AC-122 | [Campi, gruppi, email di presentazione separata e resa del profilo pubblico](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_FIELDS_AND_PREVIEW.md#ac-122-visibilita-dei-campi-docente) e [URL/recapito solo come campo esplicito, livelli](QA_EVIDENCE_0.74.69_2026-12-18_VIMEO_AND_CONSULTATION.md). Nessuna pubblicazione automatica dell'indirizzo account. |
| AC-123 | [Segreteria modifica solo i campi consentiti](QA_EVIDENCE_0.74.69_2026-12-17_TEACHER_FIELDS_AND_PREVIEW.md#ac-123-modifica-delegata-di-un-solo-campo), [docente collegato, revoca nella sessione e identità/stato conservati](QA_EVIDENCE_0.74.69_2026-12-18_KX_NATIVE_LOT06.md#edit-own-e-delega-del-valore-al-docente), [rifiuto di profilo altrui e input recuperato dopo dato non valido](QA_EVIDENCE_0.74.69_2026-12-17_PROFILE_MFA_VIDEO_AND_UPLOADS.md#validazione-del-profilo-docente). Il registro raccoglie anche `QA-SUZ-20261219-TEACHER-EDITOWN-CHECKOUT` per il blocco concorrente. |
| AC-129 | [Percorso AC-129 e autorizzazione del valore in due contesti](QA_EVIDENCE_0.74.69_2026-12-17_NATIVE_FIELDS_AND_PAGE_CACHE.md#campi-joomla-di-corso-e-lezione) e ricollaudo di navigazione per Manager autorizzato qui sopra. |

Il collaudo si riferisce ai tipi e ai layout Joomla nativi campionati. Non certifica estensioni di campi di terze parti né sostituisce una verifica di sicurezza.

## Ricollaudo dell'archivio integrato 0.74.74-dev

Secondo clone, installazione nativa dell'archivio integrato SHA-256 `07ce09e68f7a5cbec3ccf30a8c75d9ae30f92c4727c23d4c2175667be597267b`, manifest installato `0.74.74`. Il Manager ottiene l'abilitazione temporanea dalla schermata nativa Joomla e accede con la propria sessione. In Chromium/Atum, a 1280 e 390 CSS px, preme Invio su **Custom fields** dalla Dashboard e su **Lesson fields** dal Programma (nel layout stretto, dopo aver aperto il pulsante nativo **Toolbar**). Quattro navigazioni, tutte HTTP 200 verso la lista Joomla nel contesto corretto. Dopo il ripristino di Inherited tramite lo stesso pannello, una nuova sessione dello stesso Manager mostra il normale diniego Joomla sulle due schermate amministrative, a entrambe le larghezze. Su questo clone non sono state modificate regole o definizioni di `com_fields`.
