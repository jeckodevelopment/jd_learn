# Collaudo Joomla — lingua dei nuovi attestati

16 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, Chromium, 0.74.69-dev. Unicamente dati e identità sintetici; task email disabilitato, nessun invio o accodamento in questa prova.

## QA-07469-EVENING-CERTIFICATE-DEFAULT-LOCALE

Stato: Eseguito

Risultato: Superato per il caso specifico; evidenza parziale di CORE-06 e CERT-08.

- Due discenti distinti hanno completato lo stesso corso sintetico impostato su **All**. Con lingua predefinita del sito en-GB, il primo PDF conteneva “Certificate of completion”, “Completed on December 16, 2026” e “Issued by JD Learn”. Impostando it-IT come default del sito, il nuovo PDF dell’altro discente riportava “Attestato di completamento” e “Completato il 16/12/2026”.
- Dopo aver ripristinato il sito in inglese, il nuovo PDF italiano è risultato identico byte per byte. L’attestato italiano storico, emesso prima della correzione, è rimasto identico tra le due build.
- Verificati in locale anche i casi di corsi con locale esplicito EN e IT sotto default opposto. Non sono stati verificati invii SMTP, né tutte le combinazioni lingua e attestati.

[Build #1829](https://github.com/jeckodevelopment/jd_learn/pull/1829), sorgenti `59ba8202f46e2d0c43cc565118825d08e90497dd`, SHA-256 del pacchetto Joomla della prova `098dd4d6031e046e37ca311db34440f8d3a794d475feb32a5f0d12146ecfb223`.
