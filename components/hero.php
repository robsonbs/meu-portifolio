<?php
$items = [
    ['name' => 'Twitter', 'link' => ''],
    ['name' => 'Facebook', 'link' => ''],
    ['name' => 'LinkedIn', 'link' => ''],
    ['name' => 'YouTube', 'link' => ''],
];
?>

<section class="flex gap-x-3">
    <div class="w-2/3">
        <h1 class="text-3xl font-bold">Oi, meu nome é Robson!</h1>
        <p class="text-xl leading-6 mt-6">Falando um pouco sobre mim, sou um desenvolvedor apaixonado por tecnologia e inovação. Especializado em PHP e desenvolvimento web mas, também tenho interesse em outras linguagens como JavaScript, Python e Java.</p>
        <ul class="flex gap-x-3 mt-3">
            <?php foreach ($items as $item): ?>
                <li><a href="<?= $item['link'] ?>" target="_blank"><img class="h-8 hover:animate-bounce" src="/img/<?= strtolower($item['name']) ?>.png" alt="<?= $item['name'] ?> Logo"></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="w-1/3 flex items-center justify-center">
        <img class="h-60 -mt-6 hover:animate-pulse" src="/img/avatar.webp" alt="Foto Robson Souza">
    </div>
</section>