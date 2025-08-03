<?php

declare(strict_types=1);

class Post
{
    private const DSN = 'mysql:host=engineer-internship-training-mysql-1;dbname=mydatabase;';
    private const DB_USER = 'myuser';
    private const DB_PASS = 'mypassword';

    /**
     * DBに投稿データを保存する
     *
     * @param string $name 投稿者名
     * @param string $message 日報内容
     */
    public function save(string $name, string $message): void
    {
        $pdo = $this->dbConnect();
        $query = "INSERT INTO posts(`name`, `message`) VALUE('$name', '$message')";
        $pdo->query($query);
    }

    /**
     * 投稿データを更新する
     * 
     * @param int $id ID
     * @param string $name 投稿者名
     * @param string $message 日報内容
     */
    public function update(int $id, string $name, string $message): void
    {
        $pdo = $this->dbConnect();
        $query = "UPDATE posts SET `name` = '$name', `message` = '$message' WHERE `id` = $id";
        $pdo->query($query);
    }

    /**
     * 投稿データを削除する
     *
     * @param int $id ID
     */
    public function delete(int $id): void
    {
        $pdo = $this->dbConnect();
        $query = "DELETE FROM posts where id = $id";
        $pdo->query($query);
    }

    /**
     * DBにあるデータを取得する
     *
     * @return array{name: string, message: string} 取得したデータ
     */
    public function fetch(): array
    {
        // $pdo = $this->dbConnect();
        // $sql = "SELECT `id`, `name`, `message` 
        //     FROM posts 
        //     ORDER BY `id` DESC";
        // $statement = $pdo->query($sql);
        // return $statement->fetchAll(PDO::FETCH_ASSOC);

        // にゃーんの方法1
        // SQLで取得する際に付与する
        // concatする場合、カラム名が変わるためmessageに付け直す必要がある
        // 元のmessageカラムとsuffixをつけたカラムを別にして、html側でsuffixがついたカラムを表示する方法もある
        // $pdo = $this->dbConnect();
        // $suffix = 'にゃーん';
        // $sql = "SELECT `id`, `name`, concat(`message`, '$suffix') as message
        //     FROM posts
        //     ORDER BY `id` DESC";
        // $statement = $pdo->query($sql);
        // return $statement->fetchAll(PDO::FETCH_ASSOC);

        // にゃーんの方法2
        // 配列に付与する方法
        // 投稿数が増えると時間が配列を回す分時間がかかるため微妙
        // $pdo = $this->dbConnect();
        // $sql = "SELECT `id`, `name`, `message`
        //     FROM posts 
        //     ORDER BY `id` DESC";
        // $statement = $pdo->query($sql);
        // $posts = $statement->fetchAll(PDO::FETCH_ASSOC);
        // return $this->addSuffix($posts, 'にゃーん');

        // 情報の鮮度の方法1
        // 投稿時間でソート後に、IDでソート
        // 基本的にIDでソートすれば投稿順になるが、投稿時間でソートをしていることを明確にするため、created_atでソートする
        // 複数ユーザが同時に投稿した際に、投稿時間が同じになる可能性を考慮し、idでのソートを入れる
        // $pdo = $this->dbConnect();
        // $sql = "SELECT `id`, `name`, `message`
        //     FROM posts 
        //     ORDER BY `created_at` DESC, `id` DESC";
        // $statement = $pdo->query($sql);
        // return $statement->fetchAll(PDO::FETCH_ASSOC);

        // 情報の鮮度の方法2
        // 画面に投稿時間を表示するために、created_atカラムも取得する
        // 投稿時間が画面に表示されることで、ユーザがより分かりやすくなる
        $pdo = $this->dbConnect();
        $sql = "SELECT `id`, `name`, `message`, `created_at`, `favorite`
            FROM posts 
            ORDER BY `created_at` DESC, `id` DESC";
        $statement = $pdo->query($sql);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 投稿のいいね数を取得する
     *
     * @param int $id 投稿ID
     * @return int いいね数
     */
    public function getFavoriteCount(int $id): int
    {
        $pdo = $this->dbConnect();
        $query = "SELECT `favorite` FROM posts WHERE `id` = $id";
        $statement = $pdo->query($query);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        return (int)($result['favorite'] ?? 0);
    }

    /**
     * 投稿のいいね数を更新する
     *
     * @param int $id 投稿ID
     * @param int $favorite いいね数
     */
    public function updateFavorite(int $id, int $favorite): void
    {
        $pdo = $this->dbConnect();
        $query = "UPDATE posts SET `favorite` = $favorite WHERE `id` = $id";
        $pdo->query($query);
    }

    /**
     * DBに接続したPDOを返却する
     *
     * @return PDO
     */
    private function dbConnect(): PDO
    {
        $pdo = new PDO(self::DSN, self::DB_USER, self::DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        return $pdo;
    }

    /**
     * 投稿内容の末尾に特定の文字列を付与する
     * 
     * @param array $post 投稿内容配列
     * @param string $suffix 投稿内容のメッセージの末尾に付与する文字列
     * 
     * @return array 投稿メッセージの末尾に文字列を付与した投稿内容配列
     */
    private function addSuffix(array $posts, string $suffix): array
    {
        $result = [];
        foreach($posts as $key => $value) {
            $value['message'] = $value['message'] . $suffix;
            $result[$key] = $value;
        }

        return $result;
    }
}
