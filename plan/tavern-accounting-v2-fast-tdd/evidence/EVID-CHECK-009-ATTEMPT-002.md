# EVID-CHECK-009-ATTEMPT-002

Stage: 003
Task: TASK-007
Check: CHECK-009
Command: make dev-frontend-e2e
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Expected: RED при отсутствии кассы. GREEN и QA подтверждают в двух размерах окна реальную покупку с изменениями баланса и остатка, отказ воину на свиток, диагностику и Scalar.
Observed: Playwright выполнил пять из восьми сценариев успешно. Два теста Scalar не дождались отложенного отображения /v1/orders. На desktop Chromium завершился с SIGSEGV при старте одного из четырёх процессов до выполнения покупки. Покупка на mobile, оба отказа воину и проверка клавиатуры прошли.
Redacted: Персональные пути, секреты и полные журналы исключены.
Limitations: Результат относится к указанной проверке на момент её выполнения.
