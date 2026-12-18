# Architecture / API / Ponytail

Reviewer: architecture-review
Round: 1
Snapshot: aa7a0bd1c39e0648765c89bd39d7a2f9883fdef913b8bf767431025f9fa86a90
Verdict: fix_required
B0: 0
B1: 4
B2: 1

B1 В FastPlanValidator исключить ссылку handoff на baseline. Проверять порядок quality и pre-commit. Разрешить корректную блокировку на стадиях 003 и 004. Обнаруживать удалённые отчёты прежнего раунда. 
B2 Проверить наличие и обратную ссылку предшественника. 
B2 rationale: Первая ревизия не затронута. 
B2 owner: platform TASK-009
