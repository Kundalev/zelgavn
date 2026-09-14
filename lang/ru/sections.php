<?php

return [
    'home' => [
        'title' => 'Главная',
    ],

    'login' => [
        'title' => 'Авторизация',
    ],

    'users' => [
        'users' => [
            'title' => 'Пользователи',
            'add' => 'Добавление пользователя',
            'add_button' => 'Добавить пользователя',
            'edit' => 'Редактирование пользователя',
            'roles' => [
                \App\Models\User\Role::ROLE_ADMIN => 'Администратор',
            ],
            'count' => ':count пользователь|:count пользователя|:count пользователей',
        ],
    ],

    'pages' => [
        'title' => 'Страницы',
        'add' => 'Добавление страницы',
        'add_button' => 'Добавить страницу',
        'edit' => 'Редактирование страницы',
        'not_found' => 'Страницы не найдены',
        'order' => 'Сортировка страниц',
        'order_button' => 'Отсортировать страницы',
    ],

    'articles' => [
        'title' => 'Новости',
        'add' => 'Добавление новости',
        'add_button' => 'Добавить новость',
        'edit' => 'Редактирование новости',
        'not_found' => 'Страницы не найдены',
    ],
    'stories' => [
        'title' => 'История',
        'add' => 'Добавление истории',
        'add_button' => 'Добавить историю',
        'edit' => 'Редактирование истории',
        'not_found' => 'Страницы не найдены',
    ],
    'finishings' => [
        'title' => 'Отделка',
        'add' => 'Добавление',
        'add_button' => 'Добавить',
        'edit' => 'Редактирование',
        'not_found' => 'Страницы не найдены',
    ],
    'advantages' => [
        'title' => 'Преимущества',
        'add' => 'Добавление',
        'add_button' => 'Добавить',
        'edit' => 'Редактирование',
        'not_found' => 'Страницы не найдены',
    ],
	'features' => [
        'title' => 'Особенности',
        'add' => 'Добавление особенности',
        'add_button' => 'Добавить особенность',
        'edit' => 'Редактирование особенности',
        'not_found' => 'Особенности не найдены',
    ],

    'gen-plan-schemes' => [
        'title' => 'Схемы',
        'add' => 'Добавление схемы',
        'add_button' => 'Добавить схему',
        'edit' => 'Редактирование схемы',
    ],

    'gen-plan-objects' => [
        'title' => 'Обьекты',
        'add' => 'Добавление обьекта',
        'add_button' => 'Добавить обьект',
        'edit' => 'Редактирование обьекта',
    ],

    'seo-tags' => [
        'title' => 'SEO теги',
        'add' => 'Добавление',
        'add_button' => 'Добавить',
        'edit' => 'Редактирование',
    ],

    'gen-plan-categories' => [
        'title' => 'Категории',
        'add' => 'Добавление категории',
        'add_button' => 'Добавить категорию',
        'edit' => 'Редактирование категории',
    ],

    'photo-reports' => [
        'title' => 'Ход строительства',
        'add' => 'Добавление',
        'add_button' => 'Добавить отчет',
        'edit' => 'Редактирование отчета',
        'not_found' => 'Страницы не найдены',
    ],
    'photo-galleries' => [
        'title' => 'Фото галерея',
        'add' => 'Добавление',
        'add_button' => 'Добавить галерею',
        'edit' => 'Редактирование галереи',
        'not_found' => 'Страницы не найдены',
    ],

    'user-requests' => [
        'title' => 'Запросы',
        'not_found' => 'Страницы не найдены',
    ],

    'sections' => [
        'title' => 'Разделы',
        'edit' => 'Редактирование',
    ],

    'settings' => [
        'title' => 'Настройки',
        'edit' => 'Редактирование настроек',
    ],

    'realty-types' => [
        'title' => 'Типы недвижимости',
        'add' => 'Добавление',
        'add_button' => 'Добавить тип недвижимости',
        'edit' => 'Редактирование',
    ],

    'bank-offers' => [
        'title' => 'Предложения банков',
        'edit' => 'Редактирование предложения',
        'add_button' => 'Добавить предложение',
        'add' => 'Добавление предложения',
    ],

    'hous-types' => [
        'title' => 'Типы жилья',
        'add_button' => 'Добавить тип жилья',
        'add' => 'Добавление тип жилья',
        'edit' => 'Редактирование типа жилья',
    ],

    'purchase-terms' => [
        'title' => 'Условия покупки',
        'add_button' => 'Добавить условие покупки',
        'add' => 'Добавление условия покупки',
        'edit' => 'Редактирование условия покупки',
    ],
	'infrastructures' => [
        'title' => 'Инфраструктуры',
        'add_button' => 'Добавить инфраструктуру',
        'add' => 'Добавление инфраструктуры',
        'edit' => 'Редактирование инфраструктуры',
    ],
    'banks' => [
        'title' => 'Банки',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
    'credits' => [
        'title' => 'Кредиты',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
    'parkings' => [
        'title' => 'Паркинги',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
    'apartment-types' => [
        'title' => 'Типы квартир',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
	'apartment-decorations' => [
        'title' => 'Отделки квартир',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
	'apartment-type-pages' => [
        'title' => 'Страницы уникальных типов квартир',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
	'quarters' => [
        'title' => 'Кварталы',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
    'tags' => [
        'title' => 'Теги',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
    'redirects' => [
        'title' => 'Редиректы',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
	'apartment-extras' => [
        'title' => 'Не входит в стоимость',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
    'infrastructure-categories' => [
        'title' => 'Категории инфраструктуры',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
    'infrastructure-items' => [
        'title' => 'Позиции инфраструктуры',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],
    'events' => [
        'title' => 'События',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],

    'promo-pages' => [
        'title' => 'Промо страницы',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],

    'premium-advantages' => [
        'title' => 'Описание для премиальных квартир',
        'add_button' => 'Добавить',
        'add' => 'Добавление',
        'edit' => 'Редактирование',
    ],



    'sliders' => [

        'about-developer-sliders' => [
            'edit' => 'Редактирование',
        ],

        'home-sliders' => [
            'title' => 'Слайдер на главной',
            'edit' => 'Редактирование слайдера на главной',
        ],
    ],

    'page-components' => [
        \App\Services\PageComponents::SLUG_CONTACTS_TEXT => [
            'title' => 'Компонент',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::PRIVACY_POLICY_TEXT => [
            'title' => 'Компонент',
            'edit' => 'Редактирование'
        ],
		\App\Services\PageComponents::SLUG_SMART_HOUSE_TEXT => [
            'title' => 'Компонент',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::SLUG_ABOUT_COMPLEX => [
            'title' => 'Компонент',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::SLUG_ABOUT_COMPLEX_QUOTES => [
            'title' => 'Компонент',
            'edit' => 'Редактирование цитаты'
        ],
		\App\Services\PageComponents::SLUG_ABOUT_COMPLEX_GENPLAN => [
            'title' => 'Компонент',
            'edit' => 'Редактирование генплана'
        ],
        \App\Services\PageComponents::SLUG_ABOUT_COMPLEX_BENEFITS => [
            'title' => 'Компонент',
            'edit' => 'Редактирование преимуществ'
        ],
        \App\Services\PageComponents::SLUG_ABOUT_DEVELOPER => [
            'title' => 'Компонент',
            'edit' => 'Редактирование информации о застройщике'
        ],
        \App\Services\PageComponents::SLUG_HEAD_MENU => [
            'title' => 'Компонент',
            'edit' => 'Редактирование основного меню'
        ],
        \App\Services\PageComponents::SLUG_LEFT_MENU => [
            'title' => 'Компонент',
            'edit' => 'Редактирование выдвижного меню'
        ],
        \App\Services\PageComponents::SLUG_HOME_ABOUT_COMPLEX => [
            'title' => 'Компонент',
            'edit' => 'Редактирование о квартале'
        ],
        \App\Services\PageComponents::SLUG_HOME_ABOUT_DEVELOPER => [
            'title' => 'Компонент',
            'edit' => 'Редактирование о застройщике'
        ],
        \App\Services\PageComponents::SLUG_PURCHASE_TERMS_TEXT => [
            'title' => 'Компонент',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::SLUG_IMMOVABLES_TEXT => [
            'title' => 'Текст на странице недвижимость',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::SLUG_DROP_MENU_1 => [
            'title' => 'Выпадающее меню, верхние пункты справа',
            'edit' => 'Редактирование выпадающего меню, верхних пункты справа'
        ],
        \App\Services\PageComponents::SLUG_DROP_MENU_2 => [
            'title' => 'Выпадающее меню, нижние пункты справа',
            'edit' => 'Редактирование выпадающего меню, верхних пункты справа'
        ],
        \App\Services\PageComponents::SLUG_NAVIGATION_MENU => [
            'title' => 'Меню навигации',
            'edit' => 'Редактирование меню'
        ],
        \App\Services\PageComponents::SLUG_FOOTER_INFRASTRUCTURE => [
            'title' => 'Меню в футере: Инфраструктура комплекса',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::SLUG_FOOTER_DECORATION => [
            'title' => 'Меню в футере: Отделка помещений',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::SLUG_FOOTER_CLIENTS => [
            'title' => 'Меню в футере: Информация для клиентов',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::SLUG_INFRASTRUCTURE => [
            'title' => 'Компонент',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::SLUG_MAP => [
            'title' => 'Компонент',
            'edit' => 'Редактирование'
        ],
        \App\Services\PageComponents::SLUG_FINISHINGS_TEXT => [
            'title' => 'Текст на странице отделки',
            'edit' => 'Редактирование'
        ],
        'settings' => [
            'title' => 'Настройки',
            'edit' => 'Редактирование настроек',
        ],
    ]
];
