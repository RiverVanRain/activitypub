<?php

/**
 * ActivityPub
 * @author Nikolai Shcherbin
 * @license GNU Affero General Public License version 3
 * @copyright (c) Nikolai Shcherbin 2022
 * @link https://wzm.me
 **/

return [
    // WEBFINGER
    'activitypub:webfinger:resource:empty' => 'Неправильний ресурс',
    'activitypub:webfinger:resource:no_match' => "Запрацьований хост - %s не співпадає з фактичним хостом - %s",
    'activitypub:webfinger:resource:no_user' => 'Доступ заборонено для запрошеного облікового запису',

    // GENERAL
    'admin:activitypub' => 'ActivityPub',
    'settings:activitypub' => 'ActivityPub',

    'admin:activitypub:settings' => 'Основна конфігурація',
    'settings:activitypub:settings' => 'Основна конфігурація',

    'settings:activitypub:permissions' => 'Дозволи',
    'settings:activitypub:permissions:enable_activitypub' => 'Дозволити користувачам вмикати ActivityPub для їх облікового запису',
    'settings:activitypub:permissions:enable_group' => 'Увімкнути ActivityPub для Груп',
    'settings:activitypub:permissions:resolve_remote' => 'Дозволити користувачам вирішувати віддалені дії та акторів',
    'settings:activitypub:permissions:resolve_remote:help' => 'Якщо не увімкнено, віддаленого пошуку в формі пошуку не буде можливо.',
    'admin:activitypub:types' => 'Типи',
    'settings:activitypub:types:core' => 'Основні типи',
    'settings:activitypub:types:dynamic' => 'Динамічні типи',
    'settings:activitypub:types:select' => '- Оберіть -',

    'activitypub:object:aptype' => 'Об\'єкт ActivityPub: %s',

    'settings:activitypub:types:dynamic:subtype' => 'Об\'єкт Elgg',
    'settings:activitypub:types:dynamic:aptype' => 'Об\'єкт ActivityPub',

    'admin:activitypub:activities' => 'Дії',
    'activitypub:activities:guid' => 'GUID',
    'activitypub:activities:created' => 'Створено',
    'activitypub:activities:collection' => 'Колекція',
    'activitypub:activities:activity_type' => 'Тип',
    'activitypub:activities:actor' => 'Актор',
    'activitypub:activities:activity_object' => 'Об\'єкт',
    'activitypub:activities:queued' => 'У черзі',
    'activitypub:activities:processed' => 'Оброблено',
    'activitypub:activities:status' => 'Статус',
    'activitypub:activities:actions' => 'Дії',

    'activitypub:activities:published' => 'Опубліковано',
    'activitypub:activities:unpublished' => 'Не опубліковано',
    'activitypub:activities:none' => 'Дій ActivityPub не знайдено',
    'activitypub:activities:friendlytime' => 'd/m/Y - H:i',

    'settings:activitypub:global' => 'Керування доменами',
    'settings:activitypub:global:help' => 'Домени в белому списку мають пріоритет: 
	<div>- якщо обидва поля заповнені, буде надано перевагу білому списку, але заблоковані будуть проігноровані;</div>
- якщо заповнений тільки білого списку, то будуть дозволені лише домени з цього списку глобально.',
    'settings:activitypub:global:whitelisted_domains' => 'Глобально дозволені домени',
    'settings:activitypub:global:whitelisted_domains:help' => 'Дозволити доменам надсилати запити до вашого додатку. Введіть домени по рядках.',
    'settings:activitypub:global:blocked_domains' => 'Глобально заблоковані домени',
    'settings:activitypub:global:blocked_domains:help' => 'Заблокувати домени для надсилання запитів до вашого додатку. Введіть домени по рядках.',

    'settings:activitypub:content' => 'Вміст',
    'settings:activitypub:content:remote_user_searchable' => 'Віддалі користувачі доступні для пошуку',
    'settings:activitypub:content:remote_user_searchable:help' => 'Якщо увімкнено, локальні користувачі можуть шукати віддалених користувачів у додатку Elgg.',
    'settings:activitypub:content:remote_group_searchable' => 'Віддалі групи доступні для пошуку',
    'settings:activitypub:content:remote_group_searchable:help' => 'Якщо увімкнено, локальні користувачі можуть шукати віддалі групи у додатку Elgg.',
    'settings:activitypub:content:remote_object_searchable' => 'Віддалі об\'єкти доступні для пошуку',
    'settings:activitypub:content:remote_object_searchable:help' => 'Якщо увімкнено, локальні користувачі можуть шукати віддалені об\'єкти у додатку Elgg.',
    'settings:activitypub:content:objects_slugs' => 'Додати слаги URL об\'єктів',
    'settings:activitypub:content:objects_slugs:help' => 'Для дій ми будемо перевіряти наявність імен підтипів у посиланнях. Зазвичай це ім\'я еквівалентно підтипу, наприклад, в "domain.com/blog/view/123/title-of-the-post/", "blog" означає підтип "blog". Іноді посилання можуть мати інші назви, наприклад в "domain.com/stories/view/123/title-of-the-post/" "stories" не еквівалентні підтипу "story". У таких випадках вкажіть такі слаги URL тут. Розділяйте слова комами.',

    'settings:activitypub:outbox' => 'Вихідна пошта',
    'settings:activitypub:outbox:process_outbox_handler' => 'Надіслати дії',
    'settings:activitypub:outbox:process_outbox_handler:help' => 'Дії в вихідній пошті не надсилаються миттєво, а готовяться та зберігаються в черзі.',
    'settings:activitypub:outbox:remove_outbox_activities' => 'Видалити неопубліковані дії',
    'settings:activitypub:outbox:remove_outbox_activities:help' => 'Видаляє додаті в черзі, не оброблені та не опубліковані дії в вихідній пошті після одного дня, коли з ними щось не так. Залиште вимкненим, щоб зберегти їх усі.',

    'settings:activitypub:inbox' => 'Вхідна пошта',
    'settings:activitypub:inbox:process_inbox_handler' => 'Обробити вхідні',
    'settings:activitypub:inbox:process_inbox_handler:help' => 'Дії в вхідній пошті, які потрібно обробити (наприклад, Create, з відповіддю чи без неї), не обробляються миттєво, а зберігаються в черзі.',
    'settings:activitypub:inbox:remove_inbox_activities' => 'Видалити неопубліковані дії',
    'settings:activitypub:inbox:remove_inbox_activities:help' => 'Видаляє додані в черзі, не оброблені та не опубліковані дії в вхідній пошті після одного дня, коли з ними щось не так. Залиште вимкненим, щоб зберегти їх усі.',
    'settings:activitypub:inbox:import_inbox' => 'Інтервал імпорту вхідних пошт',
    'settings:activitypub:inbox:import_inbox:help' => "<div>Якщо ваша вхідна пошта не отримує активність від віддаленого користувача, ви можете імпортувати її примусово. Встановіть інтервал, коли крон буде перевіряти всі вихідні пошти всіх віддалених користувачів, які підписалися на ваших локальних користувачів. За замовчуванням імпорт вимкнено.</div>
Примітка: Це може збільшити навантаження на ваш сервер.",

    'settings:activitypub:server' => 'Сервер',
    'settings:activitypub:server:instance' => 'Параметри екземпляра',
    'settings:activitypub:server:instance:host' => 'хост',
    'settings:activitypub:server:instance:host:help' => 'За замовчуванням ім\'я хоста — localhost. Якщо ви хочете бути доступним з мережі, ви можете передати власне ім\'я хоста.',
    'settings:activitypub:server:instance:port' => 'порт',
    'settings:activitypub:server:instance:port:help' => 'За замовчуванням порт 443. Якщо ви хочете налаштувати його, ви можете передати параметр порту.',
    'settings:activitypub:server:instance:types' => 'типи',
    'settings:activitypub:server:instance:types:help' => "Ця опція повідомляє екземпляру, яку поведінку застосовувати, коли зустрічається невідома властивість або невизначений тип. 
<div>За замовчуванням екземпляр настроєний в режимі \"strict\".</div>
<div>Коли зустрічається нестандартний тип, якщо він не визначений як діалект, виключається виняток.</div>
<div>Це може бути блокуючим, якщо ви працюєте з багатьма видами федерацій.</div>
<div>Таким чином, ви можете налаштувати свій екземпляр з менш суворим вимогою двома способами:</div>
<div>- ignore : нестандартні типи та властивості ігноруються</div>
- include: нестандартні типи та властивості встановлюються та створюються на льоту.
",
    'settings:activitypub:server:instance:types:strict' => 'strict',
    'settings:activitypub:server:instance:types:ignore' => 'ignore',
    'settings:activitypub:server:instance:types:include' => 'include',
    'settings:activitypub:server:http' => 'HTTP параметри',
    'settings:activitypub:server:http:timeout' => 'таймаут (в секундах)',
    'settings:activitypub:server:http:timeout:help' => 'За замовчуванням таймаут для HTTP-запитів становить 10 секунд.',
    'settings:activitypub:server:http:retries' => 'повтори',
    'settings:activitypub:server:http:sleep' => ' пауза (в секундах)',
    'settings:activitypub:server:http:sleep:help' => "Інші fédеровані сервери можуть мати деякі проблеми та відповідати HTTP-помилками (5xx).
<div>Екземпляр сервера може спробувати зв'язатися з іншим екземпляром. </div>
<div>За замовчуванням, він спробує ще 2 додаткові спроби ('повтори') з переривом у 5 секунд ('пауза') між кожною перед помилкою.</div>
Налаштування в 0 заставить його ніколи не повторювати передачу свого повідомлення.",
    'settings:activitypub:server:cache' => 'Параметри кешу',
    'settings:activitypub:server:cache:enable' => 'Увімкнути кеш',
    'settings:activitypub:server:cache:enable:help' => "Тип кешу за замовчуванням — 'файлова система'. Кеш увімкнено за замовчуванням.
<div>Ви можете вимкнути кешування об'єктів з параметром 'enabled'.</div>",
    'settings:activitypub:server:cache:ttl' => 'ttl (в секундах)',
    'settings:activitypub:server:cache:ttl:help' => "Час життя (TTL) елемента — це кількість секунд між тим, коли елемент збережено, і тим, коли він вважається застарілим.
<div>Значення за замовчуванням 3600.</div>",

    'settings:activitypub:development' => 'Розробка',
	'settings:activitypub:development:help' => 'Логи зберігаються в '. elgg_get_data_path() . 'activitypub/logs/',
    'settings:activitypub:development:server_logger' => 'Вивід лога сервера',
    'settings:activitypub:development:server_logger:help' => 'За замовчуванням драйвером є Monolog\\Logger. Іноді, в цілях тестування, може бути відповідним увімкнути вивід лога.',
    'settings:activitypub:development:log_general_inbox_error' => 'Логувати загальні помилки запитів',
    'settings:activitypub:development:log_general_inbox_error:help' => 'Логує помилку, коли щось повністю йде не так у вхідній пошті, запити взаємодії.',
    'settings:activitypub:development:log_error_signature' => 'Логувати помилку перевірки підпису',
    'settings:activitypub:development:log_error_signature:help' => 'Логує помилку, коли підпис не може бути перевірений для вхідних запитів.',
    'settings:activitypub:development:log_activity_error' => 'Логувати помилку дії',
    'settings:activitypub:development:log_activity_error:help' => 'Логує помилки, пов\'язані з дією ActivityPub.',

    // SERVICES
    'activitypub:keys:generate:entity:error' => 'Помилка при створенні ключів: причиною може бути проблема з правами доступа до файлу або каталогу. Перевірте логи або зверніться до адміністратора.',
    'activitypub:keys:generate:error' => 'Помилка генерації ключів: %s',
    'activitypub:keys:generate:move:error' => "Зазначений файл '%s' не вдалося перемістити в '%s'.",
    'activitypub:keys:generate:copy:error' => "Вихідний файл '%s' не вдалося вилучити після копіювання в '%s'.",
    'activitypub:keys:signature:create:error' => 'Помилка створення підпису: %s',
    'activitypub:keys:signature:verify:error' => 'Виняток при перевірці підпису: %s',
    'activitypub:process:collection:error' => 'ProcessCollectionService - очікувався масив, отримано $item',

    // USERS
    'settings:activitypub:user:enable_activitypub' => 'Увімкнути ActivityPub',
    'settings:activitypub:user:enable_activitypub:help' => 'Ви зможете підписуватися на контент на Mastodon та інших федеративних платформах, які підтримують <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'settings:activitypub:user:enable_discoverable' => 'Показувати профіль та публікації в алгоритмах виявлення',
    'settings:activitypub:user:enable_discoverable:help' => 'Ваші публічні публікації та профіль можуть бути рекомендовані на федеративних платформах, а ваш профіль може бути запропонований іншим користувачам.',
    'settings:activitypub:user:domains' => 'Керування доменами',
    'settings:activitypub:user:domains:help' => '<p>Домени в білому списку мають пріоритет: якщо обидва поля заповнені, буде надано перевагу білому списку, але заблоковані будуть проігноровані.</p>
<div>Глобальні налаштування мають пріоритет над налаштуваннями користувача: </div>
<div>- якщо домен заблокований глобально, ваш білого списку з цим доменом буде проігнорований; </div>
- якщо домен дозволений глобально, ваш чорного списку з цим доменом буде проігнорований.',
    'settings:activitypub:user:whitelisted_domains' => 'Дозволені домени',
    'settings:activitypub:user:whitelisted_domains:help' => 'Дозволити доменам надсилати запити до вашої Вхідної пошти. Введіть домени по рядках. <div>%s</div>',
    'settings:activitypub:user:blocked_domains' => 'Заблоковані домени',
    'settings:activitypub:user:blocked_domains:help' => 'Заблокувати домени для надсилання запитів до вашої Вхідної пошти. Введіть домени по рядках. <div>%s</div>',
    'activitypub:global_whitelisted_domains' => 'Глобально дозволені домени',
    'activitypub:global_blocked_domains' => 'Глобально заблоковані домени',

    'activitypub:user:is_actor:header' => 'Ваш ідентифікатор Fediverse для цього додатку: <strong>%s</strong>. Спробуйте ввести <em>%s</em> у пошуку Mastodon або інших федеративних платформ.',
    'activitypub:user:disable' => 'ActivityPub не увімкнено для вашого облікового запису. <a href="%s">Увімкнути ActivityPub</a>',
    'activitypub:user' => 'ActivityPub',
    'activitypub:user:settings' => 'Інструмент ActivityPub',

    'activitypub:user:follow' => 'Підписатися',
    'activitypub:user:follow:title' => 'Підписка ActivityPub @%s',
    'activitypub:user:follow:label' => 'Обробка',
    'activitypub:user:follow:help' => 'Ви можете підписатися на користувача з Mastodon або будь-якої іншої подібної програми, яка використовує ActivityPub. Знайдіть профіль (%s) з вашого екземпляра, або введіть своє ім\'я користувача тут і натисніть кнопку підписки.',
    'activitypub:user:follow:submit' => 'Перейти до підписки',
    'activitypub:user:follow:endpoint' => 'Кінцева точка - %s',
    'activitypub:user:follow:fail' => 'Не вдалося знайти вашу кінцеву точку підписки.',
    'activitypub:user:follow:error:handle' => 'Необхідне ваше ім\'я користувача',
    'activitypub:user:follow:error:local_actor' => 'Локального актора не знайдено',
    'activitypub:user:follow:error:object' => 'Локального актора або об\'єкта не знайдено',
    'activitypub:user:follow:error:endpoint' => 'Помилка отримання кінцевої точки підписки: %s',
    'activitypub:user:follow:error:domain' => 'Віддалений екземпляр заблокований',

    'activitypub:user:unfollow' => 'Відписатися',
    'activitypub:user:pending' => 'Очікує',

    'activitypub:follow:subject' => 'Новий підписник',
    'activitypub:follow:body' => "%s підписався на вас на %s

Щоб переглянути підписнику, натисніть тут:
%s",

    'activitypub:user:remove:remote_friend:failure' => 'Помилка видалення відношення remote_friend з локальним користувачем %s',

    // GROUPS
    'groups:tool:activitypub' => 'Увімкнути ActivityPub',
    'groups:tool:activitypub:description' => 'Дозволити ActivityPub підключатися та взаємодіяти з цим групою.',

    'groups:tool:activitypub:settings:enable_activitypub' => 'Увімкнути ActivityPub',
    'groups:tool:activitypub:settings:enable_activitypub:help' => 'Ви зможете підписуватися на контент на Mastodon та інших федеративних платформах, які підтримують <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'groups:tool:activitypub:settings:enable_discoverable' => 'Показувати профіль та публікації в алгоритмах виявлення',
    'groups:tool:activitypub:settings:enable_discoverable:help' => 'Публічні публікації та профіль групи можуть бути рекомендовані на федеративних платформах, а профіль групи може бути запропонований іншим групам та користувачам.',

    'groups:tool:activitypub:settings:domains' => 'Керування доменами',
    'groups:tool:activitypub:settings:domains:help' => '<p>Домени в білому списку мають пріоритет: якщо обидва поля заповнені, буде надано перевагу білому списку, але заблоковані будуть проігноровані.</p>
<div>Глобальні налаштування мають пріоритет над налаштуваннями групи: </div>
<div>- якщо домен заблокований глобально, ваш білого списку з цим доменом буде проігнорований;</div>
- якщо домен дозволений глобально, ваш чорного списку з цим доменом буде проігнорований.',
    'groups:tool:activitypub:settings:whitelisted_domains' => 'Дозволені домени',
    'groups:tool:activitypub:settings:whitelisted_domains:help' => 'Дозволити доменам надсилати запити до вашої Вхідної пошти. Введіть домени по рядках. <div>%s</div>',

    'groups:tool:activitypub:settings:blocked_domains' => 'Заблоковані домени',
    'groups:tool:activitypub:settings:blocked_domains:help' => 'Заблокувати домени для надсилання запитів до вашої Вхідної пошти. Введіть домени по рядках. <div>%s</div>',

    'activitypub:group:settings' => 'Інструмент ActivityPub',
    'activitypub:group:settings:group' => '"%s" інструмент ActivityPub групи',
    'activitypub:group:settings:save' => 'Налаштування групи збережено.',
    'activitypub:group:settings:error' => 'Помилка збереження.',
    'activitypub:group:disable' => 'Інструмент ActivityPub вимкнено. Увімкніть інструмент в <a href="%s">Налаштуваннях групи</a>',

    'activitypub:group:join' => 'Приєднатися до групи',
    'activitypub:group:pending' => 'Очікує',
    'activitypub:group:join:title' => 'Приєднатися до групи "%s"',
    'activitypub:group:join:label' => 'Обробка',
    'activitypub:group:join:help' => 'Ви можете приєднатися до групи з Mastodon або будь-якої іншої подібної програми, яка використовує ActivityPub. Знайдіть профіль групи (%s) з вашого екземпляра, або введіть своє ім\'я користувача тут і натисніть кнопку приєднання.',
    'activitypub:group:join:submit' => 'Перейти до приєднання',
    'activitypub:group:join:endpoint' => 'Кінцева точка - %s',
    'activitypub:group:join:fail' => 'Не вдалося знайти вашу кінцеву точку підписки.',
    'activitypub:group:join:error:handle' => 'Необхідне ваше ім\'я користувача',
    'activitypub:group:join:error:local_actor' => 'Локального актора не знайдено',
    'activitypub:group:join:error:endpoint' => 'Помилка отримання кінцевої точки підписки: %s',
    'activitypub:group:join:error:object' => 'Локального актора або об\'єкта не знайдено',
    'activitypub:group:join:error:domain' => 'Віддалений екземпляр заблокований',

    'activitypub:group:join:subject' => 'Новий учасник групи',
    'activitypub:group:join:body' => "%s на %s приєднався до групи %s

Щоб переглянути учасника групи, натисніть тут:
%s",

    'activitypub:group:request:subject' => 'Новий запит на приєднання до групи',
    'activitypub:group:request:body' => "%s на %s надіслав запит на приєднання до групи %s

Щоб переглянути профіль, натисніть тут:
%s",

    'activitypub:group:remove:remote_member:failure' => 'Помилка видалення відношення remote_member з локальною групою %s',

    // INBOX
    'activitypub:inbox:signature:exception' => 'Виняток підписки/підписника у Вхідній пошті: %s',
    'activitypub:inbox:unsaved' => 'Деякі дії не збережено - Навантаження: %s',
    'activitypub:inbox:update:error' => 'Помилка оновлення існуючої дії: %s',
    'activitypub:inbox:general:error' => 'Загальна помилка Вхідної пошти: %s - %s',
    'activitypub:inbox:general:exception' => 'Загальний виняток Вхідної пошти в %s рядок %s для %s: %s',
    'activitypub:inbox:general:payload' => 'Навантаження Вхідної пошти: %s',
    'activitypub:inbox:general:blocked' => 'Заблоковано у Вхідній пошті: %s',
    'activitypub:inbox:general:payload:empty' => 'Навантаження має бути надане. JSON: %s',
    'activitypub:inbox:general:payload:wrong_type' => 'Неправильний тип дії у навантаженні. Має бути: %s Повернення: %s',
    'activitypub:inbox:general:payload:empty:actor' => 'Немає актора або id у навантаженні: %s',

    'activitypub:inbox:post_save:accept:error' => 'Помилка збереження дії Accept на цю дію: %s',
    'activitypub:inbox:post_save:move:error' => 'Помилка збереження дії Move на цю дію: %s',

    // OUTBOX
    'activitypub:outbox:follow:success' => 'Запит на підписку надіслано',
    'activitypub:outbox:follow:error' => 'Помилка збереження дії Follow при створенні відношення дружби: Локальний користувач - %s, Федеративний користувач - %s',
    'activitypub:outbox:join:success' => 'Запит на приєднання надіслано',
    'activitypub:outbox:join:error' => 'Помилка збереження дії Join при створенні членства: Локальний користувач - %s, Федеративна група - %s',
    'activitypub:outbox:undo:error' => 'Помилка збереження дії Undo при видаленні відношення дружби: Локальний користувач - %s, Федеративний користувач - %s',
    'activitypub:outbox:post_proccess:announce:error' => 'Помилка післяобробки дії Announce на цю дію: %s',
    'activitypub:outbox:import_feed:created' => '%s FederatedObject було створено з URL: %s',
    'activitypub:outbox:import_feed:error:outbox_url' => 'ActivityPub не вдалося знайти сторінку вихідної пошти. URL: %s',
    'activitypub:outbox:import_feed:error:first_page' => 'ActivityPub не вдалося знайти першу сторінку вихідної пошти. URL: %s',

    // ACTIVITY
    'item:object:activitypub_activity' => 'Дія ActivityPub',
    'collection:object:activitypub_activity' => 'Дії ActivityPub',
    'activitypub_activity:none' => 'Дії ActivityPub не знайдено.',
    'activitypub_activity:count' => 'Елементів у черзі: %s',

    'activitypub:activitypub_activity' => 'Дія ActivityPub %s',
    'activitypub:activitypub_activity:save:error' => 'Не вдалося зберегти дію ActivityPub на %s',

    'activitypub:activitypub_activity:edit' => 'Редагувати дію',
    'activitypub:activitypub_activity:edit:success' => 'Дію ActivityPub збережено.',
    'activitypub:activitypub_activity:edit:error' => 'Не вдалося зберегти дію ActivityPub.',

    'activitypub:reply:by' => 'Відповідь від %s',
    'activitypub:reply:on' => 'Відповідь на %s',
    'activitypub:reply:on:this' => 'Це відповідь на %s',

    'activitypub:interactions:error' => 'Не вдалося знайти вашу кінцеву точку підписки.',
    'activitypub:interactions:no_object' => 'Не вдалося знайти об\'єкт.',
    'activitypub:interactions:no_valid' => 'Ідентифікатор актора не дійсний.',
    'activitypub:interactions:domain' => 'Віддалений екземпляр заблокований.',
    'activitypub:interactions:no_type' => 'Не вдалося знайти тип об\'єкта.',
    'activitypub:interactions:activity' => 'Не вдалося зберегти дію ActivityPub. Будь ласка, спробуйте ще раз.',
    'activitypub:interactions:success' => 'Ви успішно надіслали запит %s. Будь ласка, зачекайте на відповідь. Ви будете повідомлені про це.',
    
    'activitypub:resolve:service:domain_blocked' => 'Домен %s заблокований глобально.',
    'activitypub:resolve:service:invalid_url' => 'URL %s недійсний.',
    'activitypub:resolve:service:bad_response' => 'Погана відповідь від URL %s',

    'activitypub:private:subject' => 'Нове приватне згадування з Fediverse',
    'activitypub:private:body' => "%s написав:

%s

<p>%s</p>

Щоб переглянути оригінал, натисніть тут:
%s",

    'activitypub:attachment' => 'Вкладення',

    'activitypub:events:activity:delete:error' => 'Помилка створення дії Delete в вихідній пошті для цього GUID: %s',

    // Collections
    'item:user:federated' => 'Віддалений користувач',
    'collection:user:federated' => 'Віддалі користувачі',

    'item:group:federated' => 'Віддалена група',
    'collection:group:federated' => 'Віддалені групи',

    'item:object:federated' => 'Віддалений об\'єкт',
    'collection:object:federated' => 'Віддалені об\'єкти',

    'edit:user:federated' => 'Редагувати профіль',

    'activitypub:post:federated' => 'Публікація від %s',
    'activitypub:post:federated:on' => 'на %s',

    'activitypub:object:save:error' => 'Помилка збереження об\'єкта на цьому: %s',

    'activitypub:search' => 'Пошук в Fediverse',
    'activitypub:search:label' => 'Пошук або вставте URL',
    'activitypub:search:help' => 'Пошук віддалених дій та акторів. 
Пошук ActivityPub шукає віддалених користувачів як @name@example.com, name@example.com або https://example.com/path_to/user.
Він також шукає віддалені дії, вказуючи URL ідентифікатора.',
    'activitypub:search:no_results' => 'Немає результатів.',
    'activitypub:search:error:query' => 'Будь ласка, вкажіть дійсний пошуковий запит',
    'process:searching' => 'Пошук',
    'activitypub:search:remote_url' => 'Переглянути за віддаленим URL',

    // river
    'river:object:federated:create' => '%s опублікував %s',
    'river:object:federated:comment' => '%s прокоментував %s',

    //members
    'collection:user:user:local' => 'Локальні',
    'members:title:local' => 'Локальні учасники',
    'collection:user:user:remote' => 'Віддалені',
    'members:title:remote' => 'Віддалені учасники',
];