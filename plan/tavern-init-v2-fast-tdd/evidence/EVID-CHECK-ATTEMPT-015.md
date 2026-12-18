# EVID-CHECK-ATTEMPT-015

Stage: 005
Task: none
Check: none
Command: make linux-init-smoke с временным профилем Make
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: Команда проходит.
Observed: Та же проверка Alpine проходит после сверки APP_URL. Отказ при несовпадении адресов сопровождается подсказкой о TAVERN_PORT. Существующий .env сохранён. Нормальный запуск, CRLF и отказ при неуспешной миграции проверены.
Redacted: Секреты, личные пути и журналы исключены.
Limitations: Только указанный сценарий.
