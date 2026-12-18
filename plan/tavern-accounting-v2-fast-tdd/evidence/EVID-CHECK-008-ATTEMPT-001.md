# EVID-CHECK-008-ATTEMPT-001

Stage: 002
Task: TASK-007
Check: CHECK-008
Command: make dev-docs-check
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: RED при отсутствии операций v1 в OpenAPI. GREEN и QA подтверждают четыре маршрута, их поля, ответы, коды ошибок и сохранность диагностики.
Observed: Scramble завершил анализ. В схеме вместо listAdventurers и placeOrder получены null. Упали две проверки новых операций, оба прежних теста диагностики и Scalar прошли. Всего 13 утверждений.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Подтверждено отсутствие поведения до реализации.
