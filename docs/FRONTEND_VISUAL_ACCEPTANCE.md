# JD Learn — Accettazione visuale del frontend

Registro progettuale 6 dicembre 2026. Tutti i casi sotto sono **da eseguire**: nessun risultato manuale o conformità WCAG dichiarato. Integrare [FE-12](FRONTEND_FE12_ACCEPTANCE.md) e QA_TESTBOOK senza sostituire i test di sicurezza e funzionali.

## Matrice trasversale
Per ciascuna vista: Cassiopeia nativo senza override, contenitore largo/medio/stretto (anche moduli laterali), telefono 320–390 CSS px, tablet, desktop, zoom 200%; IT/EN, titoli lunghi, immagini mancanti, dati minimi e completi; tastiera, focus, contrasto, screen reader, reduced motion ove pertinente; tema personalizzato con token e override esistente. Nessun overflow orizzontale, ID duplicato, testo hardcoded, layout che rompe header/footer o link SEF; fallback senza JS dove previsto. Verificare utenti anonimi, iscritti, completati, revocati e ACL differenziate. Registrare commit, versione Joomla/template, browser, viewport, ruolo, fixture, screenshot anonimizzati, esito atteso/osservato e difetto. Non registrare dati personali o credenziali.

## Casi specifici
| Vista | Preparazione e verifica attesa |
| --- | --- |
| courses | Corsi con/senza cover/docente, titoli lunghi; griglia 3/2/1 coerente, CTA allineate, filtri accordion e opzioni menu, GET/paginazione, nessun risultato |
| course | Ospite/iscritto/non accessibile/completato; cover integra, pannello sticky o statico mobile, CTA reale, programma pubblico senza leakage |
| classroom | Video/audio/testo/quiz, consenso, rete, prerequisiti; sidebar destra toggle/sticky/fallback, modulo corrente, navigazione manuale, salvataggio reale, materiali autorizzati |
| dashboard | Zero iscrizioni, zero attività, attività e storico; priorità ripresa accessibile, contatori coerenti/link se supportati, niente sezioni inutili |
| mycourses | Tutti gli stati e accesso revocato; filtro, riga desktop/mobile, storico preservato e CTA consentita |
| mycertificates | Pronto/non pronto/revocato se proiettato; grafica neutra, PDF proprio protetto, stato vuoto, no azioni admin |
| quiz | Avvio/ripresa, tempo/scadenza, errori rete, consegna parziale e risultato; focus, timer server, revisione autorizzata, nessuna soluzione anticipata |
| pathways | Cover presente/assente, metadati mancanti, filtro e paginazione supportati; griglia coerente |
| pathway | Ospite/studente, corsi ritirati, ordine non vincolante; timeline verticale e progresso solo server/auth |
| categories | Card miste, conteggi e gerarchia; griglia adattiva, niente conteggi riservati |
| category | Solo figli/solo corsi/entrambi/nessuno; sezioni indipendenti e paginazioni, cover integra |
| teachers | Foto assente, bio lunga, conteggi; iniziali locali, ricerca/opzioni se supportate, profilo autorizzato |
| teacher | Profilo con/senza foto/bio/corsi, co-docenti, layout courses; card condivise e nessun dato account |
| preferences | Consenso attivo/inattivo, salvataggio/errore; controlli accessibili, comunicazioni separate |
| lessonpreview | Tipi pubblicabili, materiale privato e consenso player; nessuna mutazione di progresso |
| teacheredit | Utente autorizzato/non autorizzato, validazione, annulla, foto se supportata; nessuna modifica altrui |
| mailconsentrevoke | Link valido, usato e invalido; stati distinti, conferma sicura, idempotenza, niente leakage |

## Gate
Ogni PR runtime: test contratti CSS/DOM/JS, build/check, CI standard PHP/MySQL e PHP/MariaDB e Chromium realmente eseguiti secondo CI_POLICY; full matrix quando richiesta. Non chiamare skipped un successo. Accettazione browser reale e manuale separata dallo stato implementativo. Registrare regressioni e correggerle prima dell'accettazione visiva; non trasformare funzionalità mancanti in test manuali. Prima del rilascio, riesaminare tutte le viste sul candidato effettivo.

## Gate automatico Visual-09
Le fixture controllate in `tests/frontend-visual-browser.mjs` coprono le 17 viste e `teacher/courses`, tre viewport e tre modalità (default, token indipendenti e solo essenziale). Il job Chromium è obbligatorio per i candidati runtime. Le regressioni Joomla HTTP esercitano template installati, override e contratti DOM; non si attribuisce alle fixture una conformità WCAG o un esito manuale. AC-154 resta in attesa.
