# EVID-LINT-ATTEMPT-001

Stage: 004
Task: none
Check: none
Command: make dev-lint
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: Локальная статическая проверка PHP без ошибок.
Observed: Pint и Rector успешны. PHPStan отклонил две цепочки повторного отрицания Pest в CorsTest, четыре сообщения об отсутствующем свойстве и типе mixed.
Redacted: Секреты, персональные пути и полные журналы исключены.
Limitations: Проверена область указанной команды на локальном стенде.
