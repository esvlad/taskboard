# Контракт БД (фиксируется в T0.2, менять запрещено)

Все таблицы на связи внешних ключей + каскадное удаление по иерархии владения.

## users
`id`, `login` (unique), `password`, `last_name`, `first_name`, `patronymic`, `contact`,
`role` (enum: super_admin/admin/manager/employee/observer), `status` (enum: active/blocked),
`registered_at`, `last_login_at` (nullable), `last_seen_at` (nullable).
Регистрация Fortify отключена; супeр-админ создаётся сидером.

## projects
`id`, `name`, `description`, `created_by` (FK users).

## project_user
`project_id`, `user_id` (уникальная пара). Роль внутри проекта = глобальная роль пользователя.

## folders
`id`, `folderable_type`, `folderable_id` (полиморф: project, board), `parent_id` (self-FK, nullable),
`name`. Дерево папок сущности.

## folder_permissions
`folder_id`, `role` (enum UserRole), `can_upload` (bool). Кто в какую папку может грузить.

## files
`id`, `name`, `original_name`, `path`, `fileable_type`, `fileable_id` (полиморф: project, board,
card, comment), `folder_id` (nullable FK folders), `uploaded_by`, `is_archived` (bool),
`deleted_at`, `created_at`.

## file_deletion_requests
`id`, `file_id`, `user_id`, `reason` (text), `status` (enum: pending/approved/rejected),
`decided_by` (nullable), `decided_at` (nullable).

## boards
`id`, `project_id`, `name`, `description`, `settings` (json: ключ `employees_can_manage_cards`, bool).

## statuses
`id`, `board_id`, `name`, `color` (hex), `position` (int), `is_initial` (bool),
`is_final` (bool), `hidden_for` (json: массив ролей UserRole). Начальный и завершающий
статусы нельзя удалить (переименование/цвет/скрытие — можно).

## cards
`id`, `board_id`, `status_id`, `type` (enum: task/note), `title`, `description`,
`assignee_id` (nullable FK users), `due_date` (nullable), `started_at` (nullable),
`closed_at` (nullable), `spent_seconds` (int, default 0), `created_by`, `position`.

## card_status_history
`id`, `card_id`, `from_status_id` (nullable), `to_status_id`, `user_id`, `changed_at`.

## checklists
`id`, `card_id`, `name`, `created_at`, `closed_at` (nullable — время закрытия последнего пункта).

## checklist_items
`id`, `checklist_id`, `text`, `is_done` (bool), `created_at`, `completed_at` (nullable).

## comments
`id`, `user_id`, `reply_to_id` (nullable FK comments), `commentable_type`, `commentable_id`
(полиморф: card, board, project), `body` (text), `is_edited` (bool), `created_at`, `updated_at`.

## comment_histories
`id`, `comment_id`, `old_body`, `new_body`, `changed_at`.

## Связи и сервисные контракты

- `FileService::attach(Model $fileable, UploadedFile $file, ?Folder $folder = null): File` —
  полиморфная привязка, автодерево папок, переименование при коллизии (`name_1.ext`, `_2`, …).
- `CommentService::create(Model $commentable, User $user, string $body, ?int $replyTo): Comment`.
- Перемещение карточки всегда пишет строку в `card_status_history`.
- Права на файлы/папки наследуются от сущности-владельца; наблюдатель файлы не видит никогда.
