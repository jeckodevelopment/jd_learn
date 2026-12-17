# Verbale supplementare: profilo docente, video, MFA e materiali

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo account e contenuti di collaudo; nessuna email inviata o accodata.

## Validazione del profilo docente

**CORE-10 / AC-123, CORE-04 (parziale).** Il docente collegato, con il solo **Edit Own** concesso al gruppo di prova, vede **Edit profile**; un discente estraneo non lo vede. Compilati una biografia sintetica e, nel normale campo **Website**, `ftp://example.invalid/profilo`. Il salvataggio è rifiutato con **Check the teacher profile, availability and selected IDs.** Entrambi i valori restano compilati; un’altra apertura della pagina pubblica mostra la biografia precedente. Svuotando il solo Website, il salvataggio della biografia riesce. Ripristinata la biografia. Account collegato, All/Public/Published e campo nativo protetto invariati. Revocato Edit Own, il docente perde Edit profile nella stessa sessione; gruppo e ACL riportati allo stato precedente. #1886 resta aperta per il messaggio generico di validazione. Non esercitati invii fuori competenza costruiti a mano.

## YouTube con alternativa e preferenza di velocità

**VID-02, VID-03, PRO-04, PVD-02/03/05 (parziale).** Il normale editor riconosce a 597 s il [clip pubblico CC Big Buck Bunny](https://www.youtube.com/watch?v=YE7VzlLtp-4). V5 sintetica con Manual fallback 597 s, soglia 5% e alternativa testuale, senza alterare le assegnazioni precedenti. Il nuovo discente vede iframe nocookie e opzioni di velocità: **1.5×** persiste dopo ricarica. Al comando Play il player rimane a 0:00, readyState 0; nessuna riproduzione, copertura o completamento dichiarati.

Riportata la policy su **Blocked** (valore iniziale): nessun iframe. Completando normalmente la sola alternativa testuale, il discente raggiunge 33% e il video rimane **In progress**, senza credito video attribuito dal campione. Plugin ripristinato a playback No e Disabled.

## MFA nativa Joomla e rientro in aula

**CORE-02 (parziale).** Su un discente di prova, Joomla intercetta il primo accesso con la sola password e apre la configurazione MFA. Configurato **Verification Code** con generatore TOTP locale temporaneo; verifica riuscita e rientro nella stessa aula con progresso 33%. Rimosso il metodo nell’interfaccia Joomla, confermato non abilitato. Nessun dato di autenticazione conservato; nessun invio, servizio esterno o IdP esercitato.

## Formati e limite effettivo di upload

**DAT-04, MAT-02, MAT-03, SIC-02 (parziale).** In V6 non pubblicata, 13 file innocui, tutte righe private in Course materials in stato **Ready**, con MIME rilevato: TXT, CSV, PDF, JPG, PNG, WEBP, DOCX, XLSX, PPTX, ODT, ODS, ODP e ZIP. Lo ZIP contiene un solo TXT innocuo; nessun asset separato. Totale 15 righe, incluse due righe copiate. Limite effettivo 20 MiB: un file di prova oltre di 1 byte è respinto nel form: **The file or request exceeds the effective upload limit. Choose the file again before resubmitting.** I metadati restano e il totale non cambia. Consegna PHP disattivata, scanner assente; nessuna generalizzazione ad altri hosting.

Nessuna nuova accettazione: totale invariato, 120/234.
