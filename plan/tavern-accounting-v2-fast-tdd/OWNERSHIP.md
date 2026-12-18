# Владение файлами

Только координатор ведёт пакет плана, статусы, доказательства и отчёты. На стадиях 000 и 001 рабочие файлы никому не выдаются. В 002–004 одновременно разрешены только три исполнителя TASK-005, TASK-006 и TASK-007. Координатор открывает и освобождает их пути через activeWriters. Чтение файлов смежной задачи разрешено. Исправление возвращается владельцу.

На 003 владелец TASK-006 добавляет зависимости форм в package.json и самостоятельно обновляет pnpm-lock.yaml через существующую цель `make dev-frontend-lock`. Makefile остаётся без изменений. После готовности Laravel и схемы владелец TASK-007 генерирует клиент и подключает публичные обёртки. Владелец TASK-006 подключает их к экрану. Сборки, меняющие один тег образа, запускаются по очереди.

После закрытия задач 005–007 проверку потребителей выполняют без права изменения файлов. Задача 009 получает только документацию. Другие пути требуют новой ревизии по [протоколу](../FAST_STRICT_V2.md).

`make fix` затрагивает файлы разных владельцев. Не запускать её параллельно с работой исполнителей. Предпочесть точечную правку владельцем файла. При необходимости общего исправления координатор сверяет затронутые пути до и после команды и организует повторную проверку до закрытия QA.

## TASK-005 · backend_tdd

- `backend/app/Actions/CollectLoot.php` — новый файл
- `backend/app/Actions/PlaceOrder.php` — новый файл
- `backend/app/DTO/AdventurerDTO.php` — новый файл
- `backend/app/DTO/ItemDTO.php` — новый файл
- `backend/app/DTO/OperationResultDTO.php` — новый файл
- `backend/app/Http/Controllers/AdventurersController.php` — новый файл
- `backend/app/Http/Controllers/LootController.php` — новый файл
- `backend/app/Http/Controllers/MenuController.php` — новый файл
- `backend/app/Http/Controllers/OrderController.php` — новый файл
- `backend/app/Http/Requests/LootRequest.php` — новый файл
- `backend/app/Http/Requests/OrderRequest.php` — новый файл
- `backend/app/Http/Resources/AdventurerResource.php` — новый файл
- `backend/app/Http/Resources/ItemResource.php` — новый файл
- `backend/app/Http/Resources/LootResource.php` — новый файл
- `backend/app/Http/Resources/OperationErrorResource.php` — новый файл
- `backend/app/Http/Resources/OrderResource.php` — новый файл
- `backend/app/Repositories/AdventurerRepository.php` — новый файл
- `backend/app/Repositories/ItemRepository.php` — новый файл
- `backend/app/Repositories/OperationRepository.php` — новый файл
- `backend/app/Services/TavernCatalog.php` — новый файл
- `backend/database/migrations/2026_12_17_000001_create_tavern_tables.php` — новый файл
- `backend/routes/api.php`
- `backend/tests/Feature/TavernApiTest.php` — новый файл
- `backend/tests/Feature/TavernConcurrencyTest.php` — новый файл
- `backend/tests/Support/TavernRequestWorker.php` — новый файл

## TASK-006 · frontend_tdd

- `frontend/package.json`
- `frontend/pnpm-lock.yaml`
- `frontend/src/app/globals.css`
- `frontend/src/app/layout.tsx`
- `frontend/src/zones/web/counter.tsx` — новый файл
- `frontend/src/zones/web/health-status.test.tsx`
- `frontend/src/zones/web/health-status.tsx`
- `frontend/src/zones/web/loot-form.tsx` — новый файл
- `frontend/src/zones/web/order-form.tsx` — новый файл
- `frontend/src/zones/web/tavern.test.tsx` — новый файл
- `frontend/src/zones/web/tavern.tsx`
- `frontend/src/zones/web/use-operation.ts` — новый файл

## TASK-007 · integration

- `backend/tests/Feature/DocsTest.php`
- `frontend/src/shared/api/generated/client.ts`
- `frontend/src/shared/api/public/tavern.ts` — новый файл
- `frontend/tests/e2e/health.spec.ts`
- `frontend/tests/e2e/tavern.spec.ts` — новый файл
- `scripts/test-stack`

## TASK-009 · documentation

- `README.md`
- `docs/COMMANDS.md`
- `docs/INFRASTRUCTURE.md`
- `docs/backend/API_CONTRACT.md`
- `docs/backend/README.md`
- `docs/backend/TESTING.md`
- `docs/frontend/API_CLIENT.md`
- `docs/frontend/PLACEMENT.md`
- `docs/frontend/README.md`
- `docs/frontend/TESTING.md`
