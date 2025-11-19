<?php
return array(
    'name' => 'Подарок для вас',
    'description' => 'Плагин для акции "Подарок для вас" - случайный товар из списка',
    'version' => '1.0.0',
    'vendor' => 'webasyst',
    'img' => 'img/giftforyou.png',
    'frontend' => true,
    'handlers' => array(
        'routing' => array(
            'event' => 'routing',
            'method' => 'routing',
        ),
    ),
);

