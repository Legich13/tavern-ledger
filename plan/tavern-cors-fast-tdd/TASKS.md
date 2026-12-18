# Tasks

## TASK-001 · Подтвердить разрешённые адреса

Сверить согласованную настройку с кассой.

- stage — `000`
- agentRole — `business_system`
- executionMode — `read_only_subagent`
- verificationMode — `inspection`
- dependsOn — —
- ownedPaths — —
- createPaths — —
- deletePaths — —
- requirementIds — `REQ-001`, `REQ-002`, `REQ-003`
- acceptanceIds — `AC-001`, `AC-002`, `AC-003`, `AC-004`, `AC-005`, `AC-006`, `AC-007`

CHECK-001 · inspection · `Сверка требований пользователя с адресом кассы и ТЗ`

Уточнены локальный адрес и способ расширения списка.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | analysis | ограничить объём | только нужные изменения |
| business-task-to-delivery-plan | analysis | разобрать запрос | проверяемые критерии |
| writing-plans | analysis | определить шаги | воспроизводимый порядок |
| architect-review | analysis | сверить ответственность | один владелец CORS |
| codebase-design | analysis | проверить точки включения | используется штатный обработчик |

## TASK-002 · Найти владельца политики

Проверить Laravel, обработчик и шлюз.

- stage — `000`
- agentRole — `architecture_codebase`
- executionMode — `read_only_subagent`
- verificationMode — `inspection`
- dependsOn — —
- ownedPaths — —
- createPaths — —
- deletePaths — —
- requirementIds — `REQ-001`, `REQ-002`
- acceptanceIds — `AC-001`, `AC-002`, `AC-003`, `AC-004`, `AC-005`

CHECK-002 · inspection · `Анализ конфигурации Laravel и поведения Fruitcake`

Выбрана единая точка настройки и критерий отказа.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | analysis | ограничить объём | только нужные изменения |
| architect-review | analysis | сверить ответственность | один владелец CORS |
| codebase-design | analysis | проверить точки включения | используется штатный обработчик |

## TASK-003 · Определить риски проверок

Разделить проверки Compose и HTTP.

- stage — `000`
- agentRole — `qa_risk`
- executionMode — `read_only_subagent`
- verificationMode — `inspection`
- dependsOn — —
- ownedPaths — —
- createPaths — —
- deletePaths — —
- requirementIds — `REQ-001`, `REQ-002`, `REQ-003`
- acceptanceIds — `AC-001`, `AC-002`, `AC-003`, `AC-004`, `AC-005`, `AC-006`, `AC-007`

CHECK-003 · inspection · `Проверка изоляции и покрытия сценариев CORS`

Предусмотрены независимые проверки параметров и браузерных разрешений.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | analysis | ограничить объём | только нужные изменения |
| docker | analysis | проверить модель Compose | настройка доходит до PHP |
| devops | analysis | проверить границы стендов | локальный доступ сохранён |
| bash-defensive-patterns | analysis | изолировать значения проверок | детерминированная проверка |
| postgresql-best-practices | analysis | сохранить изоляцию БД | рабочие данные не затрагиваются |
| testing-best-practices | analysis | проверить наблюдаемое поведение | сценарии допуска и отказа |
| tdd | analysis | разделить тест и реализацию | проверяемая история попыток |

## TASK-004 · Сохранить исходные хеши

Сверить все пути с исходным состоянием.

- stage — `001`
- agentRole — `coordinator`
- executionMode — `orchestrator`
- verificationMode — `inspection`
- dependsOn — `TASK-001`, `TASK-002`, `TASK-003`
- ownedPaths — —
- createPaths — —
- deletePaths — —
- requirementIds — `REQ-001`, `REQ-002`, `REQ-003`
- acceptanceIds — `AC-001`, `AC-002`, `AC-003`, `AC-004`, `AC-005`, `AC-006`, `AC-007`

CHECK-004 · inspection · `Сверка SHA-256 и MISSING до изменений`

Итоговый перечень включает два новых файла и шесть существующих.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | design | ограничить объём | только нужные изменения |
| business-task-to-delivery-plan | design | разобрать запрос | проверяемые критерии |
| writing-plans | design | определить шаги | воспроизводимый порядок |
| architect-review | design | сверить ответственность | один владелец CORS |
| codebase-design | design | проверить точки включения | используется штатный обработчик |

## TASK-005 · Ограничить доступ к API через CORS

Настроить разрешения для точных адресов и проверить реальные ответы.

- stage — `002`
- agentRole — `backend`
- executionMode — `writer`
- verificationMode — `tdd`
- dependsOn — `TASK-004`
- ownedPaths — `backend/config/cors.php`, `backend/tests/Feature/CorsTest.php`
- createPaths — `backend/config/cors.php`, `backend/tests/Feature/CorsTest.php`
- deletePaths — —
- requirementIds — `REQ-001`, `REQ-002`
- acceptanceIds — `AC-001`, `AC-002`, `AC-003`, `AC-004`, `AC-005`

