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
    'activitypub:webfinger:resource:empty' => 'Неверный ресурс',
    'activitypub:webfinger:resource:no_match' => "Запрашиваемый хост - %s не совпадает с фактическим хостом - %s",
    'activitypub:webfinger:resource:no_user' => 'Доступ запрещен для запрошенной учетной записи',

    // GENERAL
    'admin:activitypub' => 'ActivityPub',
    'settings:activitypub' => 'ActivityPub',

    'admin:activitypub:settings' => 'Основная настройка',
    'settings:activitypub:settings' => 'Основная настройка',

    'settings:activitypub:permissions' => 'Разрешения',
    'settings:activitypub:permissions:enable_activitypub' => 'Разрешить пользователям включать ActivityPub для их учетной записи',
    'settings:activitypub:permissions:enable_group' => 'Включить ActivityPub для Групп',
    'settings:activitypub:permissions:resolve_remote' => 'Разрешить пользователям разрешать удаленные действия и актеров',
    'settings:activitypub:permissions:resolve_remote:help' => 'Если не включено, удаленный поиск в форме поиска будет невозможен.',
    'settings:activitypub:types:core' => 'Базовые типы',
    'settings:activitypub:types:dynamic' => 'Динамические типы',
    'settings:activitypub:types:select' => '- Выберите -',

    'activitypub:object:aptype' => 'Объект ActivityPub: %s',

    'settings:activitypub:types:dynamic:subtype' => 'Объект Elgg',
    'settings:activitypub:types:dynamic:aptype' => 'Объект ActivityPub',

    'admin:activitypub:activities' => 'Действия',
    'activitypub:activities:guid' => 'GUID',
    'activitypub:activities:created' => 'Создано',
    'activitypub:activities:collection' => 'Коллекция',
    'activitypub:activities:activity_type' => 'Тип',
    'activitypub:activities:actor' => 'Актер',
    'activitypub:activities:activity_object' => 'Объект',
    'activitypub:activities:queued' => 'В очереди',
    'activitypub:activities:processed' => 'Обработано',
    'activitypub:activities:status' => 'Статус',
    'activitypub:activities:actions' => 'Действия',

    'activitypub:activities:published' => 'Опубликовано',
    'activitypub:activities:unpublished' => 'Не опубликовано',
    'activitypub:activities:none' => 'Действия ActivityPub не найдены',
    'activitypub:activities:friendlytime' => 'd/m/Y - H:i',

    'settings:activitypub:global' => 'Управление доменами',
    'settings:activitypub:global:help' => 'Белые списки доменов имеют приоритет: 
	<div>- если оба поля заполнены, будет предпочитаться белый список, а заблокированные игнорируются;</div>
