# Tasks

Обязательства по стадиям приведены в [инструкции координатору](README.md). Точные пути и команды ниже совпадают с [PLAN.json](PLAN.json). Порядок навыков в таблицах обязателен. Прочитайте каждый назначенный SKILL.md до применения, используйте только указанные моменты applyAt. Статус и фактическое использование фиксирует координатор.

## TASK-001 · Сверить предметные сценарии с ТЗ

Сверить ТЗ и решения по кассе с завершёнными этапами сборки и качества. Отделить проверенные инструменты от предстоящих сценариев покупки, лута и повторов.

- stage — `000`
- agentRole — `business_system`
- executionMode — `read_only_subagent`
- verificationMode — `inspection`
- dependsOn — —
- requirementIds — `REQ-001`, `REQ-002`, `REQ-003`, `REQ-004`, `REQ-005`, `REQ-007`, `REQ-008`, `REQ-011`
- acceptanceIds — `AC-001`, `AC-002`, `AC-004`, `AC-005`, `AC-006`, `AC-007`, `AC-008`, `AC-009`, `AC-010`, `AC-011`, `AC-012`, `AC-013`, `AC-014`, `AC-015`, `AC-020`, `AC-021`, `AC-022`, `AC-023`, `AC-024`, `AC-025`, `AC-032`

Пути не назначены. Списки ownedPaths, createPaths и deletePaths пусты.

### Проверки

**CHECK-001** · `inspection` · `Сверка предметных сценариев и решений с ТЗ после этапа 1.1`

Определены недостающие сценарии и проверяемые бизнес-правила.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `analysis` | ограничить объём ТЗ | список необходимого |
| `domain-modeling` | `analysis` | разобрать предметные правила | инварианты и критерии приёмки |

## TASK-002 · Проследить запросы от браузера до БД

Сверить границы API и клиента, текущие команды Docker и файлы, изменённые при переносе инструментов качества. Перераспределить пути с учётом готовых целей Makefile.

- stage — `000`
- agentRole — `architecture_codebase`
- executionMode — `read_only_subagent`
- verificationMode — `inspection`
- dependsOn — —
- requirementIds — `REQ-001`, `REQ-002`, `REQ-005`, `REQ-009`, `REQ-011`
- acceptanceIds — `AC-001`, `AC-003`, `AC-004`, `AC-013`, `AC-026`, `AC-027`, `AC-028`, `AC-029`, `AC-032`

Пути не назначены. Списки ownedPaths, createPaths и deletePaths пусты.

### Проверки

**CHECK-002** · `inspection` · `Сверка границ приложений, владения файлами и команд после этапа 1.1`

Определены владельцы файлов и порядок интеграции без пересечений.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `analysis` | найти повторно используемую сборку | минимальные изменения |
| `codebase-design` | `analysis` | проследить связи | точные места интеграции обоих приложений |

## TASK-003 · Проверить риски ложного успеха

Проверить порядок TDD, изоляцию гонок и браузерных тестов, разделение проверок и автоисправлений, учёт неуспешных попыток по замечанию B2.

- stage — `000`
- agentRole — `qa_risk`
- executionMode — `read_only_subagent`
- verificationMode — `inspection`
- dependsOn — —
- requirementIds — `REQ-001`, `REQ-005`, `REQ-006`, `REQ-008`, `REQ-010`, `REQ-011`
- acceptanceIds — `AC-003`, `AC-014`, `AC-015`, `AC-016`, `AC-017`, `AC-018`, `AC-019`, `AC-024`, `AC-025`, `AC-030`, `AC-031`, `AC-032`

Пути не назначены. Списки ownedPaths, createPaths и deletePaths пусты.

### Проверки

**CHECK-003** · `inspection` · `Анализ проверок FAST_STRICT/2, изоляции стендов и учёта попыток по замечанию этапа 1.1`

Указаны воспроизводимые проверки с наблюдаемыми условиями RED и GREEN.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `analysis` | исключить лишние прогоны | минимальные проверки |
| `testing-best-practices` | `analysis` | проверить качество тестов | реальные проверки гонок, повтора и UI |
| `tdd` | `analysis` | проверить порядок RED GREEN QA | исполнимые команды по стадиям |

## TASK-004 · Зафиксировать исходное состояние

