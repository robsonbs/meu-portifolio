<?php
$items = [
    ['name' => 'Projetos', 'link' => '#projetos'],
    ['name' => 'Github', 'link' => ''],
    ['name' => 'LinkedIn', 'link' => ''],
    ['name' => 'Twitter', 'link' => ''],
];
?>

<header class="mx-auto max-w-screen-lg px-3 py-6 flex items-center justify-between">
    <div class="font-bold text-xl text-cyan-600">👨🏾‍🚀 Meu Portfólio... </div>
    <div>
        <ul class="flex gap-x-3 font-medium">
            <?php foreach ($items as $item): ?>
                <li><a href="<?= $item['link'] ?>" class="hover:underline"><?= $item['name'] ?></a></li>
            <?php endforeach; ?>
            <!--
             <li><a href="#projetos" class="hover:underline">Projetos</a></li>
             <li><a href="" class="hover:underline">Github</a></li>
             <li><a href="" class="hover:underline">LinkedIn</a></li>
             <li><a href="" class="hover:underline">Twitter</a></li>
                -->
        </ul>
    </div>
</header>