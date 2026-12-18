# EVID-QA-005

Stage: 004
Task: TASK-005
Check: CHECK-005
Command: make dev-init-check
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: Изолированный проект запускается через init, проверки адресов, порта и сохранности данных проходят.
Observed: Обе проверки сводки и перезапуск прошли. Проверены отказ Docker до создания .env, сохранение настроек, данных и ключей, CORS выбранного порта, семь адресов, отсутствие обоих секретов в stdout и stderr. Дополнительно make init на macOS сохранил собственный шлюз 8088. В Alpine sh с подставными ответами Docker проверены CRLF, стандартный порт и отказ миграции. Ветка Windows проверена с путём Program Files на macOS. Реальная Windows и отдельный Linux-хост недоступны.
Redacted: Секреты, личные пути и журналы исключены.
Limitations: Только указанный сценарий.
