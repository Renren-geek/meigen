<?php
$id = $_GET["id"];
include("funcs.php");
$pdo = db_conn();
$stmt = $pdo->prepare("SELECT * FROM gs_an_table WHERE id=:id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute();
$v = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$v) exit("記憶が見つかりません");
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>日常名言録 - 更新</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Noto Serif JP', serif;
            background: radial-gradient(circle at center, #18181b 0%, #09090b 100%);
        }
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 16px; height: 16px;
            background: #f59e0b;
            cursor: pointer;
            border-radius: 50%;
            box-shadow: 0 0 10px #f59e0b;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 bg-zinc-950">

    <div class="w-full max-w-lg bg-zinc-900 p-8 md:p-12 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.8)] border border-zinc-800 relative">
        
        <div class="absolute left-0 top-0 h-full w-1.5 bg-amber-600 shadow-[0_0_15px_rgba(217,119,6,0.5)]"></div>

        <header class="text-center mb-12">
            <h2 class="text-3xl font-bold text-amber-500 tracking-[0.25em] border-b border-amber-900/50 inline-block pb-3 mb-2">
                名言の更新
            </h2>
            <p class="text-zinc-600 text-[10px] tracking-[0.4em] uppercase">Modify the Recorded Legacy</p>
        </header>

        <form method="POST" action="update.php" class="space-y-10">
            
            <div class="relative group">
                <label class="block text-[10px] font-bold text-zinc-500 mb-2 tracking-widest uppercase transition-colors group-focus-within:text-amber-500">
                    発言者
                </label>
                <input type="text" name="name" required value="<?=h($v['name'])?>"
                       class="w-full bg-transparent border-b border-zinc-800 py-2 px-1 text-zinc-200 focus:border-amber-500 outline-none transition-all duration-500">
            </div>

            <div class="relative group">
                <label class="block text-[10px] font-bold text-zinc-500 mb-2 tracking-widest uppercase transition-colors group-focus-within:text-amber-500">
                    聞いた場所
                </label>
                <select name="email" 
                        class="w-full bg-transparent border-b border-zinc-800 py-2 text-zinc-300 outline-none focus:border-amber-500 transition-all duration-500 cursor-pointer appearance-none">
                    <option class="bg-zinc-900" value="オフィス" <?= $v['email'] == 'オフィス' ? 'selected' : '' ?>>オフィス</option>
                    <option class="bg-zinc-900" value="酒場" <?= $v['email'] == '酒場' ? 'selected' : '' ?>>酒場</option>
                    <option class="bg-zinc-900" value="松屋" <?= $v['email'] == '松屋' ? 'selected' : '' ?>>松屋</option>
                    <option class="bg-zinc-900" value="原宿" <?= $v['email'] == '原宿' ? 'selected' : '' ?>>原宿</option>
                </select>
                <div class="absolute right-0 bottom-3 pointer-events-none text-zinc-700">▼</div>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-zinc-500 mb-4 tracking-widest uppercase">
                    衝撃度
                </label>
                <input type="range" name="age" min="0" max="100" step="1" value="<?=h($v['age'])?>"
                       class="w-full h-1 bg-zinc-800 rounded-lg appearance-none cursor-pointer outline-none">
                <div class="flex justify-between text-[8px] text-zinc-700 mt-2 tracking-tighter">
                    <span>MILD</span>
                    <span>SHOCK</span>
                </div>
            </div>

            <div class="relative group">
                <label class="block text-[10px] font-bold text-zinc-500 mb-2 tracking-widest uppercase transition-colors group-focus-within:text-amber-500">
                    記すべき言葉
                </label>
                <textarea name="naiyou" rows="4" required 
                          class="w-full bg-zinc-950/40 border border-zinc-800 p-4 text-zinc-200 focus:border-amber-500/50 outline-none transition-all duration-500 leading-relaxed resize-none"><?=h($v['naiyou'])?></textarea>
            </div>

            <input type="hidden" name="id" value="<?=h($v['id'])?>">

            <button type="submit" 
                    class="w-full bg-emerald-700 hover:bg-emerald-600 text-zinc-100 py-5 font-bold tracking-[0.6em] transition-all duration-300 shadow-[0_10px_30px_rgba(4,120,87,0.2)] hover:shadow-[0_15px_40px_rgba(4,120,87,0.3)] active:scale-[0.98] uppercase text-sm">
                名言を更新する
            </button>
        </form>

        <nav class="mt-12 text-center border-t border-zinc-800 pt-8">
            <a href="select.php" 
               class="group text-zinc-600 hover:text-amber-500 text-[10px] tracking-[0.4em] transition-all duration-500 flex items-center justify-center space-x-2">
                <span class="inline-block transform group-hover:-translate-x-1 transition-transform">←</span>
                <span class="uppercase">名言録に戻る</span>
            </a>
        </nav>
    </div>

</body>
</html>