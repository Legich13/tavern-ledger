# Tasks

## TASK-001 · Сравнить набор инструментов

Сравнить набор инструментов. Учтены отличия от эталона и исключения пользователя.

- stage — 000
- agentRole — business_system
- executionMode — read_only_subagent
- dependsOn — нет
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-001 · inspection · Анализ конфигураций и границ запроса · Учтены отличия от эталона и исключения пользователя.
- skills — codebase-design · analysis · Сравнить набор инструментов (codebase-design) · Учтены отличия от эталона и исключения пользователя., ponytail:ponytail · analysis · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004, REQ-005
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005

## TASK-002 · Сверить зависимости интерфейса

Сверить зависимости интерфейса. Учитываются публичные обёртки API и зона web.

- stage — 000
- agentRole — architecture_codebase
- executionMode — read_only_subagent
- dependsOn — нет
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-002 · inspection · Проверка зависимостей ESLint и доступных зон · Учитываются публичные обёртки API и зона web.
- skills — codebase-design · analysis · Сверить зависимости интерфейса (codebase-design) · Учитываются публичные обёртки API и зона web., ponytail:ponytail · analysis · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-003, REQ-004
- acceptanceIds — AC-003, AC-004

## TASK-003 · Разобрать риски проверок

Разобрать риски проверок. Проверки отделены от записи исходников.

- stage — 000
- agentRole — qa_risk
- executionMode — read_only_subagent
- dependsOn — нет
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-003 · inspection · Проверка окружения и совместимости с другими планами · Проверки отделены от записи исходников.
- skills — architect-review · analysis · Разобрать риски проверок (architect-review) · Проверки отделены от записи исходников., ponytail:ponytail · analysis · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-001, REQ-002, REQ-004, REQ-005
- acceptanceIds — AC-001, AC-002, AC-004, AC-005

## TASK-004 · Учесть файлы до правок

Учесть файлы до правок. Каждый путь учтён до правок.

- stage — 001
- agentRole — orchestrator
- executionMode — orchestrator
- dependsOn — TASK-001, TASK-002, TASK-003
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-004 · inspection · Сверка файлов по SHA-256 · Каждый путь учтён до правок.
- skills — business-task-to-delivery-plan · design · Учесть файлы до правок (business-task-to-delivery-plan) · Каждый путь учтён до правок., writing-plans · design · Учесть файлы до правок (writing-plans) · Каждый путь учтён до правок., architect-review · design · Учесть файлы до правок (architect-review) · Каждый путь учтён до правок., codebase-design · design · Учесть файлы до правок (codebase-design) · Каждый путь учтён до правок., ponytail:ponytail · design · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-005
- acceptanceIds — AC-005

## TASK-005 · Настроить Composer и Rector, добавить Pail и IDE Helper

Настроить Composer и Rector, добавить Pail и IDE Helper. Команды инструментов разработки доступны в Laravel. Сценарии Composer проверены при интеграции.

- stage — 002
- agentRole — backend_tdd
- executionMode — writer
- dependsOn — TASK-004
- ownedPaths — backend/.dockerignore, backend/.gitignore, backend/composer.json, backend/composer.lock, backend/pint.json, backend/rector.php, backend/tests/Feature/QualityToolsTest.php
- createPaths — backend/tests/Feature/QualityToolsTest.php
- deletePaths — нет
- verificationMode — tdd
- checks — CHECK-005 · tdd · make dev-test-filter filter=QualityToolsTest · Команды инструментов разработки доступны в Laravel. Сценарии Composer проверены при интеграции.
- skills — laravel-development · red,green,refactor,verification · Настроить Composer и Rector, добавить Pail и IDE Helper (laravel-development) · Команды инструментов разработки доступны в Laravel. Сценарии Composer проверены при интеграции., php-best-practices · red,green,refactor,verification · Настроить Composer и Rector, добавить Pail и IDE Helper (php-best-practices) · Команды инструментов разработки доступны в Laravel. Сценарии Composer проверены при интеграции., laravel-best-practices · red,green,refactor,verification · Настроить Composer и Rector, добавить Pail и IDE Helper (laravel-best-practices) · Команды инструментов разработки доступны в Laravel. Сценарии Composer проверены при интеграции., laravel:tdd-with-pest · red,green,refactor,verification · Настроить Composer и Rector, добавить Pail и IDE Helper (laravel:tdd-with-pest) · Команды инструментов разработки доступны в Laravel. Сценарии Composer проверены при интеграции., pest-testing · red,green,refactor,verification · Настроить Composer и Rector, добавить Pail и IDE Helper (pest-testing) · Команды инструментов разработки доступны в Laravel. Сценарии Composer проверены при интеграции., laravel-testing · red,green,refactor,verification · Настроить Composer и Rector, добавить Pail и IDE Helper (laravel-testing) · Команды инструментов разработки доступны в Laravel. Сценарии Composer проверены при интеграции., laravel:quality-checks · red,green,refactor,verification · Настроить Composer и Rector, добавить Pail и IDE Helper (laravel:quality-checks) · Команды инструментов разработки доступны в Laravel. Сценарии Composer проверены при интеграции., ponytail:ponytail · red,green,refactor,verification · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-001, REQ-002
- acceptanceIds — AC-001, AC-002

