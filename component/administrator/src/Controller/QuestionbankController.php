<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Log\Log;
use Jlms\Component\Jlms\Administrator\Application\CurriculumService;

final class QuestionbankController extends BaseController
{
    public function execute($task)
    {
        $this->app->setHeader('Cache-Control', 'private, no-store', true);
        if (!in_array(strtolower($task), ['save','checkout','checkin','duplicate','delete','trash','restore'], true)) {
            throw new \RuntimeException('JERROR_LAYOUT_PAGE_NOT_FOUND', 404);
        }
        return parent::execute($task);
    }
    private function perform(string $action): void
    {
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'), 403);
        }
        $formValidationMessage = null;
        try {
            $data = $this->input->post->get('jform', [], 'array');
            $model = $this->getModel('Question', 'Administrator', ['ignore_request' => true]);
            $service = $this->app->bootComponent('com_jlms')->getQuestionBankService();
            if ($action === 'save') {
                $form = $model->getForm();
                $data = $form->filter($data);
                if (!$form->validate($data)) {
                    $messages = [];
                    foreach ($form->getErrors() as $formError) {
                        if ($formError instanceof \Throwable && trim($formError->getMessage()) !== '') {
                            $messages[] = trim($formError->getMessage());
                        }
                    }
                    $formValidationMessage = Text::_('COM_JLMS_QUESTION_FORM_INVALID');
                    if ($messages) {
                        $formValidationMessage .= ' ' . implode(' ', array_unique($messages));
                    }
                    throw new \RuntimeException('COM_JLMS_QUESTION_FORM_INVALID', 422);
                }
                $actor = $this->app->getIdentity();
                try {
                    $id = $service->save($actor, $data);
                } catch (\RuntimeException $error) {
                    if ($error->getCode() === 409 && $error->getMessage() === 'COM_JLMS_REVISION_CONFLICT') {
                        $id = CurriculumService::id($data['id'] ?? 0, true);
                        if ($id > 0) {
                            $prompt = $data['prompt'] ?? '';
                            $this->app->setUserState('com_jlms.question.conflict_recovery', [
                                'user' => (int) $actor->id,
                                'id' => $id,
                                'prompt' => is_string($prompt) && strlen($prompt) <= 65536 ? $prompt : '',
                            ]);
                            $this->setRedirect(
                                Route::link(
                                    'administrator',
                                    'index.php?option=com_jlms&view=question&id=' . $id,
                                    false
                                ),
                                Text::_('COM_JLMS_QUESTION_REVISION_CONFLICT'),
                                'warning'
                            );
                            return;
                        }
                    }
                    if (
                        $error->getCode() !== 422
                        || !in_array($error->getMessage(), [
                            'COM_JLMS_QUESTION_INVALID_CORRECT', 'COM_JLMS_QUESTION_INVALID_OPTIONS',
                        ], true)
                    ) {
                        throw $error;
                    }
                    // Store only filtered form values, scoped to this actor and question revision.
                    $id = CurriculumService::id($data['id'] ?? 0, true);
                    $revision = CurriculumService::id($data['revision'] ?? 1);
                    unset($data['id'], $data['revision']);
                    $this->app->setUserState('com_jlms.question.correct_recovery', [
                        'user' => (int) $actor->id,
                        'id' => $id,
                        'revision' => $revision,
                        'data' => $data,
                    ]);
                    $target = 'index.php?option=com_jlms&view=question' . ($id ? '&id=' . $id : '');
                    $this->setRedirect(
                        Route::link('administrator', $target, false),
                        Text::_($error->getMessage()),
                        'error'
                    );
                    return;
                }
            } else {
                $id = CurriculumService::id($data['id'] ?? null);
                $service->lock($this->app->getIdentity(), $id, $action === 'checkin');
            }
            $this->setMessage(Text::_('COM_JLMS_QUESTION_SAVED'));
            $target = $action === 'save' ? 'index.php?option=com_jlms&view=questionbank'
                : 'index.php?option=com_jlms&view=question&id=' . $id;
            $this->setRedirect(Route::link('administrator', $target, false));
        } catch (\Throwable $error) {
            $key = $error->getMessage();
            $code = (int) $error->getCode();
            if ($formValidationMessage !== null && $code === 422) {
                throw new \RuntimeException($formValidationMessage, 422);
            }
            if ($error instanceof \InvalidArgumentException) {
                $key = 'COM_JLMS_INVALID_INPUT';
                $code = 400;
            }
            if (in_array($code, [400,401,403,404,409,422], true) && preg_match('/\ACOM_JLMS_[A-Z_]+\z/D', $key)) {
                throw new \RuntimeException(Text::_($key), $code);
            }
            Log::add('Question mutation failed; correlation=' . bin2hex(random_bytes(8)), Log::ERROR, 'com_jlms');
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
    }
    public function save(): void
    {
        $this->perform('save');
    }
    public function checkout(): void
    {
        $this->perform('checkout');
    }
    public function checkin(): void
    {
        $this->perform('checkin');
    }

    private function mutate(string $action): void
    {
        if (strtoupper($this->input->getMethod()) !== 'POST') {
            throw new \RuntimeException(Text::_('COM_JLMS_METHOD_NOT_ALLOWED'), 405);
        }
        if (!$this->checkToken('post', false)) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'), 403);
        }
        try {
            $id = CurriculumService::id($this->input->post->get('id', null, 'raw'));
            $service = $this->app->bootComponent('com_jlms')->getQuestionBankService();
            if ($action === 'duplicate') {
                $copy = $service->duplicate($this->app->getIdentity(), $id);
                $this->setMessage(Text::_('COM_JLMS_QUESTION_DUPLICATED'));
                $this->setRedirect(Route::link('administrator', 'index.php?option=com_jlms&view=question&id='
                    . $copy, false));
            } elseif ($action === 'trash' || $action === 'restore') {
                $service->trash($this->app->getIdentity(), $id, $action === 'restore');
                $this->setMessage(Text::_($action ===
                     'restore' ? 'COM_JLMS_QUESTION_RESTORED' : 'COM_JLMS_QUESTION_TRASHED'));
                $this->setRedirect(Route::link('administrator', ('index.php?option=com_jlms&view=' .
                    'questionbank&filter[published]=') . ($action === 'restore' ? '0' : '-2'), false));
            } else {
                $service->delete($this->app->getIdentity(), $id);
                $this->setMessage(Text::_('COM_JLMS_QUESTION_DELETED'));
                $this->setRedirect(Route::link('administrator', 'index.php?option=com_jlms&view=questionbank', false));
            }
        } catch (\Throwable $error) {
            $key = $error->getMessage();
            $code = (int)$error->getCode();
            if ($error instanceof \InvalidArgumentException) {
                $key = 'COM_JLMS_INVALID_INPUT';
                $code = 400;
            }
            if (in_array($code, [400,401,403,404,409,422], true) && preg_match('/\ACOM_JLMS_[A-Z_]+\z/D', $key)) {
                throw new \RuntimeException(Text::_($key), $code);
            }
            throw new \RuntimeException(Text::_('COM_JLMS_SAVE_FAILED'), 500);
        }
    }
    public function duplicate(): void
    {
        $this->mutate('duplicate');
    }
    public function delete(): void
    {
        $this->mutate('delete');
    }
    public function trash(): void
    {
        $this->mutate('trash');
    }
    public function restore(): void
    {
        $this->mutate('restore');
    }
}