CHECK-005 · tdd · `make dev-test-filter filter=CorsTest`

На RED виден общий доступ. На GREEN и QA точные источники разрешены, лишние исключены.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | red, green, refactor, verification | ограничить объём | только нужные изменения |
| laravel-development | red, green, refactor, verification | настроить Laravel | встроенный HandleCors |
| php-best-practices | red, green, refactor, verification | проверить входные строки | корректные HTTP(S) адреса |
| laravel:tdd-with-pest | red, green, refactor, verification | начать с HTTP-теста | зафиксирован исходный дефект |
| laravel-testing | red, green, refactor, verification | проверить HTTP-ответы | проверены заголовки CORS |
| laravel:quality-checks | red, green, refactor, verification | сверить стиль и типы | готовность к проверкам PHP |
| laravel-best-practices | red, green, refactor, verification | сохранить границы проекта | настройки в config |
| pest-testing | red, green, refactor, verification | описать сценарии на русском | точечный набор Pest |
| laravel:routes-best-practices | red, green, refactor, verification | проверить пути API | отсутствие лишних маршрутов |
| openapi | red, green, refactor, verification | сверить контракт | формат ответов сохранён |
| testing-best-practices | red, green, refactor, verification | проверить наблюдаемое поведение | сценарии допуска и отказа |

## TASK-006 · Передать настройку в Docker

Проверить нестандартный порт и список сайтов, изолировать тестовый стенд.

- stage — `002`
- agentRole — `infrastructure`
- executionMode — `writer`
- verificationMode — `contract`
- dependsOn — `TASK-004`
- ownedPaths — `.env.example`, `docker-compose.yml`, `scripts/check-stack`, `scripts/test-stack`
- createPaths — —
- deletePaths — —
- requirementIds — `REQ-001`, `REQ-003`
- acceptanceIds — `AC-001`, `AC-003`, `AC-006`, `AC-007`

CHECK-006 · contract · `make dev-stack-check`

Сначала отсутствует список в модели Compose. Затем список передан, адрес совпадает с портом, шлюз локальный.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | red, green, refactor, verification | ограничить объём | только нужные изменения |
| docker | red, green, refactor, verification | проверить модель Compose | настройка доходит до PHP |
| devops | red, green, refactor, verification | проверить границы стендов | локальный доступ сохранён |
| bash-defensive-patterns | red, green, refactor, verification | изолировать значения проверок | детерминированная проверка |
| postgresql-best-practices | red, green, refactor, verification | сохранить изоляцию БД | рабочие данные не затрагиваются |
| testing-best-practices | red, green, refactor, verification | проверить наблюдаемое поведение | сценарии допуска и отказа |
| tdd | red, green, refactor, verification | разделить тест и реализацию | проверяемая история попыток |

## TASK-007 · Описать настройку сайтов

Согласовать руководство с конфигурацией.

- stage — `004`
- agentRole — `documentation`
- executionMode — `writer`
- verificationMode — `inspection`
- dependsOn — `TASK-005`, `TASK-006`
- ownedPaths — `README.md`, `docs/INFRASTRUCTURE.md`
- createPaths — —
- deletePaths — —
- requirementIds — `REQ-001`, `REQ-003`
- acceptanceIds — `AC-001`, `AC-003`, `AC-006`, `AC-007`

CHECK-007 · inspection · `Сверка README и документации окружения с примером .env и Compose`

Показаны пустое значение, несколько точных адресов, команда применения и ограничение CORS.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | verification | ограничить объём | только нужные изменения |
| russian-editor | verification | объяснить настройку | короткий пример на русском |

## TASK-008 · Проверить результат и кассу

До полного прогона лично проверить изменения и запустить сценарии кассы.

- stage — `004`
- agentRole — `coordinator`
- executionMode — `orchestrator`
- verificationMode — `inspection`
- dependsOn — `TASK-005`, `TASK-006`, `TASK-007`
- ownedPaths — —
- createPaths — —
- deletePaths — —
- requirementIds — `REQ-001`, `REQ-002`, `REQ-003`
- acceptanceIds — `AC-001`, `AC-002`, `AC-003`, `AC-004`, `AC-005`, `AC-006`, `AC-007`

CHECK-008 · inspection · `make dev-frontend-e2e`

Работают покупка, отказ и повтор в обоих профилях.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | verification | ограничить объём | только нужные изменения |
| testing-best-practices | verification | проверить наблюдаемое поведение | сценарии допуска и отказа |
| tdd | verification | разделить тест и реализацию | проверяемая история попыток |
| playwright | verification | проверить штатную кассу | работают оба профиля браузера |
| secret-scanner | verification | проверить публикуемые файлы | секреты не попали в отчёты |
