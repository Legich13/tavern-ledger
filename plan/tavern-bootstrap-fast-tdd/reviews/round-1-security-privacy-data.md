# Security / Privacy / Data / PostgreSQL

Reviewer: security-review
Round: 1
Snapshot: aa7a0bd1c39e0648765c89bd39d7a2f9883fdef913b8bf767431025f9fa86a90
Verdict: fix_required
B0: 0
B1: 1
B2: 2

B1 Общий пароль БД задан в Compose. Нужна генерация на первом запуске. 
B2 Исключить auth.json и ключи из контекста Docker. Проверять размер и ссылки файлов преемника до чтения. 
B2 rationale: Локальных файлов с секретами и преемников в снимке нет. 
B2 owner: platform TASK-007 и TASK-009