## TASK-006 · Перенести правила ESLint и скрипты pnpm

Перенести правила ESLint и скрипты pnpm. ESLint проверяет границы модулей и сортировку. Публичные импорты доступны.

- stage — 002
- agentRole — frontend_tdd
- executionMode — writer
- dependsOn — TASK-004
- ownedPaths — frontend/.prettierignore, frontend/eslint.config.mjs, frontend/next.config.ts, frontend/orval.config.ts, frontend/package.json, frontend/playwright.config.ts, frontend/pnpm-lock.yaml, frontend/src/app/layout.tsx, frontend/src/app/page.tsx, frontend/src/shared/api/http.ts, frontend/src/shared/api/public/health.ts, frontend/src/shared/lib/utils.ts, frontend/src/shared/providers/query-provider.tsx, frontend/src/shared/ui/button.tsx, frontend/src/zones/dependency-boundary.test.ts, frontend/src/zones/web/health-status.test.tsx, frontend/src/zones/web/health-status.tsx, frontend/src/zones/web/tavern.tsx, frontend/tests/e2e/health.spec.ts, frontend/tsconfig.json, frontend/vitest.config.ts
- createPaths — нет
- deletePaths — нет
- verificationMode — tdd
- checks — CHECK-006 · tdd · make dev-frontend-test-filter files=src/zones/dependency-boundary.test.ts · ESLint проверяет границы модулей и сортировку. Публичные импорты доступны.
- skills — typescript · red,green,refactor,verification · Перенести правила ESLint и скрипты pnpm (typescript) · ESLint проверяет границы модулей и сортировку. Публичные импорты доступны., tdd · red,green,refactor,verification · Перенести правила ESLint и скрипты pnpm (tdd) · ESLint проверяет границы модулей и сортировку. Публичные импорты доступны., vercel-react-best-practices · red,green,refactor,verification · Перенести правила ESLint и скрипты pnpm (vercel-react-best-practices) · ESLint проверяет границы модулей и сортировку. Публичные импорты доступны., vercel-composition-patterns · red,green,refactor,verification · Перенести правила ESLint и скрипты pnpm (vercel-composition-patterns) · ESLint проверяет границы модулей и сортировку. Публичные импорты доступны., ponytail:ponytail · red,green,refactor,verification · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-003
- acceptanceIds — AC-003

## TASK-007 · Добавить общую команду исправлений

Добавить общую команду исправлений. Обе части проекта исправляются в Docker. При повторе нет новых изменений исходников.

- stage — 002
- agentRole — infrastructure
- executionMode — writer
- dependsOn — TASK-004
- ownedPaths — Makefile
- createPaths — нет
- deletePaths — нет
- verificationMode — tdd
- checks — CHECK-007 · tdd · make fix · Обе части проекта исправляются в Docker. При повторе нет новых изменений исходников.
- skills — docker · red,green,refactor,verification · Добавить общую команду исправлений (docker) · Обе части проекта исправляются в Docker. При повторе нет новых изменений исходников., devops · red,green,refactor,verification · Добавить общую команду исправлений (devops) · Обе части проекта исправляются в Docker. При повторе нет новых изменений исходников., bash-defensive-patterns · red,green,refactor,verification · Добавить общую команду исправлений (bash-defensive-patterns) · Обе части проекта исправляются в Docker. При повторе нет новых изменений исходников., postgresql-best-practices · red,green,refactor,verification · Добавить общую команду исправлений (postgresql-best-practices) · Обе части проекта исправляются в Docker. При повторе нет новых изменений исходников., ponytail:ponytail · red,green,refactor,verification · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004, REQ-005
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005

## TASK-008 · Документировать команды и проверить интеграцию

Документировать команды и проверить интеграцию. Сборка, проверки обеих частей и контракт проходят без изменений исходников.

- stage — 005
- agentRole — integration
- executionMode — writer
- dependsOn — TASK-005, TASK-006, TASK-007
- ownedPaths — docs/COMMANDS.md, docs/backend/TESTING.md, docs/frontend/TESTING.md
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-008 · inspection · make quality · Сборка, проверки обеих частей и контракт проходят без изменений исходников.
- skills — secret-scanner · verification · Документировать команды и проверить интеграцию (secret-scanner) · Сборка, проверки обеих частей и контракт проходят без изменений исходников., laravel:quality-checks · verification · Документировать команды и проверить интеграцию (laravel:quality-checks) · Сборка, проверки обеих частей и контракт проходят без изменений исходников., ponytail:ponytail · verification · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004, REQ-005
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005

## TASK-009 · Передать результаты

Передать результаты. Пакеты и доказательства согласованы.

- stage — 007
- agentRole — orchestrator
- executionMode — orchestrator
- dependsOn — TASK-008
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-009 · inspection · make dev-plan-check-all · Пакеты и доказательства согласованы.
- skills — writing-plans · handoff · Передать результаты (writing-plans) · Пакеты и доказательства согласованы., ponytail:ponytail · handoff · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-005
- acceptanceIds — AC-005