Сформировать новый манифест после этапа 1.1. Сверить SHA-256 всех существующих ownedPaths в побайтовом порядке. Новые пути обозначить MISSING. Сохранить историю первой ревизии.

- stage — `001`
- agentRole — `orchestrator`
- executionMode — `orchestrator`
- verificationMode — `inspection`
- dependsOn — `TASK-001`, `TASK-002`, `TASK-003`
- requirementIds — `REQ-011`
- acceptanceIds — `AC-032`

Пути не назначены. Списки ownedPaths, createPaths и deletePaths пусты.

### Проверки

**CHECK-004** · `inspection` · `Сверка исходных SHA-256 и MISSING второй ревизии с проектом после этапа 1.1`

Манифест соответствует всем путям плана до выдачи прав записи.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `design`, `verification` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `business-task-to-delivery-plan` | `design`, `verification` | Связать ТЗ и выводы аналитиков. | У каждого требования есть критерий и проверка. |
| `writing-plans` | `design`, `verification` | Зафиксировать последовательность действий. | Задачи имеют точные команды, зависимости и файлы. |
| `architect-review` | `design`, `verification` | Проверить границы модулей и риски согласованности. | Назначены владельцы правил и проверок. |
| `codebase-design` | `design`, `verification` | Сверить зависимости и интерфейсы. | Запросы и данные проходят через согласованные точки входа. |

## TASK-005 · Реализовать четыре маршрута и атомарный учёт

Начать с проверок HTTP до обращения к новым таблицам. Добавить миграцию и демоданные. В одной транзакции Action зарезервировать ключ через INSERT … ON CONFLICT DO NOTHING, при конфликте отдельным запросом прочитать результат и сверить отпечаток. Для новой операции блокировать героя, затем при покупке товар через FOR UPDATE. Проверить остаток, класс, скидку и кошелёк в этом порядке. Сохранить итог или бизнес-отказ до фиксации транзакции. Для гонок подготовить данные отдельным соединением вне транзакции RefreshDatabase, запустить два PHP-процесса через HTTP-ядро, дождаться наблюдаемой блокировки с таймаутом, включая цепочку ожидания уникального ключа. Освободить блокировки и удалить фикстуры в finally. Сохранить правила Rector, Pint и PHPStan и действующие Composer-скрипты. Файлы IDE Helper в поставку не включать.

- stage — `002`
- agentRole — `backend_tdd`
- executionMode — `writer`
- verificationMode — `tdd`
- dependsOn — `TASK-004`
- requirementIds — `REQ-001`, `REQ-002`, `REQ-003`, `REQ-004`, `REQ-005`, `REQ-006`, `REQ-009`, `REQ-010`
- acceptanceIds — `AC-001`, `AC-002`, `AC-004`, `AC-005`, `AC-006`, `AC-007`, `AC-008`, `AC-009`, `AC-010`, `AC-011`, `AC-012`, `AC-013`, `AC-014`, `AC-015`, `AC-016`, `AC-017`, `AC-018`, `AC-019`, `AC-026`, `AC-030`

### Файлы

Все строки входят в ownedPaths. Добавления входят в createPaths, удаления — в deletePaths. Пустая группа означает пустой список.

| Путь | Действие |
| --- | --- |
| `backend/app/Actions/CollectLoot.php` | Создать |
| `backend/app/Actions/PlaceOrder.php` | Создать |
| `backend/app/DTO/AdventurerDTO.php` | Создать |
| `backend/app/DTO/ItemDTO.php` | Создать |
| `backend/app/DTO/OperationResultDTO.php` | Создать |
| `backend/app/Http/Controllers/AdventurersController.php` | Создать |
| `backend/app/Http/Controllers/LootController.php` | Создать |
| `backend/app/Http/Controllers/MenuController.php` | Создать |
| `backend/app/Http/Controllers/OrderController.php` | Создать |
| `backend/app/Http/Requests/LootRequest.php` | Создать |
| `backend/app/Http/Requests/OrderRequest.php` | Создать |
| `backend/app/Http/Resources/AdventurerResource.php` | Создать |
| `backend/app/Http/Resources/ItemResource.php` | Создать |
| `backend/app/Http/Resources/LootResource.php` | Создать |
| `backend/app/Http/Resources/OperationErrorResource.php` | Создать |
| `backend/app/Http/Resources/OrderResource.php` | Создать |
| `backend/app/Repositories/AdventurerRepository.php` | Создать |
| `backend/app/Repositories/ItemRepository.php` | Создать |
| `backend/app/Repositories/OperationRepository.php` | Создать |
| `backend/app/Services/TavernCatalog.php` | Создать |
| `backend/database/migrations/2026_12_17_000001_create_tavern_tables.php` | Создать |
| `backend/routes/api.php` | Изменить |
| `backend/tests/Feature/TavernApiTest.php` | Создать |
| `backend/tests/Feature/TavernConcurrencyTest.php` | Создать |
| `backend/tests/Support/TavernRequestWorker.php` | Создать |

