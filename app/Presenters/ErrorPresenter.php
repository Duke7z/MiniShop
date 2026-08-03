<?php

declare(strict_types=1);

namespace App\Presenters;

use Nette\Application\UI\Presenter;

class ErrorPresenter extends Presenter
{
    public function renderDefault(\Throwable $exception): void
    {
        $this->template->exception = $exception;

        $code = $exception->getCode();
        $this->setView(in_array($code, [403, 404, 500]) ? (string)$code : 'default');

        if ($this->isAjax()) {
            $this->sendPayload();
        }
    }
}
