<?php

declare(strict_types=1);

namespace App\Presenters;

use Nette\Application\UI\Presenter;
use Nette\Application\UI\Form;
use Nette\Security\AuthenticationException;
use Nette\Security\User;

final class SignPresenter extends Presenter
{
    public function __construct(
        private User $user,
    ) {
        parent::__construct();
    }

    public function actionIn(): void
    {
        if ($this->user->isLoggedIn()) {
            $this->redirect('Admin:default');
        }
    }

    public function actionOut(): void
    {
        $this->user->logout();
        $this->flashMessage('You have been signed out', 'success');
        $this->redirect('Homepage:');
    }

    protected function createComponentSignInForm(): Form
    {
        $form = new Form();

        $form->addText('username', 'Username:')
            ->setRequired('Please enter your username')
            ->setHtmlAttribute('class', 'form-control')
            ->setHtmlAttribute('placeholder', 'admin');

        $form->addPassword('password', 'Password:')
            ->setRequired('Please enter your password')
            ->setHtmlAttribute('class', 'form-control')
            ->setHtmlAttribute('placeholder', 'Password');

        $form->addCheckbox('remember', 'Keep me signed in')
            ->setHtmlAttribute('class', 'form-check-input');

        $form->addSubmit('submit', 'Sign In')
            ->setHtmlAttribute('class', 'btn btn-primary w-100');

        $form->onSuccess[] = [$this, 'signInFormSucceeded'];

        return $form;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function signInFormSucceeded(Form $form, array $data): void
    {
        try {
            $this->user->setExpiration($data['remember'] ? '14 days' : '20 minutes');
            $this->user->login($data['username'], $data['password']);

            $this->flashMessage('Welcome to admin panel', 'success');
            $this->redirect('Admin:default');
        } catch (AuthenticationException $e) {
            $form->addError('Invalid username or password');
        }
    }
}