### Проверки

**CHECK-005** · `tdd` · `make dev-test-filter filter=TavernApiTest`

RED при отсутствии маршрутов. GREEN и QA подтверждают списки, демо, ввод, приоритеты отказов, округление, чек, лут, сохранённые ответы, конфликт ключа и откат.

**CHECK-006** · `tdd` · `make dev-test-filter filter=TavernConcurrencyTest`

RED на недоступной операции до создания фикстур. GREEN и QA подтверждают реальное перекрытие четырёх пар запросов и конечные значения балансов и остатков.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `red`, `green`, `refactor`, `verification` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `laravel-development` | `red`, `green`, `refactor`, `verification` | Согласовать работу с Laravel 13 и локальным Boost. | Подтверждены версии, документация и границы приложения. |
| `php-best-practices` | `red`, `green`, `refactor`, `verification` | Сохранить строгие типы и PSR-4. | PHP 8.5 проходит статический анализ. |
| `laravel-best-practices` | `red`, `green`, `refactor`, `verification` | Применить локальные правила к затронутым путям. | Обработка запросов соответствует правилам проекта. |
| `laravel:routes-best-practices` | `red`, `green`, `refactor`, `verification` | Сверить методы, префиксы и параметры. | Пути API совпадают с ТЗ. |
| `openapi` | `red`, `green`, `refactor`, `verification` | Зафиксировать публичный контракт. | Входы, ответы и ошибки определены в схеме. |
| `laravel:tdd-with-pest` | `red`, `green`, `refactor`, `verification` | Связать HTTP-поведение с RED и GREEN. | Одна и та же проверка подтверждает появление нужного поведения. |
| `pest-testing` | `red`, `green`, `refactor`, `verification` | Сформулировать русские сценарии Pest. | Наблюдаемые ответы проверяются через HTTP. |
| `laravel-testing` | `red`, `green`, `refactor`, `verification` | Изолировать тестовые запросы. | Рабочая БД не используется. |
| `testing-best-practices` | `red`, `green`, `refactor`, `verification` | Проверить граничные случаи по независимым ожиданиям. | Падения показывают конкретное расхождение с контрактом. |
| `postgresql-best-practices` | `red`, `green`, `refactor`, `verification` | Проверить транзакции, ограничения и изоляцию. | Защищены остаток, баланс и уникальность операции. |
| `laravel:quality-checks` | `refactor`, `verification` | Проверить качество PHP средствами проекта. | Подтверждены тесты, типы и форматирование. |

## TASK-006 · Добавить кассу на главную страницу

Сначала проверить существующий Tavern через MSW. На GREEN добавить react-hook-form и @hookform/resolvers, обновить pnpm-lock.yaml существующей командой make dev-frontend-lock. Сохранить ESLint 9, сортировку импортов и экспортов и доступ к API только через shared/api/public. Использовать общий QueryProvider для кассы и диагностики, адаптировать тест HealthStatus. После генерации подключить публичные обёртки. Хранить выбранные ID и снимок неопределённой операции, отображать чек и ошибки независимо от обновления списков. На широком экране разместить меню и покупку рядом, на мобильном в одну колонку.

- stage — `002`
- agentRole — `frontend_tdd`
- executionMode — `writer`
- verificationMode — `tdd`
- dependsOn — `TASK-004`
- requirementIds — `REQ-004`, `REQ-007`, `REQ-008`, `REQ-009`, `REQ-010`
- acceptanceIds — `AC-010`, `AC-020`, `AC-021`, `AC-022`, `AC-023`, `AC-024`, `AC-025`, `AC-028`, `AC-029`, `AC-031`

