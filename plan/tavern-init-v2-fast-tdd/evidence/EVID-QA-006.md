# EVID-QA-006

Stage: 004
Task: TASK-006
Check: CHECK-006
Command: make dev-stack-check
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: Проверены зависимости, настройки и доступ только через шлюз.
Observed: Compose dependencies, storage and ports OK. Подтверждены публикация только шлюза, CORS, APP_URL, зависимости миграций и тома. Инструкции сверены с запуском, в Git для скриптов и шаблона действует LF.
Redacted: Секреты, личные пути и журналы исключены.
Limitations: Только указанный сценарий.
