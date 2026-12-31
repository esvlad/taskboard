# LOG — журнал работы агента

Запись добавляется в конец файла при завершении КАЖДОЙ задачи и при остановке.

## [YYYY-MM-DD HH:MM UTC] TASK-<id> — <название>
- Статус: done | in_progress | blocked
- Сделано: <1–3 строки>
- Изменённые файлы: <список>
- Тесты: <команда> — pass (N тестов) / fail
- Блокеры и решения: <если есть>

## [2026-12-31 02:05 UTC] TASK-T0.1 — Инициализация проекта
- Статус: done
- Сделано: Fortify настроен под вход по логину (username=login, home=/dashboard, регистрация отключена, updateProfileInformation/updatePasswords включены), зарегистрированы Inertia-ответы login/confirm-password. Обновлены модель User (fillable, enum-касты, связь), минимальная миграция users, фабрика и сидер супер-админа (пароль из SUPER_ADMIN_PASSWORD). Маршруты / и /dashboard, заглушки страниц Auth/Login, Auth/ConfirmPassword, Dashboard.
- Изменённые файлы: config/fortify.php, app/Providers/FortifyServiceProvider.php, app/Models/User.php, app/Enums/UserRole.php, app/Enums/UserStatus.php, database/migrations/0001_01_01_000000_create_users_table.php, database/factories/UserFactory.php, database/seeders/SuperAdminSeeder.php, database/seeders/DatabaseSeeder.php, routes/web.php, resources/js/pages/Auth/Login.vue, resources/js/pages/Auth/ConfirmPassword.vue, resources/js/pages/Dashboard.vue, tests/Feature/T01InitializationTest.php, tests/Feature/ExampleTest.php, .env.example, bootstrap/providers.php (форматирование Pint)
- Тесты: php artisan test --filter=T01InitializationTest — pass (6 тестов); php artisan test — pass (8 тестов)
- Блокеры и решения: Пароль супер-админа берётся из env SUPER_ADMIN_PASSWORD; при отсутствии генерируется случайный.

## [2026-12-31 02:20 UTC] TASK-T0.2 — Схема БД, модели, enum-классы
- Статус: done
- Сделано: Созданы миграции всех 15 таблиц контракта (users, projects, project_user, folders, folder_permissions, files, file_deletion_requests, boards, statuses, cards, card_status_history, checklists, checklist_items, comments, comment_histories) с каскадами; удалены лишние миграции 2FA/passkeys. Добавлены enum-классы CardType и FileDeletionStatus (UserRole/UserStatus — в T0.1), модели со связями и фабрики для каждой модели; фабрика Board создаёт ровно один начальный и один завершающий статус.
- Изменённые файлы: database/migrations/2026_12_30_000001..000008_*.php (новые), удалены 2026_12_30_010207_add_two_factor_columns_to_users_table.php и 2026_12_30_010208_create_passkeys_table.php, app/Enums/CardType.php, app/Enums/FileDeletionStatus.php, app/Models/{Project,Folder,FolderPermission,File,FileDeletionRequest,Board,Status,Card,CardStatusHistory,Checklist,ChecklistItem,Comment,CommentHistory}.php, database/factories/{Project,Folder,FolderPermission,File,FileDeletionRequest,Board,Status,Card,CardStatusHistory,Checklist,ChecklistItem,Comment,CommentHistory}Factory.php, tests/Feature/T02SchemaTest.php
- Тесты: php artisan test --filter=T02SchemaTest — pass (8 тестов, 134 проверки); php artisan test — pass (16 тестов); php artisan migrate:fresh --seed — успешно
- Блокеры и решения: MySQL не допускает DEFAULT у TEXT-полей — значения по умолчанию описаний заданы через $attributes в моделях.