### Файлы

Все строки входят в ownedPaths. Добавления входят в createPaths, удаления — в deletePaths. Пустая группа означает пустой список.

| Путь | Действие |
| --- | --- |
| `frontend/package.json` | Изменить |
| `frontend/pnpm-lock.yaml` | Изменить |
| `frontend/src/app/globals.css` | Изменить |
| `frontend/src/app/layout.tsx` | Изменить |
| `frontend/src/zones/web/counter.tsx` | Создать |
| `frontend/src/zones/web/health-status.test.tsx` | Изменить |
| `frontend/src/zones/web/health-status.tsx` | Изменить |
| `frontend/src/zones/web/loot-form.tsx` | Создать |
| `frontend/src/zones/web/order-form.tsx` | Создать |
| `frontend/src/zones/web/tavern.test.tsx` | Создать |
| `frontend/src/zones/web/tavern.tsx` | Изменить |
| `frontend/src/zones/web/use-operation.ts` | Создать |

### Проверки

**CHECK-007** · `tdd` · `make dev-frontend-test-filter files=src/zones/web/tavern.test.tsx`

RED на отсутствии кассы в существующем Tavern. GREEN и QA проверяют формы, расчёт, загрузку, блокировку отправки, серверную сумму, обновления, пустой склад, ошибки и явный повтор обеих команд с теми же данными.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `red`, `green`, `refactor`, `verification` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `vercel-react-best-practices` | `red`, `green`, `refactor`, `verification` | Ограничить клиентскую работу интерактивной частью. | Списки загружаются параллельно, страница сохраняет серверную оболочку. |
| `vercel-composition-patterns` | `red`, `green`, `refactor`, `verification` | Разделить формы и состояние выбранного героя. | Касса и диагностика используют общий провайдер. |
| `typescript` | `red`, `green`, `refactor`, `verification` | Проверить типы данных и ошибок. | Контракт и компоненты проходят строгую проверку. |
| `tdd` | `red`, `green`, `refactor`, `verification` | Сначала подтвердить отсутствие ожидаемого поведения. | Сценарий пользователя воспроизводится одной командой. |
| `shadcn` | `red`, `green`, `refactor`, `verification` | Использовать имеющуюся кнопку и стиль. | Обе формы имеют подписанные элементы и явные кнопки отправки. |
| `tanstack-query:tanstack-query` | `red`, `green`, `refactor`, `verification` | Обновить данные после подтверждённых команд. | Повтор чтения не инициирует повторное списание. |
| `accessibility-a11y` | `red`, `green`, `refactor`, `verification` | Проверить управление клавиатурой, подписи и сообщения. | Формы и статусы различимы без мыши. |

## TASK-007 · Согласовать контракт, клиент и проверки через шлюз

На RED расширить DocsTest и Playwright без зависимостей от новых импортов. На GREEN после обновления зависимостей форм владельцем TASK-006 и реализации API владельцем TASK-005 выполнить make dev-docs-check, затем make dev-api-generate, подключить обёртки и согласовать сборку кассы. Ограничить поиск статуса служебным блоком, сохранить проверку клавиатуры. Развести изменяемые данные desktop и mobile. В scripts/test-stack на одноразовом стенде precommit проверить сохранность покупки и воспроизведение чека после перезапуска.

- stage — `002`
- agentRole — `integration`
- executionMode — `writer`
- verificationMode — `contract`
- dependsOn — `TASK-004`
- requirementIds — `REQ-001`, `REQ-002`, `REQ-003`, `REQ-004`, `REQ-005`, `REQ-007`, `REQ-009`, `REQ-010`
- acceptanceIds — `AC-001`, `AC-002`, `AC-003`, `AC-004`, `AC-005`, `AC-006`, `AC-007`, `AC-008`, `AC-009`, `AC-011`, `AC-012`, `AC-014`, `AC-020`, `AC-021`, `AC-023`, `AC-026`, `AC-027`, `AC-029`, `AC-031`

### Файлы

Все строки входят в ownedPaths. Добавления входят в createPaths, удаления — в deletePaths. Пустая группа означает пустой список.

