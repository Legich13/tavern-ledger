# EVID-CHECK-008-ATTEMPT-002

Stage: 003
Task: TASK-007
Check: CHECK-008
Command: make dev-docs-check
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: RED при отсутствии операций v1 в OpenAPI. GREEN и QA подтверждают четыре маршрута, их поля, ответы, коды ошибок и сохранность диагностики.
Observed: При анализе Scramble сообщил JR001 для AdventurerResource и ItemResource. Одно из четырёх испытаний не прошло из-за строкового типа вместо integer в списках. 51 утверждение. Два POST, диагностика и Scalar проверены.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Результат относится к указанной проверке на момент её выполнения.
