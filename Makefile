# Candy Jar - Developer Experience Makefile

# User mapping to avoid file permission issues when generating files inside container
UID := $(shell id -u)
GID := $(shell id -g)

# Base execution commands
EXEC := docker compose exec --user $(UID):$(GID) cj-app
EXEC_ROOT := docker compose exec cj-app

.PHONY: help up down restart shell stan cs cs-fix rector rector-fix test cc

help: ## Show this help
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "\033[36m%-15s\033[0m %s\n", $$1, $$2}' $(MAKEFILE_LIST)

# --- Docker ---
up: ## Start the application
	docker compose up -d

down: ## Stop the application
	docker compose down

restart: ## Restart the application
	docker compose restart

bash: ## Open shell inside the app container (as current host user)
	$(EXEC) bash

# --- Quality Assurance ---
stan: ## Run PHPStan analysis
	$(EXEC) vendor/bin/phpstan analyse

cs: ## Run PHP CS Fixer (dry-run)
	$(EXEC) vendor/bin/php-cs-fixer fix --dry-run --diff

cs-fix: ## Run PHP CS Fixer and apply fixes
	$(EXEC) vendor/bin/php-cs-fixer fix

rector: ## Run Rector (dry-run)
	$(EXEC) vendor/bin/rector process --dry-run

rector-fix: ## Run Rector and apply fixes
	$(EXEC) vendor/bin/rector process

test: ## Run PHPUnit tests
	$(EXEC) vendor/bin/phpunit

# --- Symfony ---
cc: ## Clear Symfony cache
	$(EXEC) php bin/console cache:clear

console: ## Run Symfony console (requires cmd="...", e.g. make console cmd="about")
	$(EXEC) php bin/console $(cmd)

composer: ## Run Composer (requires cmd="...", e.g. make composer cmd="require foo/bar")
	$(EXEC) composer $(cmd)

