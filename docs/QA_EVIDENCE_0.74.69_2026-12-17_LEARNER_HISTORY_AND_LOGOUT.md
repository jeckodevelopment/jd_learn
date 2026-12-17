# Verbale Joomla del 17 dicembre 2026: storico discente e logout dal quiz

Joomla 6.2.2, Atum e Cassiopeia, dati sintetici su istanza isolata. Ricollaudi sulla stessa versione dichiarata 0.74.69-dev, con pacchetti distinti e installazione Joomla riuscita.

## STU-01: storico migrato e richiesta in attesa

[Artefatto CI #1858](https://github.com/jeckodevelopment/jd_learn/actions/runs/50044359704/artifacts/17112050362), SHA-256 del pacchetto `705b4f9c5502ad67a7729e6a80ecfc8368cbd351ec8359c6459c06648d708a14`. Ricollaudo [#1857](https://github.com/jeckodevelopment/jd_learn/issues/1857).

- Prima dell’upgrade, in **My courses** sia una vera richiesta in attesa sul corso clone sia la scheda V1 storica migrata mostravano l’attesa approvazione.
- Dopo l’upgrade, solo la richiesta reale resta nella sezione di attesa. La scheda V1 mostra **Enrollment migrated**, senza CTA, indica di usare l’iscrizione più recente e conserva il 100% e la data di completamento originale.
- **Review** dalla scheda V3 corrente riapre il corso al 100%. Il quiz originale resta **Passed** (1/1), con un tentativo usato su tre; nessun tentativo nuovo.

Riscontro supplementare sulla regressione; nessuna variazione al precedente stato STU-01.

## STU-03: logout nativo e ripresa del quiz

[Artefatto CI #1860](https://github.com/jeckodevelopment/jd_learn/actions/runs/50050495270/artifacts/17115872464), SHA-256 del pacchetto `a2782d4376b8126bbe299f4d110dc20e260024eb51fdc74f1f8f7c6f9c348fc7`. Ricollaudo [#1847](https://github.com/jeckodevelopment/jd_learn/issues/1847).

- Discente sintetico su V3, tentativo del quiz **Open**, 1/3; risposta «Confermata» salvata. Nel **Login Form** nativo la destinazione di uscita è inizialmente vuota.
- **Log out** dal quiz torna alla scheda pubblica del corso con **You have been logged out**, senza 401. Dopo un normale accesso, lo stesso tentativo risulta aperto con risposta ancora selezionata e 1/3; nessuna consegna.
- Configurata temporaneamente la pagina pubblica del percorso come destinazione esplicita. Una nuova uscita porta a quella pagina esatta; il campo viene poi riportato al valore vuoto originale e salvato.
- Outbox invariata: gli stessi cinque eventi precedenti per indirizzi sintetici, **Pending** con zero tentativi; task di invio disabilitato, ultima esecuzione **Never**. Nessun nuovo accodamento o invio nei due ricollaudi.

Riscontro supplementare: STU-03 resta parziale; non provati rete offline, un altro dispositivo o altri flussi. Nessuna nuova accettazione.