- если заполнен только белый список, то будут разрешены только домены из этого списка глобально.',
    'settings:activitypub:global:whitelisted_domains' => 'Глобально разрешенные домены',
    'settings:activitypub:global:whitelisted_domains:help' => 'Разрешить доменам отправлять запросы в ваше приложение. Вводите домены по одной строке.',
    'settings:activitypub:global:blocked_domains' => 'Глобально заблокированные домены',
    'settings:activitypub:global:blocked_domains:help' => 'Заблокировать домены для отправки запросов в ваше приложение. Вводите домены по одной строке.',

    'settings:activitypub:content' => 'Содержимое',
    'settings:activitypub:content:remote_user_searchable' => 'Удаленные пользователи доступны для поиска',
    'settings:activitypub:content:remote_user_searchable:help' => 'Если включено, локальные пользователи могут искать удаленных пользователей в приложении Elgg.',
    'settings:activitypub:content:remote_group_searchable' => 'Удаленные группы доступны для поиска',
    'settings:activitypub:content:remote_group_searchable:help' => 'Если включено, локальные пользователи могут искать удаленные группы в приложении Elgg.',
    'settings:activitypub:content:remote_object_searchable' => 'Удаленные объекты доступны для поиска',
    'settings:activitypub:content:remote_object_searchable:help' => 'Если включено, локальные пользователи могут искать удаленные объекты в приложении Elgg.',
    'settings:activitypub:content:objects_slugs' => 'Добавить слаги URL объектов',
    'settings:activitypub:content:objects_slugs:help' => 'Для действий мы будем проверять наличие имен подтипов в ссылках. Обычно это имя эквивалентно подтипу, например, в "domain.com/blog/view/123/title-of-the-post/", "blog" означает подтип "blog". Но иногда ссылки могут иметь другие названия, например в "domain.com/stories/view/123/title-of-the-post/" "stories" не эквивалентны подтипу "story". В таких случаях укажите такие слаги URL здесь. Разделяйте слова запятыми.',

    'settings:activitypub:outbox' => 'Исходящая',
    'settings:activitypub:outbox:process_outbox_handler' => 'Отправлять действия',
    'settings:activitypub:outbox:process_outbox_handler:help' => 'Действия в исходящей не отправляются немедленно, а подготавливаются и хранятся в очереди.',
    'settings:activitypub:outbox:remove_outbox_activities' => 'Удалить неопубликованные действия',
    'settings:activitypub:outbox:remove_outbox_activities:help' => 'Удаляет поставленные в очередь, необработанные и неопубликованные действия в исходящей через день, когда с ними что-то идет не так. Оставьте выключенным, чтобы сохранить их все.',

    'settings:activitypub:inbox' => 'Входящая',
    'settings:activitypub:inbox:process_inbox_handler' => 'Обрабатывать входящие',
    'settings:activitypub:inbox:process_inbox_handler:help' => 'Действия во входящей, которые нужно обработать (например, Create, с ответом или без него), не обрабатываются немедленно, а хранятся в очереди.',
    'settings:activitypub:inbox:remove_inbox_activities' => 'Удалить неопубликованные действия',
    'settings:activitypub:inbox:remove_inbox_activities:help' => 'Удаляет поставленные в очередь, необработанные и неопубликованные действия во входящей через день, когда с ними что-то идет не так. Оставьте выключенным, чтобы сохранить их все.',
    'settings:activitypub:inbox:import_inbox' => 'Интервал импорта входящих',
    'settings:activitypub:inbox:import_inbox:help' => "<div>Если ваша входящая не получает активность от удаленного пользователя, вы можете импортировать её принудительно. Установите интервал, когда крон будет проверять все исходящие всех удаленных пользователей, которые подписаны на ваших локальных пользователей. По умолчанию импорт отключен.</div>
Примечание: Это может увеличить нагрузку на ваш сервер.",
    'settings:activitypub:inbox:inbox_shared_enabled' => 'Включить общую входящую',
    'settings:activitypub:inbox:inbox_shared_enabled:help' => 'Разрешить удаленным серверам публиковать действия в общую входящую без подписки локального пользователя.',
    'settings:activitypub:inbox:inbox_require_follow' => 'Требовать подписку для действий временной шкалы',
    'settings:activitypub:inbox:inbox_require_follow:help' => 'Когда включено, действия временной шкалы (Create, Announce, Like и т.д.) публикуются только если актор подписан хотя бы одним локальным пользователем, даже с действительной подписью.',
    'settings:activitypub:inbox:inbox_backfill_follow' => 'Заполнять входящую при подписке на нового пользователя',
    'settings:activitypub:inbox:inbox_backfill_follow:help' => 'Если действий ещё нет, последние статусы пользователя будут импортированы и созданы элементы временной шкалы. Если статусы уже существуют, будут созданы только элементы временной шкалы.',
    'settings:activitypub:inbox:inbox_backfill_amount' => 'Количество действий для получения от подписываемых пользователей',
    'settings:activitypub:inbox:inbox_backfill_amount:help' => 'Количество недавних действий для импорта при заполнении входящей после принятия подписки.',
    'activitypub:inbox:shared:disabled' => 'Общая входящая не включена',
    'activitypub:inbox:shared:not_followed' => 'Актор не подписан ни одним локальным пользователем',

    'settings:activitypub:server' => 'Сервер',
    'settings:activitypub:server:instance' => 'Параметры экземпляра',
    'settings:activitypub:server:instance:host' => 'хост',
    'settings:activitypub:server:instance:host:help' => 'По умолчанию имя хоста — localhost. Если вы хотите быть доступным из сети, вы можете передать пользовательское имя хоста.',
    'settings:activitypub:server:instance:port' => 'порт',
    'settings:activitypub:server:instance:port:help' => 'По умолчанию порт 443. Если вы хотите настроить его, вы можете передать параметр порта.',
    'settings:activitypub:server:instance:types' => 'типы',
    'settings:activitypub:server:instance:types:help' => "Эта опция сообщает экземпляру, какое поведение применить, когда встречается неизвестное свойство или неопределенный тип. 
