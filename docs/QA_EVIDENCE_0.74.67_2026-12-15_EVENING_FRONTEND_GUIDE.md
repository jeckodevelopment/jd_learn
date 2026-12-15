# Verbale UI-07: guida CSS e mappa DOM offline

15 dicembre 2026. Prove browser Joomla 6.2.2 su JD Learn 0.74.67-dev (#1703, `3aed6a3cfa9524e987c478e601bdd0c70b7bca10`); ricollaudo locale dell'archivio delle guide della 1.0.0 candidata, senza pubblicazione. La correzione #1740 riguarda solo il generatore dell'archivio documentale.

| Criterio | Esito |
|---|---|
| `css_manual` | Generato ed estratto lo ZIP delle guide. Dall'indice si apre la guida CSS; i tre riferimenti locali al contratto frontend risolvono a inventario, mappa JSON e guida DOM. I tre file estratti corrispondono ai sorgenti e ai digest del manifesto. |
| `versioned_maps` | La mappa offline comprende 17 viste e cinque partial. [Inventario DOM](QA_EVIDENCE_0.74.67_2026-12-15_DOM_INVENTORY.md), [template e token](QA_EVIDENCE_0.74.67_2026-12-15_TOKENS_AND_OVERRIDES.md) e [moduli nativi](QA_EVIDENCE_0.74.67_2026-12-15_PM_MODULE_IDS_AND_DRAFT.md) documentano le verifiche Joomla di viste, override, fogli indipendenti, ID e moduli. Ripetuti i controlli di contratto frontend e archivio riproducibile. |

**Esito:** superati i due criteri UI-07. Nessuna modifica al pacchetto installabile, al feed o al prodotto; nessuna certificazione della compatibilità di tutti i temi e dispositivi.