| Путь | Действие |
| --- | --- |
| `backend/tests/Feature/DocsTest.php` | Изменить |
| `frontend/src/shared/api/generated/client.ts` | Изменить |
| `frontend/src/shared/api/public/tavern.ts` | Создать |
| `frontend/tests/e2e/health.spec.ts` | Изменить |
| `frontend/tests/e2e/tavern.spec.ts` | Создать |
| `scripts/test-stack` | Изменить |

### Проверки

**CHECK-008** · `contract` · `make dev-docs-check`

RED при отсутствии операций v1 в OpenAPI. GREEN и QA подтверждают четыре маршрута, их поля, ответы, коды ошибок и сохранность диагностики.

**CHECK-009** · `contract` · `make dev-frontend-e2e`

RED при отсутствии кассы. GREEN и QA подтверждают в двух размерах окна реальную покупку с изменениями баланса и остатка, отказ воину на свиток, диагностику и Scalar.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `red`, `green`, `refactor`, `verification` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `laravel-development` | `red`, `green`, `refactor`, `verification` | Согласовать работу с Laravel 13 и локальным Boost. | Подтверждены версии, документация и границы приложения. |
| `php-best-practices` | `red`, `green`, `refactor`, `verification` | Сохранить строгие типы и PSR-4. | PHP 8.5 проходит статический анализ. |
| `laravel-best-practices` | `red`, `green`, `refactor`, `verification` | Применить локальные правила к затронутым путям. | Обработка запросов соответствует правилам проекта. |
| `laravel:routes-best-practices` | `red`, `green`, `refactor`, `verification` | Сверить методы, префиксы и параметры. | Пути API совпадают с ТЗ. |
| `openapi` | `red`, `green`, `refactor`, `verification` | Зафиксировать публичный контракт. | Входы, ответы и ошибки определены в схеме. |
| `laravel:tdd-with-pest` | `red`, `green`, `refactor`, `verification` | Связать HTTP-поведение с RED и GREEN. | Одна и та же проверка подтверждает появление нужного поведения. |
| `pest-testing` | `red`, `green`, `refactor`, `verification` | Сформулировать русские сценарии Pest. | Наблюдаемые ответы проверяются через HTTP. |
| `laravel-testing` | `red`, `green`, `refactor`, `verification` | Изолировать тестовые запросы. | Рабочая БД не используется. |
| `testing-best-practices` | `red`, `green`, `refactor`, `verification` | Проверить граничные случаи по независимым ожиданиям. | Падения показывают конкретное расхождение с контрактом. |
| `vercel-react-best-practices` | `red`, `green`, `refactor`, `verification` | Ограничить клиентскую работу интерактивной частью. | Списки загружаются параллельно, страница сохраняет серверную оболочку. |
| `vercel-composition-patterns` | `red`, `green`, `refactor`, `verification` | Разделить формы и состояние выбранного героя. | Касса и диагностика используют общий провайдер. |
| `typescript` | `red`, `green`, `refactor`, `verification` | Проверить типы данных и ошибок. | Контракт и компоненты проходят строгую проверку. |
| `tdd` | `red`, `green`, `refactor`, `verification` | Сначала подтвердить отсутствие ожидаемого поведения. | Сценарий пользователя воспроизводится одной командой. |
| `tanstack-query:tanstack-query` | `red`, `green`, `refactor`, `verification` | Обновить данные после подтверждённых команд. | Повтор чтения не инициирует повторное списание. |
| `docker` | `red`, `green`, `refactor`, `verification` | Сохранить изоляцию контейнеров и сборку из lock-файла. | Локальные зависимости хоста не нужны. |
| `devops` | `red`, `green`, `refactor`, `verification` | Проверить запуск с нуля и сохранность данных. | Повторный запуск сохраняет операцию, запас и баланс. |
| `bash-defensive-patterns` | `red`, `green`, `refactor`, `verification` | Ограничить действия временным проектом Compose. | Ошибки завершают проверку, очистка не затрагивает рабочие тома. |
| `postgresql-best-practices` | `red`, `green`, `refactor`, `verification` | Проверить транзакции, ограничения и изоляцию. | Защищены остаток, баланс и уникальность операции. |
| `playwright` | `red`, `green`, `refactor`, `verification` | Проверить реальные запросы через шлюз. | Оба сценария проходят на компьютере и мобильном экране. |
| `accessibility-a11y` | `red`, `green`, `refactor`, `verification` | Проверить управление клавиатурой, подписи и сообщения. | Формы и статусы различимы без мыши. |
| `laravel:quality-checks` | `refactor`, `verification` | Проверить качество PHP средствами проекта. | Подтверждены тесты, типы и форматирование. |