<div>По умолчанию экземпляр настроен в режиме 'строгий'.</div>
<div>Когда встречается нестандартный тип, если он не определен как диалект, возникает исключение.</div>
<div>Это может быть блокирующим, если вы работаете со многими видами федераций.</div>
<div>Таким образом, вы можете настроить свой экземпляр с менее строгим требованием двумя способами:</div>
<div>- ignore : нестандартные типы и свойства игнорируются</div>
- include: нестандартные типы и свойства устанавливаются и создаются на лету.
",
    'settings:activitypub:server:instance:types:strict' => 'строгий',
    'settings:activitypub:server:instance:types:ignore' => 'игнорировать',
    'settings:activitypub:server:instance:types:include' => 'включить',
    'settings:activitypub:server:http' => 'HTTP параметры',
    'settings:activitypub:server:http:timeout' => 'таймаут (в секундах)',
    'settings:activitypub:server:http:timeout:help' => 'По умолчанию таймаут для HTTP-запросов составляет 10 секунд.',
    'settings:activitypub:server:http:retries' => 'повторы',
    'settings:activitypub:server:http:sleep' => ' пауза (в секундах)',
    'settings:activitypub:server:http:sleep:help' => "Другие federated серверы могут иметь некоторые проблемы и отвечать HTTP-ошибками (5xx).
<div>Экземпляр сервера может повторить попытку связаться с другим экземпляром. </div>
<div>По умолчанию он сделает 2 дополнительные попытки ('повторы') с интервалом в 5 секунд ('пауза') между каждой перед сбоем.</div>
Установка в 0 сделает так, чтобы он никогда не повторял передачу своего сообщения.",
    'settings:activitypub:server:cache' => 'Параметры кэша',
    'settings:activitypub:server:cache:enable' => 'Включить кэш',
    'settings:activitypub:server:cache:enable:help' => "Тип кэша по умолчанию - 'файловая система'. Кэш активен по умолчанию.
<div>Вы можете отключить кэширование объектов с параметром 'enabled'.</div>",
    'settings:activitypub:server:cache:ttl' => 'ttl (в секундах)',
    'settings:activitypub:server:cache:ttl:help' => "Время жизни (TTL) элемента - это количество секунд между тем, когда элемент сохранен, и тем, когда он считается устаревшим.
