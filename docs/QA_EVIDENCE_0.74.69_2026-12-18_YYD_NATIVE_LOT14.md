# Collaudo JD Learn 0.74.69-dev — Lotto serale 14

Data: 18 dicembre 2026, 19:12–19:40 UTC. Joomla 6.2.2, Atum e Cassiopeia, istanza di laboratorio, dati sintetici. Pacchetto candidato dal run 50233518042, commit `e14f437`. Invio e-mail disabilitato. Nessuna modifica al prodotto.

## Log nativo e lingua

Due voci native Joomla per il salvataggio e il ripristino di un'impostazione di un plugin video (#276, #290) hanno mostrato azione e orario, senza il valore sintetico immesso. Il filtro del componente ha riportato anche gli eventi di revisione/pubblicazione del corso #5, con i riferimenti di workflow. In inglese e in italiano la frase è localizzata, ma vengono mostrate le chiavi del nome dei plugin video invece del valore leggibile: [#2055](https://github.com/jeckodevelopment/jd_learn/issues/2055). Ripristinate opzioni e lingua dell'amministratore. Non verificati export, file di log o mascheramento di tutti i campi.

## Introduzione del catalogo per voce di menu

Nella voce #108 l'editor nativo conserva enfasi, elenco e link interno, visibili nel frontend ospite; Enter apre il link. Impostando entrambe le opzioni a No scompaiono i link editoriali a categorie e percorsi, non i filtri omonimi; la seconda voce #123 conserva i propri valori ereditati. Ripristinato il testo iniziale vuoto e Use Global su #108, #123 rimessa non pubblicata. Nessuna prova con tecnologie assistive.

## Cache Joomla e attestati

Attivato temporaneamente System - Page Cache con impostazioni di default. Positivo di controllo: la Home ospite ha creato una voce nella cache `page`. Catalogo e scheda del corso #4 hanno riflesso subito il cambio temporaneo di titolo; il titolo originale è stato ripristinato. Sullo stesso URL di My certificates, il titolare ha visto un proprio attestato e il secondo utente nessuno, anche ricaricando. Nessuna richiesta a CDN o reverse proxy e nessuna ispezione dei file di cache. Plugin disattivato e rimosso solo il gruppo di cache `page` creato nella prova.

## Uscita da My certificates

Con System - Page Cache già disattivato, il discente sintetico autenticato vede la pagina senza attestati. Il pulsante nativo Log out, premuto con Enter, termina la sessione ma torna allo stesso URL protetto: la pagina di errore mostra `401` e `COM_JLMS_LOGIN_REQUIRED`. Nessun dato di attestati visibile. Aggiunto alla segnalazione [#1986](https://github.com/jeckodevelopment/jd_learn/issues/1986#issuecomment-7851301301).

## Perimetro

Riscontri puntuali e parziali, nessuna promozione ad accettazione integrale.
