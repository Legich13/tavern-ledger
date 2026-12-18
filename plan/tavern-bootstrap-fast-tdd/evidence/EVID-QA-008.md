# EVID-QA-008

Stage: 004
Task: TASK-008
Check: CHECK-008
Command: make dev-test-filter filter=DocsTest
Gate: none
Verified manifest SHA-256: none
Expected: OpenAPI и Scalar доступны и согласованы.
Observed: Два теста Pest и девять утверждений. Дополнительная проверка локального скрипта сначала не прошла при загрузке из сети. После включения Scalar в образ проверены документация и браузер.
Exit code: 0
Redacted: yes
Limitations: Только объём этапа сборки.
