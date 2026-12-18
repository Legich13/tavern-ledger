# EVID-QA-005

Stage: 004
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter filter=HealthTest
Gate: none
Verified manifest SHA-256: none
Expected: Ответы совпадают при доступной и недоступной БД.
Observed: Два теста и пять утверждений Pest. Проверены реальный запрос PostgreSQL и потеря подключения.
Exit code: 0
Redacted: yes
Limitations: Только объём этапа сборки.
