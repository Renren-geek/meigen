<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>日常名言録</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Noto Serif JP', serif;
            /* グラデーション */
            background: radial-gradient(circle at center, #18181b 0%, #09090b 100%);
        }
        /* impact */
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            background: #f59e0b;
            cursor: pointer;
            border-radius: 50%;
            box-shadow: 0 0 15px rgba(245, 158, 11, 0.6);
            border: 2px solid #18181b;
        }
        /* 数値表示を光らせる */
        #impact-display {
            text-shadow: 0 0 10px rgba(245, 158, 11, 0.5);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 bg-zinc-950">

    <div class="w-full max-w-lg bg-zinc-900 p-8 md:p-12 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.8)] border border-zinc-800 relative">
        
        <div class="absolute left-0 top-0 h-full w-1.5 bg-amber-600 shadow-[0_0_15px_rgba(217,119,6,0.5)]"></div>

        <header class="text-center mb-12">
            <h2 class="text-3xl font-bold text-amber-500 tracking-[0.25em] border-b border-amber-900/50 inline-block pb-3 mb-2">
                名言を刻め
            </h2>
        </header>

        <form method="POST" action="insert.php" class="space-y-10">
            
            <div class="relative group">
                <label class="block text-xs font-bold text-zinc-400 mb-2 tracking-widest uppercase transition-colors group-focus-within:text-amber-500">
                    発言者
                </label>
                <input type="text" name="name" required 
                       class="w-full bg-transparent border-b border-zinc-700 py-2 px-1 text-zinc-100 focus:border-amber-500 outline-none transition-all duration-500 placeholder-zinc-700"
                       placeholder="発言者の名前は？">
            </div>

            <div class="relative group">
                <label class="block text-xs font-bold text-zinc-400 mb-2 tracking-widest uppercase transition-colors group-focus-within:text-amber-500">
                    聞いた場所
                </label>
                <select name="email" 
                        class="w-full bg-transparent border-b border-zinc-700 py-2 text-zinc-200 outline-none focus:border-amber-500 transition-all duration-500 cursor-pointer appearance-none">
                    <option class="bg-zinc-900 text-zinc-200" value="G's">G's</option>
                    <option class="bg-zinc-900 text-zinc-200" value="酒場">酒場</option>
                    <option class="bg-zinc-900 text-zinc-200" value="松屋">松屋</option>
                    <option class="bg-zinc-900 text-zinc-200" value="オフィス">オフィス</option>
                </select>
                <div class="absolute right-0 bottom-3 pointer-events-none text-zinc-500">▼</div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-4">
                    <label class="block text-xs font-bold text-zinc-400 tracking-widest uppercase">
                        衝撃度
                    </label>
                    <div class="flex items-baseline space-x-1">
                        <span id="impact-display" class="text-2xl font-bold text-amber-500">50</span>
                        <span class="text-[10px] text-zinc-500 uppercase">pts</span>
                    </div>
                </div>
                <input type="range" name="age" id="impact-slider" min="0" max="100" step="1" value="50"
                       class="w-full h-1.5 bg-zinc-800 rounded-lg appearance-none cursor-pointer outline-none transition-opacity hover:opacity-100">
                <div class="flex justify-between text-[10px] text-zinc-500 mt-2 tracking-widest font-bold">
                    <span>MILD</span>
                    <span>SHOCK</span>
                </div>
            </div>

            <div class="relative group">
                <label class="block text-xs font-bold text-zinc-400 mb-2 tracking-widest uppercase transition-colors group-focus-within:text-amber-500">
                    記すべき言葉
                </label>
                <textarea name="naiyou" rows="4" required 
                          class="w-full bg-zinc-950/50 border border-zinc-800 p-4 text-zinc-100 focus:border-amber-500/50 outline-none transition-all duration-500 leading-relaxed resize-none placeholder-zinc-700"
                          placeholder="その言葉の重みを綴れ"></textarea>
            </div>

            <button type="submit" 
                    class="w-full bg-amber-600 hover:bg-amber-500 text-zinc-950 py-5 font-bold tracking-[0.6em] transition-all duration-300 shadow-[0_10px_30px_rgba(217,119,6,0.3)] hover:shadow-[0_15px_40px_rgba(217,119,6,0.5)] active:scale-[0.98] uppercase text-sm">
                刻む
            </button>
        </form>

        <nav class="mt-12 text-center border-t border-zinc-800 pt-8">
            <a href="select.php" 
               class="group text-zinc-400 hover:text-amber-500 text-[11px] tracking-[0.4em] transition-all duration-500 flex items-center justify-center space-x-2">
                <span class="inline-block transform group-hover:-translate-x-1 transition-transform">←</span>
                <span class="uppercase font-bold">名言一覧を見る</span>
            </a>
        </nav>
    </div>

    <script>
        const slider = document.getElementById('impact-slider');
        const display = document.getElementById('impact-display');

        slider.addEventListener('input', (e) => {
            display.textContent = e.target.value;
        });
    </script>

</body>
</html>