# Candidata 0.74.67-dev · installazione, logout e ciclo di vita

15 dicembre 2026 · istanza Joomla 6.2.2 isolata, Cassiopeia / Atum, frontend e backend in inglese. Ruoli: amministratore del laboratorio e discente Registered sintetico. Nessuna modifica al core, alla produzione o al feed pubblico.

Pacchetto ricostruito dal sorgente della correzione [#1703](https://github.com/jeckodevelopment/jd_learn/pull/1703), SHA-256 dello ZIP installato `cb648d7431abe4261191f2b018b906a424a9641de55a9e112c1392f481f2d983`. Il digest è relativo alla ricostruzione locale usata in prova, non al contenitore scaricabile di GitHub Actions.

## DOC-01 / JOO-01 — installazione e primo corso

1. Su Joomla pulito, in **Global Configuration → Server** impostare **Send Mail** su **No** e salvare. **System → Install → Extensions → Upload Package File** conferma **Installation of the package was successful**. Joomla segnala che l'invio è disabilitato durante il salvataggio del discente fittizio; nessun messaggio è stato inviato.
2. In **JD Learn → Dashboard → Course categories** creare una categoria pubblicata. In **Courses → New** compilare titolo, descrizione breve e descrizione completa, scegliere la categoria in **Access and publication**. Usare **Curriculum → Save and open curriculum**. Il preflight mostra l'assenza di modulo e lezione obbligatoria.
3. **Add module**, quindi **Add lesson**: testo sintetico, **Required lesson** su **Yes**. **Execute transition** con **Approve and publish** produce **Version 1 · Published**. In Joomla **Menus** configurare **JD Learn course catalogue**; la scheda apre il corso atteso. Il discente usa **Enroll and start**, **Mark lesson as completed**: **Course progress: 100%**, conferma che il risultato è salvato.
4. Ispezionati i due manuali d'installazione: requisiti minimi, dipendenze, preparazione, primo corso, backup coordinato, upgrade e rollback documentati. Confermata corrispondenza delle copie IT/EN con lo ZIP installato e checksum locale.

Esito puntuale positivo. Non ripetuti su questa build l'upgrade con dati o il ripristino completo del sito; DOC-01 e JOO-01 restano parziali.

## CFG-03 — regressione #1639 in aula SEF

1. Verificare che **System → Site Modules → Login Form** sia pubblicato in sidebar-right, assegnato a **On all pages**, con **Logout Redirection Page** vuota. Nessuna modifica al modulo per la prima prova.
2. Dal corso completato, in aula SEF usare **Log out**. La destinazione è la scheda dello stesso corso, ora con frontend ospite e form di accesso; nessun 401/403 nella navigazione di uscita.
3. Da ospite aprire direttamente lo stesso URL dell'aula: **401** con **Sign in with your account to open the course.** Rientrare con il discente dal form della scheda e riaprire l'aula: lezione **Completed**, progresso ancora **100%**.

4. Nel modulo scegliere come **Logout Redirection Page** la voce pubblica del catalogo, diversa dalla scheda del corso. Ripetendo il logout dall'aula viene aperto proprio il catalogo come ospite. Tornare al modulo, **Clear** e **Save & Close**.
5. Impostare per prova **Promotional page access → Registered**: l'ospite riceve 404 sulla scheda e il discente accede ancora all'aula al 100%. Con destinazione Joomla di nuovo vuota, **Log out** porta alla home pubblica. Riportare l'accesso promozionale a **Public** e verificare che la scheda torni visibile all'ospite.

Verificati tutti e tre i rami della correzione #1639 in questa installazione. CFG-03 resta parziale per le altre classi d'errore e lingue.

## LCM-01 — archivio, ripristino e ripresa esplicita

1. Nell'amministrazione di **Curriculum** eseguire **Archive course**. Stato **Archived**; la stessa scheda e lo stesso URL della lezione restituiscono 404.
2. Usare **Restore course**. **Version 1 · Published** e scheda pubblica di nuovo disponibile; l'URL dell'aula restituisce 403 **Learning delivery is suspended for this course.** In **Course enrollments** rimane la stessa riga **Completed · 100%**.
3. Dal roster usare **Course availability → Resume course**. L'anteprima mostra un discente e zero tentativi aperti. Compilare **Reason**, spuntare **I confirm this course availability change**, premere **Apply change**. La ripresa compare nello storico. Lo stesso URL dell'aula torna fruibile e mostra ancora **100%**; non è stato eseguito **Open admissions**.

Il test sulla candidata è testuale e non chiude il residuo registrato per la riproduzione video effettiva. Nessun nuovo giudizio di accettazione piena.
