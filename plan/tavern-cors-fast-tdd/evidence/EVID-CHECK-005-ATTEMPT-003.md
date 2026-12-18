# EVID-CHECK-005-ATTEMPT-003

Stage: 004
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter filter=CorsTest
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Expected: На RED виден общий доступ. На GREEN и QA точные источники разрешены, лишние исключены.
Observed: После проверки и уточнения наборов данных прошли 21 тест и 72 утверждения. Добавлены нулевой порт стенда, нормализация HTTPS на 443 и OPTIONS для разрешённого сайта рядом с ошибочными записями.
Redacted: Секреты, персональные пути и полные журналы исключены.
Limitations: Проверена область указанной команды на локальном стенде.
