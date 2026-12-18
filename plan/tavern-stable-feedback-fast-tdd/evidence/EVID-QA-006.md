# EVID-QA-006

Stage: 004
Task: TASK-006
Check: CHECK-006
Command: make dev-frontend-test-filter files=src/zones/web/tavern.test.tsx
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: Сохранены чеки, баланс, склад, ошибки и повтор.
Observed: Все 11 тестов кассы пройдены, включая двойную отправку, смену героя при повторе, отказы и обновление после получения чека. В документации описаны измерения в браузере.
Redacted: Персональные пути, секреты и сырые журналы исключены.
Limitations: Проверка ограничена указанным сценарием.
