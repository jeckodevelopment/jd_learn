# Collaudo Joomla: precedenza delle preferenze operative email

15 dicembre 2026; JD Learn 0.74.67-dev (runtime PR #1703, commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10`); Joomla 6.2.2 Atum nell’istanza temporanea e sul clone nativo isolato. Nessun SMTP, consent o destinatario reale. **Send Mail** disattivato, task di invio non eseguito.

## MAIL-05 — globali, override e risoluzione effettiva

1. **JD Learn → Options → Operational email notifications** mostra i 15 comandi di abilitazione globali (11 attivi e 4 non attivi nel campione, non modificati sull’istanza). La scheda **Email notifications** del corso contiene i corrispondenti 15 selettori a tre stati. Il corso già iscritto usato negli altri collaudi mantiene tutti gli override a No.
2. Nella sola bozza sintetica non pubblicata, distribuito il test fra 5 **Inherit global**, 5 **Yes** e 5 **No**. **Save & Close**, riapertura e lettura mostrano gli stessi quindici valori. Ripristinate le selezioni iniziali con gli stessi comandi. L’outbox resta senza messaggi, task disabilitato, ultimo avvio mai.
3. Sul clone Joomla isolato, salvate attraverso il modello nativo del corso tutte le combinazioni dei 15 eventi configurabili (iscrizione, richiesta, approvazione, rifiuto, assegnazione docente, completamento, sospensione, riattivazione, annullamento, attestato, comunicazione operativa, promemoria scadenza, rilascio lezione, aggiornamento corso, avviso al gestore). Per ciascuno, opzione globale No e Sì × impostazione del corso Inherit/Yes/No: **90 combinazioni**. Riletti i valori persistiti dal componente e dal corso: Inherit segue il globale; Yes/No prevalgono sul globale in entrambi i sensi. Ripristinate le opzioni memorizzate nel clone; nessuna variazione al numero di elementi in coda, zero consensi creati.

**Esito:** superati entrambi i criteri applicativi MAIL-05 (opzioni globali/per corso e precedenza). Non viene avviato alcun produttore o servizio di consegna; nessun esito su recapito SMTP, indirizzi, deduplicazione, retry o annunci facoltativi con consenso separato.

## UI-25 / MAIL-11 — revoca positiva su clone, prova parziale

Su un clone separato, predisposto un unico consenso sintetico già confermato, senza invocare il flusso di opt-in o l’invio email. Il servizio di JD Learn genera il link di revoca. Due GET da ospite mostrano il controllo di conferma e lasciano lo stato confermato; la risposta è `private, no-store`, `no-referrer` e `noindex`. L’invio del normale form Joomla POST con il proprio token di sessione revoca il consenso; l’esito mostra conferma e non include il token del link nel redirect o nel rendering. Riapertura dello stesso collegamento e nuovo invio: esito non valido, nessuna seconda mutazione, collegamento di ritorno ai corsi. Conteggi di iscrizioni e outbox invariati prima e dopo.

Registrato come esito parziale: non dichiara superata la resa a ogni viewport/template, il caso scaduto, il double opt-in, le campagne o SMTP.

## SCR-16 / PERF-11 — stessi pannelli, permessi Joomla distinti

Su clone Joomla con percorsi e riferimento di configurazione fittizi, aprire **Component diagnostics** come amministratore e con un Manager sintetico. Tre configurazioni native del Manager:

| Permessi aggiuntivi | Scheduler, verifica configurazione e storage materiali | JLMS-MAIL | JLMS-PDF e storage certificati |
| --- | --- | --- | --- |
| Nessuno | Sì | No | No |
| Audit email | Sì | Sì | No |
| Audit email e gestione certificati | Sì | Sì | Sì |

L’amministratore vede tutte le sezioni. In nessuna risposta compaiono i marcatori fittizi di percorso, socket, account di test o riferimento Stream. Snapshot prima/dopo ogni lettura invariato per corsi, edizioni, coda, job, attività Scheduler e associazioni utenti/gruppi; non sono partiti invii o rigenerazioni. Questa prova non valida connessioni SMTP/provider effettive, cron o recupero di worker sull’hosting.
