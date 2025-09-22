<?php

// インクルード元のパス
$uri = $_SERVER["REQUEST_URI"];

if (str_contains($uri, "/index.php")) {
    $path = "./pages/recipe-list.php";
} elseif (str_contains($uri, "/pages/")) {
    $path = "./recipe-list.php";
} else {
    echo "インクルード元のパスかrecipe.phpのパスが正しくありません";
};

?>

<div id="go-recipe-list-btn">
    <a href=<?php echo $path ?>>レシピ一覧を見る</a>
</div>

<style>
    #go-recipe-list-btn {
        text-align: center;
        margin-bottom: 80px;
    }

    #go-recipe-list-btn a {
        padding: 20px 60px;
        border: solid 1px #000;
        color: #000;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 300;
    }
</style>
