<?php

declare(strict_types=1);

namespace HtmlCssToImage\Response;

/** Newly created recordings in variation order. @api */
final readonly class CreateRecordingBatchSuccessResponse
{
    public true $success;

    /** @param list<CreateRecordingSuccessResponse> $recordings */
    public function __construct(public array $recordings)
    {
        $this->success = true;
    }
}
