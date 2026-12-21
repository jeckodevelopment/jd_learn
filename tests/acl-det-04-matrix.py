#!/usr/bin/env python3
"""Keep the ACL-DET-04 permission, query, export and resource matrix complete."""
from __future__ import annotations

import csv
import io
import json
from pathlib import Path
import re
import runpy
import sys
import xml.etree.ElementTree as ET

ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "docs/ACL_DET_04_PERMISSION_MATRIX_1.0.0.csv"
WORKFLOW = (ROOT / ".github/workflows/ci.yml").read_text(encoding="utf-8")
PREFLIGHT = (ROOT / "tools/check.py").read_text(encoding="utf-8")
FIELDS = [
    "tipo", "superficie", "controller_o_dato", "azioni", "permessi_joomla",
    "asset_e_ambito", "controllo_server", "fonti_implementazione", "prove_ci",
]


def policy(permission: str, asset: str, control: str, source: str, tests: str) -> dict[str, str]:
    return {
        "permessi_joomla": permission,
        "asset_e_ambito": asset,
        "controllo_server": control,
        "fonti_implementazione": source,
        "prove_ci": tests,
    }


# The policy is grouped by controller only where every listed task delegates to
# the same server-side boundary. Task and view names are expanded into separate
# rows in the checked-in matrix and compared with the fail-closed router gates.
POLICIES = {
    ("site", "AudioController.php"): policy(
        "identità Joomla autenticata; iscrizione proprietaria e accesso corrente",
        "enrollment_id + lesson_id; nessun asset amministrativo",
        "POST + token; audio-save rivalida owner, corso, lezione, tipo e consenso",
        "component/site/src/Controller/AudioController.php; component/administrator/src/Application/LearningService.php",
        "tests/joomla-learning.php; tests/learning-http.py; tests/audio-progress.mjs",
    ),
    ("site", "VideoController.php"): policy(
        "identità Joomla; sessione playback e accesso corrente",
        "enrollment_id + lesson_id + sessione video",
        "task allowlist; POST + token sulle mutazioni; owner, consenso, revision e scadenza verificati",
        "component/site/src/Controller/VideoController.php; component/administrator/src/Application/VideoProgressService.php",
        "tests/joomla-video.php; tests/video-http.py; tests/joomla-cloudflare.php",
    ),
    ("site", "QuizController.php"): policy(
        "identità Joomla; iscrizione proprietaria, accesso e stato tentativo",
        "enrollment_id + lesson_id + attempt_id",
        "POST + token sulle mutazioni; snapshot, owner, timer e payload validati nel servizio",
        "component/site/src/Controller/QuizController.php; component/administrator/src/Application/QuizAttemptService.php",
        "tests/joomla-quiz-attempts.php; tests/quiz-attempts-http.py",
    ),
    ("site", "CoursemessageController.php"): policy(
        "identità Joomla autenticata; docente pubblicato e assegnato; jlms.enrollments.manage sul corso",
        "com_jlms.course.<id>; nessun grant backend o accesso alla coda globale",
        "allowlist preview/test/queue; POST + token; identità, assegnazione e destinatari rivalidati dal servizio",
        "component/site/src/Controller/CoursemessageController.php; component/site/src/Helper/TeacherCommunicationAccess.php; component/administrator/src/Application/EnrollmentRosterService.php; component/administrator/src/Application/CourseCommunicationService.php",
        "tests/joomla-dashboard.php; tests/dashboard-http.py; tests/sec-p1-controller-gates.py",
    ),
    ("site", "EnrollmentController.php"): policy(
        "identità Joomla e accesso contenuto corrente; nessun privilegio backend",
        "course_id risolto dal server; enrollment subject/edition univoci",
        "POST + token; accesso, lingua, stato account, finestra, modalità e idempotenza rivalidati",
        "component/site/src/Controller/EnrollmentController.php; component/administrator/src/Application/LearningService.php",
        "tests/joomla-learning.php; tests/learning-http.py; tests/joomla-enrollment-state.php",
    ),
    ("site", "MailconsentController.php"): policy(
        "identità Joomla e prova di possesso del token monouso",
        "token hashato legato al subject/account; nessun asset didattico",
        "task allowlistati; token opaco con scadenza, uso singolo e scope utente",
        "component/site/src/Controller/MailconsentController.php; component/administrator/src/Application/CourseAnnouncementConsent.php",
        "tests/joomla-smoke.php; tests/joomla-preassignment.php",
    ),
    ("site", "AttachmentController.php"): policy(
        "visibilità pubblica esplicita oppure identità con iscrizione/preview valida",
        "attachment_id -> course_version_id/lesson_id; mai autorizzare il solo asset_id",
        "ogni richiesta risolve link, corso, versione, stato, finestra, prerequisiti e owner prima del file",
        "component/site/src/Controller/AttachmentController.php; component/administrator/src/Infrastructure/MaterialDownload.php; component/administrator/src/Domain/MaterialAvailability.php",
        "tests/materials-http.py; tests/joomla-learning.php",
    ),
    ("site", "MediaController.php"): policy(
        "sessione video valida e autorizzazione della lezione",
        "video session + private local storage key; nessun path/URL del client",
        "GET/HEAD/Range con risoluzione privata; accesso e scadenza verificati a ogni richiesta",
        "component/site/src/Controller/MediaController.php; component/administrator/src/Infrastructure/ProtectedVideoStorage.php",
        "tests/html5-http.py; tests/video-http.py",
    ),
    ("site", "CertificateController.php"): policy(
        "identità proprietaria del certificato; account e diritto attuali",
        "certificate_id risolto per subject; file protetto",
        "nessuna enumerazione cross-user; download privato e no-store",
        "component/site/src/Controller/CertificateController.php; component/administrator/src/Application/CertificateService.php",
        "tests/joomla-smoke.php; tests/joomla-dashboard.php",
    ),
    ("administrator", "CloudflarecredentialController.php"): policy(
        "core.manage sul componente + core.admin globale",
        "unica credenziale del sito; account Stream configurato nel plugin",
        "identità rivalidata; task allowlist; POST + token Joomla; nessuna lettura della credenziale a schermo",
        "component/administrator/src/Controller/CloudflarecredentialController.php; libraries/jlms/src/Security/CloudflareCredentialStore.php",
        "tests/joomla-cloudflare.php; tests/http-smoke.py",
    ),
    ("administrator", "QuizController.php"): policy(
        "core.manage + jlms.quiz.manage + core.edit/core.delete secondo operazione",
        "com_jlms.course.<id> e com_jlms.question.<id>",
        "identità fresca; domande, corso/versione e permessi rivalidati nel servizio",
        "component/administrator/src/Application/QuizAuthoringService.php; component/administrator/src/Application/QuestionBankService.php",
        "tests/joomla-quiz-authoring.php; tests/quiz-authoring-http.py",
    ),
    ("administrator", "CourseController.php"): policy(
        "core.manage + core.create/edit/edit.own/edit.state/delete per record/categoria",
        "com_jlms.course.<id>; com_jlms.course.category.<id>",
        "CourseEditorAccess fresca; scope categoria, ownership, checkout e transizione verificati nel model",
        "component/administrator/src/Model/CourseModel.php; component/administrator/src/Application/CourseEditorAccess.php",
        "tests/joomla-editor-access.php; tests/http-smoke.py",
    ),
    ("administrator", "LessonController.php"): policy(
        "core.manage + core.edit sul corso proprietario; permesso quiz per le attività quiz",
        "com_jlms.course.<id> e versione didattica associata",
        "parent corso/versione risolti dal DB; ownership, checkout, lock e ACL controllati nel servizio",
        "component/administrator/src/Application/CurriculumService.php; component/administrator/src/Application/CourseEditorAccess.php",
        "tests/joomla-curriculum.php; tests/joomla-editor-access.php",
    ),
    ("administrator", "CoursesController.php"): policy(
        "core.manage + core.edit/core.edit.own per ogni corso selezionato",
        "com_jlms.course.<id>; selezione bulk limitata e normalizzata",
        "lista, totale e ogni mutazione applicano lo stesso insieme di ID autorizzati",
        "component/administrator/src/Model/CoursesModel.php; component/administrator/src/Application/CourseEditorAccess.php",
        "tests/joomla-editor-access.php; tests/http-smoke.py",
    ),
    ("administrator", "TeacherController.php"): policy(
        "core.manage + jlms.teachers.manage + core.create/edit/edit.own/edit.state/delete",
        "com_jlms.teacher.<id>; com_jlms.teacher.category.<id>",
        "scope e owner docente controllati per record; transizioni bulk atomiche",
        "component/administrator/src/Model/TeacherModel.php; component/administrator/src/Application/TeacherProfiles.php",
        "tests/joomla-editor-access.php; tests/joomla-teachers.php; tests/http-smoke.py",
    ),
    ("administrator", "PathwayController.php"): policy(
        "core.manage + jlms.pathways.manage + core.create/edit/edit.state/delete",
        "com_jlms.pathway.<id>; com_jlms.pathway.category.<id>",
        "autorizzazione per percorso e categoria; associazioni non ampliano accesso ai corsi",
        "component/administrator/src/Model/PathwayModel.php; component/administrator/src/Model/PathwaysModel.php",
        "tests/joomla-pathways.php; tests/http-smoke.py",
    ),
    ("administrator", "QuiztimeController.php"): policy(
        "core.manage + jlms.assessment.correct sul corso",
        "com_jlms.course.<id> + enrollment_id/lesson_id verificati",
        "POST + token; corso, iscrizione, revisione e impatto del cambio verificati nel servizio",
        "component/administrator/src/Application/QuizTimeService.php",
        "tests/joomla-quiz-time.php; tests/quiz-time-http.py",
    ),
    ("administrator", "MaterialController.php"): policy(
        "core.manage + jlms.materials.manage + permesso di modifica del corso",
        "com_jlms.course.<id>; asset accessibile solo tramite attachment autorizzato",
        "link/parent risolti dal DB; scan, scope di versione e permessi controllati anche in download/preview",
        "component/administrator/src/Application/MaterialService.php; component/administrator/src/Infrastructure/MaterialDownload.php",
        "tests/materials-http.py; tests/joomla-editor-access.php",
    ),
    ("administrator", "VideofileController.php"): policy(
        "core.manage + jlms.materials.manage sul corso",
        "com_jlms.course.<id>; private video asset",
        "upload/scan vincolati al corso e alla radice privata; nessun path scelto dal client",
        "component/administrator/src/Application/LocalVideoService.php; component/administrator/src/Infrastructure/ProtectedVideoStorage.php",
        "tests/html5-http.py; tests/materials-http.py",
    ),
    ("administrator", "MailqueueController.php"): policy(
        "core.manage AND jlms.audit.view su com_jlms",
        "com_jlms; la coda è globale e non eredita permessi roster di singolo corso",
        "service richiede entrambi i permessi freschi; proiezione redatta; mutazione transazionale",
        "component/administrator/src/Application/MailQueueAuditService.php",
        "tests/joomla-roster.php",
    ),
    ("administrator", "CurriculumController.php"): policy(
        "core.manage + core.edit sul corso; jlms.quiz.manage / jlms.materials.manage per risorsa",
        "com_jlms.course.<id> e versioni/lezioni figlie",
        "tutte le operazioni ricaricano corso, versione, lock e ACL; copie tra corsi richiedono entrambi gli scope",
        "component/administrator/src/Application/CurriculumService.php; component/administrator/src/Application/CourseVersionCopy.php",
        "tests/joomla-curriculum.php; tests/joomla-editor-access.php",
    ),
    ("administrator", "QuizextendController.php"): policy(
        "core.manage + jlms.assessment.correct sul corso/iscrizione",
        "course_id + enrollment_id + quiz attempt",
        "permesso rivalidato nel servizio; estensione applicata solo al tentativo proprietario",
        "component/administrator/src/Application/QuizDeadlineService.php; component/administrator/src/Application/QuizTimeService.php",
        "tests/joomla-quiz-deadline.php; tests/quiz-deadline-http.py",
    ),
    ("administrator", "QuizreviewController.php"): policy(
        "core.manage + jlms.assessment.correct sul corso/iscrizione",
        "course_id + enrollment_id + quiz attempt",
        "preview e annullamento rivalidano owner, stato, revisione e ACL nel servizio",
        "component/administrator/src/Application/QuizReviewService.php; component/administrator/src/Application/QuizTimeService.php",
        "tests/joomla-quiz-review.php; tests/quiz-review-http.py",
    ),
    ("administrator", "CertificateController.php"): policy(
        "core.manage + jlms.certificates.manage per la gestione del componente",
        "certificate/subject risolto; PDF archiviato in storage protetto",
        "azioni bulk richiedono preview/sessione e conferma; output filtrato per capability",
        "component/administrator/src/Application/CertificateService.php",
        "tests/joomla-smoke.php; tests/joomla-dashboard.php",
    ),
    ("administrator", "QuestionbankController.php"): policy(
        "core.manage + jlms.quiz.manage + core.create/edit/delete per domanda/categoria",
        "com_jlms.question.<id>; categoria e revisioni figlie",
        "permessi fresh e record-level; checkout/delete/revisioni ricalcolati nel servizio",
        "component/administrator/src/Application/QuestionBankService.php",
        "tests/joomla-quiz-authoring.php; tests/quiz-authoring-http.py",
    ),
    ("administrator", "CoursemessageController.php"): policy(
        "core.manage + jlms.enrollments.manage sul corso",
        "com_jlms.course.<id>; enrollment destinatario deve appartenere allo stesso corso",
        "preview/test/queue usano scope destinatari e payload CAS; deduplica transazionale",
        "component/administrator/src/Application/CourseCommunicationService.php; component/administrator/src/Application/EnrollmentRosterService.php",
        "tests/joomla-roster.php; tests/course-message-idempotency.php",
    ),
    ("administrator", "CoursepreviewController.php"): policy(
        "core.manage + core.edit/core.edit.own sul corso; stream HTML5 con jlms.materials.manage e sessione amministrativa",
        "course/version/lesson e revisione video risolti dal server; asset preview distinto dal learner progress",
        "sola lettura; stream GET/HEAD con ACL correnti, nessun tentativo, progresso o attestato",
        "component/administrator/src/Model/CoursepreviewModel.php; component/administrator/src/Application/CourseEditorAccess.php; component/administrator/src/Application/LocalVideoService.php",
        "tests/joomla-course-presentation.php; tests/http-smoke.py; tests/materials-http.py; tests/html5-http.py",
    ),
    ("administrator", "EnrollmentstateController.php"): policy(
        "core.manage + jlms.enrollments.manage sul corso",
        "course_id + enrollment_id appartenente al corso",
        "POST + token, conferma, revision e impact hash; servizio rifiuta scope e stato stale",
        "component/administrator/src/Application/EnrollmentStateService.php; component/administrator/src/Application/EnrollmentRosterService.php",
        "tests/joomla-enrollment-state.php; tests/enrollment-state-http.py",
    ),
    ("administrator", "CourseoperationsController.php"): policy(
        "core.manage + jlms.enrollments.manage sul corso; anche docente assegnato con entrambe le capability",
        "course_id; admissions/delivery state del corso",
        "POST + token e preview/confirmation; ogni transizione rivalida ACL e stato corrente",
        "component/administrator/src/Application/CourseOperationsService.php; component/administrator/src/Application/EnrollmentRosterService.php",
        "tests/joomla-publication.php; tests/publication-impact-http.py",
    ),
    ("administrator", "ManualenrollmentController.php"): policy(
        "core.manage + jlms.enrollments.manage sul corso",
        "course_id + subject Joomla; quota e versione risolte dal server",
        "POST + token; ammissione singola, ACL e stato/modalità sotto lock; nessuna scelta versione dal client",
        "component/administrator/src/Application/ManualEnrollmentService.php; component/administrator/src/Application/EnrollmentRosterService.php",
        "tests/joomla-manual-enrollment.php; tests/manual-enrollment-http.py",
    ),
    ("administrator", "EnrollmentapprovalController.php"): policy(
        "core.manage + jlms.enrollments.manage sul corso",
        "course_id + approval_request_id appartenente al corso",
        "decisione transazionale con revisione, stato e ACL attuali; niente accesso da richiesta pending",
        "component/administrator/src/Application/EnrollmentApprovalService.php; component/administrator/src/Application/EnrollmentRosterService.php",
        "tests/joomla-enrollment-state.php; tests/joomla-manual-enrollment.php",
    ),
    ("administrator", "CourseannouncementController.php"): policy(
        "core.manage + core.edit/core.edit.own sul corso",
        "course_id; destinatari da iscrizioni e consenso correnti",
        "identità/email canoniche, consenso e corso rivalidati; idempotenza sul payload",
        "component/administrator/src/Application/CourseAnnouncementConsent.php; component/administrator/src/Application/CourseCommunicationService.php",
        "tests/joomla-roster.php; tests/course-message-idempotency.php",
    ),
    ("administrator", "EnrollmentmigrationController.php"): policy(
        "core.manage + jlms.enrollments.migrate sul corso sorgente e destinazione",
        "course_id source/destination + enrollment_id; mai migrazione cross-scope implicita",
        "POST + token; preview/impact, owner e revision rivalidati; rollback atomico",
        "component/administrator/src/Application/EnrollmentMigrationService.php",
        "tests/joomla-enrollment-migration.php; tests/joomla-manual-enrollment.php",
    ),
    ("administrator", "CategoryreassignmentController.php"): policy(
        "core.manage + core.delete sorgente + core.create/edit destinazione e record ACL",
        "com_jlms.course.category.<id> e ogni com_jlms.course.<id>",
        "task allowlist; POST + token; denies record-level annullano l'intero batch",
        "component/administrator/src/Application/CategoryReassignmentService.php",
        "tests/joomla-categories.php; tests/joomla-editor-access.php",
    ),
    ("administrator", "ModuleController.php"): policy(
        "core.manage + core.edit sul corso; ACL delegata al CurriculumController",
        "com_jlms.course.<id>; module/lesson devono restare nella stessa versione",
        "dispatch condiviso, lock versione e parent/course rivalidati dal servizio",
        "component/administrator/src/Controller/CurriculumController.php; component/administrator/src/Application/CurriculumService.php",
        "tests/joomla-curriculum.php; tests/joomla-editor-access.php",
    ),
}

