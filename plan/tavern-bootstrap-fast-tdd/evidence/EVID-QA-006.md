# EVID-QA-006

Stage: 004
Task: TASK-006
Check: CHECK-006
Command: make dev-frontend-test-filter files=src/zones/web/health-status.test.tsx
Gate: none
Verified manifest SHA-256: none
Expected: Видны прогресс, ошибка и восстановление.
Observed: Три сценария Vitest. Четыре прогона Playwright через шлюз на мобильном и десктопном экранах прошли.
Exit code: 0
Redacted: yes
Limitations: Только объём этапа сборки.
