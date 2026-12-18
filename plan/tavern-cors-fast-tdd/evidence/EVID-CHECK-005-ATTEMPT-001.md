# EVID-CHECK-005-ATTEMPT-001

Stage: 002
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter filter=CorsTest
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: На RED виден общий доступ. На GREEN и QA точные источники разрешены, лишние исключены.
Observed: 17 падений из-за неверных заголовков CORS, 1 успешный тест, 40 утверждений. До правки в Chromium с 127.0.0.1:8088 доступны ответы localhost:8088 на GET health (200) и обе операции с пустым JSON (422). Данные не менялись.
Redacted: Секреты, персональные пути и полные журналы исключены.
Limitations: До реализации. Падение воспроизводит исходное поведение.
