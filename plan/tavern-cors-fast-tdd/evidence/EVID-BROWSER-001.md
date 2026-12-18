# EVID-BROWSER-001

Stage: 004
Task: none
Check: none
Command: Проверка в Chromium через Playwright с двух источников на порту 8088
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: Подтвердить запрет для локального IP и доступ для localhost как источника.
Observed: Страница 127.0.0.1:8088 не прочитала ответ localhost:8088 на health. Консоль Chromium подтвердила отказ CORS на предварительных запросах обеих операций. С localhost:8088 по адресу 127.0.0.1:8088 получены 200 и два ответа 422 на пустой JSON.
Redacted: Секреты, персональные пути и полные журналы исключены.
Limitations: В локальную кассу отправлялись только заведомо неполные команды без финансовых изменений.
