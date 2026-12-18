# EVID-RED-005

Stage: 002
Task: TASK-005
Check: CHECK-005
Command: make dev-init-check
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: Проверка запуска Windows и переносимости не проходит до изменения.
Observed: В сценарии Windows цель init не нашла sh.exe в каталоге Program Files. Ожидаемый отказ проверки выбора оболочки, код Make 2.
Redacted: Секреты, личные пути и журналы исключены.
Limitations: Только указанный сценарий.
