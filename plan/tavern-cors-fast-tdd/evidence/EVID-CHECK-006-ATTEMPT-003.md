# EVID-CHECK-006-ATTEMPT-003

Stage: 004
Task: TASK-006
Check: CHECK-006
Command: make dev-stack-check
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: Сначала отсутствует список в модели Compose. Затем список передан, адрес совпадает с портом, шлюз локальный.
Observed: Повторная проверка разрешённой конфигурации Compose успешна. Проверены порт 8090 и два сайта. В scripts/test-stack список очищается до поднятия изолированных стендов, в примере переменная пустая.
Redacted: Секреты, персональные пути и полные журналы исключены.
Limitations: Проверена область указанной команды на локальном стенде.
