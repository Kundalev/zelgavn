<?php

return [

    /*
    | "Простой подбор" (Easy Finder) on /realty-search.
    | Off by default: when false, the button, the modal and its CSS/JS are not rendered at all,
    | and the controller does not build the modal data.
    | Turn on: EASY_FINDER_ENABLED=true in .env. If the config is ever cached (php artisan config:cache),
    | run php artisan config:cache again after changing .env.
    */
    'enabled' => (bool) env('EASY_FINDER_ENABLED', false),

    /*
    | Step 1 asks for bedrooms, the search filters by rooms (apartments.rooms).
    | Agreed 09.11.2026: rooms = bedrooms + 1; "one bedroom" also takes 1-room flats, "four" takes 5 rooms and more.
    */
    'bedrooms_to_rooms' => [
        1 => [1, 2],
        2 => [3],
        3 => [4],
        4 => [5, 6, 7, 8],
    ],

    /*
    | Step 6 «Когда хотите переехать?» -> move=<key> in the result URL (owner, 10.11.2026):
    | «в ближайшее время - 2026 год и уже готовые квартиры / в этом году - 2026 год и далее в зависимости от того,
    | какой сейчас год / не тороплюсь - 2027 год и далее».
    | Years are counted from the current year at request time: 0 = this year, 1 = next year, -1 = last year;
    | null = no bound. ready = also every flat marked «Строительство завершено» (apartment is_finished),
    | whatever its house's date. The year is the house type's «Дата сдачи дома», else «Срок сдачи» (move_date_fields).
    | Houses with no date never match a year rule. A key missing here = the answer does not narrow the search.
    | soon has no lower bound: a house whose year has passed is delivered, so it counts as ready.
    */
    'move' => [
        'soon' => ['ready' => true, 'year_from' => null, 'year_to' => 0],
        'this_year' => ['ready' => false, 'year_from' => 0, 'year_to' => 0],
        'no_rush' => ['ready' => false, 'year_from' => 1, 'year_to' => null],
    ],
    'move_date_fields' => ['finish', 'complete'],

    /*
    | Step 3 «В вашей квартире должна быть отделка от застройщика?» -> finishing=with|without in the result URL
    | (owner, 10.11.2026). It filters by the flat's «Отделка» (apartment decorations, as the site's «Отделка» filter):
    | Да = with = any decoration other than «Без отделки»; Нет = without = «Без отделки».
    | «Без отделки» is found by these titles (case and outer spaces ignored), its sub-items included. If no decoration
    | has such a title, the answer does not narrow the search.
    */
    'finishing_none_titles' => ['Без отделки'],

];
