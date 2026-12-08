# SECDEV-02 — chiusura implementativa 1.0.0

## Evidenze e perimetro

| Criterio | Evidenza software |
| --- | --- |
| 01 | CORE 48/48, 23 decisioni native e wiring CI, PHPCS PSR-12 zero e PSR-4 zero, contratti pubblici e namespace. Il nuovo gate richiede zero finding assoluti. |
| 02 | PHP 8.3/8.4 con floor di sicurezza, quattro coppie PHP/DB; Joomla 6.2.1 fissato da SHA-256, compat6 off, verifica API native e inventario statico/diretto. |
| 03 | Gate legacy, confine ZIP dei 12 costituenti, inventario API e nuovo confronto hash dei file ufficiali Joomla presenti dopo installazione core, prima/dopo installazione JD Learn e upgrade. |
| 04 | 23 decisioni documentate di riuso dei servizi Joomla, motivazioni ed evidenze, negative fixture. |

Base verificata: PR #1340, CI [48151121703](https://github.com/jeckodevelopment/jd_learn/actions/runs/48151121703), 6/6 verde. Log: PSR-12 0/0/0, 286 file PSR-4 zero; Joomla 6.2.1, 373 PHP distribuiti, 121 simboli, 67 chiamate statiche, 3 dirette, zero errori; 11.817 siti di chiamata oggetto e 107 statici dinamici richiedono analisi di flusso e non sono dichiarati universalmente verificati. La CI completa del nuovo candidato deve superare anche il confronto dei file core installati e il gate di chiusura. Nessuna dipendenza intenzionale da API rimosse identificata; non è garanzia di tutte le combinazioni possibili.

## Collaudo manuale e limiti

AC-111 non eseguito: su Joomla supportato registrare versione Joomla/PHP, compat6 disabilitato, installazione e upgrade con dati preesistenti, integrità del core, ACL e flussi nativi, configurazioni reali ed estensioni terze. Le verifiche esterne CORE-02/08/12/18/22/23 e la manutenzione delle patch sono distinte. Nessuna certificazione di sicurezza generale, nessuna autorizzazione di release stabile. Nessun cambiamento runtime/schema/versione.

Sviluppo documentato candidato: **90,34%**, 758/833 criteri implementati con evidenze, 5 lacune, 70 non verificabili. Collaudo manuale invariato **4,27%**.