<div>Значение по умолчанию 3600.</div>",

    'settings:activitypub:development' => 'Разработка',
	'settings:activitypub:development:help' => 'Логи сохраняются в '. elgg_get_data_path() . 'activitypub/logs/',
    'settings:activitypub:development:server_logger' => 'Вывод лога сервера',
    'settings:activitypub:development:server_logger:help' => 'По умолчанию драйвером является Monolog\\Logger. Иногда, в целях тестирования, может быть подходящим включить вывод лога.',
    'settings:activitypub:development:log_general_inbox_error' => 'Логировать общие ошибки запросов',
    'settings:activitypub:development:log_general_inbox_error:help' => 'Логирует ошибку, когда что-то полностью идет не так во входящей, запросы взаимодействия.',
    'settings:activitypub:development:log_error_signature' => 'Логировать ошибку проверки подписи',
    'settings:activitypub:development:log_error_signature:help' => 'Логирует ошибку, когда подпись не может быть проверена для входящих запросов.',
    'settings:activitypub:development:log_activity_error' => 'Логировать ошибку действия',
    'settings:activitypub:development:log_activity_error:help' => 'Логирует ошибки, связанные с действием ActivityPub.',

    // SERVICES
    'activitypub:keys:generate:entity:error' => 'Ошибка при создании ключей: причиной может быть проблема с правами доступа к файлу или каталогу. Проверьте логи или обратитесь к администратору.',
    'activitypub:keys:generate:error' => 'Ошибка генерации ключей: %s',
    'activitypub:keys:generate:move:error' => "Указанный файл '%s' не удалось переместить в '%s'.",
    'activitypub:keys:generate:copy:error' => "Исходный файл '%s' не удалось удалить после копирования в '%s'.",
    'activitypub:keys:signature:create:error' => 'Ошибка создания подписи: %s',
    'activitypub:keys:signature:verify:error' => 'Исключение при проверке подписи: %s',
    'activitypub:process:collection:error' => 'ProcessCollectionService - ожидался массив, получен $item',

    // USERS
    'settings:activitypub:user:enable_activitypub' => 'Включить ActivityPub',
    'settings:activitypub:user:enable_activitypub:help' => 'Вы сможете подписываться на контент в Mastodon и других федеративных платформах, поддерживающих <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'settings:activitypub:user:enable_discoverable' => 'Показывать профиль и публикации в алгоритмах обнаружения',
    'settings:activitypub:user:enable_discoverable:help' => 'Ваши публичные публикации и профиль могут быть рекомендованы на федеративных платформах, а ваш профиль может быть предложен другим пользователям.',
    'settings:activitypub:user:domains' => 'Управление доменами',
    'settings:activitypub:user:domains:help' => '<p>Белые списки доменов имеют приоритет: если оба поля заполнены, будет предпочитаться белый список, но заблокированные игнорируются.</p>
<div>Глобальные настройки имеют приоритет над настройками пользователя: </div>
<div>- если домен заблокирован глобально, ваш белый список с этим доменом будет проигнорирован; </div>
- если домен разрешен глобально, ваш черный список с этим доменом будет проигнорирован.',
    'settings:activitypub:user:whitelisted_domains' => 'Разрешенные домены',
    'settings:activitypub:user:whitelisted_domains:help' => 'Разрешить доменам отправлять запросы в ваш Входящий. Вводите домены по одной строке. <div>%s</div>',
    'settings:activitypub:user:blocked_domains' => 'Заблокированные домены',
    'settings:activitypub:user:blocked_domains:help' => 'Заблокировать домены для отправки запросов в ваш Входящий. Вводите домены по одной строке. <div>%s</div>',
    'activitypub:global_whitelisted_domains' => 'Глобально разрешенные домены',
    'activitypub:global_blocked_domains' => 'Глобально заблокированные домены',

    'activitypub:user:is_actor:header' => 'Ваш идентификатор Fediverse для этого приложения: <strong>%s</strong>. Попробуйте ввести <em>%s</em> в поиске Mastodon или других федеративных платформ.',
    'activitypub:user:disable' => 'ActivityPub не включен для вашей учетной записи. <a href="%s">Включить ActivityPub</a>',
    'activitypub:user' => 'ActivityPub',
    'activitypub:user:settings' => 'Инструмент ActivityPub',

    'activitypub:user:follow' => 'Подписаться',
    'activitypub:user:follow:title' => 'Подписка ActivityPub @%s',
    'activitypub:user:follow:label' => 'Обработка',
    'activitypub:user:follow:help' => 'Вы можете подписаться на пользователя из Mastodon или любого другого приложения, которое использует ActivityPub. Найдите профиль (%s) с вашего экземпляра, или введите свое имя пользователя здесь и нажмите кнопку подписки.',
    'activitypub:user:follow:submit' => 'Перейти к подписке',
    'activitypub:user:follow:endpoint' => 'Конечная точка - %s',
    'activitypub:user:follow:fail' => 'Не удалось найти вашу конечную точку подписки.',
    'activitypub:user:follow:error:handle' => 'Требуется ваше имя пользователя',
    'activitypub:user:follow:error:local_actor' => 'Локальный актер не найден',
    'activitypub:user:follow:error:object' => 'Локальный актер или объект не найден',
    'activitypub:user:follow:error:endpoint' => 'Ошибка получения конечной точки подписки: %s',
    'activitypub:user:follow:error:domain' => 'Удаленный экземпляр заблокирован',

    'activitypub:user:unfollow' => 'Отписаться',
    'activitypub:user:pending' => 'Ожидает',

    'activitypub:follow:subject' => 'Новый подписчик',
    'activitypub:follow:body' => "%s подписался на вас на %s

