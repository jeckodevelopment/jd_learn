<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;

?>
<section id="jlms-admin-dashboard" class="jlms-admin-dashboard-grid"
    aria-label="<?= $this->escape(Text::_('COM_JLMS_DASHBOARD_TOOLS')) ?>">
    <?php foreach ($this->shortcutGroups as $groupKey => $shortcuts) : ?>
        <?php if (!$shortcuts) {
            continue;
        } ?>
        <?php $groupSlug = strtolower(substr($groupKey, strrpos($groupKey, '_') + 1)); ?>
        <section class="card jlms-dashboard-<?= $this->escape($groupSlug) ?>">
            <div class="card-header">
                <h2><?= $this->escape(Text::_($groupKey)) ?></h2>
            </div>
            <div class="card-body">
                <nav class="quick-icons px-3 pb-3" aria-label="<?= $this->escape(Text::_($groupKey)) ?>">
                    <ul class="nav flex-wrap">
                        <?php foreach ($shortcuts as $shortcut) :
                            $key = $shortcut['key'];
                            $id = strtolower(str_replace('COM_JLMS_', '', $key));
                            $icon = [
                                'id' => 'jlms-admin-shortcut-' . $id,
                                'link' => $shortcut['url'],
                                'image' => $shortcut['icon'],
                                'name' => $key,
                            ];
                            if (isset($shortcut['linkadd'])) {
                                $icon['linkadd'] = $shortcut['linkadd'];
                            }
                            $statusKey = match ($shortcut['status']) {
                                'success' => 'COM_JLMS_DASHBOARD_STATUS_SUCCESS',
                                'warning' => 'COM_JLMS_DASHBOARD_STATUS_WARNING',
                                'danger' => 'COM_JLMS_DASHBOARD_STATUS_DANGER',
                                default => null,
                            };
                            if ($statusKey !== null) {
                                $status = Text::_($statusKey);
                                $icon['class'] = $shortcut['status'];
                                $icon['title'] = Text::_($key) . ': ' . $status;
                                $icon['text'] = '<span class="visually-hidden">'
                                    . $this->escape($status) . '</span>';
                            }
                            echo LayoutHelper::render('joomla.quickicons.icon', $icon);
                        endforeach; ?>
                    </ul>
                </nav>
            </div>
        </section>
    <?php endforeach; ?>
</section>
