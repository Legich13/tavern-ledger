# Tasks

## TASK-001 · Разграничить этапы

Разграничить этапы. Согласованы результат и исключения.

- stage — 000
- agentRole — business_system
- executionMode — read_only_subagent
- dependsOn — нет
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-001 · inspection · Сверка ТЗ с границами этапа · Согласованы результат и исключения.
- skills — codebase-design · analysis · Разграничить этапы (codebase-design) · Согласованы результат и исключения., ponytail:ponytail · analysis · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-001, REQ-002, REQ-004
- acceptanceIds — AC-001, AC-002, AC-004

## TASK-002 · Определить границы приложений

Определить границы приложений. Нет циклической зависимости UI и API.

- stage — 000
- agentRole — architecture_codebase
- executionMode — read_only_subagent
- dependsOn — нет
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-002 · inspection · Анализ маршрутов, потребителей и сборки UI · Нет циклической зависимости UI и API.
- skills — codebase-design · analysis · Определить границы приложений (codebase-design) · Нет циклической зависимости UI и API., ponytail:ponytail · analysis · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-002, REQ-003, REQ-004
- acceptanceIds — AC-002, AC-003, AC-004

## TASK-003 · Выявить риски проверок

Выявить риски проверок. Определены риски запуска и устаревших доказательств.

- stage — 000
- agentRole — qa_risk
- executionMode — read_only_subagent
- dependsOn — нет
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-003 · inspection · Анализ V2 и тестовой инфраструктуры · Определены риски запуска и устаревших доказательств.
- skills — architect-review · analysis · Выявить риски проверок (architect-review) · Определены риски запуска и устаревших доказательств., ponytail:ponytail · analysis · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-001, REQ-005
- acceptanceIds — AC-001, AC-005

## TASK-004 · Зафиксировать исходные файлы

Зафиксировать исходные файлы. Каждый путь учтён до правок.

- stage — 001
- agentRole — orchestrator
- executionMode — orchestrator
- dependsOn — TASK-001, TASK-002, TASK-003
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-004 · inspection · Сверка файлов по SHA-256 · Каждый путь учтён до правок.
- skills — business-task-to-delivery-plan · design · Зафиксировать исходные файлы (business-task-to-delivery-plan) · Каждый путь учтён до правок., writing-plans · design · Зафиксировать исходные файлы (writing-plans) · Каждый путь учтён до правок., architect-review · design · Зафиксировать исходные файлы (architect-review) · Каждый путь учтён до правок., codebase-design · design · Зафиксировать исходные файлы (codebase-design) · Каждый путь учтён до правок., ponytail:ponytail · design · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-005
- acceptanceIds — AC-005

## TASK-005 · Готовность PostgreSQL

Готовность PostgreSQL. Ответы совпадают при доступной и недоступной БД.

- stage — 002
- agentRole — backend_tdd
- executionMode — writer
- dependsOn — TASK-004
- ownedPaths — backend/app/Http/Controllers/HealthController.php, backend/app/Services/HealthCheck.php, backend/bootstrap/app.php, backend/config/app.php, backend/config/database.php, backend/phpunit.xml, backend/routes/api.php, backend/tests/Feature/HealthTest.php, backend/tests/Pest.php, backend/tests/TestCase.php
- createPaths — backend/app/Http/Controllers/HealthController.php, backend/app/Services/HealthCheck.php, backend/routes/api.php, backend/tests/Feature/HealthTest.php
- deletePaths — нет
- verificationMode — tdd
- checks — CHECK-005 · tdd · make dev-test-filter filter=HealthTest · Ответы совпадают при доступной и недоступной БД.
- skills — laravel-development · red,green,refactor,verification · Готовность PostgreSQL (laravel-development) · Ответы совпадают при доступной и недоступной БД., php-best-practices · red,green,refactor,verification · Готовность PostgreSQL (php-best-practices) · Ответы совпадают при доступной и недоступной БД., laravel:routes-best-practices · red,green,refactor,verification · Готовность PostgreSQL (laravel:routes-best-practices) · Ответы совпадают при доступной и недоступной БД., laravel:tdd-with-pest · red,green,refactor,verification · Готовность PostgreSQL (laravel:tdd-with-pest) · Ответы совпадают при доступной и недоступной БД., laravel-testing · red,green,refactor,verification · Готовность PostgreSQL (laravel-testing) · Ответы совпадают при доступной и недоступной БД., postgresql-best-practices · red,green,refactor,verification · Готовность PostgreSQL (postgresql-best-practices) · Ответы совпадают при доступной и недоступной БД., ponytail:ponytail · red,green,refactor,verification · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-002
- acceptanceIds — AC-002

