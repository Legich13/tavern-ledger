# EVID-CHECK-008-ATTEMPT-005

Stage: 004
Task: TASK-007
Check: CHECK-008
Command: make dev-docs-check
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: До уточнения контракта проверка минимальной длины ключа выявляет расхождение.
Observed: Регрессионная проверка замечания B2 выявила отсутствие minLength для ключа. Ожидалось 1, получено null. Упал один из четырёх тестов, выполнено 36 утверждений.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Результат относится к указанной проверке на момент её выполнения.
