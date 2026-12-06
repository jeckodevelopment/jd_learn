# JD Learn — Design system del frontend nativo

Approvazione progettuale: 6 dicembre 2026. Destinazione grafica, non attestazione di implementazione o accettazione. La specifica funzionale resta canonica; si applicano [specifica UX](FRONTEND_UX_SPECIFICATION.md), [contratto CSS](FRONTEND_CSS.md), [inventario](FRONTEND_CONTRACT_INVENTORY.md) e [contratti DOM](FRONTEND_DOM_CONTRACTS_1.0.0.json). Le [viste](FRONTEND_VIEW_DESIGN.md), i [criteri visuali](FRONTEND_VISUAL_ACCEPTANCE.md) e il [piano](FRONTEND_REDESIGN_PR_PLAN.md) completano questa specifica.

## Principi
Un solo frontend nativo curato, istituzionale, sobrio, non commerciale; utilizzabile senza override su Cassiopeia. Joomla mantiene header, footer, menu, breadcrumb, titolo configurabile, routing, ACL, lingue e WAM. Nessun tema parallelo, nessun framework obbligatorio esterno, nessun asset remoto decorativo, nessun testo hardcoded. Non replicare un sito o un backend. I contenuti dimostrativi dei mockup non sono dati runtime.

## Token e composizione
| Elemento | Riferimento iniziale |
| --- | --- |
| Tipografia | Ereditata dal template; titolo scheda circa 20 px, semibold; titoli semantici, non troncati arbitrariamente |
| Colori | Primario e testo del template con fallback contrastati; blu neutro dimostrativo, non obbligatorio |
| Schede | Bordo 1 px, raggio 8 px, ombra nulla o minima, padding circa 20 px |
| Griglia | Gap circa 24 px; 3/2/1 colonne secondo contenitore |
| Immagini | Schede corsi/percorsi 16:9; dettaglio senza ritaglio o testo sovrapposto; fallback locale |
| Avatar | Circolare; 24–32 px compatto, 44 px scheda corso, 112 px directory, 160 px profilo; iniziali locali |
| Azioni | Primaria piena, secondaria outline, terziaria testuale; focus visibile |
| Stati | Testo + icona, mai colore solo; successo verde, errore rosso, avviso ambra, neutro per inattivo |
| Progresso | Barra sottile con percentuale e label; valore server, distinta da playback |
| Materiali | Riga compatta con tipo, titolo, dimensione se nota, azione autorizzata |
| Accordion | Header riconoscibile, chevron, aria-expanded, tastiera, contenuto accessibile |

Valori indicativi in unità scalabili, non vincoli pixel assoluti. Usare token già pubblicati: --jlms-color-primary, --jlms-color-text, --jlms-color-surface, --jlms-space-unit, --jlms-radius, --jlms-content-width e token UI-03 documentati. Nuovi token solo con necessità, fallback, documentazione e test di cascata. CSS a bassa specificità confinato alle radici, niente reset globali, niente ID duplicati. Icone locali coerenti, decorative aria-hidden; label accessibili per azioni icon-only. Nessun nuovo set di icone obbligatorio senza verifica.

## Componenti riusabili
- Course card pubblica: cover, categoria, titolo, sintesi, docente/i, metadati, CTA; stessa struttura in catalogo, categoria, profilo docente. Non annidare link; target e focus coerenti.
- Course row privata: miniatura, docente, stato didattico separato da accessibilità, progresso e azione; verticale su mobile.
- Pathway card e timeline: cover dedicata, metadati, sequenza verticale; ordine non implica prerequisiti.
- Category card: immagine opzionale o icona neutra, titolo, sintesi e conteggi autorizzati; link senza pulsante ridondante.
- Teacher chip/avatar/profile card: nome pubblico, foto o iniziali, link se autorizzato; niente account o recapiti privati.
- Certificate card: illustrazione vettoriale locale neutra (non anteprima PDF), titolo, data, codice e stato reale.
- Stati vuoti, indisponibilità e errori: concisi, azione utile se disponibile; niente sezioni vuote e statistiche inventate.
- Form: label esplicite, controlli Joomla, messaggi contestuali, azione primaria e annulla quando previsto.
- Lezione: blocco condiviso per contenuto video/audio/testo, materiali, stato salvataggio; quiz separato.

## Compatibilità
Preservare ID/classi/data-hook pubblicati, contratti JS, fallback e override (anche partial indipendenti). Modifiche necessarie atomiche con migrazione e test. Layout responsive basato sul contenitore, fallback media query; leggibile a zoom 200%, tastiera, screen reader, senza scroll orizzontale. Sticky solo dove non collide con template o viewport. Progressive enhancement per navigazione, filtri GET e paginazione. Obiettivo WCAG 2.2 AA da verificare manualmente; non dichiarare conformità sulla base di CI statica. Nessun cambiamento grafico modifica autorizzazioni, stato didattico, accessi o integrità.
