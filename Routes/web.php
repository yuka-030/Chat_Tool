<?php

declare(strict_types=1);

/**
 * @var Core\Router $router
 */

// トップページ
$router->add('GET', '//', function () use ($controller, $params) {
    $controller->params = $params;
    $controller->index();
});

// /home/index
$router->add('GET', '/Home/index', function () use ($controller, $params) {
    $controller->params = $params;
    $controller->index();
});

// /home/create
$router->add('GET', '/Home/create', function () use ($controller, $params) {
    $controller->params = $params;
    $controller->create();
});

// /home/store(ユーザー登録フォームの送信先)
$router->add('POST', '/Home/store', function () use ($controller) {
    $controller->store();
});

// /user/list
$router->add('GET', '/User/list', function () use ($controller, $params) {
    $controller->params = $params;
    $controller->list();
});

// /users
$router->add('GET', '/Users/', function () use ($controller, $params) {

    $controller->params = $params;
    $controller->list();
});

$router->add('GET', '/User/list', function () use ($controller, $params) {

    $controller->params = $params;
    $controller->list();
});

// /user/detail
$router->add('GET', '/User/detail/{id}', function ($id) use ($controller) {
    $controller->detail($id);
});

// /posts
$router->add('GET', '/posts/', function () use ($controller, $params) {

    $controller->params = $params;
    $controller->list();
});

$router->add('GET', '/product/index', function () use ($controller, $params) {

    $controller->params = $params;
    $controller->index();
});

// チャットルーム一覧
$router->add('GET', '/Chat/index', function () use ($controller) {
    $controller->index();
});

// チャットルーム個別表示(room_idを引数で受け取る)
$router->add('GET', '/Chat/room/{room_id}', function ($room_id) use ($controller) {
    $controller->room($room_id);
});

// メッセージ投稿
$router->add('POST', '/Chat/post/{room_id}', function ($room_id) use ($controller) {
    $controller->post($room_id);
});

// ポーリング(新着メッセージ取得)
$router->add('GET', '/Chat/poll/{room_id}', function ($room_id) use ($controller) {
    $controller->poll($room_id);
});

// お気に入り追加・解除
$router->add('POST', '/Chat/favorite/{chat_id}', function ($chat_id) use ($controller) {
    $controller->toggleFavorite($chat_id);
});

// リアクション追加・解除(chat_idとstamp_idを "chat_id_stamp_id" の1パラメータにまとめて渡す)
$router->add('POST', '/Chat/reaction/{ids}', function ($ids) use ($controller) {
    $controller->toggleReaction($ids);
});

// お気に入り一覧
$router->add('GET', '/Chat/favorites', function () use ($controller) {
    $controller->favorites();
});

// ログインフォーム表示
$router->add('GET', '/User/login', function () use ($controller) {
    $controller->login();
});

// ログイン処理(フォーム送信先)
$router->add('POST', '/User/authenticate', function () use ($controller) {
    $controller->authenticate();
});

// ログアウト
$router->add('GET', '/User/logout', function () use ($controller) {
    $controller->logout();
});

// 自分のプロフィール編集画面
$router->add('GET', '/User/edit', function () use ($controller) {
    $controller->edit();
});

// プロフィール更新
$router->add('POST', '/User/update', function () use ($controller) {
    $controller->update();
});

// アカウント削除
$router->add('POST', '/User/delete', function () use ($controller) {
    $controller->delete();
});