SUPPORT = [
    ["query", "Site", "Catalogo, categorie e percorsi pubblici", "courses;course;categories;category;pathways;pathway;teachers;teacher", "Joomla view-level + stato/pubblicazione/lingua correnti", "filtri di visibilità prima della query; nessuna lezione o risultato privato nel catalogo", "component/site/src/Model/CoursesModel.php; component/site/src/Model/CategoriesModel.php; component/site/src/Model/PathwaysModel.php", "tests/http-smoke.py; tests/categories-http.py; tests/joomla-pathways.php"],
    ["query", "Administrator", "Elenco corsi e paginazione", "courses.list;courses.total;course.search", "core.manage + core.edit oppure core.edit.own per corso", "Query totale e pagina applicano lo stesso insieme di ID autorizzati; filtri e paginazione non allargano lo scope", "component/administrator/src/Model/CoursesModel.php; component/administrator/src/Application/CourseEditorAccess.php", "tests/joomla-editor-access.php; tests/http-smoke.py"],
    ["query", "Administrator", "Roster, decisioni e notifiche", "enrollments.list;enrollments.pending;course.recipients", "jlms.enrollments.manage sul course asset", "tutti gli enrollment/request/recipient IDs risolti all'interno del corso autorizzato; account bloccati negati", "component/administrator/src/Application/EnrollmentRosterService.php; component/administrator/src/Application/EnrollmentApprovalService.php; component/administrator/src/Application/CourseCommunicationService.php", "tests/joomla-roster.php; tests/joomla-enrollment-state.php"],
    ["query", "Site", "Aula, avanzamento e quiz dello studente", "classroom.programme;lesson.body;progress;attempt;answers", "identità + enrollment owner + accesso corrente e finestra", "query limitate a versione/iscrizione autorizzate; accesso diretto di altro studente negato", "component/administrator/src/Application/LearningService.php; component/administrator/src/Application/QuizAttemptService.php", "tests/joomla-learning.php; tests/learning-http.py; tests/joomla-quiz-attempts.php; tests/quiz-attempts-http.py"],
    ["resource", "Site", "Materiali e download protetti", "attachment.download;attachment.inline;attachment.audio;media.stream", "visibilità pubblica esplicita oppure enrollment/preview owner valido", "link attachment->version/lesson; HEAD/Range; private no-store; nessuna autorizzazione sul solo asset_id o path client", "component/administrator/src/Infrastructure/MaterialDownload.php; component/administrator/src/Domain/MaterialAvailability.php; component/administrator/src/Infrastructure/ProtectedVideoStorage.php", "tests/materials-http.py; tests/html5-http.py; tests/video-http.py"],
    ["resource", "Site/Administrator", "Attestati PDF", "certificate.download;certificate.regenerate;certificate.recovery", "learner: subject proprietario; amministrazione: certificates.manage e revoke dedicato", "record, identità congelata e file privato risolti in modo indipendente; download non muta lo stato", "component/administrator/src/Application/CertificateService.php; component/site/src/Controller/CertificateController.php", "tests/joomla-smoke.php; tests/joomla-dashboard.php"],
    ["export", "Joomla Privacy", "Esportazione dati personali del soggetto", "onPrivacyExportRequest", "utente persistito/subject richiesto da com_privacy; nessun export di altri soggetti", "evento Joomla nativo; output limitato alle relazioni del subject; token/sessione e answer key esclusi", "plugins/privacy/jdlearn/src/Extension/Jdlearn.php", "tests/joomla-smoke.php; tests/joomla-preassignment.php"],
    ["export", "Fuori dal core 1.0.0", "Report aggregati ed export roster CSV", "nessuna route/controller/task distribuiti", "non applicabile: dashboard report e export roster esclusi dalla RELEASE_SCOPE_MATRIX", "il gate confronta allowlist reale; non esiste endpoint aggiuntivo esposto per URL diretto", "docs/RELEASE_SCOPE_MATRIX.md; tests/sec-p1-controller-gates.py", "tests/sec-p1-controller-gates.py; tests/acl-det-04-matrix.py"],
    ["role", "Anonimo", "Consultazione pubblica; nessun accesso a aula, progressi, quiz o file privati", "public views vs private resources", "view level pubblico soltanto", "deny by default sulle risorse protette e mutazioni", "component/site/src/Model/CoursesModel.php; component/administrator/src/Application/LearningService.php", "tests/learning-http.py; tests/materials-http.py; tests/html5-http.py"],
    ["role", "Studente proprietario", "Accesso alle proprie lezioni/progressi/tentativi/attestati e privacy export", "owner scoped routes", "enrollment subject e certificato proprietari + accesso corrente", "consentito sul proprio dato attivo; revoca/accesso corrente rivalidati a ogni chiamata", "component/administrator/src/Application/LearningService.php; component/administrator/src/Application/QuizAttemptService.php; plugins/privacy/jdlearn/src/Extension/Jdlearn.php", "tests/joomla-learning.php; tests/joomla-quiz-attempts.php; tests/joomla-smoke.php"],
    ["role", "Studente estraneo", "Nessuna enumerazione di enrollment, lezione, answer, allegato o certificato altrui", "direct object IDs", "owner mismatch -> 404/403 secondo contratto", "URL e ID manipolati non cambiano query o stato", "component/administrator/src/Application/LearningService.php; component/administrator/src/Infrastructure/MaterialDownload.php", "tests/learning-http.py; tests/materials-http.py; tests/quiz-attempts-http.py"],
    ["role", "Docente assegnato", "La scheda/assegnazione pubblica non concede accesso backend o course management", "teacher profile vs administrator actions", "nessun asset amministrativo implicito", "fresh identity; propria scheda separata dal permesso di gestione", "component/administrator/src/Application/TeacherProfiles.php; component/site/src/Controller/TeacherController.php", "tests/joomla-teachers.php; tests/joomla-editor-access.php"],
    ["role", "Editor delegato", "Corsi e profili soltanto nel proprio scope categoria/record", "course/teacher edit routes and list query", "core.manage + core.edit/edit.own/categoria assegnati", "denies record-level e batch misti restano atomici; pagine/totali escludono record non autorizzati", "component/administrator/src/Application/CourseEditorAccess.php; component/administrator/src/Model/CourseModel.php; component/administrator/src/Model/TeacherModel.php", "tests/joomla-editor-access.php; tests/http-smoke.py"],
    ["role", "Gestore iscrizioni corso", "Roster/approvazione limitati al corso delegato; niente coda globale o altri corsi", "enrollment and communication routes", "jlms.enrollments.manage per course; jlms.audit.view separato per coda globale", "cross-course ID restituisce deny/conflict e non muta coda/iscrizione", "component/administrator/src/Application/EnrollmentRosterService.php; component/administrator/src/Application/MailQueueAuditService.php", "tests/joomla-roster.php; tests/joomla-enrollment-state.php"],
    ["role", "Amministratore senza capability specifica", "core.manage non implica gestione quiz, materiali, docenti, percorsi, attestati o audit", "specialized administration routes", "action-specific component/course/question/certificate assets", "deny senza grant dedicato; revoca in sessione corrente rispettata", "component/administrator/src/Application/MaterialService.php; component/administrator/src/Application/QuestionBankService.php; component/administrator/src/Application/CertificateService.php; component/administrator/src/Application/MailQueueAuditService.php", "tests/joomla-editor-access.php; tests/joomla-quiz-authoring.php; tests/joomla-roster.php"],
    ["role", "Amministratore autorizzato", "Grant dedicato abilita solo operazione e ambito espliciti", "specialized administration routes", "component/course/question/certificate asset corrispondente", "allow verificato insieme a deny cross-object e revoca capability", "component/administrator/src/Application/EnrollmentRosterService.php; component/administrator/src/Application/QuestionBankService.php; component/administrator/src/Application/CertificateService.php", "tests/joomla-roster.php; tests/joomla-quiz-authoring.php; tests/joomla-smoke.php"],
]


