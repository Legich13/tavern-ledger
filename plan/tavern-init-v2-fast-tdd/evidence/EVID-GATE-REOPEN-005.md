# EVID-GATE-REOPEN-005

Stage: 005
Task: none
Check: none
Command: make dev-plan-check plan=plan/tavern-init-v2-fast-tdd phase=current
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: Команда проходит.
Observed: Проверка при возврате с 006 на 005 отклонила две записи следующей стадии. Ссылки на снимок и реестр 006 восстанавливаются при открытии 006. Сами документы сохранены неизменными. Хеши в журнале.

Первый манифест

d60f352d0db1404c70afb4bb8b2ca3fd1c610572aa40720e8a0b7baa7885418c  .gitattributes
620b265c4ac2180d809dacf71e98b2051847efed8b2365328151e8d8cf8f9102  Makefile
9fbe15d84fe9e7dfdff827b4ded666f668aa3ed518dd4a1352eb367ed2db879f  README.md
7295990e17d088791a038053a3e2c7d062c0c32505262cc140df1453ff8da6de  docs/COMMANDS.md
3f53d4c482b4d44a6b8fbd8c7facb7f61d77faa4000fdf78da7aef4ad8193e0f  docs/INFRASTRUCTURE.md
a2561e203ac69b9a9e25241bb26132e3fee97242332edb21bfe39eb21ffdfe36  scripts/init
58dc17e13e5c0ad56398aa800fe76ce12f58b174feaa00da78711d0979fd9abe  scripts/test-stack

Redacted: Секреты, личные пути и журналы исключены.
Limitations: Только указанный сценарий.
