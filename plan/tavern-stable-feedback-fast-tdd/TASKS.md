# Tasks

## TASK-001 · Сценарии кассы

Отделить отправку от индикации.

- stage — 000
- agentRole — business_system
- executionMode — read_only_subagent
- dependsOn — —
- ownedPaths — —
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002
- acceptanceIds — AC-001, AC-002, AC-003

CHECK-001 · inspection · Сверить обе формы и обработку результатов с ТЗ

Найдены условия блокировки и обновления.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | analysis | ограничить объём | локальное изменение кассы |
| vercel-react-best-practices | analysis | проверить рендер | нет лишнего сброса формы |
| vercel-composition-patterns | analysis | разделить ответственность | общая логика показа результата |
| typescript | analysis | проверить типы | строгие типы без приведения |
| tdd | analysis | проверить регрессию | наблюдаемые критерии сбоя и исправления |
| tanstack-query:tanstack-query | analysis | проследить отправку и чтение | сохранена блокировка операций |

## TASK-002 · Геометрия экрана

Определить общий источник движения.

- stage — 000
- agentRole — architecture_codebase
- executionMode — read_only_subagent
- dependsOn — —
- ownedPaths — —
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002
- acceptanceIds — AC-001, AC-002, AC-003

CHECK-002 · inspection · Разобрать разметку кассы и стили

Локализованы изменения высоты и прозрачности.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | analysis | ограничить объём | локальное изменение кассы |
| vercel-react-best-practices | analysis | проверить рендер | нет лишнего сброса формы |
| vercel-composition-patterns | analysis | разделить ответственность | общая логика показа результата |
| typescript | analysis | проверить типы | строгие типы без приведения |
| tdd | analysis | проверить регрессию | наблюдаемые критерии сбоя и исправления |
| accessibility-a11y | analysis | сверить состояния форм | доступные статусы и ошибки |

## TASK-003 · Риски регрессии

Определить воспроизводимую проверку.

- stage — 000
- agentRole — qa_risk
- executionMode — read_only_subagent
- dependsOn — —
- ownedPaths — —
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002
- acceptanceIds — AC-001, AC-002, AC-003

CHECK-003 · inspection · Сверить браузерные проверки и средства управления ответом

Выбраны координаты документа и управляемое ожидание.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | analysis | ограничить объём | локальное изменение кассы |
| vercel-react-best-practices | analysis | проверить рендер | нет лишнего сброса формы |
| vercel-composition-patterns | analysis | разделить ответственность | общая логика показа результата |
| typescript | analysis | проверить типы | строгие типы без приведения |
| tdd | analysis | проверить регрессию | наблюдаемые критерии сбоя и исправления |
| playwright | analysis | проверить геометрию | измерения на двух экранах |
| accessibility-a11y | analysis | сверить состояния форм | доступные статусы и ошибки |

## TASK-004 · Исходное состояние

Зафиксировать пути до первой правки.

- stage — 001
- agentRole — baseline
- executionMode — orchestrator
- dependsOn — TASK-001, TASK-002, TASK-003
- ownedPaths — —
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002
- acceptanceIds — AC-001, AC-002, AC-003

CHECK-004 · inspection · Вычислить SHA-256 рабочих файлов

Хеши соответствуют исходному состоянию.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | design | ограничить объём | локальное изменение кассы |
| business-task-to-delivery-plan | design | уточнить цель | измеримые требования |
| writing-plans | design | спланировать проверки | воспроизводимые шаги |
| architect-review | design | сверить архитектуру | границы приложения сохранены |
| codebase-design | design | проверить владельца поведения | отображение внутри зоны |

## TASK-005 · Стабильная касса

Проверить обе формы, отвести место под результат и отложить только индикацию.

- stage — 002
- agentRole — frontend
- executionMode — orchestrator
- dependsOn — TASK-004
- ownedPaths — frontend/src/app/globals.css, frontend/src/zones/web/counter.tsx, frontend/tests/e2e/tavern.spec.ts
- createPaths — —
- deletePaths — —
- verificationMode — tdd
- requirementIds — REQ-001, REQ-002
- acceptanceIds — AC-001, AC-002, AC-003

CHECK-005 · tdd · make dev-frontend-e2e

В обоих профилях нет скачков, затемнения и раннего сообщения. Сохранены штатные сценарии.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | red, green, refactor, verification | ограничить объём | локальное изменение кассы |
| vercel-react-best-practices | red, green, refactor, verification | проверить рендер | нет лишнего сброса формы |
| vercel-composition-patterns | red, green, refactor, verification | разделить ответственность | общая логика показа результата |
| typescript | red, green, refactor, verification | проверить типы | строгие типы без приведения |
| tdd | red, green, refactor, verification | проверить регрессию | наблюдаемые критерии сбоя и исправления |
| playwright | red, green, refactor, verification | проверить геометрию | измерения на двух экранах |
| accessibility-a11y | red, green, refactor, verification | сверить состояния форм | доступные статусы и ошибки |

## TASK-006 · Регрессия потребителей

Сверить результат и актуализировать описание тестов.

- stage — 004
- agentRole — qa
- executionMode — orchestrator
- dependsOn — TASK-005
- ownedPaths — docs/frontend/TESTING.md
- createPaths — —
- deletePaths — —
- verificationMode — inspection
- requirementIds — REQ-001, REQ-002
- acceptanceIds — AC-001, AC-002, AC-003

CHECK-006 · inspection · make dev-frontend-test-filter files=src/zones/web/tavern.test.tsx

Сохранены чеки, баланс, склад, ошибки и повтор.

| id | applyAt | purpose | expectedOutcome |
| --- | --- | --- | --- |
| ponytail:ponytail | verification | ограничить объём | локальное изменение кассы |
| vercel-react-best-practices | verification | проверить рендер | нет лишнего сброса формы |
| vercel-composition-patterns | verification | разделить ответственность | общая логика показа результата |
| typescript | verification | проверить типы | строгие типы без приведения |
| tdd | verification | проверить регрессию | наблюдаемые критерии сбоя и исправления |
