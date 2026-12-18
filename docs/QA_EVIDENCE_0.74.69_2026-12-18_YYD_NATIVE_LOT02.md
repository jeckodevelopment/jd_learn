# Collaudo Joomla 0.74.69-dev — laboratorio serale, lotto 2

18 dicembre 2026 UTC. Joomla 6.2.2 Atum/Cassiopeia, [candidata e14f437](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo identità, corsi e recapiti sintetici. Send Mail No, nessuna consegna. Nessuna modifica applicativa né nuova accettazione integrale.

## Campo lezione e snapshot

Programma → Lesson fields apre il contesto Joomla Lessons (com_jlms.lesson). Campo Text #1, Registered, After Display Content. La prima versione del corso #1, già completata al 100% dal discente E1, non acquisisce il nuovo campo. V2, pubblicata dopo il confronto V1→V2 e conferma esplicita, mostra a E2 (Registered, 0%) etichetta e valore dopo il corpo di B. Modificare la definizione a Special non riscrive V2, in linea con il contratto di snapshot di lingua/accesso descritto in COURSE_EDITOR.md. Dopo pubblicazione di V3 con un nuovo valore e livello Special, E2 mantiene il valore V2; E3 (Registered) legge comunque B in V3 allo 0% senza etichetta o valore Special. Ripristinare la definizione a Registered mantiene V3 invariata. Esito limitato a un campo Text nativo, alle versioni e ai ruoli osservati.

## Testo nell’editor

In bozza V4 ancora non pubblicata, salvare e riaprire un valore testuale con caratteri italiani e punteggiatura mostra nel campo di modifica le entità HTML letterali, non il testo digitato. Rilevato sia copiando il precedente valore con trattino lungo, sia salvando direttamente il nuovo valore della bozza. [Issue #2034](https://github.com/jeckodevelopment/jd_learn/issues/2034). Nessuna conclusione sugli altri tipi di campo.

## Percorso e validazione

Percorso pubblico #1 con corsi #1 e #2. Il duplicato #2 copia due lezioni in bozza ed è poi pubblicato in V1; l’apertura del percorso non iscrive E3 al duplicato. Il completamento della prima lezione del corso #1 porta il suo indicatore sul percorso da 0% a 50%; l’altro corso rimane Not enrolled. Il riordino per posizioni 9/1 inverte le due tappe senza cambiare gli esiti. Tentando la seconda selezione dello stesso corso il salvataggio è rifiutato, il titolo digitato resta nell’editor e la pagina pubblicata conserva titolo, ordine e 50%. L’avviso è generico e non identifica il duplicato: [issue #2035](https://github.com/jeckodevelopment/jd_learn/issues/2035). Nessuna correzione in questo lotto.

## Ritiro da Smart Search

Joomla Smart Search è installato e il plugin JD Learn è abilitato. In un indice inizializzato sul clone e una voce di ricerca Joomla #109, la query QA YYD restituisce il corso #2 quando scheda e didattica sono entrambe Public; il corso #1, con didattica Registered, non compare. L’archiviazione dalla transizione ordinaria rimuove #2 dalla ricerca e dal percorso; ripristinando il corso pubblicato torna in entrambi, ancora Not enrolled per E3, mentre #1 resta al 50%. Sospendere la categoria nativa #9 ritira nuovamente #2 e ripubblicarla lo ripristina. Con didattica Public e scheda Registered #2 lascia l’indice ma compare nel catalogo del discente Registered. Livelli originari (scheda Public, didattica Registered) ripristinati. Non riguarda motori esterni né cache/proxy.
