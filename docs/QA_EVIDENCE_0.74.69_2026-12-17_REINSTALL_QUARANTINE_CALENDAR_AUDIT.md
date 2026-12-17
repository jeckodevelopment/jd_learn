# Verbale Joomla supplementare: reinstallazione, quarantena, aula e storico

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Dati sintetici, nessun invio. Accettazioni invariate 120/234.

## Reinstallazione nativa della stessa build

**LCM-03 CORE-22.** Installer Joomla nativo: reinstallazione esatta 0.74.69-dev senza disinstallare su istanza popolata, successo. Invariati: tre iscrizioni corso #5, due attestati, risultati #13 0/1 e 1/1, due PDF byte-identici (prefissi hash 55f78232/f39497f3), 15 materiali originali V6 e ID3 Ready 56 B. Provider e consegna PHP off; task #4/5/6 Disabled, #4 Never, 15 opzioni operative No e Send Mail No. Update Sites mostra JD Learn Updates #4 associato a Site Package JD Learn con URL configurato; nessuna chiamata al feed, upgrade distinto o ripristino.

## Quarantena senza servizio scanner

**MAT-03.** CSV innocuo 34 B, scanner obbligatorio senza servizio: privato ID22 in quarantena. Il normale controllo ripetuto non cambia lo stato; ripristinando No non è promosso. Rimosso il solo collegamento nella bozza, conteggio 15→16→15. Nessuna consegna o prova con scanner operativo.

## Aula italiana e calendario

**CORE-03 AUT-05.** Menu nativo /index.php/it nella stessa sessione: Resume del corso #5 apre iscrizione #13 al 50%; quiz e audio Completata; Inizia il quiz apre stesso #13/lezione39, 2/3 tentativi, migliore 1/1 e feedback corretto tradotto. Fine promozionale nel passato nasconde il corso dal catalogo, non dalla stessa aula (50%). Cambiando solo fine didattica editoriale dopo la pubblicazione, l’edizione già assegnata resta congelata. Nessuna prova di nuovo iscritto; date ripristinate.

## Filtro disponibilita del catalogo secondario

**CAT-01.** Corso #3 visibile; Suspend course lascia ammissioni aperte e scheda nel catalogo ordinario, mentre il filtro disponibilità lo esclude. Resume course lo riporta nel catalogo filtrato. Prova distinta dal bug dell’azione di iscrizione #1903, nessuna correzione.

## Esportazione selettiva delle azioni

**CORE-17 ACL-DET-04.** Nel normale User Actions Log filtrato per JD Learn, selezionati tre eventi di prova #438/#437 (disponibilità) e #400 (tempo extra quiz). CSV con esattamente gli stessi tre ID e tipi evento corretti; attore presente, nessun IP letterale, email, titolo corso, nome discente, risposta o motivazione. Nessun export integrale.

## Rinomina profilo e attestato immutabile

**CORE-02 CERT-04.** Il discente #155 salva un nome temporaneo nel profilo frontend nativo Joomla, visibile nella stessa sessione. Mantiene solo il proprio attestato #2; nome storico invariato nello snapshot amministrativo, nuovo download byte-identico, SHA-256 f39497f3cec42297c8daf172202c551a75850870d9da8b039b65de29cdc4df75. Nome ripristinato, Outbox vuota.
