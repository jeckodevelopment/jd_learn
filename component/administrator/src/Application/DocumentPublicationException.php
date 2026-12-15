<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

/** A document lesson is missing the ready private attachment needed for publication. */
final class DocumentPublicationException extends \DomainException
{
    public function __construct(public readonly string $lessonTitle)
    {
        parent::__construct('COM_JLMS_DOCUMENT_MATERIAL_REQUIRED');
    }
}
