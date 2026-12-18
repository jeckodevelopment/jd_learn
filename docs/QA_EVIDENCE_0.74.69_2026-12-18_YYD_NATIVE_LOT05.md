# Collaudo Joomla 0.74.69-dev — laboratorio serale, lotto 5

18 dicembre 2026 UTC. Joomla 6.2.2 Atum/Cassiopeia, [candidata e14f437](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218). Solo identità, corsi e materiali di prova. Nessuna modifica runtime né nuova accettazione integrale. Send Mail No.

## Campione pubblico Vimeo riprodotto

Plugin ufficiale Vimeo e SDK abilitati temporaneamente con Show player when the lesson opens. Per il [campione pubblico 776515940](https://vimeo.com/776515940) la durata automatica è 162 s. L’anteprima editoriale riproduce effettivamente i primi 4 s. Nuovo E8 su corso #1 V8, lezione E facoltativa, soglia 5%: il salto a 20 s non completa. Dopo ricarica e comando Play il tempo avanza da 20 a oltre 41 s, la lezione appare Completed mentre il corso rimane 0% (facoltativa). Il selettore English resta impostato dopo ricarica. Con il ripristino di Blocked, SDK e plugin disattivati, l’iframe scompare e lo stato Completed resta. Il campione non è quello originale della [#1898](https://github.com/jeckodevelopment/jd_learn/issues/1898#issuecomment-7848681327), lasciata aperta. Non copre altri browser, provider o CMP reale.

## Campione YouTube a zero secondi

Nella bozza V2 del solo corso sintetico #2, YouTube e SDK abilitati temporaneamente e campione pubblico [M7lc1UVf-VE](https://www.youtube.com/watch?v=M7lc1UVf-VE) indicato nella [documentazione ufficiale](https://developers.google.com/youtube/iframe_api_reference). Durata rilevata 1344 s. In anteprima l’iframe con controlli e indicatore durata è presente, ma Play non avanza da 0:00. Lo stesso campione, aperto una volta direttamente sul sito YouTube nello stesso browser, rimane a 0:00. La prova non attribuisce la causa al componente, non attesta riproduzione né tracciamento, e la lezione rimane non pubblicata. Ripristinati Blocked e i due parametri del plugin disattivati; gli altri provider non sono stati modificati.

## Rigenerazione PDF a lotti

Due documenti legittimamente emessi per E5/V5 e E6/V6. Il nuovo E6 completa le due lezioni testuali residue e conserva l’esito del quiz. Diagnostica: anteprima Full regeneration con motivazione e limiti ID 1–2, due in ambito. Job #1 confermato, Queued 0/2. Attività manuale Joomla #6 con Maximum per run = 1: primo passaggio Queued 1/2, dopo due lavorazioni Completed 2/2; un ulteriore passaggio a coda vuota lascia 2/2. La diagnostica legge entrambi Intact PDF · Verified. Codici e date di emissione inalterati. Prima e dopo, gli SHA-256 sono identici per ciascun file: #1 `e6570159bdedf535b59421d2e1b4ff6f56ebc6346f3338ec49af0d921d3b8efe`, #2 `be4a4bbdde4bf8d5d53e03c59eaa741599d5ec7f2f8effcf078bdfeabd133d02`. Task manuale disabilitato dopo la prova; quello email non eseguito. Non copre grande volume, storage di produzione o worker concorrenti.
