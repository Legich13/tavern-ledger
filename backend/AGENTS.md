# Laravel

Прочитать ../AGENTS.md, ../ARCHITECTURE.md и .ai/rules/index.md. В начале задачи запустить MCP из корня через make boost-mcp. Получить application-info (ресурс file://instructions/application-info.md в Boost 2.11) и search-docs для установленных пакетов. При отказе Boost сначала восстановить подключение. Не использовать чужой checkout. После чистого клонирования установить зависимости через make dev-composer-install.

Применять laravel-development, php-best-practices, laravel:tdd-with-pest, laravel-testing, laravel:quality-checks, локальные laravel-best-practices и pest-testing. Для HTTP также laravel:routes-best-practices и openapi.
PHP 8.5, strict_types, PSR-4. Маршруты только направляют. Предметные чтения идут через Service, записи через Action. Правила репозиториев и DTO определены в ARCHITECTURE.md.
Названия сценариев Pest пишем по-русски. Для тестов БД использовать изолированную PostgreSQL и RefreshDatabase. Для будущих гонок нужны независимые соединения с зафиксированными данными.
