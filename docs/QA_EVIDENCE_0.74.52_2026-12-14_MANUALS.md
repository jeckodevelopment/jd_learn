# CFG-04: manuali e guide distribuiti con la candidata

14 dicembre 2026, installazione di prova Joomla 6.2.2 con JD Learn 0.74.52-dev. Solo dati sintetici.

## Manuali autore, studente, ACL e ripristino

In amministrazione, Help del cruscotto JD Learn apre la guida contestuale installata, il cui collegamento al manuale completo raggiunge la sezione Dashboard. Aperte nell'installazione le due copie del manuale offline, italiano e inglese: entrambi gli indici contengono 39 collegamenti e nessun collegamento interno dell'indice ha un'ancora mancante. In entrambe le lingue, attivando con Invio i collegamenti di indice, sono state verificate le destinazioni dei capitoli programma/provider, consenso, ACL/privacy, backup e ripristino, autore, studente, matrice ACL, hosting e task, override, email e Scheduler. Il capitolo recupero indica backup coerente di database, file, configurazione e radici private, sospensione dei job, ripristino coordinato e verifiche prima della riapertura. La guida override indica posizioni, elementi e attributi da preservare e variabili CSS supportate; la guida hosting indica prerequisiti e installazione del package.

## Guida provider e requisiti video

Entrambi i manuali installati distinguono YouTube, Vimeo, Cloudflare Stream e HTML5; descrivono le sorgenti valide, i prerequisiti, privacy/consenso, la verifica diagnostica e i limiti, compresa la distinzione tra disponibilità dichiarata e riproduzione effettiva. Nel medesimo ZIP di candidata sono state aperte le guide locali nei quattro ZIP dei plugin: ognuna contiene sezioni di configurazione/sorgente, capacità, limiti ed errori/collaudo. Lo ZIP del componente comprende anche le guide Cloudflare Stream e HTML5.

Esito **Superata** per CFG-04/AC-93, limitato alla documentazione distribuita e alla sua consultazione. Non attesta collaudo di player remoti, SMTP, backup o ripristino su hosting di destinazione. Nessuna comunicazione email e nessun intervento in produzione.

## Override del catalogo con default globale No

Riscontro distinto CFG-01 parziale: i due link categorie/percorsi sono stati impostati a No nella configurazione globale JD Learn. Con il menu su Use Global i due link non si vedono, con Yes esplicito ricompaiono, con Use Global spariscono di nuovo. Il corso rimane visibile in tutti i passaggi. I due default iniziali Yes e il menu Use Global sono stati ripristinati, verificando il ritorno di entrambi i link. Non copre gli altri assi di precedenza.
