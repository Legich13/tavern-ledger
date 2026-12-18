# EVID-CHECK-005-ATTEMPT-002

Stage: 003
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter filter=TavernApiTest
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: RED при отсутствии маршрутов. GREEN и QA подтверждают списки, демо, ввод, приоритеты отказов, округление, чек, лут, сохранённые ответы, конфликт ключа и откат.
Observed: Прошли 35 тестов Pest, 239 проверок. Подтверждены HTTP-ответы, ограничения PostgreSQL, граничные расчёты, сохранение чеков и отказов, конфликты ключей, технический откат и повтор.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Результат относится к указанной проверке на момент её выполнения.
