# EVID-RED-005

Stage: 002
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter filter=HealthTest
Gate: none
Verified manifest SHA-256: none
Expected: Отказ по ожидаемой причине.
Observed: Оба запроса вернули 404 вместо 200 и 503 при успешном подключении к базе тестов.
Exit code: 2
Redacted: yes
Limitations: Только объём этапа сборки.
