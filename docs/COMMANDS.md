# Команды из корня проекта

После клонирования выполните `make init`. [Условия для macOS, Linux и Windows](../README.md#что-понадобится) приведены в README. Зависимости приложения устанавливаются при сборке образов. Для тестов и проверок Make при необходимости подготовит инструменты и `backend/vendor` через Docker.

## Приложение

| Команда | Действие |
| --- | --- |
| `make init` | Подготовить недостающий `.env`, запустить приложение через `dev-up`, показать ссылки, порты и статусы |
| `make init TAVERN_PORT=8090` | Запустить на заданном порту. При создании `.env` порт сохранится, существующий файл останется без изменений |
| `make dev-up` | Собрать и запустить приложение, дождаться готовности и показать порт |
| `make dev-build` | Собрать образы |
| `make dev-status` | Показать состояние сервисов, включая завершившуюся миграцию |
| `make dev-stack-check` | Проверить зависимости сервисов, тома и публикацию порта в конфигурации Compose |
| `make dev-migrate` | Применить новые миграции в локальной базе |
| `make dev-artisan cmd=route:list` | Показать маршруты запущенного Laravel |
| `make dev-down` | Остановить приложение с сохранением томов |

## Разработка

| Команда | Действие |
| --- | --- |
| `make dev-composer-install` | Установить инструменты разработки в локальный `backend/vendor` через Docker |
| `make boost-mcp` | Запустить MCP-сервер Laravel Boost по stdio. Вызов настроен в [.codex/config.toml](../.codex/config.toml) |
| `make boost-install` / `make boost-update` | Установить или обновить локальные навыки Boost. Проверьте изменения правил после запуска |
| `make dev-docs-check` | Запустить анализ Scramble и тесты контракта |
| `make dev-api-generate` / `make dev-api-check` | Обновить [клиент Orval](frontend/API_CLIENT.md) или проверить копию на расхождения |
| `make dev-ide-helper` | Обновить локальные подсказки Laravel и метаданные PhpStorm без записи в классы моделей. Файлы исключены из Git |
| `make dev-pail` | Смотреть события Laravel в контейнерах разработки. Список параметров доступен через `make dev-pail args=--help` |
| `make dev-frontend-lock` | Пересчитать `frontend/pnpm-lock.yaml` после изменения `package.json` |
| `make dev-plan-check plan=plan/tavern-accounting-v2-fast-tdd phase=current` | Проверить план реализации кассы |
| `make dev-plan-check-all` | Проверить все планы FAST_STRICT/2 |

## Проверки и исправления

| Проверка без правки исходников | Что проверяет |
| --- | --- |
| `make dev-init-check` | Отказ при недоступном Docker, выбор порта, два запуска `make init`, ссылки, CORS, сохранение ключей и покупок в одноразовом проекте |
| `make dev-test` / `make dev-frontend-test` | [Pest](backend/TESTING.md) или [Vitest](frontend/TESTING.md) |
| `make test` | Оба набора тестов |
| `make dev-lint` | Pint, пробный прогон Rector, PHPStan с Larastan и анализ Scramble |
| `make dev-frontend-lint` | Правила ESLint, включая границы модулей и сортировку импортов и экспортов, затем соответствие формату Prettier |
| `make dev-frontend-typecheck` | Типы маршрутов Next.js и проверка TypeScript |

**Команда `make fix` меняет файлы в рабочем каталоге.** Она запускает `make dev-fix` для PHP (Rector, Pint и IDE Helper) и `make dev-frontend-fix` для интерфейса (ESLint и Prettier). Можно запустить только нужную часть. Просмотрите правки и повторите затронутые проверки. При изменении контракта обновите клиент.

## Перед передачей

Отдельно запустите `make dev-frontend-e2e`. Playwright проверяет кассу через шлюз и не входит в следующие команды.

1. `make quality` проверяет планы, Compose, оба набора тестов, линтеры, типы, сборку Next.js и соответствие клиента OpenAPI.
2. `make pre-commit` проверяет планы и выполняет тот же сценарий, что и `make dev-init-check`, включая повтор покупки и ответ при отключении БД.

При желании команда `make install-hooks` переключит локальный Git на `.githooks`. Перед коммитом будет автоматически запускаться вторая проверка. Подключение хука меняет локальный `core.hooksPath`.
