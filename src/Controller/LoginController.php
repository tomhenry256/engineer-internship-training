<?php

declare(strict_types=1);

require_once '/var/www/src/Controller/AppController.php';

class LoginController extends AppController
{
    /**
     * LoginController constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * ログイン画面を表示
     *
     * @return void
     */
    public function index(): void
    {
        $this->show('Login/index.php');
    }

    /**
     * ログインする
     *
     * @return void
     */
    public function sign_in(): void
    {

        $name = $this->request->getData('name');
        $_SESSION['name'] = $name;

        header('Location: /');
    }

    /**
     * ログアウトする
     *
     * @return void
     */
    public function sign_out(): void
    {
        session_destroy();

        header('Location: /Login/index');
    }
}
