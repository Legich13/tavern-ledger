# EVID-GREEN-005

Stage: 003
Task: TASK-005
Check: CHECK-005
Command: make dev-init-check
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: Изолированный проект запускается через init, проверки адресов, порта и сохранности данных проходят.
Observed: Занят 62470, назначен 62472. Обе сводки, четыре Healthy и два Completed, APP_URL, семь адресов, обе операции в списке, три героя и четыре товара проверены. После down и init сохранены .env, ключи, строка БД и чек. Отключение БД даёт 503. Ветка Windows смоделирована на macOS с файлом CRLF и путём с пробелами.
Redacted: Секреты, личные пути и журналы исключены.
Limitations: Только указанный сценарий.