## TASK-006 · Состояние интерфейса

Состояние интерфейса. Видны прогресс, ошибка и восстановление.

- stage — 002
- agentRole — frontend_tdd
- executionMode — writer
- dependsOn — TASK-004
- ownedPaths — frontend/.dockerignore, frontend/.prettierignore, frontend/.prettierrc.json, frontend/Dockerfile, frontend/components.json, frontend/eslint.config.mjs, frontend/next.config.ts, frontend/orval.config.ts, frontend/package.json, frontend/playwright.config.ts, frontend/pnpm-lock.yaml, frontend/postcss.config.mjs, frontend/scripts/check-generated-api.sh, frontend/src/app/globals.css, frontend/src/app/icon.svg, frontend/src/app/layout.tsx, frontend/src/app/page.tsx, frontend/src/shared/api/generated/client.ts, frontend/src/shared/api/http.ts, frontend/src/shared/api/public/health.ts, frontend/src/shared/lib/utils.ts, frontend/src/shared/providers/query-provider.tsx, frontend/src/shared/ui/button.tsx, frontend/src/zones/dependency-boundary.test.ts, frontend/src/zones/web/health-status.test.tsx, frontend/src/zones/web/health-status.tsx, frontend/src/zones/web/tavern.tsx, frontend/tests/e2e/health.spec.ts, frontend/tsconfig.json, frontend/vitest.config.ts
- createPaths — frontend/.dockerignore, frontend/.prettierignore, frontend/.prettierrc.json, frontend/Dockerfile, frontend/components.json, frontend/eslint.config.mjs, frontend/next.config.ts, frontend/orval.config.ts, frontend/package.json, frontend/playwright.config.ts, frontend/pnpm-lock.yaml, frontend/postcss.config.mjs, frontend/scripts/check-generated-api.sh, frontend/src/app/globals.css, frontend/src/app/icon.svg, frontend/src/app/layout.tsx, frontend/src/app/page.tsx, frontend/src/shared/api/generated/client.ts, frontend/src/shared/api/http.ts, frontend/src/shared/api/public/health.ts, frontend/src/shared/lib/utils.ts, frontend/src/shared/providers/query-provider.tsx, frontend/src/shared/ui/button.tsx, frontend/src/zones/dependency-boundary.test.ts, frontend/src/zones/web/health-status.test.tsx, frontend/src/zones/web/health-status.tsx, frontend/src/zones/web/tavern.tsx, frontend/tests/e2e/health.spec.ts, frontend/tsconfig.json, frontend/vitest.config.ts
- deletePaths — нет
- verificationMode — tdd
- checks — CHECK-006 · tdd · make dev-frontend-test-filter files=src/zones/web/health-status.test.tsx · Видны прогресс, ошибка и восстановление.
- skills — vercel-react-best-practices · red,green,refactor,verification · Состояние интерфейса (vercel-react-best-practices) · Видны прогресс, ошибка и восстановление., vercel-composition-patterns · red,green,refactor,verification · Состояние интерфейса (vercel-composition-patterns) · Видны прогресс, ошибка и восстановление., typescript · red,green,refactor,verification · Состояние интерфейса (typescript) · Видны прогресс, ошибка и восстановление., tdd · red,green,refactor,verification · Состояние интерфейса (tdd) · Видны прогресс, ошибка и восстановление., shadcn · red,green,refactor,verification · Состояние интерфейса (shadcn) · Видны прогресс, ошибка и восстановление., tanstack-query:tanstack-query · red,green,refactor,verification · Состояние интерфейса (tanstack-query:tanstack-query) · Видны прогресс, ошибка и восстановление., playwright · red,green,refactor,verification · Состояние интерфейса (playwright) · Видны прогресс, ошибка и восстановление., accessibility-a11y · red,green,refactor,verification · Состояние интерфейса (accessibility-a11y) · Видны прогресс, ошибка и восстановление., ponytail:ponytail · red,green,refactor,verification · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-003, REQ-004
- acceptanceIds — AC-003, AC-004

## TASK-007 · Контракт запуска

Контракт запуска. Сервисы изолированы, проверяются зависимости Compose.