Чтобы просмотреть подписчика, нажмите здесь:
%s",

    'activitypub:user:remove:remote_friend:failure' => 'Ошибка удаления отношения remote_friend с локальным пользователем %s',

    // GROUPS
    'groups:tool:activitypub' => 'Включить ActivityPub',
    'groups:tool:activitypub:description' => 'Разрешить ActivityPub подключаться и взаимодействовать с этой группой.',

    'groups:tool:activitypub:settings:enable_activitypub' => 'Включить ActivityPub',
    'groups:tool:activitypub:settings:enable_activitypub:help' => 'Вы сможете подписываться на контент в Mastodon и других федеративных платформах, поддерживающих <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'groups:tool:activitypub:settings:enable_discoverable' => 'Показывать профиль и публикации в алгоритмах обнаружения',
    'groups:tool:activitypub:settings:enable_discoverable:help' => 'Публичные публикации и профиль группы могут быть рекомендованы на федеративных платформах, а профиль группы может быть предложен другим группам и пользователям.',

    'groups:tool:activitypub:settings:domains' => 'Управление доменами',
    'groups:tool:activitypub:settings:domains:help' => '<p>Белые списки доменов имеют приоритет: если оба поля заполнены, будет предпочитаться белый список, но заблокированные игнорируются.</p>
<div>Глобальные настройки имеют приоритет над настройками группы: </div>
<div>- если домен заблокирован глобально, ваш белый список с этим доменом будет проигнорирован;</div>
- если домен разрешен глобально, ваш черный список с этим доменом будет проигнорирован.',
    'groups:tool:activitypub:settings:whitelisted_domains' => 'Разрешенные домены',
    'groups:tool:activitypub:settings:whitelisted_domains:help' => 'Разрешить доменам отправлять запросы в ваш Входящий. Вводите домены по одной строке. <div>%s</div>',

    'groups:tool:activitypub:settings:blocked_domains' => 'Заблокированные домены',
    'groups:tool:activitypub:settings:blocked_domains:help' => 'Заблокировать домены для отправки запросов в ваш Входящий. Вводите домены по одной строке. <div>%s</div>',

    'activitypub:group:settings' => 'Инструмент ActivityPub',
    'activitypub:group:settings:group' => '"%s" инструмент ActivityPub группы',
    'activitypub:group:settings:save' => 'Настройки группы сохранены.',
    'activitypub:group:settings:error' => 'Ошибка сохранения.',
    'activitypub:group:disable' => 'Инструмент ActivityPub отключен. Включите инструмент в <a href="%s">Настройки группы</a>',

    'activitypub:group:join' => 'Присоединиться к группе',
    'activitypub:group:pending' => 'Ожидает',
    'activitypub:group:join:title' => 'Присоединиться к группе "%s"',
    'activitypub:group:join:label' => 'Обработка',
    'activitypub:group:join:help' => 'Вы можете присоединиться к группе из Mastodon или любого другого приложения, которое использует ActivityPub. Найдите профиль группы (%s) с вашего экземпляра, или введите свое имя пользователя здесь и нажмите кнопку присоединения.',
    'activitypub:group:join:submit' => 'Перейти к присоединению',
    'activitypub:group:join:endpoint' => 'Конечная точка - %s',
    'activitypub:group:join:fail' => 'Не удалось найти вашу конечную точку подписки.',
    'activitypub:group:join:error:handle' => 'Требуется ваше имя пользователя',
    'activitypub:group:join:error:local_actor' => 'Локальный актер не найден',
    'activitypub:group:join:error:endpoint' => 'Ошибка получения конечной точки подписки: %s',
    'activitypub:group:join:error:object' => 'Локальный актер или объект не найден',
    'activitypub:group:join:error:domain' => 'Удаленный экземпляр заблокирован',

    'activitypub:group:join:subject' => 'Новый участник группы',
    'activitypub:group:join:body' => "%s на %s присоединился к группе %s

