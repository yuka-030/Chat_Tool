<?php

declare(strict_types=1);

namespace Core;

use App\Models\Room;

class Controller
{
    protected View $view;

    public array $params = [];

    // フラッシュメッセージを一時的にためておく配列
    protected array $flashData = [];

    // プロジェクトのベースパス(環境が変わったらここだけ直せばいい)
    protected string $basePath = '/chatTool/Public';

    public function __construct()
    {
        $this->view = new View();
    }

    /**
     * 既存のrenderを、戻り値やレイアウト対応ができるように調整
     */
    protected function render(string $view, array $data = []): void
    {
        $this->view->render($view, $this->withSharedData($data));
    }

    /**
     * view('パス', compact(...)) で呼び出せるようにする
     */
    protected function view(string $view, array $data = []): self
    {
        // データをViewクラスにセットしてレンダリング
        $this->view->render($view, $this->withSharedData($data));
        return $this;
    }

    /**
     * 全ページ共通でビューに渡したいデータを追加する
     * サイドバーのルーム一覧は、どのページでも表示したいのでここでまとめて渡す
     * (コントローラ側で明示的に渡している場合はそちらを優先)
     */
    private function withSharedData(array $data): array
    {
        if (isset($_SESSION['user_id']) && !isset($data['rooms'])) {
            $roomModel = new Room();
            $data['rooms'] = $roomModel->getAllRooms();
        }

        return $data;
    }

    /**
     * リダイレクト処理
     * ためておいたフラッシュメッセージをセッションに反映してから遷移する
     * $url は "/User/login" のようにベースパスを含まない形で渡す
     */
    protected function redirect(string $url): void
    {
        if (!empty($this->flashData) && session_status() === PHP_SESSION_ACTIVE) {
            foreach ($this->flashData as $key => $value) {
                $_SESSION['flash'][$key] = $value;
            }
        }

        header("Location: {$this->basePath}{$url}");
        exit;
    }

    /**
     * with メソッド
     * redirect() が呼ばれるまでフラッシュメッセージをためておく
     */
    public function with(string $key, mixed $value): self
    {
        $this->flashData[$key] = $value;
        return $this;
    }

    /**
     * CSRFトークンを取得する(無ければ新規生成してセッションに保存)
     * フォーム側で <?php echo $this->csrfToken(); ?> のように呼び出して使う
     */
    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            // 32バイトのランダム値を16進文字列にして保存(推測されにくい値)
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * POSTで送られてきたCSRFトークンを検証する
     * 不一致・未送信なら403を返して処理を止める
     */
    protected function verifyCsrfToken(): void
    {
        $sent = (string)($_POST['csrf_token'] ?? '');
        $stored = (string)($_SESSION['csrf_token'] ?? '');

        // hash_equals はタイミング攻撃を防ぐための比較関数
        if ($stored === '' || !hash_equals($stored, $sent)) {
            http_response_code(403);
            exit('不正なリクエストです。ページを開き直してもう一度お試しください。');
        }
    }
}
