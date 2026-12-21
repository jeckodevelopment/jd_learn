# JD Learn — installation and first start (DOC-01)

[Italiano](INSTALLATION.md)

Guide for Joomla administrators. The baseline is 1.0.0; until final approval, only development builds are available for testing on an isolated clone. This is not an acceptance report.

## 1. Requirements and preparation

- Joomla 6.x, PHP 8.3+ on 64-bit, MySQL 8.0.13+ or MariaDB 10.6+, InnoDB and utf8mb4. Use maintained security patches, HTTPS and Joomla-compatible hosting (Apache/LiteSpeed). Installer minimums do not certify every patch or hosting environment.
- Prepare a working Joomla site and database; sign in as an administrator authorized to install extensions. Check disk space, permissions, PHP upload/post and execution limits. For materials, MP4 and certificates, prepare private storage writable by PHP and not directly served by the web server.
- Email requires Joomla mail transport/SMTP and a working Scheduler; remote video requires provider accounts and permissions, HTTPS, CSP and appropriate consent policy. No separate installation of the four providers or real credentials is needed to test a text course.
- Before changing an existing site, create the recovery point in §5. Disable real mail and provider access on the clone.

## 2. Clean installation

1. Download the JD Learn package for the version being tested and SHA256SUMS.txt. For a GitHub Actions artifact, extract the wrapper and use the inner pkg_jlms-VERSION-dev.zip (or pkg_jlms-VERSION.zip for an approved stable release), containing pkg_jlms.xml at its root. Compare the inner ZIP's SHA-256 with the published checksum; stop if they differ.
2. In Joomla administration open System → Install → Extensions and upload the full ZIP. Do not install com_jlms alone or import SQL manually.
3. In System → Manage → Extensions, check the package, component, jlms library and four video plugins (YouTube, Vimeo, Cloudflare Stream, HTML5). Task, privacy, system, finder, user and actionlog plugins are included too. Check their actual versions and states; do not enable everything indiscriminately.
4. Open Components → JD Learn. Expect a dashboard accessible to the authorized role, no installation error, no sample courses or enrollments, and no preconfigured credentials. Offline help is available from the Help command on administrative screens.

## 3. First start and initial configuration

1. **Permissions and language:** use existing Joomla users, groups and access levels. In JD Learn Options grant only the permissions needed for administration, teaching and enrollment; enrollment must not automatically assign groups. Verify administrator and frontend languages. The teacher must be published and assigned to the course when required.
2. **Private files:** in Options configure material/video storage and limits consistent with PHP and hosting; prepare the ClamAV scanner if required by policy. Do not make files public to bypass a 503 error. Verify authorized upload/download with a harmless file and a different unauthorized user. PHP delivery of materials and local videos requires explicit configuration.
3. **Video providers:** for each required provider open the plugin in Joomla's manager, configure and enable it, then enable playback_enabled. On a clean installation playback is off; video_external_policy is blocked and video_delivery_mode is disabled. YouTube/Vimeo use allowed references and permitted embedding; Stream requires an account and a server-side JLMS_SECRET_ token reference, not the literal token; HTML5 requires private storage and a valid MP4. Select external policy embed or site_consent only after privacy/CMP and CSP checks; site_consent requires the documented bridge. Test diagnostics and player as an authorized learner; never bypass consent.
4. **Email and scheduled tasks:** configure and test Joomla mail transport with an authorized recipient; check mail templates and preferences/consent. In System → Scheduled Tasks, jlms.mail.dispatch is initially disabled at a five-minute interval (5 minutes); deliberately enable it only after verification. Quiz, material and certificate routines are available without precreated active instances; configure those needed and Joomla's runner. Inspect dashboard and queue status; a successful task does not prove SMTP delivery.
5. **Certificates and privacy:** certificate issuance is initially disabled; configure the template, PNG logo, protected storage and server-side keys where required, then verify issuance and download in a test course. Define site retention, privacy notices and consent; check Joomla Privacy and Action Log integrations with test accounts. Do not publish personal data or secrets in logs or screenshots.

## 4. First course and role verification

- Create a test learner with the correct access level and a published JD Learn category; create a draft course with appropriate title, category, access and language. Add a module and a text lesson with manual completion. Save, inspect the preview, complete the review and explicitly confirm version publication.
- In Joomla's menu manager create a JD Learn course catalogue menu item and a learner area menu item with appropriate access levels. Check the title and course link without relying on a particular template.
- From the classroom, **Log out** in the native **Login** module returns to the guest-visible course page, or to the home page if guests cannot open the course page. A configured **Logout Redirection Page** always takes precedence. Outside the classroom, including My courses, Joomla keeps its native behavior: configure a public destination to avoid returning to the restricted page. Direct classroom URLs remain protected.
- Perform authorized manual enrollment or use the configured enrollment flow; sign in as the learner, open the course, complete the lesson and verify that progress persists after signing in again. With a second, unenrolled account, verify that a restricted lesson cannot be accessed.
- Only then add quizzes, video providers and certificates, testing each separately. A newly published version does not rewrite existing enrollment history; use explicit migration where appropriate. If something fails, check dashboard, permissions, course state, configuration and redacted logs, not direct SQL edits.

## 5. Upgrade, backup and rollback

1. Before upgrading, read the candidate changelog and compatibility notes; check version and checksum. Put the site into maintenance mode and stop Scheduler and workers. Take a consistent backup of database, Joomla files, configuration, external private storage and required keys. Protect secrets separately and verify that the backup can be restored on the clone.
2. Install the complete new package through Joomla's manager or, only after authorized publication, use System → Update → Extensions with the HTTPS feed and checksum. Preserve overrides, plugin settings, mail templates and Scheduler configuration; upgrades must not reset them. Do not uninstall before upgrading.
3. Verify version, courses and published versions, enrollments, progress, quizzes, certificates, ACL, overrides, providers, queue and tasks before resuming service. A successful installation message alone is insufficient.
4. If the upgrade fails, retain redacted diagnostics and keep the site in maintenance mode. Restore the database, filesystem, configuration and storage from the same backup point together; do not perform a selective SQL downgrade. Check protected documents, access and queues, reconcile uncertain deliveries before restarting workers. Uninstallation preserves learning tables but is not a backup; reverting the feed does not restore upgraded sites. See the [recovery procedure](JOO_INSTALL_RECOVERY_PERFORMANCE.md) (Italian).

If the package preflight reports a missing Joomla category reference, it does not replace the category. On a test copy restored from a verified backup, explicitly repair the category assignments in the previously working version; retry the upgrade only after checking learning history and access.

## 6. DOC-01 evidence — acceptance to record

CI performs clean installation, safe defaults, upgrade with existing data/settings and restore in a disposable environment. On a test site repeat steps 1–5 using both IT/EN guides. Record Joomla/PHP/DB versions, commit, package SHA-256, date, role, steps, observed outcome and redacted references in the QA testbook. Manual acceptance status: **Not run**. Do not publish the stable release before IMP-10.
