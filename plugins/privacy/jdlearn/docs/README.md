# JD Learn privacy plugin

The plugin contributes course enrolments, enrolment requests, lesson progress, quiz attempts and answers, and any issued certificate identity snapshots to Joomla `com_privacy` exports.

Removal preserves learning evidence needed for course history while unlinking the Joomla user ID from enrolments, deleting ephemeral progress sessions, clearing submitted answer payloads and enrolment request reasons, and removing the account ID from enrolment-level audit actors. Joomla's user privacy plugin remains responsible for pseudonymising the Joomla account and ending its sessions.

The plugin blocks removal when certificate documents with identifying snapshots, JD Learn jobs owned by the account, or enrollment notification records are present. The site operator must resolve those records under the site's retention policy before retrying. This guard prevents orphaned identifying documents or payloads; it does not define retention periods or purge backups.

Starting with package 0.41.21, the plugin's own Joomla installer enables it on a fresh install, after Joomla has created its extension record. Package updates preserve the administrator's current enabled/disabled choice. Version 0.41.21 also loads the plugin's language domain explicitly from Joomla's administrator and plugin language paths before Privacy events. Package 0.41.20 does not reliably apply automatic activation or language loading and should be upgraded before relying on these behaviors. Joomla's Privacy component and its request workflow must also be enabled. Administrators can still disable this integration under System → Manage → Plugins if the site's policy requires it.

## Manual Joomla checks

1. On a fresh package installation, open System → Manage → Plugins and confirm **JD Learn - Privacy** is enabled. Open Users → Privacy → Features and confirm the title and four capabilities are translated in the administrator language (Italian and English).
2. Disable the plugin, update the JD Learn package, and confirm the update preserves the disabled state. Re-enable it before continuing.
3. Create a user with a course enrolment, lesson progress, and (if quiz fixtures are available) a quiz attempt; run a privacy export and confirm the corresponding domains and answer data appear without tokens or session identifiers.
4. Process a removal request for a user with enrolment history but no blocking certificate document or owned job. Confirm the Joomla account is pseudonymised, the enrolment/progress/score history remains, direct account links and free-text answers are removed, and the user can no longer access the course.
5. Add an issued certificate document, owned job, or undelivered notification, request removal, and confirm Joomla reports the localized blocker before any records change.
6. Repeat with a user who has no JD Learn data and confirm the plugin allows Joomla's normal removal flow.

The database integration suite covers schema/package installation and removal/export behavior against the Joomla runtime; these site-level checks remain necessary for the deployed privacy workflow and retention policy.

## Rimozione e concorrenza

La rimozione ricontrolla i vincoli di conservazione dopo il lock dell'identità e delle iscrizioni; in presenza di mail ancora da consegnare non effettua una dissociazione parziale. Il subject dissociato registra `anonymised_at` una sola volta. I vincoli relativi ad attestati, job ed export non sono aggirati: la conservazione e la gestione dei backup seguono la politica del titolare.

An export event with a missing or non-persisted Joomla user (ID zero) is ignored, consistent with the removal preflight. The disposable smoke test verifies that no JD Learn export domains are contributed for a guest identity. Retention and coverage of indirect personal references still require reconciliation; no automatic deletion period is introduced.

The `jdlearn_learning_history` export contributes learner-linked manual enrolment notes, status changes, time adjustments, deadline extensions and assessment revision facts. It deliberately omits actor IDs, tokens, hashes and grading snapshots. Detaching an enrolment removes those records from the account-scoped export without rewriting historical operational evidence. The controller must decide retention and review identifying free text before authorising any residual retention; the plugin does not promise deletion from backups.

## Retention review (PRI-01/02)

Administrators can configure separate review intervals for lesson progress, quiz attempts, certificates, certificate audit and mail notifications under JD Learn options. Zero means no configured interval. Diagnostics offers an explicit, read-only aggregate preview; academic history and immutable records are not automatically purged. Joomla Privacy preflight names the blocking categories and counts. Operational export metadata is scoped to the requester; token hashes, raw outbox payloads and other recipients are excluded. Retention and restored backups remain the controller's responsibility.

## Individual removal preview

An administrator with component management, administration and audit permissions may inspect affected record counts and blockers for a Joomla user ID in JD Learn Diagnostics. The preview is read-only and the privacy plugin rechecks the same blocker policy inside the removal transaction. Complete the Joomla Privacy removal workflow before directly deleting an account; backup erasure and replay of requests after restoration are controller-operated procedures. Retention thresholds are review intervals, not automatic destruction instructions.
