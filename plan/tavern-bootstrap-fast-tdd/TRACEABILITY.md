# Traceability

## REQ-001 · Одна команда Docker для чистого запуска

AC-001 · Повторный запуск сохраняет ключ и том PostgreSQL. Через шлюз открывается страница и API.

- TASK-001 → CHECK-001 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-003 → CHECK-003 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-007 → CHECK-007 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-009 → CHECK-009 → GATE-QUALITY → GATE-PRECOMMIT

## REQ-002 · Проверка готовности API

AC-002 · GET /api/health возвращает 200 или 503 и единственное поле status. Проверена настоящая БД.

- TASK-001 → CHECK-001 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-002 → CHECK-002 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-005 → CHECK-005 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-009 → CHECK-009 → GATE-QUALITY → GATE-PRECOMMIT

## REQ-003 · Проверяемый контракт Laravel

AC-003 · Scramble документирует оба ответа, Scalar показывает документ, Orval воспроизводим без работающего UI.

- TASK-002 → CHECK-002 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-006 → CHECK-006 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-008 → CHECK-008 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-009 → CHECK-009 → GATE-QUALITY → GATE-PRECOMMIT

## REQ-004 · Экран состояния

AC-004 · Виден прогресс, успех либо ошибка, повтор блокируется до ответа. Playwright проходит через шлюз.

- TASK-001 → CHECK-001 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-002 → CHECK-002 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-006 → CHECK-006 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-009 → CHECK-009 → GATE-QUALITY → GATE-PRECOMMIT

## REQ-005 · Инженерная сборка

AC-005 · Автономный протокол V2, проверяемые манифесты, независимые тестовые данные, команды и документация.

- TASK-003 → CHECK-003 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-004 → CHECK-004 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-007 → CHECK-007 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-009 → CHECK-009 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-010 → CHECK-010 → GATE-QUALITY → GATE-PRECOMMIT
