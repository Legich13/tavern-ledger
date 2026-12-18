# Обновление клиента API

Исходный контракт строит Laravel. Команды работают в Docker из корня проекта и не требуют запущенного приложения.

1. После изменения [контракта](../backend/API_CONTRACT.md) выполните `make dev-docs-check`. Команда проверяет схему и запускает DocsTest на отдельном стенде.
2. Выполните `make dev-api-generate`. [Скрипт](../../scripts/check-api) экспортирует OpenAPI через Scramble во временный файл без подключения к БД. Orval обновит [client.ts](../../frontend/src/shared/api/generated/client.ts).
3. Проверьте изменения типов и обновите нужные [публичные обёртки](../../frontend/src/shared/api/public) и их потребителей. Файлы в `generated` меняет только генератор.
4. Выполните `make dev-api-check`. Команда повторит генерацию в отдельном каталоге и покажет различия с исходниками. При совпадении код выхода равен 0.
5. Запустите `make dev-frontend-typecheck` и [тесты](TESTING.md).

## Вызов из кассы

[HTTP-клиент](../../frontend/src/shared/api/http.ts) добавляет префикс `/api` к пути Orval, запрашивает JSON и ограничивает ожидание десятью секундами. В пути операции префикс повторять не нужно.

- [tavern.ts](../../frontend/src/shared/api/public/tavern.ts) предоставляет `useAdventurers` и `useMenu`. Они извлекают списки из `data` и проверяют класс героя и категорию товара через Zod. Здесь же доступны `placeOrder` и `collectLoot`.
- [health.ts](../../frontend/src/shared/api/public/health.ts) предоставляет `useServiceHealth` и проверяет успешный ответ `{"status":"ok"}`. Для всех трёх запросов чтения отключены автоматические повторы при ошибке и обновление при возврате в окно.
- [useOperation](../../frontend/src/zones/web/use-operation.ts) отправляет POST через TanStack Query без автоматического повтора. Для новой операции он создаёт ключ из 16 случайных байтов через `crypto.getRandomValues`. При явном повторе использует сохранённые параметры и тот же ключ.