Чтобы просмотреть участника группы, нажмите здесь:
%s",

    'activitypub:group:request:subject' => 'Новый запрос на присоединение к группе',
    'activitypub:group:request:body' => "%s на %s запросил присоединение к группе %s

Чтобы просмотреть профиль, нажмите здесь:
%s",

    'activitypub:group:remove:remote_member:failure' => 'Ошибка удаления отношения remote_member с локальной группой %s',

    // INBOX
    'activitypub:inbox:signature:exception' => 'Исключение подписки/подписчика во Входящем: %s',
    'activitypub:inbox:unsaved' => 'Некоторые действия не сохранены - Полезная нагрузка: %s',
    'activitypub:inbox:update:error' => 'Ошибка обновления существующего действия: %s',
    'activitypub:inbox:general:error' => 'Общая ошибка Входящего: %s - %s',
    'activitypub:inbox:general:exception' => 'Общее исключение Входящего в %s строка %s для %s: %s',
    'activitypub:inbox:general:payload' => 'Полезная нагрузка Входящего: %s',
    'activitypub:inbox:general:blocked' => 'Заблокировано во Входящем: %s',
    'activitypub:inbox:general:payload:empty' => 'Полезная нагрузка должна быть предоставлена. JSON: %s',
    'activitypub:inbox:general:payload:wrong_type' => 'Неверный тип действия в полезной нагрузке. Должно быть: %s Возврат: %s',
    'activitypub:inbox:general:payload:empty:actor' => 'Нет актера или id в полезной нагрузке: %s',

    'activitypub:inbox:post_save:accept:error' => 'Ошибка сохранения действия Accept на это действие: %s',
    'activitypub:inbox:post_save:move:error' => 'Ошибка сохранения действия Move на это действие: %s',

    // OUTBOX
    'activitypub:outbox:follow:success' => 'Запрос на подписку отправлен',
    'activitypub:outbox:follow:error' => 'Ошибка сохранения действия Follow при создании отношения дружбы: Локальный пользователь - %s, Федеративный пользователь - %s',
    'activitypub:outbox:join:success' => 'Запрос на присоединение отправлен',
    'activitypub:outbox:join:error' => 'Ошибка сохранения действия Join при создании членства: Локальный пользователь - %s, Федеративная группа - %s',
    'activitypub:outbox:undo:error' => 'Ошибка сохранения действия Undo при удалении отношения дружбы: Локальный пользователь - %s, Федеративный пользователь - %s',
    'activitypub:outbox:post_proccess:announce:error' => 'Ошибка пост-обработки действия Announce на это действие: %s',
    'activitypub:outbox:import_feed:created' => '%s FederatedObject было создано из URL: %s',
    'activitypub:outbox:import_feed:error:outbox_url' => 'ActivityPub не удалось найти страницу исходящей. URL: %s',
    'activitypub:outbox:import_feed:error:first_page' => 'ActivityPub не удалось найти первую страницу исходящей. URL: %s',

    // ACTIVITY
    'item:object:activitypub_activity' => 'Действие ActivityPub',
    'collection:object:activitypub_activity' => 'Действия ActivityPub',
    'activitypub_activity:none' => 'Действия ActivityPub не найдены.',
    'activitypub_activity:count' => 'Элементов в очереди: %s',

    'activitypub:activitypub_activity' => 'Действие ActivityPub %s',
    'activitypub:activitypub_activity:save:error' => 'Не удалось сохранить действие ActivityPub на %s',

    'activitypub:activitypub_activity:edit' => 'Редактировать действие',
    'activitypub:activitypub_activity:edit:success' => 'Действие ActivityPub сохранено.',
    'activitypub:activitypub_activity:edit:error' => 'Не удалось сохранить действие ActivityPub.',

    'activitypub:reply:by' => 'Ответ от %s',
    'activitypub:reply:on' => 'Ответ на %s',
    'activitypub:reply:on:this' => 'Это ответ на %s',

    'activitypub:interactions:error' => 'Не удалось найти вашу конечную точку подписки.',
    'activitypub:interactions:no_object' => 'Не удалось найти объект.',
    'activitypub:interactions:no_valid' => 'Идентификатор актера недействителен.',
    'activitypub:interactions:domain' => 'Удаленный экземпляр заблокирован.',
    'activitypub:interactions:no_type' => 'Не удалось найти тип объекта.',
    'activitypub:interactions:activity' => 'Не удалось сохранить действие ActivityPub. Пожалуйста, попробуйте еще раз.',
    'activitypub:interactions:success' => 'Вы успешно отправили запрос %s. Пожалуйста, подождите ответа. Вы будете уведомлены об этом.',

    'activitypub:resolve:service:domain_blocked' => 'Домен %s заблокирован глобально.',
    'activitypub:resolve:service:invalid_url' => 'URL %s недействителен.',
    'activitypub:resolve:service:bad_response' => 'Некорректный ответ от URL %s',

    'activitypub:private:subject' => 'Новое упоминание из Fediverse',
    'activitypub:private:body' => "%s написал:

