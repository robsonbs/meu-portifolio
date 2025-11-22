<?php
$projects = [
    [
        'title' => 'Projeto 1',
        'status' => 'Finalizado em 2024',
        'complete'=> true,
        'img' => '/img/project1.png',
        'technologies' => ['PHP', 'Javascript', 'HTML', 'CSS'],
        'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore quod aspernatur fugit aliquid autem cupiditate totam. Ducimus, iste pariatur? Quod nemo a blanditiis. Quibusdam blanditiis rerum provident similique odit tempore?'
    ],
    // Adicione mais projetos conforme necessário
];
?>

<section class="space-y-3 py-6" id="projetos">
    <h2 class="text-2xl font-bold">Meus Projetos</h2>
    <!-- Projeto -->
    <?php
    foreach ($projects as $projeto):
    ?>
        <div class="bg-slate-800 rounded-lg p-3 flex items-center">

            <div class="w-1/5 flex items-center justify-center">
                <img class="h-10" src="<?= $projeto['img'] ?>" alt="<?= $projeto['title'] ?> Logo">
            </div>

            <div class="w-4/5 space-y-3">

                <div class="flex gap-3 justify-between">


                    <h3 class="font-semibold text-xl"><?= $projeto['complete'] ? '✅' : '❌' ?> <?= $projeto['title'] ?> <span class="text-xs text-grey-400 opacity-50 italic">( <?= $projeto['status'] ?> )</span></h3>

                    <div>

                        <?php
                        $colors = ['fuchsia', 'lime', 'sky', 'rose', 'amber', 'teal', 'purple'];
                        foreach ($projeto['technologies'] as $position => $tech): ?>
                            <span class="bg-<?= $colors[$position] ?>-400 text-<?= $colors[$position] ?>-900 rounded-md px-2 py-1 font-semibold text-xs"><?= $tech ?></span>
                        <?php endforeach; ?>

                    </div>

                </div>

                <p class="leading-6"><?= $projeto['description'] ?></p>

            </div>
        </div>
    <?php endforeach; ?>
</section>