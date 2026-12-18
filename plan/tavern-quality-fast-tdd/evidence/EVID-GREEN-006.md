# EVID-GREEN-006

Stage: 003
Task: TASK-006
Check: CHECK-006
Command: make dev-frontend-test-filter files=src/zones/dependency-boundary.test.ts
Gate: none
Verified manifest SHA-256: none
Expected: ESLint проверяет границы модулей и сортировку. Публичные импорты доступны.
Observed: Пройдено 7 тестов ESLint и структуры модулей. Первая попытка выявила излишнее сравнение пробелов до запуска Prettier. Проверены также типы TypeScript.
Exit code: 0
Redacted: yes
Limitations: Только инструменты качества.
