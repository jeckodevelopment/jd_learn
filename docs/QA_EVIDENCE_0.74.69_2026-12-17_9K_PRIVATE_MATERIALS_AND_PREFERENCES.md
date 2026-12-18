# Collaudo Joomla 9K: materiali privati versionati e Preferenze

17 dicembre 2026, 23:18–23:23 UTC. Joomla 6.2.2 su laboratorio effimero, dati sintetici, [candidata 0.74.69-dev #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775). Tre riscontri parziali, nessuna nuova accettazione: 120/234.

## Materiale privato distinto per versione

Nel corso C la V4 pubblica il TXT privato #14, pronto, 59 byte. La V5 parte dalla copia #15, sostituita con il TXT da 93 byte. La revisione indica un materiale aggiunto, zero modificati e uno rimosso. Dopo pubblicazione l’iscritto #251 vede ancora V4/59 byte, mentre #252 su V5 vede 93 byte sotto lo stesso titolo. Roster: assegnazioni distinte V1/V4/V5; nessun completamento nella sola consultazione. Abilitata temporaneamente solo la consegna PHP, ciascuno ha usato il normale Download file sul proprio corso. File identici byte per byte alle sorgenti: V4 59 byte, SHA-256 d0e88aa619ee1626d1af58bfd283b1470249746aa9076498950aba5bc3f427c9; V5 93 byte, SHA-256 52f5d37efeeb320c96459f83f004757e26193d7988e84dfa8095b2fe55761eca. Ripristinato e verificato PHP No, scanner sempre No: metadati V4 presenti, collegamento assente. Nessuna verifica di altre identità, URL precedenti, scanner, proxy o hosting.

## Preferenze facoltative senza invio

Voce Joomla Registered Preferences #128 per #252. Il testo distingue comunicazioni educative/operative dalla casella facoltativa sui nuovi corsi, inizialmente non selezionata. Space seleziona e poi deseleziona; nessun submit o azione di consenso, outbox 0. Voce temporanea resa non pubblicata. Non prova salvataggio, conferma o revoca effettiva.

## Ritorno da Preferenze alla voce corsi

Il normale collegamento My courses nelle Preferenze sceglie /preferences/mycourses invece della voce Joomla configurata e mostra H1 e titolo browser generici. La voce dedicata dal menu principale apre alias e titolo personalizzati attesi. Riscontro aggiunto a #1937, senza cambio di stato o nuova issue.
