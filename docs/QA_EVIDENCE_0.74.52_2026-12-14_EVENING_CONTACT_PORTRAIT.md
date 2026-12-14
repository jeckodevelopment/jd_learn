# Collaudo del ritratto Contatti nativo · 14 dicembre 2026

JD Learn 0.74.52-dev, Joomla 6.2.2, Atum/Cassiopeia en-GB. Solo contenuti sintetici.

- Contatto nativo Public e Published, categoria Joomla Contatti Uncategorised pubblicata/Public, associato a un discente sintetico. Salvata da Media Manager l'immagine Joomla locale joomla_black.png e confermata al rientro. Nessun indirizzo email impostato, nessun invio.
- Profilo JD Learn Public e Published associato allo stesso account Joomla, senza immagine propria e con biografia sintetica. Assegnato al corso di prova. Da discente autenticato, scheda corso e profilo mostrano iniziali invece dell'avatar; il collegamento al docente apre il profilo e il profilo mostra il corso. Altro dato sintetico del contatto (Position) assente. Da ospite, il profilo è ancora accessibile e mantiene le iniziali.
- Controllo positivo: impostata la medesima immagine direttamente nel campo docente con testo alternativo esplicito, poi salvata la revisione 2. Il profilo carica l'immagine con larghezza intrinseca 225 px e testo alternativo corretto. Rimossa la foto diretta: si torna alle iniziali nonostante il contatto collegato. Difetto riprodotto e tracciato in [#1647](https://github.com/jeckodevelopment/jd_learn/issues/1647), atteso secondo #1140/#1142.
- Non attribuita una nuova accettazione integrale. Il difetto del ritratto è distinto da routing, pubblicazione e visibilità degli altri dati.

Controlli aggiuntivi circoscritti UI-22/SCR-03: ricerca senza corrispondenze espone «No teachers are available» e Clear ripristina il docente e il conteggio «1 visible courses». Cambiando temporaneamente il solo docente a Special, da ospite sparisce dall’elenco e dalla scheda del corso mentre il corso rimane pubblico; ripristinando Public torna il docente. Nessun altro template/lingua collaudato.
