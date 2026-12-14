# Collaudo CORE-17: registro Joomla in italiano

14 dicembre 2026; Joomla 6.2.2, JD Learn 0.74.52-dev. Solo corso e account sintetici.

- Impostata temporaneamente la lingua predefinita dell'amministrazione su **Italiano**, senza cambiare preferenze o credenziali dell'account amministrativo. Per una copia sintetica pubblicata e poi ritirata, le azioni **Approva e pubblica** e **Ritira dalla pubblicazione** hanno mantenuto la stessa versione, con stato finale **Sospeso**.
- In **Log azioni utenti** le due azioni hanno una riga ciascuna, estensione **JD Learn**. Il testo contiene corso, azione stabile, versione e workflow, senza placeholder letterali o dati del discente.
- Per la stessa copia, il registro mostra due cambi disponibilità e la sola approvazione riuscita. Il tentativo di approvazione con ammissioni già chiuse (409, nessuna iscrizione creata) non produce un'ulteriore riga di decisione nell'intervallo. Il registro delle ammissioni conferma le due transizioni e la stessa richiesta fino all'approvazione.
- Ripristinato **English (en-GB)** come lingua predefinita dell'amministrazione; anche il frontend era già tornato su English. Nessun dato di produzione.

Esito parziale CORE-17: verificati localizzazione IT e assenza di una decisione duplicata/rifiutata in questo caso, non rollback, discriminazione dei ruoli delegati e persistenza dopo upgrade.
