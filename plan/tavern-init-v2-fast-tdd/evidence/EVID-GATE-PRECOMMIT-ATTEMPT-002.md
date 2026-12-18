# EVID-GATE-PRECOMMIT-ATTEMPT-002

Stage: 005
Task: none
Check: none
Command: make pre-commit
Gate: GATE-PRECOMMIT
Verified manifest SHA-256: 4092be7fb05463dace31dd7c5af45dd8b54e6c68d70065c3285a8fa6fc154e4d
Exit code: 0
Expected: Команда проходит.
Observed: Проверены восемь планов и сценарий dev-init-check. На изолированном стенде пройдены холодный старт на свободном порту при конфликте, проверка сводки, сохранение данных и чека, отказ БД и отказ при нулевом TAVERN_PORT без изменения .env и без сообщения об успехе.
Redacted: Секреты, личные пути и журналы исключены.
Limitations: Только указанный сценарий.