## [2026-12-31 02:35 UTC] TASK-T0.3 — Дизайн-система и layout
- Статус: done
- Сделано: Создан AppLayout (тёмный сайдбар с проектами и навигацией, светлая рабочая область, топбар с именем пользователя). Добавлены 11 базовых компонентов (Button, Input, Textarea, Select, Modal, Badge, ProgressBar, Toast, Avatar, ColorPicker, Dot) с JSDoc-описанием интерфейсов. Подключена локализация: lang/ru/{auth,common,validation}.php, переводы передаются через HandleInertiaRequests и читаются хуком useTranslations()/функцией __(). Dashboard и Auth-страницы подключены к layout и переводам.
- Изменённые файлы: resources/js/Layouts/AppLayout.vue, resources/js/Components/*.vue (11 файлов), resources/js/lib/i18n.ts, resources/js/pages/Dashboard.vue, resources/js/pages/Auth/Login.vue, resources/js/pages/Auth/ConfirmPassword.vue, resources/js/types/auth.ts, resources/js/types/global.d.ts, app/Http/Middleware/HandleInertiaRequests.php, lang/ru/auth.php, lang/ru/common.php, lang/ru/validation.php, tests/Feature/T03UiTest.php, .env.example
- Тесты: php artisan test --filter=T03UiTest — pass (4 теста); php artisan test — pass (20 тестов); npm run build — успешно
- Блокеры и решения: Для передачи переводов из lang/ru на клиент добавлено общее свойство translations в HandleInertiaRequests (файл вне исходного списка «Разрешено трогать»).

## [2026-12-31 02:50 UTC] TASK-T1.1 — Вход по логину и паролю
- Статус: done
- Сделано: Настроен Fortify::authenticateUsing (поиск по login, проверка Hash, отказ заблокированному пользователю с сообщением «Аккаунт заблокирован администратором»). Слушатель события Login обновляет last_login_at. Форма входа дополнена чекбоксом «Запомнить меня»; rate limiting Fortify (5 попыток в минуту) подтверждён тестом.
- Изменённые файлы: app/Providers/FortifyServiceProvider.php, resources/js/pages/Auth/Login.vue, lang/ru/auth.php, tests/Feature/Auth/T11LoginTest.php
- Тесты: php artisan test --filter=T11LoginTest — pass (6 тестов); php artisan test — pass (26 тестов); npm run build — успешно
- Блокеры и решения: Remember-кука проверена эмуляцией истечения сессии с recaller-cookie.

## [2026-12-31 03:05 UTC] TASK-T1.2 — Профиль пользователя
- Статус: done
- Сделано: Создана страница Profile/Edit (личные данные, read-only учётные данные с датами регистрации и последнего входа, блоки смены логина и пароля). Добавлены маршруты profile.edit/update/login.update/password.update, контроллер ProfileController и FormRequest-правила: ФИО/контакт, логин unique кроме себя, смена логина и пароля с подтверждением текущего пароля (current_password, подтверждение Fortify confirm-password), PasswordValidationRules.
- Изменённые файлы: routes/web.php, app/Http/Controllers/Profile/ProfileController.php, app/Http/Requests/Profile/{UpdateProfileRequest,UpdateLoginRequest,UpdatePasswordRequest}.php, resources/js/pages/Profile/Edit.vue, lang/ru/profile.php, tests/Feature/Profile/T12ProfileTest.php
- Тесты: php artisan test --filter=T12ProfileTest — pass (9 тестов); php artisan test — pass (35 тестов); npm run build — успешно
- Блокеры и решения: Смена логина на свой текущий не требует пароля; при смене на другой логин требуется current_password.

## [2026-12-31 03:25 UTC] TASK-T1.3 — Управление пользователями
- Статус: done
- Сделано: Добавлен middleware UpdateLastSeen (обновляет last_seen_at, выводит заблокированного пользователя из сессии с редиректом на login) и зарегистрирован в web-группе bootstrap/app.php. Созданы раздел Users: таблица с ФИО, логином, контактом, ролью, статусом, датами, онлайн-точкой; создание пользователя админом; блокировка/активация; предварительная UserPolicy (супер-админа не редактирует никто, admin/manager — по иерархии).
- Изменённые файлы: app/Http/Middleware/UpdateLastSeen.php, app/Policies/UserPolicy.php, app/Http/Controllers/Users/UsersController.php, app/Http/Requests/Users/{CreateUserRequest,UpdateUserStatusRequest}.php, resources/js/pages/Users/Index.vue, lang/ru/users.php, routes/web.php, bootstrap/app.php, tests/Feature/Users/T13UsersTest.php
- Тесты: php artisan test --filter=T13UsersTest — pass (6 тестов); php artisan test — pass (41 тест); npm run build — успешно
- Блокеры и решения: Регистрация middleware выполнена в bootstrap/app.php (в Laravel 13 нет app/Http/Kernel.php); при блокировке сбрасывается remember_token.

## [2026-12-31 03:45 UTC] TASK-T2.1 — Роли и политики: иерархия прав
- Статус: done
- Сделано: В UserRole добавлены managedRoles() и canManage(). Финализирован UserPolicy (управление по иерархии, супер-админ не редактируется и не удаляется никем). Добавлены политики BoardPolicy, StatusPolicy, CardPolicy, CommentPolicy, ProjectPolicy и FilePolicy (архив — только super_admin/admin); auto-discovery Laravel подключил их к моделям.
- Изменённые файлы: app/Enums/UserRole.php, app/Policies/{UserPolicy,BoardPolicy,StatusPolicy,CardPolicy,CommentPolicy,ProjectPolicy,FilePolicy}.php, tests/Feature/Roles/T21RolesTest.php
- Тесты: php artisan test --filter=T21RolesTest — pass (7 тестов, 222 проверки); php artisan test — pass (48 тестов, 587 проверок)
- Блокеры и решения: Модульные политики реализованы по справочной матрице из контракта; уточнения прав проекта/файлов — в задачах T4+.

## [2026-12-31 04:05 UTC] TASK-T3.1 — Сервис файлов
- Статус: done
- Сделано: Реализован FileService::attach (полиморфная привязка к project/board/card/comment, автосоздание дерева папок project → board → card → comment, переименование при коллизии report.pdf → report_1.pdf → report_2.pdf, сохранение файла на локальный диск). Добавлены UploadFileRequest и FileController@store с полиморфными fileable_type/fileable_id, проверкой типов/размера и запретом загрузки наблюдателю; маршрут files.store.
- Изменённые файлы: app/Services/FileService.php, app/Http/Controllers/Files/FileController.php, app/Http/Requests/Files/UploadFileRequest.php, routes/web.php, tests/Feature/Files/T31FileServiceTest.php
- Тесты: php artisan test --filter=T31FileServiceTest — pass (7 тестов); php artisan test — pass (55 тестов, 631 проверка)
- Блокеры и решения: Запрет наблюдателю выполнен проверкой роли в контроллере; детальная матрица прав на папки/файлы — в T4.2.

## [2026-12-31 04:30 UTC] TASK-T3.2 — Сервис комментариев
- Статус: done
- Сделано: Реализован CommentService::create/update/delete (полиморфные комментарии card/board/project, ответы reply_to_id, история правок в comment_histories, флаг is_edited). Добавлены StoreCommentRequest, UpdateCommentRequest, CommentsController (store/update/destroy) с проверкой CommentPolicy и правилом «автор или вышестоящая роль»; маршруты comments.store/update/destroy. Создан базовый Vue-компонент CommentList (список, форма, ответы, редактирование).
- Изменённые файлы: app/Services/CommentService.php, app/Http/Controllers/Comments/CommentsController.php, app/Http/Requests/Comments/{StoreCommentRequest,UpdateCommentRequest}.php, resources/js/pages/Comments/CommentList.vue, lang/ru/comments.php, routes/web.php, tests/Feature/Comments/T32CommentServiceTest.php
- Тесты: php artisan test --filter=T32CommentServiceTest — pass (8 тестов); php artisan test — pass (63 теста, 673 проверки); npm run build — успешно
- Блокеры и решения: Добавлен lang/ru/comments.php (файл вне списка задачи) для русской локализации компонента.

## [2026-12-31 05:00 UTC] TASK-T4.1 — Проекты: CRUD и участники
- Статус: done
- Сделано: Реализованы ProjectController (index/store/show/update/destroy + добавление/удаление участников), FormRequest-правила и обновлённая ProjectPolicy (создание/редактирование только super_admin/admin, добавление/удаление участников по иерархии canManage). При создании проекта транзакционно создаётся корневая папка (folderable=project, parent_id=null). Созданы Vue-страницы Projects/Index и Projects/Show с вкладками «Доски», «Файлы», «Участники».
- Изменённые файлы: app/Policies/ProjectPolicy.php, app/Http/Controllers/Projects/ProjectController.php, app/Http/Requests/Projects/{StoreProjectRequest,UpdateProjectRequest,AddParticipantRequest}.php, resources/js/pages/Projects/{Index,Show}.vue, lang/ru/projects.php, routes/web.php, tests/Feature/Projects/T41ProjectsTest.php
- Тесты: php artisan test --filter=T41ProjectsTest — pass (7 тестов, 104 проверки); php artisan test — pass (70 тестов, 777 проверок); npm run build — успешно
- Блокеры и решения: Добавлен lang/ru/projects.php (вне списка задачи) для русской локализации; участники управляются по UserRole::canManage (совпадает с контрактом иерархии).

## [2026-12-31 05:35 UTC] TASK-T4.2 — Файлы проекта: папки, права, заявки
- Статус: done
- Сделано: Добавлена FolderPolicy (наблюдателю раздел скрыт, создание/переименование/права — super_admin/admin, загрузка — по folder_permissions, заявки — не наблюдателю, обработка/удаление — manager+). Реализован ProjectFilesController (страница файлов, создание/переименование папок, управление правами, загрузка через FileService, заявки на удаление, approve/reject с decided_by/decided_at и архивированием файла при approve, прямое удаление в архив). Созданы запросы, маршруты projects.files.*, Vue-страница Projects/Files/Index; вкладка «Файлы» скрыта для наблюдателя (Show.vue + prop can_view_files).
- Изменённые файлы: app/Policies/FolderPolicy.php, app/Http/Controllers/Projects/Files/ProjectFilesController.php, app/Http/Requests/Projects/Files/*.php (7 файлов), resources/js/pages/Projects/Files/Index.vue, resources/js/pages/Projects/Show.vue, app/Http/Controllers/Projects/ProjectController.php, lang/ru/files.php, routes/web.php, tests/Feature/Projects/FilesTest.php
- Тесты: php artisan test --filter=FilesTest — pass (6 тестов, 87 проверок); php artisan test — pass (76 тестов, 864 проверки); npm run build — успешно
- Блокеры и решения: Файл при approve заявки помечается is_archived=true и мягко удаляется (deleted_at); архивный UI/восстановление — в T4.3. Изменены ProjectController и Show.vue для передачи/скрытия вкладки файлов наблюдателю; добавлен lang/ru/files.php.

## [2026-12-31 06:05 UTC] TASK-T4.3 — Архив файлов
- Статус: done
- Сделано: FilePolicy дополнена методами viewArchive/restore (только admin/super_admin). Создан ArchiveController: список архивных файлов проекта (withTrashed, is_archived=true) с датой удаления и восстановление (is_archived=false, deleted_at=null). Добавлены маршруты projects.files.archive.index/restore, Vue-страница Projects/Files/Archive и ссылка «Архив» для admin/super_admin на странице файлов.
- Изменённые файлы: app/Policies/FilePolicy.php, app/Http/Controllers/Projects/Files/ArchiveController.php, resources/js/pages/Projects/Files/Archive.vue, resources/js/pages/Projects/Files/Index.vue, app/Http/Controllers/Projects/Files/ProjectFilesController.php, lang/ru/files.php, routes/web.php, tests/Feature/Projects/ArchiveTest.php
- Тесты: php artisan test --filter=ArchiveTest — pass (5 тестов, 103 проверки); php artisan test — pass (81 тест, 967 проверок); npm run build — успешно
- Блокеры и решения: Восстановление использует withTrashed-поиск по id, так как мягко удалённые файлы не резолвятся стандартным route binding; доступ к архиву проверяется через FilePolicy.

## [2026-12-31 06:45 UTC] TASK-T5.1 — Доски проекта
- Статус: done
- Сделано: Финализирована BoardPolicy (создание/редактирование — super_admin/admin/manager, удаление — только super_admin/admin, просмотр — все). Реализованы BoardController (CRUD досок проекта, настройки settings с employees_can_manage_cards=true по умолчанию, автосоздание корневой папки проекта при отсутствии и автопапки доски folderable=board внутри папки проекта) и BoardFilesController (файловый раздел доски с загрузкой в папки доски через FileService и правами folder_permissions). Добавлены маршруты projects.boards.*, Vue-страницы Boards/Index, Boards/Show (вкладки «Статусы», «Карточки», «Файлы»), Boards/Files/Index; список досок в проектной вкладке «Доски».
- Изменённые файлы: app/Policies/BoardPolicy.php, app/Policies/FolderPolicy.php, app/Http/Controllers/Projects/Boards/{BoardController,BoardFilesController}.php, app/Http/Requests/Projects/Boards/{StoreBoardRequest,UpdateBoardRequest,UploadBoardFileRequest}.php, resources/js/pages/Projects/Boards/{Index,Show,Files/Index}.vue, resources/js/pages/Projects/Show.vue, app/Http/Controllers/Projects/ProjectController.php, lang/ru/boards.php, routes/web.php, tests/Feature/Boards/T51BoardsTest.php, tests/Feature/Roles/T21RolesTest.php (ожидание удаления доски приведено к финальной матрице T5.1)
- Тесты: php artisan test --filter=T51BoardsTest — pass (5 тестов, 97 проверок); php artisan test — pass (86 тестов, 1064 проверки); npm run build — успешно
- Блокеры и решения: FolderPolicy расширена приёмом Project|Board; ProjectController/Show.vue дополнены списком досок; матрица T2.1 по удалению доски уточнена согласно контракту T5.1.

## [2026-12-31 07:20 UTC] TASK-T6.1 — Статусы канбан
- Статус: done
- Сделано: В Status добавлен scopeVisibleTo (фильтрация скрытых для роли статусов на бэкенде) и isHiddenFor. StatusPolicy дополнена reorder (создание/правка/удаление/сортировка — super_admin/admin/manager). Реализован StatusController (index/store/update/reorder/destroy) с валидацией hex-цвета, drag-сортировкой позиций, защитой is_initial/is_final от удаления (422) и обязательным статусом-приёмником при удалении статуса с карточками (перенос карточек + запись card_status_history). При создании доски теперь создаются начальный и завершённый статусы; на странице доски статусы фильтруются для роли. Добавлены маршруты boards.statuses.*, Vue-панель Boards/Statuses/Index (drag, color-picker, чекбоксы hidden_for, удаление с переносом), lang/ru/statuses.php.
- Изменённые файлы: app/Models/Status.php, app/Models/CardStatusHistory.php (исправлено имя таблицы по контракту), app/Policies/StatusPolicy.php, app/Http/Controllers/Boards/Statuses/StatusController.php, app/Http/Requests/Boards/Statuses/*.php (4 файла), app/Http/Controllers/Projects/Boards/BoardController.php, resources/js/pages/Boards/Statuses/Index.vue, resources/js/pages/Projects/Boards/Show.vue, lang/ru/statuses.php, routes/web.php, tests/Feature/Statuses/T61StatusesTest.php
- Тесты: php artisan test --filter=T61StatusesTest — pass (7 тестов, 121 проверка); php artisan test — pass (93 теста, 1185 проверок); npm run build — успешно
- Блокеры и решения: Исправлено имя таблицы CardStatusHistory (card_status_history), выявленное тестом переноса карточек; BoardController и страница доски дополнены статусами (вне списка задачи).

## [2026-12-31 08:00 UTC] TASK-T7.1 — Карточки и drag&drop
- Статус: done
- Сделано: CardPolicy учитывает employees_can_manage_cards (employee не управляет карточками при false, observer никогда; manager+ всегда). Реализован CardController (index канбана по видимым статусам, store/update/destroy, move между статусами с записью card_status_history, reorder позиций внутри статуса). Добавлены запросы, маршруты boards.cards.*, канбан-страница Boards/Board.vue с drag&drop на нативных HTML5-событиях (без новой зависимости), бейджами типа и модальными формами создания/редактирования, lang/ru/cards.php; вкладка «Карточки» на странице доски ведёт на канбан.
- Изменённые файлы: app/Policies/CardPolicy.php, app/Http/Controllers/Boards/Cards/CardController.php, app/Http/Requests/Boards/Cards/*.php (4 файла), resources/js/pages/Boards/Board.vue, resources/js/pages/Projects/Boards/Show.vue, lang/ru/cards.php, routes/web.php, database/factories/BoardFactory.php (settings по умолчанию true по контракту), tests/Feature/Cards/T71CardsTest.php
- Тесты: php artisan test --filter=T71CardsTest — pass (7 тестов, 115 проверок); php artisan test — pass (100 тестов, 1300 проверок); npm run build — успешно
- Блокеры и решения: Drag&drop реализован нативными HTML5-событиями без установки vue-draggable/SortableJS (изменение зависимостей не согласовано); при создании карточки пишется история с from_status_id=null.

## [2026-12-31 08:40 UTC] TASK-T7.2 — Чек-листы карточек
- Статус: done
- Сделано: Реализован ChecklistController (CRUD чек-листов и пунктов в рамках карточки, права через CardPolicy::update): создание с created_at, отметка пункта заполняет completed_at, снятие обнуляет; при отметке всех пунктов заполняется closed_at чек-листа, при снятии/добавлении незавершённого — сбрасывается. В CardController добавлена отдача checklists с items и progress (0–100). Созданы компоненты ChecklistSection, ChecklistCard, ChecklistProgress (прогресс через ProgressBar) и подключены в модальное окно карточки на канбане; lang/ru/checklists.php.
- Изменённые файлы: app/Http/Controllers/Cards/Checklists/ChecklistController.php, app/Http/Requests/Cards/Checklists/*.php (4 файла), resources/js/Components/{ChecklistSection,ChecklistCard,ChecklistProgress}.vue, resources/js/pages/Boards/Board.vue, app/Http/Controllers/Boards/Cards/CardController.php, lang/ru/checklists.php, routes/web.php, tests/Feature/Checklists/T72ChecklistsTest.php
- Тесты: php artisan test --filter=T72ChecklistsTest — pass (5 тестов, 70 проверок); php artisan test — pass (105 тестов, 1370 проверок); npm run build — успешно
- Блокеры и решения: Маршруты чек-листов (boards.cards.checklists.*) добавлены в routes/web.php вне списка задачи; интеграция секции в Board.vue и выдача checklists в CardController также вне списка, но необходимы для UI и теста прогресса.

## [2026-12-31 09:30 UTC] TASK-T7.3 — Задачи: ответственный, сроки, время
- Статус: done
- Сделано: Реализован TaskFieldsController и TaskUpdateRequest: обновление assignee_id (только manager/admin/super_admin, employee/observer — 403) и due_date; start/stop/close с заполнением started_at, суммированием spent_seconds (в том числе при нескольких стартах) и закрытием closed_at; замена ответственного не меняет остальные поля; endpoints запрещены для type=note. В CardController в данные канбана добавлены поля задачи, история перемещений (status_history по card_status_history с названиями статусов и автором), список ответственных и флаг can_assign. Создан компонент TaskFields.vue (назначение ответственного, срок, таймер с накоплением, старт/стоп/закрытие, timeline) и подключён в модальное окно задачи; lang/ru/tasks.php.
- Изменённые файлы: app/Http/Controllers/Cards/TaskFieldsController.php, app/Http/Requests/Cards/TaskUpdateRequest.php, app/Http/Controllers/Boards/Cards/CardController.php, resources/js/Components/TaskFields.vue, resources/js/pages/Boards/Board.vue, lang/ru/tasks.php, routes/web.php, tests/Feature/Cards/TaskTest.php
- Тесты: php artisan test --filter=TaskTest — pass (6 тестов, 64 проверки); php artisan test — pass (111 тестов, 1434 проверки); npm run build — успешно
- Блокеры и решения: started_at трактуется как старт текущего запуска таймера (stop обнуляет, close сохраняет), spent_seconds накапливается событиями stop/close без отдельного пинга; типизация elapsedSeconds исправлена на CarbonInterface из-за CarbonImmutable в тестах.

## [2026-12-31 10:10 UTC] TASK-T7.4 — Настройка доски: запрет сотрудникам
- Статус: done
- Сделано: Создан SettingsController (GET/PUT boards.settings.edit/update): страница настроек доступна всем (read-only для employee/observer), изменение — manager/admin/super_admin через BoardPolicy::update; валидация boolean для employees_can_manage_cards и сохранение в settings.json. Создана Vue-страница Boards/Settings.vue с переключателем и read-only подсказкой; ссылка «Настройки доски» добавлена на страницу доски. CardPolicy уже учитывает флаг (employee при false получает 403 на create/update/delete/move карточек, просмотр канбана остаётся).
- Изменённые файлы: app/Http/Controllers/Boards/SettingsController.php, resources/js/pages/Boards/Settings.vue, resources/js/pages/Projects/Boards/Show.vue, lang/ru/boards.php, routes/web.php, tests/Feature/Boards/SettingsTest.php
- Тесты: php artisan test --filter=SettingsTest — pass (4 теста, 116 проверок); php artisan test — pass (115 тестов, 1550 проверок); npm run build — успешно
- Блокеры и решения: Отдельного изменения CardPolicy не потребовалось — флаг employees_can_manage_cards уже учитывался после T7.1; ссылка на настройки и ключи локализации добавлены вне списка задачи.

## [2026-12-31 11:20 UTC] TASK-T8.1 — Интеграция комментариев и файлов в UI
- Статус: done
- Сделано: Созданы компоненты Comments.vue (список, форма, ответы, редактирование, история правок, поле файла) и Attachments.vue (загрузка через /files/FileService, список файлов, дерево папок, скрытие раздела при canView=false). Компоненты встроены в карточку (модальное окно канбана), доску (вкладки «Файлы» и «Комментарии») и проект (вкладки «Файлы» и «Комментарии»). В CommentsController добавлена загрузка файла вместе с комментарием (дерево project→board→card→comment) и наследование прав карточки; в FileController — проверка прав карточки/комментария карточки; контроллеры Project/Board/Card отдают comments, files, folders, can_comment, can_attach, can_view_files (для наблюдателя файлы пустые).
- Изменённые файлы: resources/js/Components/{Comments,Attachments}.vue, resources/js/pages/Boards/Board.vue, resources/js/pages/Projects/Show.vue, resources/js/pages/Projects/Boards/Show.vue, app/Http/Controllers/Comments/CommentsController.php, app/Http/Controllers/Files/FileController.php, app/Http/Controllers/Projects/ProjectController.php, app/Http/Controllers/Projects/Boards/BoardController.php, app/Http/Controllers/Boards/Cards/CardController.php, app/Http/Requests/Comments/StoreCommentRequest.php, lang/ru/comments.php, lang/ru/files.php, tests/Feature/Integration/T81IntegrationTest.php
- Тесты: php artisan test --filter=T81IntegrationTest — pass (4 теста, 184 проверки); php artisan test — pass (119 тестов, 1734 проверки); npm run build — успешно
- Блокеры и решения: Проверка прав карточки применена к комментариям и файлам карточки (employee при employees_can_manage_cards=false получает 403), наблюдателю возвращаются пустые files/folders и can_comment=false; правки контроллеров и запросов вне списка задачи необходимы для сквозной интеграции.

## [2026-12-31 12:40 UTC] TASK-T8.2 — Дашборд и навигация
- Статус: done
- Сделано: Создан DashboardController: проекты пользователя по project_user, счётчики карточек по видимым статусам, последние активные карточки (не закрытые, не в финальном статусе) с URL перехода, последняя активность по card_status_history, флаг can_create_project и ссылка на проекты. Переписана страница Dashboard.vue (пустое состояние с призывом создать проект, карточки проектов со счётчиками статусов, последние карточки, активность). AppLayout дополнен рабочим сайдбаром (проекты из общего prop sidebarProjects, пункт «Пользователи» по правам, активные состояния, хлебные крошки) и поддержкой breadcrumbs; хлебные крошки добавлены на страницы проекта и доски.
- Изменённые файлы: app/Http/Controllers/DashboardController.php, resources/js/pages/Dashboard.vue, resources/js/Layouts/AppLayout.vue, app/Http/Middleware/HandleInertiaRequests.php (sidebarProjects), resources/js/types/{auth,global.d}.ts, resources/js/pages/Projects/{Show.vue,Boards/Show.vue}, lang/ru/dashboard.php, routes/web.php, tests/Feature/DashboardTest.php
- Тесты: php artisan test --filter=DashboardTest — pass (4 теста, 93 проверки); php artisan test — pass (123 теста, 1827 проверок); npm run build — успешно
- Блокеры и решения: Для рабочего сайдбара на всех страницах список проектов передаётся через HandleInertiaRequests; маршрут dashboard переведён на контроллер, добавлены lang/ru/dashboard.php и breadcrumbs на страницы проекта/доски (вне списка задачи).

## [2026-12-31 13:40 UTC] TASK-T8.3 — Финальный e2e-прогон
- Статус: done
- Сделано: Написан сквозной Pest-тест полного сценария (tests/Feature/E2E/FullScenarioTest.php): super_admin создаёт admin → admin manager → manager employee/observer; проект с участниками всех ролей и корневой папкой; доска со статусами и скрытием для employee/observer и manager; карточки task/note, drag&drop, reorder, история перемещений; поля задачи/таймер/закрытие; чек-лист с прогрессом; папка проекта, права загрузки, коллизия имён; комментарий с вложением в дереве project→board→card→comment, ответ и история правки; заявка на удаление, approve/архив, просмотр архива и восстановление; переключатель employees_can_manage_cards (403 сотруднику/наблюдателю, read-only канбан); дашборд со счётчиками видимых карточек.
- Изменённые файлы: tests/Feature/E2E/FullScenarioTest.php
- Тесты: php artisan test --filter=FullScenarioTest — pass (1 тест, 278 проверок); php artisan test — pass (124 теста, 2105 проверок); npm run build — успешно; vendor/bin/pint --dirty — pass
- Блокеры и решения: Новых дефектов в ходе финального прогона не выявлено; ранее найденный и исправленный дефект (имя таблицы CardStatusHistory = card_status_history) учтён в T6.1. Все 22 задачи PROGRESS.md закрыты (done).

