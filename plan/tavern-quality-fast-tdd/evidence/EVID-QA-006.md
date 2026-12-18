# EVID-QA-006

Stage: 004
Task: TASK-006
Check: CHECK-006
Command: make dev-frontend-test-filter files=src/zones/dependency-boundary.test.ts
Gate: none
Verified manifest SHA-256: none
Expected: ESLint проверяет границы модулей и сортировку. Публичные импорты доступны.
Observed: Семь тестов прошли повторно. Разрешена публичная обёртка API и запрещены четыре обхода. Проверена сортировка.
Exit code: 0
Redacted: yes
Limitations: Только инструменты качества.
