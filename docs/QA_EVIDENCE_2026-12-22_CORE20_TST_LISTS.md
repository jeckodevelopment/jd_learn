# CORE-20 — liste amministrative su tst, 22 dicembre 2026

Joomla 6.2.2, JD Learn 0.74.78 rilevata in Gestione estensioni nella sessione precedente. Ruolo amministratore. Prove native su dati sintetici.

| Scenario | Riscontro |
| --- | --- |
| Banca domande: ricerca e stato | Ricerca QA LES-02 e filtro Non pubblicato restituiscono le due bozze #2 e #3; esclusa la domanda pubblicata. |
| Corsi: ricerca e stato | Ricerca QA HTML5 e filtro Pubblicato restituiscono il solo corso QA HTML5 Storage 20 December. |
| Corsi: paginazione | Impostando 5 elementi, prima pagina 1–5/8; pagina 2 mostra 6–8/8. |
| Corsi: ordinamento | Selezionato Titolo crescente; le righe della seconda pagina risultano ordinate per titolo. |
| Percorsi: validazione | Salvataggio senza categoria rifiutato, titolo mantenuto nel modulo. |
| Percorsi: ciclo di stato | Creata categoria QA non pubblicata #11 e percorso sintetico #1 non pubblicato. Archiviazione v2, annullamento pubblicazione v3, cestino v4, ripristino v5. Filtro Non pubblicato conferma il percorso ripristinato. |

Esiti positivi per gli scenari osservati. Restano da verificare ruoli delegati, altre azioni batch e viewport. Le due bozze di domanda, la categoria e il percorso di prova rimangono non pubblicati. Nessuna promozione integrale di CORE-20 sulla base di questa sessione.