## TASK-008 · Проверить потребителей после рефакторинга

После QA по CHECK-005–009 проверить клиент, типы, диагностику и границы модулей. Для локализации проблем использовать make dev-lint или make dev-frontend-lint. Обе команды входят в make quality на 005. Любые правки возвращать владельцам и заново проверять затронутое поведение.

- stage — `004`
- agentRole — `orchestrator`
- executionMode — `orchestrator`
- verificationMode — `inspection`
- dependsOn — `TASK-005`, `TASK-006`, `TASK-007`
- requirementIds — `REQ-009`
- acceptanceIds — `AC-026`, `AC-027`, `AC-028`, `AC-029`

Пути не назначены. Списки ownedPaths, createPaths и deletePaths пусты.

### Проверки

**CHECK-010** · `inspection` · `make dev-api-check`

Экспорт проходит без подключения к БД. Повторная генерация совпадает с клиентом в проекте.

**CHECK-011** · `inspection` · `make dev-frontend-typecheck`

Строгие типы обёрток и потребителей согласованы.

**CHECK-012** · `inspection` · `make dev-test-filter filter=HealthTest`

Диагностика сохраняет HTTP 200 и 503 и безопасное тело ответа.

**CHECK-013** · `inspection` · `make dev-frontend-test-filter files=src/zones/web/health-status.test.tsx`

Диагностика под общим провайдером сохраняет загрузку, обработку сбоев и повтор.

**CHECK-014** · `inspection` · `make dev-frontend-test-filter files=src/zones/dependency-boundary.test.ts`

Тест проверяет граф зависимостей, разрешённые и запрещённые пути ESLint через алиас и относительные импорты, а также сортировку импортов и экспортов. Общие модули не зависят от зоны, из app и zones разрешён только shared/api/public.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `verification` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `codebase-design` | `verification` | Сверить зависимости и интерфейсы. | Запросы и данные проходят через согласованные точки входа. |
| `openapi` | `verification` | Зафиксировать публичный контракт. | Входы, ответы и ошибки определены в схеме. |
| `laravel:quality-checks` | `verification` | Проверить качество PHP средствами проекта. | Подтверждены тесты, типы и форматирование. |
| `typescript` | `verification` | Проверить типы данных и ошибок. | Контракт и компоненты проходят строгую проверку. |
| `tanstack-query:tanstack-query` | `verification` | Обновить данные после подтверждённых команд. | Повтор чтения не инициирует повторное списание. |

## TASK-009 · Подготовить документацию и проверяемый комплект

Обновить инструкции на русском по WRITER.MD, сохранив команды этапа 1.1. Разграничить make fix с записью изменений и проверки без правки исходников. Проверить комплект на секреты. Завершить генерацию до final.sha256. Координатор выполняет make quality, включая make dev-lint и make dev-frontend-lint, затем make pre-commit на одном итоговом манифесте.

- stage — `005`
- agentRole — `documentation`
- executionMode — `writer`
- verificationMode — `inspection`
- dependsOn — `TASK-008`
- requirementIds — `REQ-001`, `REQ-011`
- acceptanceIds — `AC-003`, `AC-033`

### Файлы

Все строки входят в ownedPaths. Добавления входят в createPaths, удаления — в deletePaths. Пустая группа означает пустой список.

| Путь | Действие |
| --- | --- |
| `README.md` | Изменить |
| `docs/COMMANDS.md` | Изменить |
| `docs/INFRASTRUCTURE.md` | Изменить |
| `docs/backend/API_CONTRACT.md` | Изменить |
| `docs/backend/README.md` | Изменить |
| `docs/backend/TESTING.md` | Изменить |
| `docs/frontend/API_CLIENT.md` | Изменить |
| `docs/frontend/PLACEMENT.md` | Изменить |
| `docs/frontend/README.md` | Изменить |
| `docs/frontend/TESTING.md` | Изменить |

### Проверки

**CHECK-015** · `inspection` · `Сверка документации, .env.example, файлов передачи и сценария перезапуска с проверкой секретов`

