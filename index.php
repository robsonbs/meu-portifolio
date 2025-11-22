<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfólio</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-slate-900 text-gray-200">
    <header class="mx-auto max-w-screen-lg px-3 py-6 flex items-center justify-between">
        <div class="font-bold text-xl text-cyan-600">👨🏾‍🚀 Meu Portfólio... </div>
        <div>
            <ul class="flex gap-x-3 font-medium">
                <li><a href="#projetos" class="hover:underline">Projetos</a></li>
                <li><a href="" class="hover:underline">Github</a></li>
                <li><a href="" class="hover:underline">LinkedIn</a></li>
                <li><a href="" class="hover:underline">Twitter</a></li>
            </ul>
        </div>
    </header>
    <main class="mx-auto max-w-screen-lg min-h-20 px-3 py-6">
        <section class="flex gap-x-3">
            <div class="w-2/3">
                <h1 class="text-3xl font-bold">Oi, meu nome é Robson!</h1>
                <p class="text-xl leading-6 mt-6">Falando um pouco sobre mim, sou um desenvolvedor apaixonado por tecnologia e inovação. Especializado em PHP e desenvolvimento web mas, também tenho interesse em outras linguagens como JavaScript, Python e Java.</p>
                <ul class="flex gap-x-3 mt-3">
                    <li><a href="" target="_blank"><img class="h-8 hover:animate-bounce" src="/img/twitter.png" alt="Twitter Logo"></a></li>
                    <li><a href="" target="_blank"><img class="h-8 hover:animate-bounce" src="/img/facebook.png" alt="Facebook Logo"></a></li>
                    <li><a href="" target="_blank"><img class="h-8 hover:animate-bounce" src="/img/linkedin.png" alt="LinkedIn Logo"></a></li>
                    <li><a href="" target="_blank"><img class="h-8 hover:animate-bounce" src="/img/youtube.png" alt="YouTube Logo"></a></li>
                </ul>
            </div>
            <div class="w-1/3 flex items-center justify-center">
                <img class="h-60 -mt-6 hover:animate-pulse" src="/img/avatar.webp" alt="Foto Robson Souza">
            </div>
        </section>
        <section class="space-y-3 py-6">
            <h2 class="text-2xl font-bold">Meus Projetos</h2>
            <!-- Projeto -->
            <div class="bg-slate-800 rounded-lg p-3 flex items-center">

                <div class="w-1/5">Foto do projeto</div>

                <div class="w-4/5 space-y-3">

                    <div class="flex gap-3 justify-between">


                        <h3 class="font-semibold text-xl">✅ Projeto 1 <span class="text-xs text-grey-400 opacity-50 italic">( Finalizado em 2024 )</span></h3>

                        <div>

                            <span class="bg-fuchsia-400 text-fuchsia-900 rounded-md px-2 py-1 font-semibold text-xs">PHP</span>
                            <span class="bg-lime-400 text-lime-900 rounded-md px-2 py-1 font-semibold text-xs">Javascript</span>
                            <span class="bg-sky-400 text-sky-900 rounded-md px-2 py-1 font-semibold text-xs">HTML</span>
                            <span class="bg-rose-400 text-rose-900 rounded-md px-2 py-1 font-semibold text-xs">CSS</span>

                        </div>

                    </div>

                    <p class="leading-6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore quod aspernatur fugit aliquid autem cupiditate totam. Ducimus, iste pariatur? Quod nemo a blanditiis. Quibusdam blanditiis rerum provident similique odit tempore?</p>



                </div>

            </div>
        </section>
    </main>
    <footer class="mx-auto max-w-screen-lg min-h-20">

        <div class="border-t border-gray-600 pt-6 px-3 text-gray-400 text-sm">

            © Copyright 2024. Construído 🤍 por mim mesmo :) .

        </div>

    </footer>
</body>

</html>