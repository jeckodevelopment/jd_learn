# Collaudo Joomla: logo storico, rigenerazione e A4

14 dicembre 2026, Joomla 6.2.2, JD Learn 0.74.52-dev ufficiale. Corso e account sintetici, nessuna email o produzione.

1. Caricare due JPEG locali distinti 240×120 (rosso e blu) per la sola prova e impostare il rosso nelle Opzioni. Il corso QA ID 4 ha una sola lezione testuale obbligatoria e attestati esplicitamente abilitati; i quindici avvisi del corso sono salvati e verificati su **No**. Il default globale degli attestati resta No.
2. Come discente QA iscritto, completare la lezione: avanzamento 100%, messaggio di successo, un attestato. Usare **Generate PDF** e scaricare l’asset **Available** come titolare. PDF A4 orizzontale, 1 pagina; immagine JPEG incorporata 240×120, byte identici al sorgente rosso (SHA-256 `83239c074e376c8b7dad04dffd726422ec2e5ed304aa06d245d19a1d7ba813cb`).
3. Sostituire il logo globale con quello blu e rimuovere **solo il file sorgente rosso** nel Joomla Media Manager. In **Certificate details** dell’attestato sintetico, confermare **Regenerate certificate PDF** con motivazione. La UI conferma **Certificate PDF regenerated; action recorded** e l’audit registra `admin_regenerate`. Codice, corso, data di completamento/emissione e stato **Available** invariati.
4. Riscaricare con l’account titolare: PDF A4 e immagine rossa immutati. I due PDF hanno lo stesso SHA-256 `d83494b399addcc24e7efb379c45ce2c0b415ebd4a011dae66f169ffaeee43a2` e `cmp` li conferma identici. Ripristinato il logo globale vuoto, default attestati No; corso QA ritirato dal catalogo.

Esiti parziali CERT-03 e CERT-08: verificati layout A4, conservazione reale del logo storico dopo sostituzione/rimozione e rigenerazione amministrativa in Joomla. Non attestati tutti i casi IT/EN, GET/HEAD/Range/If-Range e backup/ripristino sull’hosting. La prova distinta del cambio chiave su clone locale copriva un attestato senza logo.
