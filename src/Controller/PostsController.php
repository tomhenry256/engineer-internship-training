<?php

declare(strict_types=1);

require_once '/var/www/src/Controller/AppController.php';
require_once '/var/www/src/Model/Favorite.php';
require_once '/var/www/src/Model/Post.php';

class PostsController extends AppController
{
    /**
     * 投稿一覧画面を表示
     *
     * $postsは以下のような構造をした連想配列の配列
     * [
     *    ['id' => 1, 'name' => '佐藤', 'message' => 'こんにちは'],
     *    ['id' => 2, 'name' => '田中', 'message' => 'こんばんは'],
     *    ...以下繰り返し
     * ]
     */
    public function index(): void
    {

        if(!$this->isLogined()) {
            header('Location: /Login/index');
        }

        $pageName = 'インターンSNS(ブラウザの名前変わるよ)';
        $this->assign('pageName', $pageName);

        $post = new Post();
        $posts = $post->fetch();
        $this->assign('posts', $posts);
        $this->assign('username', $_SESSION['name']);

        $this->show('Posts/index.php');

        return;
    }

    /**
     * 投稿を作成しDBに保存(ajax)
     *
     * @return void
     */
    public function create(): void
    {
        $name = $this->request->getData('name');
        $message = $this->request->getData('message');

        $post = new Post();
        $post->save($name, $message);
        echo '投稿に成功しました。';
    }

    /**
     * 投稿を編集する(ajax)
     *
     * @return void
     */
    public function edit(): void
    {
        $name = $this->request->getData('name');
        $message = $this->request->getData('message');
        $id = (int)$this->request->getData('id');

        $post = new Post();
        $post->update($id, $name, $message);
        echo '更新に成功しました。';
    }

    /**
     * 投稿を削除する
     *
     * @return void
     */
    public function delete(): void
    {
        $id = (int)$this->request->getData('id');

        $post = new Post();
        $post->delete($id);
        echo '削除に成功しました。';
    }

    /**
     * 投稿をいいねする
     *
     * @return void
     */
    public function favorite(): void
    {
        $id = (int)$this->request->getData('id');

        $post = new Post();
        $current_favorite = $post->getFavoriteCount($id);
        $new_favorite = $current_favorite + 1;
        $post->updateFavorite($id, $new_favorite);
        
        echo json_encode(['favorite' => $new_favorite]);
    }

    private function isLogined(): bool
    {
        return isset($_SESSION['name']);
    }
}
