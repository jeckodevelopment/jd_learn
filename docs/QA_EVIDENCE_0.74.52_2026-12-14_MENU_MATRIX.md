# Collaudo CORE-07: menu multilingua, filtri e fallback

14 dicembre 2026 · Joomla 6.2.2 · JD Learn 0.74.52-dev. Solo dati sintetici.

- **Corsi e categorie.** Due corsi tradotti, pubblicati e associati in Joomla; due categorie corso pubblicate, create una per lingua e associate nel tab nativo Associations. Il backend mostra la lingua reciproca per entrambe. Menu nativi separati per Course details, Course category e home/catalogo per lingua. Selettore lingua core Joomla, senza override.
- **SEF con index.php.** EN → IT → EN apre sempre il titolo e l’alias del corso o della categoria nella lingua di destinazione. Le voci corso e categoria sono distinte e hanno alias propri.
- **SEF disattivato.** Sempre EN → IT → EN. Per i corsi, viste `course`, ID 1 → 2 → 1 e rispettivi Itemid 111 → 112 → 111; per le categorie, viste `category`, ID 12 → 11 → 12 e Itemid 115 → 116 → 115. La lingua passa en → it → en. I cataloghi delle rispettive home, senza ulteriori filtri, mostrano ciascuno soltanto il proprio corso localizzato. SEF ripristinato dopo la prova.
- **Visibilità ospite.** Ritirando il corso IT, il link italiano dalla scheda EN punta alla home catalogo IT e non al corso ritirato; la home è verificata aprendo il link generato. Passando la categoria IT a Registered, dalla scheda categoria EN il link italiano per visitatore punta egualmente alla home IT, non alla categoria. Ripristinati pubblicazione del corso e accesso Public della categoria.

Esito puntuale positivo per CORE-07, nel perimetro descritto. Non copre la ricerca dei candidati per titolo/ID con un inventario ampio e autorizzazioni differenziate, né la matrice completa di configurazioni e menu. Nessuna prova sulla produzione o invio di email.

## CFG-01: precedenza delle opzioni catalogo

Nella voce menu nativa della home catalogo EN, «Show the Course categories link» e «Show the Learning pathways link» iniziano su Use Global; il frontend mostra entrambi i link. Impostati entrambi su No, salvati e riaperti: entrambi persistono su No. Il frontend non mostra più i due link ma continua a mostrare il corso previsto. Tornando a Use Global e salvando, entrambi i link riappaiono. Esito puntuale positivo per l’ereditarietà di presentazione (AC-61/80); non dimostra l’intera precedenza fra ACL, configurazione, snapshot video/quiz, attestati e notifiche. Non modificato alcun default globale o inviata email.
