# EVID-CHECK-007-ATTEMPT-001

Stage: 002
Task: TASK-006
Check: CHECK-007
Command: make dev-frontend-test-filter files=src/zones/web/tavern.test.tsx
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: RED на отсутствии кассы в существующем Tavern. GREEN и QA проверяют формы, расчёт, загрузку, блокировку отправки, серверную сумму, обновления, пустой склад, ошибки и явный повтор обеих команд с теми же данными.
Observed: Vitest запустил восемь сценариев в существующем Tavern. Все восемь упали из-за отсутствия загрузки списка героев и выбора «Герой». Страница с заголовком и диагностикой отрисовалась. Код Vitest 1.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Подтверждено отсутствие поведения до реализации.
