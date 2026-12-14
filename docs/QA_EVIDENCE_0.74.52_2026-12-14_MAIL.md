# Collaudo Joomla – modelli e preferenze email

14 dicembre 2026. Joomla 6.2.2, candidata JD Learn 0.74.52-dev. Solo dati sintetici. Invio Joomla disabilitato; nessun invio o accodamento avviato dal collaudo.

## MAIL-01: modelli nativi

La guida JD Learn espone 17 modelli e 106 occorrenze di variabili registrate; i 17 identificativi corrispondono esattamente all'elenco in Joomla → Mail Templates aperto già filtrato su JD Learn. Aperto il modello di completamento in en-GB: oggetto, corpo e tag disponibili. Un marcatore sintetico aggiunto all'oggetto è rimasto al riaprire l'editor dopo il salvataggio. Il controllo Joomla Reset To Default Subject non ha ripristinato il valore durante la prova; il valore originale è stato rimesso manualmente e verificato alla riapertura. La lista nativa indica EN e IT per i modelli, senza collaudo della variante italiana nell'editor in questa prova. Esito parziale: non verificati upgrade con personalizzazioni, resa SMTP e tutti i formati per tutte le lingue.

## MAIL-05: preferenze operative

Le 15 preferenze operative del corso sintetico mostrano Use site setting, Yes e No con il valore globale effettivo. Portate da Use site setting a No, tutte e 15 sono rimaste disabilitate dopo il salvataggio. Ripristinate a Use site setting e verificate dopo il secondo salvataggio. Nessuna modifica globale. L'audit della coda mostrava solo le due righe preesistenti, con zero tentativi di consegna. Esito parziale: non verificati l'effetto sulle singole transizioni o la consegna.
