# EVID-CHECK-007-ATTEMPT-005

Stage: 004
Task: TASK-006
Check: CHECK-007
Command: make dev-frontend-test-filter files=src/zones/web/tavern.test.tsx
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: Регрессионный тест проходит после исправления исходной строки и сообщения об отказе.
Observed: После перехода к проверке цифр до преобразования в число прошли 11 тестов. Ни одна из трёх дробей не вызывает POST или расчёт цены, у отказа остаются первоначальные имя и товар.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Результат относится к указанной проверке на момент её выполнения.
