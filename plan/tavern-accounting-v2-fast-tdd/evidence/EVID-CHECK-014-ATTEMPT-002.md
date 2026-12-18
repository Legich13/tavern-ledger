# EVID-CHECK-014-ATTEMPT-002

Stage: 004
Task: TASK-008
Check: CHECK-014
Command: make dev-frontend-test-filter files=src/zones/dependency-boundary.test.ts
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: Тест проверяет граф зависимостей, разрешённые и запрещённые пути ESLint через алиас и относительные импорты, а также сортировку импортов и экспортов. Общие модули не зависят от зоны, из app и zones разрешён только shared/api/public.
Observed: Проверены граф импортов, запреты ESLint, доступ к публичному клиенту и сортировка импортов и экспортов.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Результат относится к указанной проверке на момент её выполнения.
