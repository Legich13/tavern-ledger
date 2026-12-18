# EVID-CHECK-007-ATTEMPT-003

Stage: 004
Task: TASK-006
Check: CHECK-007
Command: make dev-frontend-test-filter files=src/zones/web/tavern.test.tsx
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: RED на отсутствии кассы в существующем Tavern. GREEN и QA проверяют формы, расчёт, загрузку, блокировку отправки, серверную сумму, обновления, пустой склад, ошибки и явный повтор обеих команд с теми же данными.
Observed: Все восемь сценариев Vitest прошли после исправления отображения баланса на узких экранах, переноса значков в статическую таблицу и форматирования.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Результат относится к указанной проверке на момент её выполнения.
