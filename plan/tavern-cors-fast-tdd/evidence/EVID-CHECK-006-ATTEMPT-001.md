# EVID-CHECK-006-ATTEMPT-001

Stage: 002
Task: TASK-006
Check: CHECK-006
Command: make dev-stack-check
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: Сначала отсутствует список в модели Compose. Затем список передан, адрес совпадает с портом, шлюз локальный.
Observed: Порт 8090 и APP_URL совпали. Вместо двух тестовых источников backend.environment.CORS_ALLOWED_ORIGINS оказался undefined.
Redacted: Секреты, персональные пути и полные журналы исключены.
Limitations: До реализации. Падение воспроизводит исходное поведение.
