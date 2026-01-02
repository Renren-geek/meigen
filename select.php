<?php
include("funcs.php");
$pdo = db_conn();
$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search != '') {
    $sql = "SELECT * FROM gs_an_table WHERE name LIKE :search OR naiyou LIKE :search ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':search', '%'.$search.'%', PDO::PARAM_STR);
} else {
    $sql = "SELECT * FROM gs_an_table ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
}
$status = $stmt->execute();
if($status==false) sql_error($stmt);
$values = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>日常名言録</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Noto Serif JP', serif;
            background-color: #09090b; /* zinc-950 */
            background-image: radial-gradient(circle at top, #18181b 0%, #09090b 100%);
        }
        /* 衝撃度が高いほど文字を光らせるアニメーション */
        .glow-text {
            text-shadow: 0 0 15px rgba(245, 158, 11, 0.3);
        }
    </style>
</head>
<body class="text-zinc-300 antialiased min-h-screen">

<header class="bg-zinc-900/80 backdrop-blur-md border-b border-zinc-800 py-6 sticky top-0 z-50 shadow-2xl">
    <div class="container mx-auto px-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold tracking-[0.3em] text-amber-500">日常名言録</h1>
        <a href="index.php" class="text-xs tracking-widest border border-amber-600/50 px-6 py-2 text-amber-500 hover:bg-amber-600 hover:text-zinc-950 transition-all duration-300">
            ＋ 名言を記録する
        </a>
    </div>
</header>

<main class="container mx-auto px-4 py-16 max-w-4xl">
    <div class="mb-20 text-center">
        <form action="select.php" method="GET" class="relative inline-block w-full max-w-lg">
            <input type="text" name="search" placeholder="名言を検索する..." value="<?=h($search)?>" 
                   class="w-full bg-transparent border-b border-zinc-700 py-3 px-4 focus:border-amber-500 outline-none text-xl italic tracking-wider transition-all">
            <button type="submit" class="absolute right-4 top-3 text-zinc-500 hover:text-amber-500 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </form>
    </div>

    <div class="space-y-24">
        <?php foreach($values as $v): 
            $impactSize = 1.5 + ($v["age"] / 80); // 衝撃度でサイズ可変
            $opacity = 0.5 + ($v["age"] / 200);   // 衝撃度で色の濃さを変える
        ?>
        <article class="relative group">
            <div class="absolute -left-8 top-0 h-full w-[2px] bg-zinc-800 group-hover:bg-amber-600 transition-colors duration-500"></div>
            
            <div class="pl-8">
                <header class="mb-4 flex items-center space-x-4">
                    <span class="text-[10px] tracking-[0.2em] text-amber-600 uppercase font-bold border border-amber-900/50 px-2 py-0.5">
                        <?=h($v["email"])?>
                    </span>
                    <span class="h-[1px] flex-grow bg-zinc-800"></span>
                    <span class="text-[10px] text-zinc-600 tracking-widest uppercase">Impact: <?=h($v["age"])?>%</span>
                </header>
                
                <div class="mb-8 leading-relaxed text-left transition-all duration-700 group-hover:translate-x-2" 
                     style="font-size: <?=$impactSize?>rem; color: rgba(212, 212, 216, <?=$opacity?>);">
                    <p class="font-bold glow-text leading-snug">
                        <span class="text-amber-900 text-3xl mr-2 font-serif">“</span>
                        <?=h($v["naiyou"])?>
                        <span class="text-amber-900 text-3xl ml-1 font-serif">”</span>
                    </p>
                </div>

                <footer class="flex justify-between items-end border-b border-zinc-900 pb-8">
                    <div class="flex space-x-6">
                        <a href="detail.php?id=<?=h($v["id"])?>" class="text-[10px] tracking-widest text-zinc-600 hover:text-amber-500 transition-colors uppercase underline underline-offset-8">加筆 / Edit</a>
                        <a href="delete.php?id=<?=h($v["id"])?>" onclick="return confirm('本当に抹消しますか？')" class="text-[10px] tracking-widest text-zinc-600 hover:text-red-900 transition-colors uppercase">忘却 / Erase</a>
                    </div>
                    <span class="text-xl italic text-zinc-400 font-light">— <?=h($v["name"])?></span>
                </footer>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</main>

<footer class="py-20 text-center">
    <p class="text-zinc-700 text-[10px] tracking-[0.5em] uppercase">れんれん</p>
</footer>

</body>
</html>