%s

<p>%s</p>

Чтобы просмотреть оригинал, нажмите здесь:
%s",

    'activitypub:attachment' => 'Вложение',

    'activitypub:events:activity:delete:error' => 'Ошибка создания действия Delete в исходящей для этого GUID: %s',

    // Collections
    'item:user:federated' => 'Удаленный пользователь',
    'collection:user:federated' => 'Удаленные пользователи',

    'item:group:federated' => 'Удаленная группа',
    'collection:group:federated' => 'Удаленные группы',

    'item:object:federated' => 'Удаленный объект',
    'collection:object:federated' => 'Удаленные объекты',

    'edit:user:federated' => 'Редактировать профиль',

    'activitypub:post:federated' => 'Публикация от %s',
    'activitypub:post:federated:on' => 'на %s',

    'activitypub:object:save:error' => 'Ошибка сохранения объекта на этом: %s',

    'activitypub:search' => 'Поиск в Fediverse',
    'activitypub:search:label' => 'Поиск или вставьте URL',
    'activitypub:search:help' => 'Поиск удаленных действий и актеров. 
Поиск ActivityPub ищет удаленных пользователей как @name@example.com, name@example.com или https://example.com/path_to/user.
Он также ищет удаленные действия, указав URL идентификатора.',
    'activitypub:search:no_results' => 'Нет результатов.',
    'activitypub:search:error:query' => 'Пожалуйста, укажите допустимый поисковый запрос',
    'process:searching' => 'Поиск',
    'activitypub:search:remote_url' => 'Просмотреть по удаленному URL',

    // river
    'river:object:federated:create' => '%s опубликовал %s',
    'river:object:federated:comment' => '%s прокомментировал %s',

    //members
    'collection:user:user:local' => 'Местные',
    'members:title:local' => 'Местные участники',
    'collection:user:user:remote' => 'Удаленные',
    'members:title:remote' => 'Удаленные участники',
];