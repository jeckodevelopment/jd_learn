# Troubleshooting

Operational guide for JD Learn administrators and teachers. Start with read-only checks and use the linked detailed guides. Do not disable ACL, CSRF, CSP, file scanning or content protection; do not edit the database directly to force a state.

## Before you start

1. Record the JD Learn, Joomla, PHP and database versions, time, language, role and affected view/action.
2. Reproduce the issue with a test account that has the same role; do not use real personal data.
3. Review the Joomla log around the event. Keep only the relevant message and remove tokens, addresses, signed URLs and user data.
4. Run read-only checks first and compare the result with the linked guides.
5. After a correction, repeat the same scenario and confirm that enrolments, progress and published versions are unchanged.

## Email, SMTP and Scheduler

**The task fails or exits with code 5.** The task code reports a failed outcome but does not prove that SMTP rejected the message. Check the latest Scheduler run, whether the plugin/task is enabled, the diagnostic category in the Email Queue and Joomla's transport configuration separately. For a template category, check the template for the row's language and canonical placeholder names. For a transport category, consult authorized SMTP logs without copying credentials or addresses into a report. See [email setup and diagnostics](MAIL_SCHEDULER_SETUP.md).

**A message is `sending` or SMTP acceptance is uncertain.** Do not rerun the task or manually set the state to `sent`. SMTP may have accepted the message before the interruption. Reconcile only after checking the external result: select `retry` only when non-acceptance is confirmed, the attempt limit allows it and the required note is recorded. Do not resend a message that was accepted. A successful task response with zero processed rows does not prove delivery.

**A message is `failed`.** Identify the recorded category first. Correct the template only for a template-validation error; for transport errors check Joomla email settings and the relevant logs. Manual retry is allowed only through authorized commands for explicitly supported cases. Do not requeue transport errors or uncertain sends by editing SQL.

## Video and providers

**The player does not start.** Check that the provider's base plugin is installed and enabled, the lesson uses that provider, and the URL/ID has the expected format. Check local diagnostics, the browser console and network blocks. Local diagnostics do not verify the remote account, provider availability or credentials. For Cloudflare Stream, see [the specific guide](CLOUDFLARE_STREAM.md); for other cases, see [Video and providers](VIDEO.md).

**Playback is blocked before the player loads.** Check the consent policy and site preferences. Do not disable the policy to bypass the block. The preview must not load external iframes or SDKs when consent has not been granted.

**A video lesson does not complete or its duration differs.** Check the published completion rule, tracking availability and metadata acquisition. A player `ended` event alone does not certify server-side completion. Keep editorial and detected duration separate; do not edit progress in the database. See [the video duration plan](VIDEO_DURATION_PLAN.md).

## Files, storage and materials

**An upload is rejected or remains quarantined.** Check allowed extension/MIME type and size, available space, configured directories, PHP process access and the status of required scanning. If the scanner or socket is unavailable, do not disable the check; review sanitized logs and storage/scanner configuration. See [Materials and storage](MATERIALS.md).

**A material download is denied.** Check current access to the course and lesson, publication, availability window, material association and private storage path permissions. Repeat with an authorized and an unauthorized account: the latter must be denied. Do not move restricted assets to a public directory.

**An orphan cleanup does not remove a file.** Check the configured minimum age, task limits and whether the database still references the asset. Cleanup considers only registered orphan assets; it is not a command to delete unknown files and does not replace backups.

## ACL, enrolments and visibility

**A course or lesson is not visible.** Check publication, language, category and access level, time window, enrolment status and prerequisites using the affected account. After an ACL change, repeat the check in the same session and a new session. Do not assign Joomla groups to force access.

**A teacher or field is missing.** Check profile/field publication, language, field access level and course association. Do not make a restricted field public as a workaround. For editorial permissions, see [Course editor permissions](EDITOR_PERMISSIONS.md).

**An unauthorized user can see a material or restricted content.** Stop the test and record the view, role, language, non-personal course/lesson ID and minimum reproduction steps. Do not attach the content or try to bypass protection; report a possible authorization defect.

## CI, installation and upgrades

**A CI job fails.** Open the run referenced by the PR, identify the workflow and job, and read the first useful error and the preceding steps. Check the tested commit and whether the job is `failed`, `cancelled` or `skipped` before rerunning it. A cancelled or skipped job is not a passing result. See the [CI policy](CI_POLICY.md).

