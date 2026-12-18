.DEFAULT_GOAL := dev-up
COMPOSE = docker compose
PHP = docker run --rm -i -v "$(CURDIR)/backend:/app" -v tavern-composer-cache:/tmp/composer -e COMPOSER_CACHE_DIR=/tmp/composer -e APP_ENV=local
TOOLS = $(PHP) tavern-tools:local
BOOST = $(PHP) -v "$(CURDIR)/.agents:/app/.agents" tavern-tools:local php artisan
PLAN_RUN = docker run --rm -v "$(CURDIR):/workspace:ro" -w /workspace/backend -e APP_ENV=testing tavern-tools:local php artisan plan:validate
phase ?= current

INIT_SHELL := sh
ifeq ($(OS),Windows_NT)
space := $(empty) $(empty)
git_sh := $(subst \,/,$(ProgramFiles))/Git/bin/sh.exe
ifneq ($(wildcard $(subst $(space),\ ,$(git_sh))),)
INIT_SHELL := $(git_sh)
endif
endif

.PHONY: init dev-up dev-down dev-build dev-status dev-stack-check dev-migrate dev-artisan
init:
	@"$(INIT_SHELL)" scripts/init
dev-up:
	$(COMPOSE) up --build -d --wait $(if $(TAVERN_WAIT_TIMEOUT),--wait-timeout "$$TAVERN_WAIT_TIMEOUT")
	@$(COMPOSE) port gateway 80
dev-down:
	$(COMPOSE) down
dev-build:
	$(COMPOSE) build
dev-status:
	$(COMPOSE) ps -a
dev-stack-check:
	@bash scripts/check-stack
dev-migrate:
	$(COMPOSE) run --rm migrate
dev-artisan:
	$(COMPOSE) exec -T backend /app/docker/entrypoint php artisan $(cmd)

.PHONY: dev-tools dev-composer-install boost-install boost-update boost-mcp dev-plan-check dev-plan-check-all
dev-tools:
	@docker build -q --target tools -t tavern-tools:local backend >/dev/null
# Composer leaves the autoloader timestamp intact when its contents do not change.
dev-composer-install backend/vendor/autoload.php: backend/composer.lock backend/composer.json | dev-tools
	@$(TOOLS) sh -ec 'composer install --no-interaction --prefer-dist && touch vendor/autoload.php' >&2
boost-install: dev-composer-install
	@$(BOOST) boost:install --skills --no-interaction
boost-update: dev-tools backend/vendor/autoload.php
	@$(BOOST) boost:update --no-interaction
boost-mcp: dev-tools backend/vendor/autoload.php
	@$(TOOLS) php artisan boost:mcp
dev-plan-check: dev-tools backend/vendor/autoload.php
	@$(PLAN_RUN) "$(plan)" --phase="$(phase)" --root=/workspace
dev-plan-check-all: dev-tools backend/vendor/autoload.php
	@$(PLAN_RUN) --all --protocol=FAST_STRICT/2 --phase=current --root=/workspace

.PHONY: dev-validator-test dev-test dev-test-filter dev-stan dev-lint dev-fix dev-docs-check dev-ide-helper dev-pail
dev-validator-test: dev-tools backend/vendor/autoload.php
	@$(PHP) -e APP_ENV=testing tavern-tools:local vendor/bin/pest --filter=ValidateFastPlanCommandTest
dev-test dev-test-filter: dev-tools backend/vendor/autoload.php
	@bash scripts/test-stack pest $(if $(filter dev-test-filter,$@),--filter="$(filter)")
dev-stan: dev-tools backend/vendor/autoload.php
	@$(TOOLS) composer stan
dev-lint: dev-tools backend/vendor/autoload.php
	@$(TOOLS) composer lint
dev-fix: dev-tools backend/vendor/autoload.php
	@$(TOOLS) composer fix
dev-ide-helper: dev-tools backend/vendor/autoload.php
	@$(TOOLS) composer ide-helper
dev-pail: dev-tools backend/vendor/autoload.php
	@$(TOOLS) php artisan pail $(args)
dev-docs-check: dev-tools backend/vendor/autoload.php
	@$(TOOLS) composer docs:check
	@bash scripts/test-stack pest --filter=DocsTest

.PHONY: dev-frontend-tools dev-frontend-lock dev-frontend-test-filter dev-frontend-test dev-frontend-e2e dev-frontend-lint dev-frontend-typecheck dev-frontend-build dev-frontend-fix
dev-frontend-lock:
	@docker build -q --target base -t tavern-web:base frontend >/dev/null
	@docker run --rm -v "$(CURDIR)/frontend:/app" -v /app/node_modules tavern-web:base pnpm install --lockfile-only --ignore-scripts
dev-frontend-tools:
	@docker build -q --target dev -t tavern-web:dev frontend >/dev/null
dev-frontend-test-filter: dev-frontend-tools
	@bash scripts/frontend pnpm exec vitest run $(files)
dev-frontend-test: dev-frontend-tools
	@bash scripts/frontend pnpm test
dev-frontend-e2e:
	@bash scripts/test-stack e2e
dev-frontend-lint: dev-frontend-tools
	@bash scripts/frontend pnpm lint
	@bash scripts/frontend pnpm format:check
dev-frontend-typecheck: dev-frontend-tools
	@bash scripts/frontend pnpm typecheck
dev-frontend-build:
	@$(COMPOSE) build frontend
dev-frontend-fix: dev-frontend-tools
	@docker run --rm -v "$(CURDIR)/frontend:/app" -v /app/node_modules tavern-web:dev sh -ec 'pnpm lint:fix && pnpm format'

.PHONY: dev-api-generate dev-api-check quality test dev-init-check pre-commit install-hooks
.PHONY: fix
dev-api-generate dev-api-check: dev-tools backend/vendor/autoload.php dev-frontend-tools
	@bash scripts/check-api $(patsubst dev-api-%,%,$@)
test: dev-test dev-frontend-test
fix: dev-fix dev-frontend-fix
quality: dev-plan-check-all dev-stack-check dev-lint dev-test dev-frontend-lint dev-frontend-typecheck dev-frontend-test dev-frontend-build dev-api-check
pre-commit: dev-plan-check-all
pre-commit dev-init-check:
	@bash scripts/test-stack precommit
install-hooks:
	git config core.hooksPath .githooks
