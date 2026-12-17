# Verbale supplementare: iscrizioni, layout e salvataggi del programma

17 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.69-dev, [candidata #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775), SHA-256 `e1e5c349672fe62d02cc19773e078ecc2239423e6c8fcc95c248bab3c6cde638`. Solo account e contenuti di collaudo; posta disattivata.

## Richiesta rifiutata e approvazione distinta

Un discente sintetico con richiesta rifiutata non vede la motivazione interna. Dalla seconda scheda ordinaria rimasta aperta, l’azione obsoleta torna al corso senza 409. Approvando la nuova richiesta Pending #155 di un diverso discente sintetico, risulta una sola iscrizione attiva #6 assegnata alla V5; l’aula si apre a 0%. Verificati invio disattivato e coda vuota; ripristinata la modalità **Automatic**. Campione circoscritto, senza invii o altre decisioni di ammissione.

## Layout alternativi e focus alla tastiera

A 360 px CSS, Cassiopeia alternativa in un iframe nativo: corso, aula, toggle e quiz senza scorrimento orizzontale (larghezza utile 345 px). A 320 px CSS, template Joomla indipendente con soli stili essenziali del componente: corso e aula hanno clientWidth e scrollWidth 305 px. Anche l’editor del docente proprietario non eccede la larghezza utile, lo switcher resta entro il layout e Tab porta all’editor con focus visibile. Ripristinati template e gruppo di partenza; fixture inattiva. Non sono stati verificati dispositivo fisico, zoom o lettore di schermo.

## Riordino contestuale senza JavaScript

In un iframe sandbox nativo senza `allow-scripts`, con i form consentiti, da tastiera **Actions → Move down** apre la normale conferma server. Dopo l’invio si legge **Curriculum updated**; ricaricando l’ordine è Quiz/Text/Video. Ripetendo con **Move up** si ripristina Text/Quiz/Video. Solo V6 bozza, nessun altro ordinamento modificato.

## Salvataggio obsoleto del titolo della lezione

Stesso amministratore e due schede ordinarie nel form testuale di V6. La scheda B salva il nuovo titolo sintetico. Salvando dalla scheda A ancora obsoleta compare **The course was changed elsewhere. Reload before saving.** Riaprendo separatamente il form, il titolo di B risulta ancora presente. Ripristinato il titolo originale; V5 invariata. Il campione riguarda il rifiuto di un salvataggio obsoleto da parte dello stesso amministratore: non attesta riordino concorrente tra due ruoli né tutti i casi di recupero.

Nessuna nuova accettazione: totale invariato, 120/234.
