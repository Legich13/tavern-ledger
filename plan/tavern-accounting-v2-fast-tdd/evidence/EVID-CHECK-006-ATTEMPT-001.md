# EVID-CHECK-006-ATTEMPT-001

Stage: 002
Task: TASK-005
Check: CHECK-006
Command: make dev-test-filter filter=TavernConcurrencyTest
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: RED на недоступной операции до создания фикстур. GREEN и QA подтверждают реальное перекрытие четырёх пар запросов и конечные значения балансов и остатков.
Observed: Во всех четырёх сценариях пустые POST к новым операциям получили 404 вместо 422. Четыре проверки завершились до создания фикстур, Pest вернул 1.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Подтверждено отсутствие поведения до реализации.