Описаны запуск, тесты, отдельный Playwright, правила применения make fix, IDE Helper и Pail. Образец окружения чистый. Сценарий перезапуска проверяет чек и данные. Нет секретов, сырых журналов, подсказок IDE и персональных путей в поставке.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `verification` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `russian-editor` | `verification` | Подготовить русские инструкции и примеры. | Команды, ограничения и сценарии соответствуют проекту. |
| `secret-scanner` | `verification` | Проверить файлы передачи на секреты и личные данные. | В исходниках, инструкциях и доказательствах нет конфиденциальных значений. |

## TASK-010 · Передать проверенный результат

После трёх независимых go одного раунда проверить все планы, зафиксировать handoff каждой задачи. Проверить числовую стадию 007, затем phase=current и все планы. Передать команды, фактические результаты и ограничения без публикации.

- stage — `007`
- agentRole — `orchestrator`
- executionMode — `orchestrator`
- verificationMode — `inspection`
- dependsOn — `TASK-009`
- requirementIds — `REQ-011`
- acceptanceIds — `AC-034`

Пути не назначены. Списки ownedPaths, createPaths и deletePaths пусты.

### Проверки

**CHECK-016** · `inspection` · `make dev-plan-check-all`

Все пакеты целостны, индивидуальные проверки пройдены, результаты передачи привязаны к задачам.

### Навыки

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `handoff` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `writing-plans` | `handoff` | Сверить передаваемый результат с утверждённым планом. | Задачи закрыты доказательствами, ограничения отражены в передаче. |

## Независимые ревью после реализации

На стадии 006 каждый рецензент изучает один зафиксированный снимок и готовые доказательства по своему направлению. Участники разработки и координатор не могут быть рецензентами.

### Security / Privacy / Data / PostgreSQL

`REV-SECURITY-PRIVACY-DATA`

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `review` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `code-review` | `review` | Сверить снимок с проектными правилами и ТЗ. | Выводы подкреплены путями и результатами проверок. |
| `ponytail:ponytail-review` | `review` | Проверить риски и обоснованность изменений. | Отчёт содержит приоритет, сценарий и способ исправления замечаний. |
| `secret-scanner` | `review` | Проверить файлы передачи на секреты и личные данные. | В исходниках, инструкциях и доказательствах нет конфиденциальных значений. |
| `postgresql-best-practices` | `review` | Проверить транзакции, ограничения и изоляцию. | Защищены остаток, баланс и уникальность операции. |

### Architecture / API / Ponytail

`REV-ARCHITECTURE-API-PONYTAIL`

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `review` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `code-review` | `review` | Сверить снимок с проектными правилами и ТЗ. | Выводы подкреплены путями и результатами проверок. |
| `ponytail:ponytail-review` | `review` | Проверить риски и обоснованность изменений. | Отчёт содержит приоритет, сценарий и способ исправления замечаний. |
| `architect-review` | `review` | Проверить границы модулей и риски согласованности. | Назначены владельцы правил и проверок. |
| `codebase-design` | `review` | Сверить зависимости и интерфейсы. | Запросы и данные проходят через согласованные точки входа. |
| `openapi` | `review` | Зафиксировать публичный контракт. | Входы, ответы и ошибки определены в схеме. |

### Spec / TDD / UX / a11y

`REV-SPEC-TDD-UX-A11Y`

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| `ponytail:ponytail` | `review` | Ограничить изменения задачей и её потребителями. | Сохранены существующие инструменты и устранено дублирование. |
| `code-review` | `review` | Сверить снимок с проектными правилами и ТЗ. | Выводы подкреплены путями и результатами проверок. |
| `ponytail:ponytail-review` | `review` | Проверить риски и обоснованность изменений. | Отчёт содержит приоритет, сценарий и способ исправления замечаний. |
| `testing-best-practices` | `review` | Проверить граничные случаи по независимым ожиданиям. | Падения показывают конкретное расхождение с контрактом. |
| `tdd` | `review` | Сначала подтвердить отсутствие ожидаемого поведения. | Сценарий пользователя воспроизводится одной командой. |
| `playwright` | `review` | Проверить реальные запросы через шлюз. | Оба сценария проходят на компьютере и мобильном экране. |
| `accessibility-a11y` | `review` | Проверить управление клавиатурой, подписи и сообщения. | Формы и статусы различимы без мыши. |