- stage — 002
- agentRole — infrastructure
- executionMode — writer
- dependsOn — TASK-004
- ownedPaths — .env.example, Makefile, backend/.dockerignore, backend/Dockerfile, backend/docker/entrypoint, docker-compose.test.yml, docker-compose.yml, frontend/public/tavern.webp, infra/nginx/default.conf, scripts/check-api, scripts/check-stack, scripts/frontend, scripts/test-stack
- createPaths — .env.example, backend/docker/entrypoint, docker-compose.test.yml, docker-compose.yml, frontend/public/tavern.webp, infra/nginx/default.conf, scripts/check-api, scripts/check-stack, scripts/frontend, scripts/test-stack
- deletePaths — нет
- verificationMode — tdd
- checks — CHECK-007 · tdd · make dev-stack-check · Сервисы изолированы, проверяются зависимости Compose.
- skills — docker · red,green,refactor,verification · Контракт запуска (docker) · Сервисы изолированы, проверяются зависимости Compose., devops · red,green,refactor,verification · Контракт запуска (devops) · Сервисы изолированы, проверяются зависимости Compose., bash-defensive-patterns · red,green,refactor,verification · Контракт запуска (bash-defensive-patterns) · Сервисы изолированы, проверяются зависимости Compose., postgresql-best-practices · red,green,refactor,verification · Контракт запуска (postgresql-best-practices) · Сервисы изолированы, проверяются зависимости Compose., imagegen · red,green,refactor,verification · Контракт запуска (imagegen) · Сервисы изолированы, проверяются зависимости Compose., ponytail:ponytail · red,green,refactor,verification · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-001, REQ-005
- acceptanceIds — AC-001, AC-005

## TASK-008 · Документация контракта

Документация контракта. OpenAPI и Scalar доступны и согласованы.

- stage — 002
- agentRole — backend_tdd
- executionMode — writer
- dependsOn — TASK-004
- ownedPaths — backend/app/Providers/AppServiceProvider.php, backend/config/scramble.php, backend/resources/views/scalar.blade.php, backend/routes/web.php, backend/tests/Feature/DocsTest.php
- createPaths — backend/config/scramble.php, backend/resources/views/scalar.blade.php, backend/tests/Feature/DocsTest.php
- deletePaths — нет
- verificationMode — tdd
- checks — CHECK-008 · tdd · make dev-test-filter filter=DocsTest · OpenAPI и Scalar доступны и согласованы.
- skills — laravel:routes-best-practices · red,green,refactor,verification · Документация контракта (laravel:routes-best-practices) · OpenAPI и Scalar доступны и согласованы., openapi · red,green,refactor,verification · Документация контракта (openapi) · OpenAPI и Scalar доступны и согласованы., laravel:tdd-with-pest · red,green,refactor,verification · Документация контракта (laravel:tdd-with-pest) · OpenAPI и Scalar доступны и согласованы., ponytail:ponytail · red,green,refactor,verification · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-003
- acceptanceIds — AC-003

## TASK-009 · Интеграция, инструкции и инструменты

Интеграция, инструкции и инструменты. Тесты, статический анализ, типы, сборка и клиент прошли проверку.

