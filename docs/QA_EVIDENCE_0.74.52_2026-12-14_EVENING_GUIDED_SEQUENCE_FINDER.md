# Sequenza obbligatoria e attività facoltativa · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo dati sintetici.

- Nuovo corso con un modulo, lezioni testuali A Required, B Optional, C Required, regola Programme navigation → Sequential. Tutti i 15 eventi email del corso impostati No. Preflight senza blocchi; pubblicata V1.
- Discente Registered, Enroll and start. Allo 0% B e C non sono apribili; il programma espone il motivo e il collegamento al prerequisito A.
- Mark lesson as completed su A porta al 50%; B e C diventano accessibili. Aperta C senza aprire B, quindi completata C. Stato: corso 100% Completed, A/C Completed, B Not started. My courses riapre Review e mostra lo stesso risultato. Registro: una sola iscrizione, V1, Active, Completed 100%, data di completamento confermata.
- Sul testo C già completato resta attivo «Mark lesson as completed», anche rientrando da Review. Una seconda pressione non dà errore, non cambia data di completamento e non aggiunge una seconda iscrizione. Rilievo UX [#1656](https://github.com/jeckodevelopment/jd_learn/issues/1656), distinto dal precedente 403 e dal video. Non si presume l'effetto sul timestamp dell'ultima attività o sulla posta in altri ambienti.
- Outbox a zero, task/plugin disabilitato, ultima esecuzione Never. Non provati varianti video, template alternativo o lingua italiana.

## Regole diverse nella nuova edizione

- Nella bozza V2 impostato Free al posto di Sequential. La schermata Review programme update indica zero modifiche a moduli, lezioni, quiz e materiali, «Course learning rules changed: Yes» e una V1 che mantiene la propria assegnazione. Confermato esplicitamente «Publish update».
- Il primo discente mantiene V1 al 100%, B non iniziata e stessa data di completamento. Un secondo discente, senza iscrizione precedente a quel corso, riceve V2: tutte e tre le attività apribili allo 0%, completare B lascia 0% pur segnando Completed per B; completare C prima di A è possibile e porta al 50%.
- Il registro presenta esattamente due iscrizioni indipendenti: V1 Completed 100%, V2 In progress 50%, senza migrazione implicita né modifica della data storica.

---

# Smart Search: scheda unica dopo una seconda versione · 14 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.52-dev. Solo contenuto sintetico.

- Smart Search – JD Learn è abilitato. Dopo Index nativo non ci sono corsi con fruizione Registered nell'indice, anche se la scheda promozionale risulta pubblica. Il contatto Joomla sintetico è il controllo presente.
- Nel solo corso sintetico con V1 e V2 e due iscrizioni storicamente separate, portato temporaneamente Learning content access da Registered a Public, mantenendo Public per Promotional page access. Al salvataggio, l'indice nativo mostra una sola riga Course con la rotta di scheda del corso. Nessuna riga per versione, aula o singola lezione.
- Ripristinato Registered; la riga sparisce al salvataggio e il contatto di controllo resta. Il catalogo JD Learn del discente mantiene la scheda promozionale. Non sono stati verificati snippet o UI della ricerca sul frontend, indice multilingue o motori esterni.
- Evidenza integrativa CORE-14. Non attribuisce un nuovo requisito accettato.
