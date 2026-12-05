# EDGE-05 e EDGE-08 — chiusura software 1.0.0

Candidata 0.70.9-dev, PR #1265. Perimetro implementativo, non accettazione Joomla o certificazione di frequenza.

| Requisito | Evidenza | Collaudo |
| --- | --- | --- |
| EDGE-05 (8/8) | Revoca e blocco prima delle mutazioni/replay, conservazione delle risposte, deadline server e distinta grace didattica. Il client ferma invii su diniego anche HTML, cancella pending e consegna accodata, verifica stato anche per quiz senza timer a risposte immutate. | AC-59 |
| EDGE-08 (8/8) | Unicità tentativo, CAS e replay, ACK incerto ritentato con UUID/corpo identici; concorrenza di due connessioni, intervalli video uniti, ultima posizione confermata e budget temporale. Test di rete simulata su quiz e video. | AC-81 |

Riferimenti: [quiz runtime](QUIZ_RUNTIME.md), [video](VIDEO.md), suite quiz/player/learning/video eseguite dalla CI. Nessun dato di risposta viene scritto in storage del browser. I segnali video non provano presenza o identità. Un crash/chiusura può perdere dati non confermati; provider, rete reale, più dispositivi e collaudo finale rimangono verifiche separate. Non si amplia il perimetro fase 2.
