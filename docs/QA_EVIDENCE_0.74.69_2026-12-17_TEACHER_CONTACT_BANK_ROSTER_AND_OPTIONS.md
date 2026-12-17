# Verbale supplementare: recapito docente, banca domande, iscritti e opzioni

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo account e dati sintetici. Nessuna email o operazione su produzione.

## Recapito esplicito del docente

**CORE-10 / AC-122, [#1895](https://github.com/jeckodevelopment/jd_learn/issues/1895).** In com_fields, contesto Docenti, campo URL in inglese/Public configurato per MAILTO. Assegnato al docente #2 un recapito sintetico esplicito, distinto dall’account collegato. Ospite e Registered vedono la stringa esplicita, ma il collegamento non ha `href`. Un valore HTTPS nello stesso campo mantiene il suo `href`; tornando a mailto il difetto si ripete. Con accesso Registered il campo scompare per l’ospite e resta visibile al discente autenticato; passando il campo a Italiano non compare nel profilo inglese. Nessuna esposizione dell’identità dell’account collegato e nessuna email. Ritirato il campo di prova, rimosso il collegamento all’account sintetico e ripristinata l’associazione del corso.

## Banca domande: copia, filtri e storico

**QUI-02, SCR-13 / AC-131, CORE-20.** Domanda #1 Published v1 **In use**. **Duplicate** crea una #2 indipendente Unpublished v1. **Trash** della #1 produce la v2 e **Delete** rimane disabilitato accanto a **In use**. Mentre è nel cestino, l’apertura del tentativo #2 mostra ancora 0/1 e i tre tentativi mantengono stati e punteggi. Non è stato ispezionato il contenuto della risposta. **Restore** porta #1 a Unpublished v3, poi pubblicando torna Published v4; il quiz storico resta sulla revisione originaria.

Con **New** creata #3 Single choice, Italiano, Published, due opzioni e una sola corretta. Categoria + Published + Italiano + ricerca `qUaLe` mostra soltanto #3; **Clear** ripristina le tre righe.

## Iscritti e dashboard con perimetro di corso

**CORE-20 / AC-132, ACL-DET-01.** Delegato con accesso al componente e **Manage enrolments** consentito solo sul corso #1. Cinque corsi sono visibili, ma l’azione Iscritti appare solo sul #1. La pagina mostra gli stessi sei iscritti dell’amministratore per quel corso, senza iscritti di altri corsi. Con **Default List Limit** temporaneamente a 5, pagine 5+1 e sei righe uniche; applicando V5 + Active dalla pagina 2, i risultati sono due e tornano alla prima pagina. Aggiungendo ricerca `approvazione` resta una sola riga. L’ordinamento **Learning progress** mostra il completato al 100% in ultima o prima posizione secondo la direzione; non attestato un ordinamento numerico generale.

Dalla toolbar **Courses** e dalla dashboard, il delegato non vede Opzioni, Attestati globali o Outbox. Restano visibili Diagnostica e dipendenze di categoria, con il permesso di ingresso al componente; l’amministratore vede tutte le voci. Ripristinati ACL e limite originario 20. Checklist senza richieste alterate e senza attribuire dinieghi server dove si è osservata solo la visibilità del controllo.

## Opzioni catalogo in italiano e inglese

**SCR-13 / AC-134, CORE-20.** Cambiata temporaneamente la lingua del profilo amministrativo in Italiano. Nelle Opzioni catalogo, impostato il numero per pagina da 12 a 6; dopo riapertura permane 6. Ripristinata la lingua amministrativa predefinita EN, il valore resta 6, con aiuti e default corrispondenti fra IT ed EN. Salvato nuovamente 12 e verificato alla riapertura. Nessuna generalizzazione a tutte le opzioni, ai plugin o alle risorse di posta.

Nessuna nuova accettazione: totale invariato 120/234. CORE-20 include AC-127: l’input non salvato perso nel cambio lezione o in Move down resta aperto in #1896. Le prove sulla banca e il valore delle Opzioni non chiudono SCR-13 `criterion_02`.

## Template indipendente e contratto CSS

**JOO-02, UI-27 (parziale).** Cambio dello stile Joomla predefinito da Cassiopeia a template indipendente, senza Cassiopeia, Bootstrap o `site.css` facoltativo: resta solo `essential.css`. Stesse sessione e destinazioni sulle 11 superfici: catalogo, elenco/dettaglio categorie, elenco/dettaglio percorsi, corso, docente, preferenze, aula testuale, lezione quiz in aula e introduzione al quiz. In tutte, H1 e ID primario `jlms-*` identici, zero ID duplicati nel documento, larghezza client uguale a larghezza scroll a desktop. Il discente sintetico completa la lezione da tastiera, da 0% a 33%; ripristinando nativamente Cassiopeia, resta al 33%. Nessun tentativo di quiz avviato.

In un nuovo figlio QA di Cassiopeia Extended, il solo `user.css` di prova applica `--jlms-color-text` visibile rgb(18,95,53) alle cinque radici catalogo, categorie, categoria, corso e aula; `--jlms-grid-gap` è 29 px effettivi nelle griglie catalogo, categorie, categoria e aula; `--jlms-space-unit` è .75rem. Il profilo docente, fuori selettore, e il 33% restano invariati. Ripristinato lo stile predefinito originale ed eliminato soltanto il CSS creato per la prova. Nessuna modifica a CSS distribuito o core Joomla. Non collaudati zoom reale 200% e tutte le combinazioni di viewport.
