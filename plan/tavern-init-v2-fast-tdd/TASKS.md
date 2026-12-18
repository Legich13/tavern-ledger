# Tasks

## TASK-001 · Доступ к кассе

Сверить сценарий первого запуска, маршруты и внешние адреса.

- stage — 000
- agentRole — business_system
- executionMode — read_only_subagent
- dependsOn — —
- ownedPaths — —
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005, AC-006, AC-007, AC-008

CHECK-001 · inspection · Сверить сценарий первого запуска, маршруты и внешние адреса · Выбраны доступные ссылки и правила при конфликте порта.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | analysis | Выбрать краткий вывод | Список полезных адресов |
| docker | analysis | Проверить маршрутизацию сервисов | Отделены внешние порты от внутренних |

## TASK-002 · Порядок запуска

Сверить Make, Compose, миграции и хранение настроек.

- stage — 000
- agentRole — architecture_codebase
- executionMode — read_only_subagent
- dependsOn — —
- ownedPaths — —
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005, AC-006, AC-007, AC-008

CHECK-002 · inspection · Сверить Make, Compose, миграции и хранение настроек · Найден общий путь сборки и подготовки БД.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | analysis | Сократить изменения | Переиспользовать текущий запуск |
| docker | analysis | Проверить порядок сервисов | Подтвержден путь чистого старта |
| devops | analysis | Оценить готовность | Определены сбои запуска |

## TASK-003 · Изоляция проверок

Проверить сценарии занятого порта и перезапуска.

- stage — 000
- agentRole — qa_risk
- executionMode — read_only_subagent
- dependsOn — —
- ownedPaths — —
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005, AC-006, AC-007, AC-008

CHECK-003 · inspection · Проверить сценарии занятого порта и перезапуска · Определены наблюдаемые признаки сохранности настроек и данных.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | analysis | Выбрать минимум проверок | Нет дублирования стендов |
| bash-defensive-patterns | analysis | Изоляция теста | Безопасные проверки скрипта |
| postgresql-best-practices | analysis | Сохранность данных | Повтор не портит БД |

## TASK-004 · Исходный манифест

Определить состав изменения.

- stage — 001
- agentRole — baseline
- executionMode — orchestrator
- dependsOn — TASK-001, TASK-002, TASK-003
- ownedPaths — —
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005, AC-006, AC-007, AC-008

CHECK-004 · inspection · Вычислить SHA-256 рабочих файлов до изменений · Новый скрипт отмечен MISSING.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | design | Ограничить объём | Один механизм запуска |
| business-task-to-delivery-plan | design | Уточнить цель | Критерии запуска с нуля |
| writing-plans | design | Определить порядок действий | Проверяемые этапы |
| architect-review | design | Проверить архитектуру | Сохранены границы Compose |
| codebase-design | design | Определить владельца запуска | Сборка остаётся в dev-up |

## TASK-005 · Инициализация и сводка

Добавить изолированный тест и команду запуска с адресами.

- stage — 002
- agentRole — infrastructure
- executionMode — orchestrator
- dependsOn — TASK-004
- ownedPaths — .gitattributes, Makefile, scripts/init, scripts/test-stack
- createPaths — .gitattributes
- deletePaths — —
- verificationMode — contract
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005, AC-006, AC-007, AC-008

CHECK-005 · contract · make dev-init-check · Изолированный проект запускается через init, проверки адресов, порта и сохранности данных проходят.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | red, green, refactor, verification | Ограничить объём | Один механизм запуска |
| docker | red, green, refactor, verification | Проверить Compose и публикацию портов | Сервисы готовы, виден только шлюз |
| devops | red, green, refactor, verification | Проверить работу с окружением | Первый и повторный запуск воспроизводимы |
| bash-defensive-patterns | red, green, refactor, verification | Обработать ошибки | Сохранены настройки и код отказа |
| postgresql-best-practices | red, green, refactor, verification | Проверить сохранение данных | Миграции и повторы без сброса |
| secret-scanner | red, green, refactor, verification | Исключить вывод секретов | Нет ключей и паролей в сводке |

## TASK-006 · Руководство по запуску

Обновить инструкции и проверить ограничения Compose.

- stage — 004
- agentRole — documentation
- executionMode — orchestrator
- dependsOn — TASK-005
- ownedPaths — README.md, docs/COMMANDS.md, docs/INFRASTRUCTURE.md
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005, AC-006, AC-007, AC-008

CHECK-006 · inspection · make dev-stack-check · Проверены зависимости, настройки и доступ только через шлюз.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | verification | Ограничить объём | Один механизм запуска |
| docker | verification | Проверить Compose и публикацию портов | Сервисы готовы, виден только шлюз |
| devops | verification | Проверить работу с окружением | Первый и повторный запуск воспроизводимы |
