# EVID-RED-006

Stage: 002
Task: TASK-006
Check: CHECK-006
Command: make dev-frontend-test-filter files=src/zones/web/health-status.test.tsx
Gate: none
Verified manifest SHA-256: none
Expected: Отказ по ожидаемой причине.
Observed: Vitest не обнаружил область состояния при ожидании ответа.
Exit code: 2
Redacted: yes
Limitations: Только объём этапа сборки.
