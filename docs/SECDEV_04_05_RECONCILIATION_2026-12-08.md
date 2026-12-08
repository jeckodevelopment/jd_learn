# SECDEV-04 e SECDEV-05 — verifica implementativa 1.0.0

Bozza di lavoro. Nessuna chiusura o promozione del registro funzionale prima della ricognizione completa e della CI candidata.

## Identità, autorizzazioni e richieste (SECDEV-04)

Il registro HTTP-01–06 e la matrice ACL-DET-04 costituiscono la base della verifica. Il gate SEC-P1 dei dieci plugin distribuiti rifiuta ora chiamate esplicite di sostituzione identità e modifica gruppi Joomla nelle classi Extension. Questo controllo strutturale non è una dimostrazione di assenza di ogni elevazione indiretta. Verificare anche i servizi delegati, i task Scheduler e gli endpoint con controlli parent/owner, CSRF, metodo, concorrenza e replay.

## File e chiamate esterne (SECDEV-05)

Il provider Cloudflare Stream usa riferimenti normalizzati in authoring; la frontiera delle richieste API verifica ora il metodo e l'identificatore canonico di 32 caratteri esadecimali prima di risolvere credenziali o invocare il trasporto. Le URL accettabili in authoring non sono identificatori canonici persistiti. I test iniettati controllano che riferimenti non canonici non provochino chiamate HTTP o risoluzione di segreti. Restano da verificare la matrice delle superfici di upload e storage, i limiti e il comportamento fail-closed delle chiamate remote.

## Collaudo

AC-113 e AC-114 rimangono in attesa di collaudo manuale Joomla e ambientale. Nessun esito CI anticipato; la copertura strutturale e le fixture non equivalgono a penetration test o accettazione di provider/hosting reali.