def task_inventory() -> dict[str, dict[str, set[str]]]:
    gate = runpy.run_path(str(ROOT / "tests/sec-p1-controller-gates.py"))
    return gate["DISPATCH_TASKS"]


def display_views(surface: str) -> set[str]:
    path = ROOT / f"component/{surface}/src/Controller/DisplayController.php"
    text = path.read_text(encoding="utf-8")
    if surface == "site":
        match = re.search(r"\$allowedViews\s*=\s*\[(.*?)\];", text, re.S)
    else:
        match = re.search(r"in_array\(\$view,\s*\[(.*?)\],\s*true\)", text, re.S)
    if not match:
        raise AssertionError(f"{surface} DisplayController has no explicit view allowlist")
    return set(re.findall(r"'([a-z][a-z0-9]*)'", match.group(1)))


def expected_rows() -> list[dict[str, str]]:
    tasks = task_inventory()
    dispatched = {(surface, name) for surface, rows in tasks.items() for name in rows}
    if set(POLICIES) != dispatched - {("site", "TeacherController.php")}:
        raise AssertionError("ACL policy does not classify the full controller task inventory")
    rows = []
    for (surface, controller), details in sorted(POLICIES.items()):
        actions = sorted(tasks[surface][controller])
        rows.append({
            "tipo": "controller_tasks", "superficie": surface,
            "controller_o_dato": controller, "azioni": ";".join(actions), **details,
        })
    rows.append({
        "tipo": "inherited_tasks", "superficie": "site",
        "controller_o_dato": "LessonController.php",
        "azioni": "begin;complete",
        **policy(
            "identità Joomla; enrollment owner e accesso corrente alla lezione",
            "enrollment_id + lesson_id della versione assegnata",
            "LessonController eredita solo begin/complete dal dispatch EnrollmentController; POST + token e prerequisiti verificati",
            "component/site/src/Controller/LessonController.php; component/administrator/src/Application/LearningService.php",
            "tests/joomla-learning.php; tests/learning-http.py; tests/sec-p1-controller-gates.py",
        ),
    })
    for surface in ("site", "administrator"):
        details = policy(
            "site: Joomla view-level + publication/language/ownership; coursemessage: docente assegnato e permesso sul corso; administrator: core.manage + capability del modello",
            "view/model specific; record parent e owner risolti dal DB",
            "allowlist chiusa; query/access check avvengono nel model/service e non nel solo template",
            f"component/{surface}/src/Controller/DisplayController.php",
            "tests/http-smoke.py; tests/learning-http.py; tests/dashboard-http.py; tests/sec-p1-controller-gates.py",
        )
        rows.append({
            "tipo": "display_views", "superficie": surface,
            "controller_o_dato": "DisplayController.php",
            "azioni": ";".join(sorted(display_views(surface))), **details,
        })
    delegated = ROOT / "component/site/src/Controller/TeacherController.php"
    code = delegated.read_text(encoding="utf-8")
    match = re.search(r"in_array\(strtolower\(\$task\),\s*\[(.*?)\],\s*true\)", code, re.S)
    if not match:
        raise AssertionError("Frontend teacher form task allowlist is missing")
    actions = sorted(re.findall(r"'([a-z]+)'", match.group(1)))
    details = policy(
        "identità Joomla autenticata + TeacherProfiles::canEdit sul proprio record; nessun grant backend",
        "com_jlms.teacher.<id> e ownership dell'utente associato",
        "FormController allowlist; save/apply/cancel POST + token; allowEdit ricarica identità e record",
        "component/site/src/Controller/TeacherController.php; component/administrator/src/Application/TeacherProfiles.php",
        "tests/joomla-teachers.php; tests/sec-p1-controller-gates.py",
    )
    rows.append({"tipo": "delegated_form_tasks", "superficie": "site",
                 "controller_o_dato": "TeacherController.php", "azioni": ";".join(actions), **details})
    for item in SUPPORT:
        support_row = item.copy()
        support_row.insert(5, f"Scope oggetto/query specificato nel controllo: {item[2]}")
        rows.append(dict(zip(FIELDS, support_row, strict=True)))
    return rows


