# EVID-RED-006

Stage: 002
Task: TASK-006
Check: CHECK-006
Command: make dev-frontend-test-filter files=src/zones/dependency-boundary.test.ts
Gate: none
Verified manifest SHA-256: none
Expected: Отказ по ожидаемой причине.
Observed: После восстановления доступа к Docker Vitest выявил четыре пропущенных запрета импортов и отсутствие сортировки. Два контрольных сценария прошли.
Exit code: 2
Redacted: yes
Limitations: Только инструменты качества.