**Installation or upgrade does not finish.** Check the manifest and version of the inner package, Joomla logs and the build's declared compatibility. Retry first on a copy with a restorable backup. Do not edit the schema directly: collect the first error, database version and schema state, then follow the release recovery procedure.

## FAQ

### Did a successful Scheduler task deliver the email?

Not necessarily. The task status, Email Queue row status and SMTP acceptance are separate outcomes. Check the processed row and transport outcome using the email procedure.

### Can I move a `sending` email back to `retry`?

Only after transport logs confirm that the SMTP server did not accept it, and through the authorized reconciliation procedure with the required note. If uncertain, do not retry; ask the mail administrator to verify.

### Do local diagnostics confirm that a video provider is reachable?

No. Local diagnostics check data available to JD Learn; they do not certify a remote account, credentials or availability. Check the player on a test site without disabling consent or policy.

### Can I make the material path public to fix a denied download?

No. First check access, association and private storage configuration. Do not move restricted files to public paths.

### Can I bypass an unavailable ClamAV task?

No. If scanning is required, keep the file unready and restore the configured service/socket; do not disable scanning to publish it.

### Is a PR verified when a job is cancelled or skipped?

No. Check the PR commit and wait for all jobs required by CI policy. Distinguish `cancelled` and `skipped` from `success`.

## Information for a report

Include the JD Learn, Joomla, PHP and database versions; test account role and language; minimum steps; expected and observed result; relevant workflow/job or provider/browser; and a sanitized log excerpt. Do not attach databases, restricted files, credentials, tokens, email addresses, signed URLs or learner answers.

## Scenarios and verification status

SMTP, video provider, storage/ACL and CI scenarios are mapped in the [DOC-09 testbook](QA_TESTBOOK.md#doc-09--troubleshooting-e-faq). The instructions are supported by the linked operational guides; testing against the candidate Joomla/SMTP/real-provider messages and logs remains pending and must be recorded before DOC-09 manual acceptance can be recorded as passed.

## Repeatable checks

Use a restorable clone with a **synthetic** course, lessons, assets and accounts. Do not disconnect production services. Repeat each check in the profile language and record healthy and degraded results separately.

| Case | Reproduction and diagnosis | Restore and verify |
|---|---|---|
| **DOC09-SMTP** | Using a test transport, generate one new notification to a test mailbox; compare Scheduler, queue category and SMTP acceptance. On a clone, temporarily choose a port with no listener and generate a different test notification; contrast it with an invalid template in the test language. Do not retry an uncertain delivery. | Restore the original transport and template. Verify a fresh isolated send is accepted once and the previous error remains traceable. [Mail template contract](../tests/mail-template-variables.php). |
| **DOC09-VIDEO** | With consent denied, open a test lesson for YouTube, Vimeo and Stream and check no provider requests start. Grant consent and use authorised content, then compare with a disabled provider or malformed reference. For HTML5, use a protected MP4 and compare authorised with unauthorised accounts. | Restore plugin and consent settings. Verify playback, duration and server-confirmed completion separately. [Provider regression](../tests/joomla-provider-lifecycle.php), [duration regression](../tests/joomla-video-duration.php). |
| **DOC09-STORAGE-ACL** | With scanning required on the clone, use an unavailable test socket and upload a small, harmless, allowed file. It must remain unavailable. For a separate, ready asset, compare two profiles and revoke the test profile's access; retry in the existing and a fresh session. | Restore only the test socket and repeat with a fresh test file. The authorised profile can download; the revoked profile cannot. Keep the asset private. [Material HTTP regression](../tests/materials-http.py), [ACL matrix](../tests/acl-det-04-matrix.py). |
| **DOC09-CI** | Review existing failed, cancelled and skipped runs or use local planner fixtures. Record SHA, base, the first useful error and missing jobs. In a test upgrade distinguish the wrapper archive from the inner Joomla package. | After a fix use only the run for the actual head and base. Verify the required PHP 8.3/8.4 × MySQL 8.4/MariaDB 10.6 jobs, Chromium, preflight and CSV before merge. [Planner test](../tests/ci-plan.py), [package test](../tests/release-workflow.py). |