def render(rows: list[dict[str, str]]) -> str:
    buffer = io.StringIO(newline="")
    writer = csv.DictWriter(buffer, fieldnames=FIELDS, lineterminator="\n")
    writer.writeheader()
    writer.writerows(rows)
    return buffer.getvalue()


def check() -> None:
    expected = render(expected_rows())
    actual = OUTPUT.read_text(encoding="utf-8")
    assert actual == expected, "ACL-DET-04 matrix stale; run python3 tests/acl-det-04-matrix.py --write"
    rows = list(csv.DictReader(io.StringIO(actual)))
    assert len(rows) == len(expected_rows()), "ACL-DET-04 matrix row count drift"
    acl = ET.parse(ROOT / "component/administrator/access.xml")
    declared = {action.attrib.get("name") for action in acl.findall(".//action")}
    tests = set()
    for row in rows:
        assert all(row[field].strip() for field in FIELDS), row
        source_text = "\n".join(
            (ROOT / reference.strip()).read_text(encoding="utf-8")
            for reference in row["fonti_implementazione"].split(";")
        )
        if row["tipo"] in {"controller_tasks", "inherited_tasks", "delegated_form_tasks"}:
            for permission in re.findall(r"\bjlms\.[a-z.]+", row["permessi_joomla"]):
                assert permission in source_text, (row["controller_o_dato"], permission, "not enforced in mapped service/controller sources")
        for reference in (row["fonti_implementazione"] + ";" + row["prove_ci"]).split(";"):
            reference = reference.strip()
            assert reference and (ROOT / reference).is_file(), (row["controller_o_dato"], reference)
            if reference.startswith("tests/") and reference != "tests/acl-det-04-matrix.py":
                tests.add(reference)
        for permission in re.findall(r"\bjlms\.[a-z.]+", row["permessi_joomla"]):
            assert permission in declared, (row["controller_o_dato"], permission, "not declared in access.xml")
    for test in tests:
        wired = test.removeprefix("tests/") in WORKFLOW or test.removeprefix("tests/") in PREFLIGHT
        assert wired, (test, "not wired in GitHub Actions/preflight")
    # Data export in the stable core is the subject-scoped Joomla Privacy event.
    # Aggregated reports and roster CSV export were explicitly excluded from v1.
    dispatch = task_inventory()
    assert all("export" not in task for surfaces in dispatch.values() for tasks in surfaces.values() for task in tasks)
    assert not list((ROOT / "component").rglob("*ExportController.php")), "new export route needs explicit ACL review"
    assert "endpoint aggiuntivo esposto" in next(r["controllo_server"] for r in rows if r["tipo"] == "export" and r["superficie"] == "Fuori dal core 1.0.0")
    print(json.dumps({
        "requirement": "ACL-DET-04", "controller_task_groups": sum(r["tipo"] == "controller_tasks" for r in rows),
        "view_allowlists": sum(r["tipo"] == "display_views" for r in rows),
        "audited_query_resource_role_export_cases": sum(r["tipo"] in {"query", "resource", "role", "export"} for r in rows),
        "ci_test_files": len(tests), "result": "passed",
    }))


if __name__ == "__main__":
    if sys.argv[1:] == ["--write"]:
        OUTPUT.write_text(render(expected_rows()), encoding="utf-8")
        print(f"Wrote {OUTPUT.relative_to(ROOT)}")
    else:
        check()
