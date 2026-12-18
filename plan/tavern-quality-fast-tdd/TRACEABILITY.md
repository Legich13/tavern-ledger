# Traceability

## REQ-001 · Настроить проверку и исправление PHP

AC-001 · Composer запускает lint, fix, rector:dry, stan, docs:check и ide-helper. Исключение Rector ограничено конфигурацией Scramble.

- TASK-001 → CHECK-001 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-003 → CHECK-003 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-005 → CHECK-005 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-007 → CHECK-007 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-008 → CHECK-008 → GATE-QUALITY → GATE-PRECOMMIT

## REQ-002 · Подключить инструменты Laravel для разработки

AC-002 · Доступны Pail и команды IDE Helper. Подсказки не меняют модели и не попадают в Git и образ приложения.

- TASK-001 → CHECK-001 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-003 → CHECK-003 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-005 → CHECK-005 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-007 → CHECK-007 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-008 → CHECK-008 → GATE-QUALITY → GATE-PRECOMMIT

## REQ-003 · Усилить ESLint в существующей зоне web

AC-003 · Тесты запускают ESLint и проверяют ограничения импортов, сортировку и возможность обращения к публичному клиенту.

- TASK-001 → CHECK-001 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-002 → CHECK-002 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-006 → CHECK-006 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-007 → CHECK-007 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-008 → CHECK-008 → GATE-QUALITY → GATE-PRECOMMIT

## REQ-004 · Объединить исправления в make fix

AC-004 · Исправления PHP и интерфейса сохраняются на диске. Повторный запуск стабилен. Проверки не меняют исходники.

- TASK-001 → CHECK-001 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-002 → CHECK-002 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-003 → CHECK-003 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-007 → CHECK-007 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-008 → CHECK-008 → GATE-QUALITY → GATE-PRECOMMIT

## REQ-005 · Сохранить исключения пользователя и работающую сборку

AC-005 · Конфигурация GitLab CI, Git и pre-commit, документы других планов, клиент Orval и прикладное поведение не изменены.

- TASK-001 → CHECK-001 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-003 → CHECK-003 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-004 → CHECK-004 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-007 → CHECK-007 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-008 → CHECK-008 → GATE-QUALITY → GATE-PRECOMMIT
- TASK-009 → CHECK-009 → GATE-QUALITY → GATE-PRECOMMIT
