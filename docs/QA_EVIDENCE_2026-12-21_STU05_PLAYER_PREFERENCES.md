# Verbale di collaudo JD Learn — STU-05

**Sessione:** 21 dicembre 2026 (CET). **Esito:** parziale, nessuna nuova accettazione. Scope: velocità e lingua dei sottotitoli dei player quando supportate. Segnalibri e appunti non fanno parte del collaudo 1.0.0.

Ambienti: Joomla di prova su hosting HTTPS, JD Learn 0.74.78-dev; laboratorio Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9 con [pacchetto CI 0.74.80-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50896481907/artifacts/17479152474), SHA-256 dello ZIP installabile `6a4980cf0b3388c5ba4ca3dae49f6a1a2d6bf9877b40d7c2a07dcc39168c4541`. Chromium e account/dati sintetici. Nessun aggiornamento del sito ospitato, modifica globale o pubblicazione di una bozza.

| Caso | Passi ed esito effettivo |
| --- | --- |
| HTML5, aula | Selezionati 1,5× e sottotitoli inglesi sul MP4 locale. Il secondo contesto autenticato apre lo stesso corso a 1× e con sottotitoli disattivati. Con la memorizzazione locale bloccata, la riproduzione, 1,5× e il testo inglese funzionano durante la visita; dopo ricarica tornano i valori predefiniti. Le scelte del primo contesto non cambiano. |
| HTML5, anteprima editoriale | Il player applica 0,5× e 2×, mostra il sottotitolo inglese e lo nasconde quando si sceglie Off. Nessuna chiamata di avvio/salvataggio del progresso. Conteggi di iscrizioni, progressi e sessioni video identici prima e dopo. |
| Vimeo, anteprima editoriale su hosting | Il video di prova da circa 5 secondi arriva alla fine a 0,75×. Alla ripetizione si osserva il playhead a 3,93 s, con riproduzione attiva a 1,5×. Il campione specifico non espone tracce: questo passaggio non aggiunge una prova di sottotitoli Vimeo. |
| Stream, aula su hosting | Da discente iscritto al corso sintetico, Play/Pausa/Play raggiunge 0:11 su 0:25. Il menu nativo Cloudflare è visibile; non compaiono selettori duplicati di velocità o lingua da JD Learn. Questa prova non verifica l’applicazione delle preferenze Stream. |
| YouTube, anteprima editoriale su hosting | Il player del primo campione riceve 1,5×, ma il playhead non avanza. Il secondo campione restituisce 1.344 s di durata, poi resta anch’esso a 0:00. Anche il primo campione aperto direttamente su YouTube, nello stesso browser cloud, resta a 0:00. Non si può attribuire questo esito a JD Learn. Il secondo riferimento è stato scartato senza salvare. |

**Da completare:** osservare la riproduzione YouTube con il cambio velocità e la preferenza di lingua su una sorgente con sottotitoli; verificare nell’aula Stream l’avvio con preferenza di lingua ove la sorgente offra una traccia; completare il caso Vimeo con due lingue e i casi combinati di consenso e cambio lezione del [testbook STU-05](QA_TESTBOOK.md). Questi esiti non promuovono STU-05, non modificano la matrice e non cambiano il conteggio delle accettazioni.
