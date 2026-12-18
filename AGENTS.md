# Таверна

Рабочая директория — корень проекта. Прочитать ARCHITECTURE.md, plan/README.md, plan/FAST_STRICT_V2.md и профиль нужного приложения. Спецификация — docs/TASK.md. WRITER.MD применяется к описаниям изменений. Рабочий процесс и документация ведутся на русском.

## Изменения

- До начала многошаговой работы создать отдельный plan/<slug>-fast-tdd. Для каждого анализа, исполнителя и ревью зафиксировать точные объекты skills и прочитать назначенные навыки. Во всех задачах нужен ponytail:ponytail, в ревью также ponytail:ponytail-review.
- Планирование — business-task-to-delivery-plan, writing-plans, architect-review, codebase-design. Для окружения — docker, devops, bash-defensive-patterns, postgresql-best-practices. Для проверки секретов — secret-scanner.
- Для вопросов о библиотеках получать документацию через Context7 MCP в порядке resolve-library-id → query-docs. При недоступности сообщать об ограничении. Для Laravel дополнительно обязателен локальный Boost, см. backend/AGENTS.md.
- Запускать команды через корневой Makefile в Docker. Сначала точечный падающий тест, затем тот же тест после реализации и проверка изменённых потребителей. После документации и генерации клиента — make quality, затем make pre-commit. Правила повторных запусков описаны в протоколе.
- После изменений API обновить контракт, клиент, проверки и документацию. Не редактировать generated вручную.
- Перед переходами проверять make dev-plan-check plan=plan/<slug>-fast-tdd phase=NNN. Перед передачей проверить phase=current и make dev-plan-check-all.
- Не сохранять пароли, ключи, сырые логи и персональные пути в репозитории. Не выполнять git add, commit, push и внешнюю публикацию без явного запроса.
