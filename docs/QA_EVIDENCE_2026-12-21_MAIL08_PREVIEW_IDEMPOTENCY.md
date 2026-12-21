# MAIL-08 — anteprima e invio di prova delle comunicazioni

**Esito: superato nel perimetro 1.0.0 (`preview`, `double_submit`).** Clone Joomla 6.2.1 / JD Learn 0.74.70-dev, MariaDB; destinatari sintetici e ricevitore SMTP reale limitato a loopback. Anteprima, test, conferma e Scheduler sono quelli nativi della candidata.

| Caso | Esito |
| --- | --- |
| Anteprima senza invio | La selezione di 2 corsisti su almeno 3 mostra conteggio 2, anteprima HTML, oggetto e dati di esempio sostituiti; nessuna riga di outbox. |
| Refresh e doppio clic | Il refresh conserva l'identificativo dell'anteprima. Tre invii di prova con lo stesso identificativo creano una sola riga e un solo recapito SMTP, esclusivamente all'operatore sintetico autorizzato. |
| Nuova anteprima esplicita | Anche a parità di contenuto genera un identificativo nuovo e consente un distinto recapito di prova allo stesso operatore. |
| Conferma e destinatari finali | Senza conferma il POST restituisce HTTP 400 e non crea job. Ripetendo il POST confermato rimane un solo job con conteggio 2 e arrivano due email, una a ciascun corsista selezionato. Nessun recapito al terzo corsista. |
| Scheduler ripetuto | Quattro Message-ID distinti in totale (due prove all'operatore, due consegne finali); nessun doppione. Tutte le quattro righe risultano `sent` al primo tentativo. |

| Verifiche complementari | Il test senza token di sessione valido riceve HTTP 403 e non scrive nella coda. Un record sintetico già in `sending` rimane invariato dopo due esecuzioni: nessun quinto recapito. La reinstallazione attuale preserva la variante inglese personalizzata, con sola normalizzazione dell’alias di variabile storico. |

Nessuna produzione o casella reale. La vecchia migrazione 0.60.8 → 0.60.9 non è stata rieseguita: questo verbale verifica la forma corrente del requisito, non la compatibilità con pacchetti storici non installati nel clone. La riconciliazione generale del trasporto è documentata in [MAIL-09](QA_EVIDENCE_2026-12-21_MAIL09_SMTP_RECOVERY.md).
