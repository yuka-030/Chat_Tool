<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Models\Room;
use App\Models\Chat;
use App\Models\User;
use App\Models\Favorite;
use App\Models\Stamp;
use App\Models\Reaction;

class ChatController extends Controller
{
    /**
     * チャットルームの一覧画面を表示する
     */
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/User/login');
            return;
        }

        $roomModel = new Room();
        $rooms = $roomModel->getAllRooms();

        $this->view('Chat/rooms', compact('rooms'));
    }

    /**
     * 特定のチャットルーム(タイムライン)画面を表示する
     * ?keyword=... または ?date=... が付いていれば、その条件で絞り込んだメッセージを表示する
     */
    public function room($room_id)
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/User/login');
            return;
        }

        $room_id = (int)$room_id;
        $userId = (int)$_SESSION['user_id'];

        $roomModel = new Room();
        $chatModel = new Chat();
        $userModel = new User();
        $favoriteModel = new Favorite();
        $stampModel = new Stamp();
        $reactionModel = new Reaction();

        $room = $roomModel->getRoomById($room_id);
        if (!$room) {
            $this->redirect('/Chat/index');
            return;
        }

        $keyword = trim((string)($_GET['keyword'] ?? ''));
        $date = trim((string)($_GET['date'] ?? ''));

        if ($keyword !== '') {
            $messages = $chatModel->searchByKeyword($room_id, $keyword);
        } elseif ($date !== '') {
            $messages = $chatModel->searchByDate($room_id, $date);
        } else {
            $messages = $chatModel->getMessagesByRoomId($room_id);
        }

        $currentUser = $userModel->findById($userId);
        $csrfToken = $this->csrfToken();

        $rooms = $roomModel->getAllRooms();
        $favoriteChatIds = $favoriteModel->getFavoriteChatIds($userId);
        $stamps = $stampModel->getAll();

        $chatIds = array_column($messages, 'id');
        $reactions = $reactionModel->getReactionsForChats($chatIds, $userId);

        $this->view('Chat/room', compact(
            'room',
            'messages',
            'currentUser',
            'csrfToken',
            'rooms',
            'favoriteChatIds',
            'stamps',
            'reactions',
            'keyword',
            'date'
        ));
    }

    /**
     * チャットメッセージ(テキストまたはスタンプ)をデータベースに保存する
     */
    public function post($room_id)
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/User/login');
            return;
        }

        $this->verifyCsrfToken();

        $room_id = (int)$room_id;
        $chat_text = trim((string)($_POST['chat'] ?? ''));
        $chat_text = mb_substr($chat_text, 0, 1000);

        $stampId = $_POST['stamp_id'] ?? null;
        $stampId = ($stampId !== null && $stampId !== '') ? (int)$stampId : null;

        $chatModel = new Chat();

        if ($stampId !== null) {
            $chatModel->createMessage($room_id, (int)$_SESSION['user_id'], '', $stampId);
        } elseif ($chat_text !== '') {
            $chatModel->createMessage($room_id, (int)$_SESSION['user_id'], $chat_text);
        }

        $this->redirect("/Chat/room/{$room_id}");
    }

    /**
     * ポーリングで新着メッセージだけをJSONで返す
     */
    public function poll($room_id)
    {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        $room_id = (int)$room_id;
        $lastId = (int)($_GET['last_id'] ?? 0);

        $chatModel = new Chat();
        $messages = $chatModel->getMessagesAfter($room_id, $lastId);

        $escaped = array_map(static function ($m) {
            return [
                'id'          => $m['id'],
                'user_id'     => $m['user_id'],
                'user_name'   => htmlspecialchars((string)$m['user_name'], ENT_QUOTES, 'UTF-8'),
                'user_icon'   => htmlspecialchars((string)($m['user_icon'] ?? 'default.png'), ENT_QUOTES, 'UTF-8'),
                'chat'        => nl2br(htmlspecialchars((string)$m['chat'], ENT_QUOTES, 'UTF-8')),
                'stamp_image' => $m['stamp_image'] ? htmlspecialchars((string)$m['stamp_image'], ENT_QUOTES, 'UTF-8') : null,
                'created_at'  => $m['created_at'],
            ];
        }, $messages);

        echo json_encode($escaped, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * お気に入りの追加・解除を切り替える
     */
    public function toggleFavorite($chat_id)
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/User/login');
            return;
        }

        $this->verifyCsrfToken();

        $chat_id = (int)$chat_id;
        $chatModel = new Chat();
        $favoriteModel = new Favorite();

        $roomId = $chatModel->getRoomIdByChatId($chat_id);
        if ($roomId === null) {
            $this->redirect('/Chat/index');
            return;
        }

        $favoriteModel->toggle((int)$_SESSION['user_id'], $chat_id);

        $this->redirect("/Chat/room/{$roomId}");
    }

    /**
     * 他人のメッセージへのスタンプリアクションを切り替える
     * $ids は "chat_id_stamp_id" の形式(例: "6_2")で渡ってくる、引数は1つだけ
     */
    public function toggleReaction($ids)
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/User/login');
            return;
        }

        $this->verifyCsrfToken();

        $parts = explode('_', (string)$ids);
        if (count($parts) !== 2) {
            $this->redirect('/Chat/index');
            return;
        }

        $chat_id = (int)$parts[0];
        $stamp_id = (int)$parts[1];

        $chatModel = new Chat();
        $reactionModel = new Reaction();

        $roomId = $chatModel->getRoomIdByChatId($chat_id);
        if ($roomId === null) {
            $this->redirect('/Chat/index');
            return;
        }

        $reactionModel->toggle($chat_id, (int)$_SESSION['user_id'], $stamp_id);

        $this->redirect("/Chat/room/{$roomId}");
    }

    /**
     * お気に入り一覧ページ
     */
    public function favorites()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/User/login');
            return;
        }

        $roomModel = new Room();
        $favoriteModel = new Favorite();

        $rooms = $roomModel->getAllRooms();
        $favoriteMessages = $favoriteModel->getFavoritesByUser((int)$_SESSION['user_id']);

        $this->view('Chat/favorites', compact('rooms', 'favoriteMessages'));
    }
}
