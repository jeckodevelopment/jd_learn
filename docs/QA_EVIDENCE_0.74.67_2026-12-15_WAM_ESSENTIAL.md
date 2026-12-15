# UI-04 — cascata Joomla e stile essenziale (0.74.67-dev)

- Data: 15 dicembre 2026. Joomla 6.2.2 di prova, Chromium, Cassiopeia e template indipendente temporaneo. Ospite, discente sintetico e amministratore; nessun sito di produzione coinvolto.
- Pacchetto 0.74.67-dev ricostruito dal sorgente 3aed6a3cfa9524e987c478e601bdd0c70b7bca10 (PR #1703), SHA-256 `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`.
- Matrice reale di viste e larghezze in [AC-153/UI-26](QA_EVIDENCE_0.74.67_2026-12-15_FRONTEND_VISUAL_MATRIX.md); confronto con il figlio Cassiopeia in [verbale precedente](QA_EVIDENCE_0.74.52_2026-12-14_NATIVE_TEMPLATE_CHILD.md).

## CSS circoscritto e precedenza WAM

Nel template indipendente di prova 1.0.5 (SHA-256 `982896a581dae044a5c85dff5765ade6ced2bac7b6739c685b617667b660c7ab`) aggiunto un foglio locale del template dichiarando `com_jlms.site` come dipendenza nel Web Asset Manager di Joomla. Nessun file JD Learn o Joomla core modificato; la fixture non è destinata al rilascio.

- Nel frame browser a 360 px il documento ha mostrato, in ordine, il CSS essenziale, il CSS grafico JD Learn e il CSS del template. Regole della fixture: `#jlms-courses { --jlms-grid-gap: 13px; }` e `#jlms-courses .jlms-course-card { padding: 7px; }`, senza `!important`. Il browser ha confermato 13 px e 7 px anziché il valore base misurato sulla stessa card. Il colore del body è rimasto `rgb(20, 35, 50)`; nessun overflow.
- Invio ha aperto i filtri lasciando il focus sul controllo; il filtro **QA Approval Course** applicato da tastiera ha restituito soltanto il corso richiesto. Il percorso e la ricerca rimangono i comandi nativi del componente.
- La documentazione `FRONTEND_CSS.md` descrive token, specificità, caricamento e disabilitazione del solo stile grafico. `python3 tests/frontend-css-contract.py` positivo, supplementare al riscontro reale.

## Stile essenziale utilizzabile

Nelle tre larghezze della matrice UI-26, ciascuna delle 17 viste e il layout alternativo hanno mantenuto la radice con `essential.css` attivo e `site.css` disabilitato via WAM. A 360 px filtri del catalogo e indice dell'aula aprono/chiudono da tastiera, con focus/ARIA coerenti. La scheda con anteprima testuale pubblica rimane leggibile dall'ospite senza attribuire crediti; l'area riservata non espone documenti a un ospite.

Verifica effettiva del player: consultato in stile essenziale l'OGG privato della lezione sulla versione storica già assegnata. Con consegna PHP temporaneamente riabilitata il player nativo ha riprodotto il tono da 0 a **8,0065 s**, `ended=true`, senza avviso di indisponibilità; Invio ha aperto la trascrizione con focus mantenuto. Il progresso pregresso è rimasto **100%**. Cassiopeia e consegna PHP **No** ripristinati; coda email invariata, due righe Pending pregresse a zero tentativi e ultima esecuzione Never.

**Esito:** criterio di cascata/UI-04 verificato sul perimetro del prodotto Joomla. Restano separati WCAG/UI-27, screen reader, iframe o player di provider terzi e il cambio strutturale degli override (UI-05); nessun controllo interno a un iframe remoto è stato modificato.
