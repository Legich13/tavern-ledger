# Traceability

## REQ-001 · Разрешать только точные источники.

AC-001 — По умолчанию разрешён http://localhost:8088. При смене порта приложение разрешает новый адрес и исключает старый.

TASK-001 → CHECK-001, TASK-002 → CHECK-002, TASK-003 → CHECK-003, TASK-004 → CHECK-004, TASK-005 → CHECK-005, TASK-006 → CHECK-006, TASK-007 → CHECK-007, TASK-008 → CHECK-008

AC-002 — Чужой домен, другой порт, 127.0.0.1 и null не получают разрешение CORS по умолчанию.

TASK-001 → CHECK-001, TASK-002 → CHECK-002, TASK-003 → CHECK-003, TASK-004 → CHECK-004, TASK-005 → CHECK-005, TASK-008 → CHECK-008

AC-003 — Список CORS_ALLOWED_ORIGINS дополняет локальный адрес. Учитываются только корректные HTTP(S) источники без масок, путей и данных пользователя. Пустое значение сохраняет локальный режим.

TASK-001 → CHECK-001, TASK-002 → CHECK-002, TASK-003 → CHECK-003, TASK-004 → CHECK-004, TASK-005 → CHECK-005, TASK-006 → CHECK-006, TASK-007 → CHECK-007, TASK-008 → CHECK-008

## REQ-002 · Применить политику Laravel к api/* и сохранить существующие операции.

AC-004 — Доступны GET и POST с Accept и Content-Type без credentials. Проверены чтение и предзапросы OPTIONS для покупки и лута.

TASK-001 → CHECK-001, TASK-002 → CHECK-002, TASK-003 → CHECK-003, TASK-004 → CHECK-004, TASK-005 → CHECK-005, TASK-008 → CHECK-008

AC-005 — Штатная касса и ошибки API работают с прежним контрактом, маршруты за пределами API не приобретают разрешений.

TASK-001 → CHECK-001, TASK-002 → CHECK-002, TASK-003 → CHECK-003, TASK-004 → CHECK-004, TASK-005 → CHECK-005, TASK-008 → CHECK-008

## REQ-003 · Сделать настройку воспроизводимой в Docker.

AC-006 — Compose передаёт список и APP_URL на порту TAVERN_PORT. Шлюз остаётся на loopback, тесты изолированы от пользовательского списка.

TASK-001 → CHECK-001, TASK-003 → CHECK-003, TASK-004 → CHECK-004, TASK-006 → CHECK-006, TASK-007 → CHECK-007, TASK-008 → CHECK-008

AC-007 — В .env.example значение пустое. Документация содержит пример, ограничения и применение через make dev-up.

TASK-001 → CHECK-001, TASK-003 → CHECK-003, TASK-004 → CHECK-004, TASK-006 → CHECK-006, TASK-007 → CHECK-007, TASK-008 → CHECK-008

Закрытие каждого критерия требует результатов EVID- из журнала, GATE-QUALITY и GATE-PRECOMMIT на одном манифесте, трёх go и передачи задач.