- stage — 005
- agentRole — integration
- executionMode — writer
- dependsOn — TASK-005, TASK-006, TASK-007, TASK-008
- ownedPaths — .agents/skills/infer-conventions/SKILL.md, .agents/skills/infer-conventions/references/checklist.md, .agents/skills/laravel-best-practices/SKILL.md, .agents/skills/laravel-best-practices/rules/advanced-queries.md, .agents/skills/laravel-best-practices/rules/architecture.md, .agents/skills/laravel-best-practices/rules/blade-views.md, .agents/skills/laravel-best-practices/rules/caching.md, .agents/skills/laravel-best-practices/rules/collections.md, .agents/skills/laravel-best-practices/rules/config.md, .agents/skills/laravel-best-practices/rules/db-performance.md, .agents/skills/laravel-best-practices/rules/eloquent.md, .agents/skills/laravel-best-practices/rules/error-handling.md, .agents/skills/laravel-best-practices/rules/events-notifications.md, .agents/skills/laravel-best-practices/rules/http-client.md, .agents/skills/laravel-best-practices/rules/mail.md, .agents/skills/laravel-best-practices/rules/migrations.md, .agents/skills/laravel-best-practices/rules/queue-jobs.md, .agents/skills/laravel-best-practices/rules/routing.md, .agents/skills/laravel-best-practices/rules/scheduling.md, .agents/skills/laravel-best-practices/rules/security.md, .agents/skills/laravel-best-practices/rules/style.md, .agents/skills/laravel-best-practices/rules/validation.md, .agents/skills/pest-testing/SKILL.md, .agents/skills/testing-best-practices/SKILL.md, .agents/skills/testing-best-practices/rules/assertions.md, .agents/skills/testing-best-practices/rules/endpoint-tests.md, .agents/skills/testing-best-practices/rules/finding-features.md, .agents/skills/testing-best-practices/rules/isolation.md, .agents/skills/testing-best-practices/rules/naming.md, .agents/skills/testing-best-practices/rules/performance.md, .agents/skills/testing-best-practices/rules/review.md, .agents/skills/testing-best-practices/rules/security.md, .agents/skills/testing-best-practices/rules/test-data.md, .codex/config.toml, .githooks/pre-commit, .gitignore, AGENTS.md, ARCHITECTURE.md, README.md, WRITER.MD, backend/.ai/rules/general.md, backend/.ai/rules/index.md, backend/.editorconfig, backend/.env.testing, backend/.gitattributes, backend/.gitignore, backend/AGENTS.md, backend/app/Console/Commands/ValidateFastPlanCommand.php, backend/app/Support/Planning/FastPlanValidator.php, backend/artisan, backend/boost.json, backend/bootstrap/cache/.gitignore, backend/bootstrap/providers.php, backend/composer.json, backend/composer.lock, backend/config/auth.php, backend/config/cache.php, backend/config/filesystems.php, backend/config/logging.php, backend/config/mail.php, backend/config/queue.php, backend/config/services.php, backend/config/session.php, backend/database/migrations/.gitkeep, backend/phpstan.neon, backend/pint.json, backend/public/index.php, backend/rector.php, backend/routes/console.php, backend/storage/app/.gitignore, backend/storage/app/private/.gitignore, backend/storage/app/public/.gitignore, backend/storage/framework/.gitignore, backend/storage/framework/cache/.gitignore, backend/storage/framework/cache/data/.gitignore, backend/storage/framework/cache/locks/.gitignore, backend/storage/framework/sessions/.gitignore, backend/storage/framework/testing/.gitignore, backend/storage/framework/views/.gitignore, backend/storage/logs/.gitignore, backend/tests/Feature/Planning/ValidateFastPlanCommandTest.php, docs/COMMANDS.md, docs/INFRASTRUCTURE.md, docs/TASK.md, docs/backend/API_CONTRACT.md, docs/backend/README.md, docs/backend/TESTING.md, docs/frontend/API_CLIENT.md, docs/frontend/PLACEMENT.md, docs/frontend/README.md, docs/frontend/TESTING.md, frontend/AGENTS.md
- createPaths — README.md, docs/COMMANDS.md, docs/INFRASTRUCTURE.md, docs/backend/API_CONTRACT.md, docs/backend/README.md, docs/backend/TESTING.md, docs/frontend/API_CLIENT.md, docs/frontend/PLACEMENT.md, docs/frontend/README.md, docs/frontend/TESTING.md
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-009 · inspection · make quality · Тесты, статический анализ, типы, сборка и клиент прошли проверку.
- skills — russian-editor · verification · Интеграция, инструкции и инструменты (russian-editor) · Тесты, статический анализ, типы, сборка и клиент прошли проверку., secret-scanner · verification · Интеграция, инструкции и инструменты (secret-scanner) · Тесты, статический анализ, типы, сборка и клиент прошли проверку., laravel:quality-checks · verification · Интеграция, инструкции и инструменты (laravel:quality-checks) · Тесты, статический анализ, типы, сборка и клиент прошли проверку., ponytail:ponytail · verification · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-001, REQ-002, REQ-003, REQ-004, REQ-005
- acceptanceIds — AC-001, AC-002, AC-003, AC-004, AC-005

## TASK-010 · Передача проекта

Передача проекта. Пакет и доказательства согласованы.

- stage — 007
- agentRole — orchestrator
- executionMode — orchestrator
- dependsOn — TASK-009
- ownedPaths — нет
- createPaths — нет
- deletePaths — нет
- verificationMode — inspection
- checks — CHECK-010 · inspection · make dev-plan-check-all · Пакет и доказательства согласованы.
- skills — writing-plans · handoff · Передача проекта (writing-plans) · Пакет и доказательства согласованы., ponytail:ponytail · handoff · Сохранить минимальный объём сборки. · Только необходимые зависимости и проверяемое поведение.
- requirementIds — REQ-005
- acceptanceIds — AC-005
