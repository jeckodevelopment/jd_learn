<?php

declare(strict_types=1);

$root = realpath($argv[1] ?? '');
if (!$root || getenv('JLMS_TEST_DISPOSABLE') !== '1') {
    throw new \RuntimeException('Disposable Joomla site required');
}
$db = new \PDO(
    getenv('JLMS_TEST_DSN'),
    getenv('JLMS_TEST_USER'),
    getenv('JLMS_TEST_PASSWORD'),
    [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
);
$f = json_decode(file_get_contents(dirname($root) . '/dashboard-fixture.json'), true, 16, JSON_THROW_ON_ERROR);
$state = dirname($root) . '/dashboard-http-plugin.json';
$mode = $argv[2] ?? '';
if ($mode === 'enable') {
    file_put_contents($state, json_encode($db->query(("SELECT enabled,params FROM joomla_extensions WHERE "
                . "type='plugin' AND folder='system' AND element='languagefilter'"))
                    ->fetch(\PDO::FETCH_ASSOC), JSON_THROW_ON_ERROR));
    $db->exec(("UPDATE joomla_extensions SET "
                . "enabled=1,params=JSON_SET(COALESCE(NULLIF(params,''),'{}'),'$.detect_bro" .
                    "wser',0,'$.remove_default_prefix',0) WHERE type='plugin' AND folder='sys" .
                    "tem' AND element='languagefilter'"));
} elseif ($mode === 'disable') {
    $s = json_decode(file_get_contents($state), true, 16, JSON_THROW_ON_ERROR);
    $q = $db->prepare(("UPDATE joomla_extensions SET enabled=?,params=? WHERE type='plugin' AND folder='system' "
                . "AND element='languagefilter'"));
    $q->execute([$s['enabled'],$s['params']]);
    $q = $db->prepare("UPDATE joomla_users SET block=0 WHERE id=? AND username='cidashboard'");
    $q->execute([$f['owner']]);
    $q = $db->prepare('INSERT IGNORE INTO joomla_user_usergroup_map(user_id,group_id) VALUES(?,?)');
    $q->execute([$f['owner'],$f['group']]);
} elseif (in_array($mode, ['history_migrated', 'history_restore'], true)) {
    // Change only the disposable historical record's status, never its completion or dates.
    $q = $db->prepare('UPDATE joomla_jlms_enrollments SET status=? WHERE id=? AND user_id=?');
    $q->execute([$mode === 'history_migrated' ? 'migrated' : 'active', $f['completed'], $f['owner']]);
} elseif ($mode === 'communication_counts') {
    echo json_encode([
        'jobs' => (int) $db->query("SELECT COUNT(*) FROM joomla_jlms_jobs WHERE kind='course_communication'")
            ->fetchColumn(),
        'outbox' => (int) $db->query('SELECT COUNT(*) FROM joomla_jlms_mail_queue')->fetchColumn(),
    ], JSON_THROW_ON_ERROR);
} elseif (in_array($mode, ['enrollment_suspended', 'enrollment_reactivated'], true)) {
    // Change only the disposable second learner fixture; its identity and progress stay the same.
    $q = $db->prepare('UPDATE joomla_jlms_enrollments SET status=? WHERE id=? AND user_id=?');
    $q->execute([$mode === 'enrollment_suspended' ? 'suspended' : 'active', $f['other_enrollment'], $f['other']]);
} elseif (in_array($mode, ['pagecache_on', 'pagecache_off'], true)) {
    $state = dirname($root) . '/dashboard-http-pagecache.json';
    $where = " WHERE type='plugin' AND folder='system' AND element='cache'";
    if ($mode === 'pagecache_on') {
        $row = $db->query('SELECT enabled,params FROM joomla_extensions' . $where)->fetch(\PDO::FETCH_ASSOC);
        if (!$row) {
            throw new \RuntimeException('Native page cache plugin missing');
        }
        file_put_contents($state, json_encode($row, JSON_THROW_ON_ERROR));
        $db->exec("UPDATE joomla_extensions SET enabled=1,params='{}'" . $where);
    } else {
        $row = json_decode(file_get_contents($state), true, 16, JSON_THROW_ON_ERROR);
        $db->prepare('UPDATE joomla_extensions SET enabled=?,params=?' . $where)
            ->execute([$row['enabled'], $row['params']]);
        unlink($state);
    }
} elseif ($mode === 'preview_on') {
    // Opt in exactly one text lesson on the disposable fixture, then restore it.
    $q = $db->prepare(
        'SELECT v.id AS version_id,v.rules_json,l.id AS lesson_id,l.preview '
        . 'FROM joomla_jlms_courses c JOIN joomla_jlms_course_versions v ON v.id=c.current_version_id '
        . 'JOIN joomla_jlms_lessons l ON l.course_version_id=v.id '
        . "WHERE c.id=? AND l.kind='text' AND l.publish_up IS NULL AND l.publish_down IS NULL "
        . 'AND l.release_after_days IS NULL ORDER BY l.id LIMIT 1'
    );
    $q->execute([$f['course']]);
    $saved = $q->fetch(\PDO::FETCH_ASSOC);
    if (!$saved) {
        throw new \RuntimeException('Public preview fixture lesson missing');
    }
    file_put_contents(dirname($root) . '/dashboard-preview-original.json', json_encode($saved, JSON_THROW_ON_ERROR));
    $rules = json_decode($saved['rules_json'], true, 16, JSON_THROW_ON_ERROR);
    $rules['public_previews'] = true;
    $q = $db->prepare('UPDATE joomla_jlms_course_versions SET rules_json=? WHERE id=?');
    $q->execute([json_encode($rules, JSON_THROW_ON_ERROR), $saved['version_id']]);
    $q = $db->prepare('UPDATE joomla_jlms_lessons SET preview=1 WHERE id=?');
    $q->execute([$saved['lesson_id']]);
    echo json_encode(['lesson_id' => (int) $saved['lesson_id']], JSON_THROW_ON_ERROR);
} elseif ($mode === 'preview_off') {
    $saved = json_decode(
        file_get_contents(dirname($root) . '/dashboard-preview-original.json'),
        true,
        16,
        JSON_THROW_ON_ERROR
    );
    $q = $db->prepare('UPDATE joomla_jlms_course_versions SET rules_json=? WHERE id=?');
    $q->execute([$saved['rules_json'], $saved['version_id']]);
    $q = $db->prepare('UPDATE joomla_jlms_lessons SET preview=? WHERE id=?');
    $q->execute([$saved['preview'], $saved['lesson_id']]);
} elseif ($mode === 'route_catalog_only') {
    // Simulate a site exposing a single JD Learn catalog, without a personal menu.
    $q = $db->query("SELECT id,published FROM joomla_menu WHERE component_id="
        . "(SELECT extension_id FROM joomla_extensions WHERE type='component' AND element='com_jlms')");
    $saved = $q->fetchAll(\PDO::FETCH_ASSOC);
    file_put_contents(dirname($root) . '/dashboard-route-menus.json', json_encode($saved, JSON_THROW_ON_ERROR));
    $q = $db->prepare("UPDATE joomla_menu SET published=0 WHERE component_id="
        . "(SELECT extension_id FROM joomla_extensions WHERE type='component' AND element='com_jlms') AND id<>?");
    $q->execute([$f['learning_menus']['courses']]);
} elseif (in_array($mode, ['preferences_menu_enable', 'preferences_menu_disable'], true)) {
    $q = $db->prepare('UPDATE joomla_menu SET published=? WHERE id=?');
    foreach ($f['preference_menus'] as $id) {
        $q->execute([$mode === 'preferences_menu_enable' ? 1 : 0, $id]);
    }
} elseif ($mode === 'route_menus_restore') {
    $saved = json_decode(
        file_get_contents(dirname($root) . '/dashboard-route-menus.json'),
        true,
        16,
        JSON_THROW_ON_ERROR
    );
    $q = $db->prepare('UPDATE joomla_menu SET published=? WHERE id=?');
    foreach ($saved as $item) {
        $q->execute([$item['published'], $item['id']]);
    }
} elseif ($mode === 'navigation_on') {
    $menuId = (int)$f['menus']['en-GB'];
    $q = $db->prepare('SELECT params FROM joomla_menu WHERE id=?');
    $q->execute([$menuId]);
    $old = $q->fetchColumn();
    if ($old === false) {
        throw new \RuntimeException('FE-06 fixture menu missing');
    }
    file_put_contents(dirname($root) . '/dashboard-navigation-original.json', json_encode(['id'
        => $menuId,'params' => $old], JSON_THROW_ON_ERROR));
    $params = json_decode((string)$old, true) ?: [];
    $params['show_personal_navigation'] = 1;
    $q = $db->prepare('UPDATE joomla_menu SET params=? WHERE id=?');
    $q->execute([json_encode($params, JSON_THROW_ON_ERROR),$menuId]);
} elseif ($mode === 'navigation_off') {
    $saved = json_decode(
        file_get_contents(dirname($root) . '/dashboard-navigation-original.json'),
        true,
        8,
        JSON_THROW_ON_ERROR
    );
    $q = $db->prepare('UPDATE joomla_menu SET params=? WHERE id=?');
    $q->execute([$saved['params'],$saved['id']]);
} elseif ($mode === 'snapshot') {
    $q = $db->prepare(('SELECT id,revision,completed_total,started_at,completed_at,last_activity_at,last_lesson_id '
                . 'FROM joomla_jlms_enrollments WHERE user_id=? ORDER BY id'));
    $q->execute([$f['owner']]);
    $rows = $q->fetchAll(\PDO::FETCH_ASSOC);
    $q = $db->prepare(('SELECT COUNT(*) FROM joomla_jlms_attempts WHERE enrollment_id IN (SELECT id FROM '
                . 'joomla_jlms_enrollments WHERE user_id=?)'));
    $q->execute([$f['owner']]);
    echo json_encode(['enrollments' => $rows,'attempts' => (int)$q->fetchColumn()], JSON_THROW_ON_ERROR);
} elseif (in_array($mode, ['revoke','grant','block','unblock'], true)) {
    $q = $db->prepare("SELECT username FROM joomla_users WHERE id=?");
    $q->execute([$f['owner']]);
    if ($q->fetchColumn() !== 'cidashboard') {
        throw new \RuntimeException('Unexpected fixture user');
    }
    if ($mode === 'revoke') {
        $q = $db->prepare('DELETE FROM joomla_user_usergroup_map WHERE user_id=? AND group_id=?');
        $q->execute([$f['owner'],$f['group']]);
    } elseif ($mode === 'grant') {
        $q = $db->prepare('INSERT IGNORE INTO joomla_user_usergroup_map(user_id,group_id) VALUES(?,?)');
        $q->execute([$f['owner'],$f['group']]);
    } else {
        $q = $db->prepare('UPDATE joomla_users SET block=? WHERE id=?');
        $q->execute([$mode === 'block' ? 1 : 0,$f['owner']]);
    }
} elseif (in_array($mode, ['viewlevel_revoke','viewlevel_restore'], true)) {
    $levelId = (int) ($f['access_level_id'] ?? 0);
    if ($levelId < 1) {
        throw new \RuntimeException('Dashboard fixture viewing access level missing');
    }
    $q = $db->prepare('SELECT rules FROM joomla_viewlevels WHERE id=?');
    $q->execute([$levelId]);
    $rules = $q->fetchColumn();
    if ($rules === false) {
        throw new \RuntimeException('Dashboard fixture viewing access level not found');
    }
    $state = dirname($root) . '/dashboard-http-viewlevel-original.json';
    if ($mode === 'viewlevel_revoke') {
        $q = $db->prepare('SELECT 1 FROM joomla_user_usergroup_map WHERE user_id=? AND group_id=?');
        $q->execute([$f['owner'],$f['group']]);
        if (!$q->fetchColumn()) {
            throw new \RuntimeException('Viewing access test requires the owner to remain in its Joomla group');
        }
        file_put_contents($state, json_encode(['id' => $levelId,'rules' => $rules], JSON_THROW_ON_ERROR));
        $q = $db->prepare("UPDATE joomla_viewlevels SET rules='[]' WHERE id=?");
        $q->execute([$levelId]);
    } else {
        $saved = json_decode(file_get_contents($state), true, 8, JSON_THROW_ON_ERROR);
        if ((int) $saved['id'] !== $levelId) {
            throw new \RuntimeException('Dashboard fixture viewing access level changed unexpectedly');
        }
        $q = $db->prepare('UPDATE joomla_viewlevels SET rules=? WHERE id=?');
        $q->execute([$saved['rules'],$levelId]);
    }
} elseif (in_array($mode, ['promotional_end', 'learning_end', 'learning_restore', 'windows_restore'], true)) {
    $state = dirname($root) . '/dashboard-http-window-original.json';
    if ($mode === 'promotional_end') {
        $course = $db->prepare('SELECT publish_down FROM joomla_jlms_courses WHERE id=?');
        $course->execute([$f['course']]);
        $enrollment = $db->prepare('SELECT ends_at FROM joomla_jlms_enrollments WHERE id=? AND user_id=?');
        $enrollment->execute([$f['active'], $f['owner']]);
        $original = ['publish_down' => $course->fetchColumn(), 'ends_at' => $enrollment->fetchColumn()];
        if (in_array(false, $original, true)) {
            throw new \RuntimeException('Expected disposable dashboard window fixtures');
        }
        file_put_contents($state, json_encode($original, JSON_THROW_ON_ERROR));
        $q = $db->prepare('UPDATE joomla_jlms_courses SET publish_down=? WHERE id=?');
        $q->execute([gmdate('Y-m-d H:i:s', time() - 60), $f['course']]);
    } else {
        $original = json_decode(file_get_contents($state), true, 8, JSON_THROW_ON_ERROR);
        $q = $db->prepare('UPDATE joomla_jlms_enrollments SET ends_at=? WHERE id=? AND user_id=?');
        $q->execute([
            $mode === 'learning_end' ? gmdate('Y-m-d H:i:s', time() - 60) : $original['ends_at'],
            $f['active'],
            $f['owner'],
        ]);
        if ($mode === 'windows_restore') {
            $q = $db->prepare('UPDATE joomla_jlms_courses SET publish_down=? WHERE id=?');
            $q->execute([$original['publish_down'], $f['course']]);
            unlink($state);
        }
    }
} elseif (in_array($mode, ['course_off','course_on'], true)) {
    $q = $db->prepare('UPDATE joomla_jlms_courses SET state=? WHERE id=?');
    $q->execute([$mode === 'course_off' ? 0 : 1,$f['course']]);
} elseif (in_array($mode, ['language_missing','language_restore'], true)) {
    $q = $db->prepare('UPDATE joomla_jlms_courses SET language=? WHERE id=?');
    $q->execute([$mode === 'language_missing' ? 'zz-ZZ' : 'en-GB',$f['course']]);
} else {
    throw new \RuntimeException('Unknown fixture mode');
}
