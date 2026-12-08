# SEC-P4 — cookie, storage browser e consenso video

Base: main dopo PR #1342, commit d8fe15f0cdb1a84d3b0eaeda64eb1d984ae4c4fd. PR #1343 candidata; versione 0.74.2-dev invariata (solo prove e documentazione).

| Criterio | Evidenza software |
| --- | --- |
| 01 | Inventario IT/EN delle due chiavi Web Storage, gate statico sulle chiavi e sui sink di rete; attribuzione distinta di Joomla e SDK esterni. |
| 02 | Contratto CMP per singolo provider, fail-closed in assenza di booleano true, policy blocked, revoca e nuova autorizzazione. Test client preesistenti di aula e anteprima editoriale, più regressione Chromium con player di produzione. |
| 03 | Chromium reale, contesti isolati desktop/mobile, rete intercettata, cookie, local/session storage, IndexedDB e Cache Storage prima del consenso, verifica grant/SDK/iframe dopo autorizzazione e blocco di nuovi avvii dopo revoca. |
| 04 | Guide amministrative IT/EN, istruzioni CMP e procedura di scansione/manutenzione. |

## Prova automatica candidata

`tests/sec-p4-browser.mjs` è chiamato da `tests/curriculum-browser.mjs` nel job Chromium. Sei scenari indipendenti (tre provider esterni per due viewport), ciascuno con bridge assente, errore, risposta non booleana, consenso a un altro provider e diniego; policy blocked prevalente, autorizzazione, revoca e nuova autorizzazione. Sono usati i moduli JavaScript distribuiti, non un'implementazione alternativa del player. Nessun SDK reale o servizio esterno è contattato: il browser intercetta e sostituisce le risposte con fixture, così il test è ripetibile e non usa credenziali reali. Il test statico e le suite client/HTTP esistenti rimangono obbligatori.

La riclassificazione software 4/4 è candidata e subordinata alla CI completa verde. Minimo documentato candidato 90,99% (764 implementati, 5 lacune, 64 non verificabili; 833 criteri). Collaudo manuale invariato 4,27%.

## Accettazione ambientale non eseguita

Non dichiarare superato il release gate finale SEC-P4: servono scansioni di un'installazione Joomla reale e dei provider/CMP effettivamente adottati, su desktop e mobile, con baseline, browser/paese/versione, policy/CSP, classificazione, storage di terze parti e verifica del comportamento SDK dopo revoca. Le richieste passate non possono essere annullate; la fixture non certifica che uno script terzo già caricato interrompa ogni attività. Se necessario configurare la CMP per ricaricare la pagina dopo revoca. Non registrare cookie o identificativi reali nei report. Il collaudo è distinto dalla disponibilità del contratto software e del test riproducibile, e resta obbligatorio per la stabile.
