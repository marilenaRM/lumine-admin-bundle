.DEFAULT_GOAL := help
.PHONY: help build up down restart install cc sh logs php composer test-db phpunit test phpstan test-js \
        dagger-test dagger-matrix dagger-shell dagger-functions

COMPOSE = docker compose
PHP     = $(COMPOSE) exec -T php
CONSOLE = php tests/Application/bin/console
DAGGER  = DAGGER_NO_NAG=1 dagger
TEST_DB = postgresql://app:app@db:5432/app_test?serverVersion=16\&charset=utf8

# Le service php tourne sous l'UID/GID de l'hôte (BKL-325) : ces exports
# doivent être visibles de toutes les recettes (compose up/build/exec).
export HOST_UID ?= $(shell id -u)
export HOST_GID ?= $(shell id -g)

##
## Setup
##

help: ## Affiche cette aide
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) \
		| sort \
		| awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-14s\033[0m %s\n", $$1, $$2}'

build: ## Construit les images Docker
	$(COMPOSE) build --no-cache

up: ## Démarre les conteneurs en arrière-plan
	$(COMPOSE) up -d

down: ## Arrête et supprime les conteneurs
	$(COMPOSE) down

restart: down up ## Redémarre les conteneurs

install: build up ## Installation : build → up → composer install → importmap:install
	$(PHP) composer install
	$(PHP) $(CONSOLE) importmap:install
	@echo ""
	@echo "\033[32m✓ Environnement de test LumineAdminBundle prêt — 'make test'\033[0m"

##
## Symfony (test application)
##

cc: ## Vide le cache du kernel de test
	$(PHP) $(CONSOLE) cache:clear --env=test

sh: ## Shell dans le conteneur PHP
	$(PHP) sh

logs: ## Logs en temps réel
	$(COMPOSE) logs -f

php: ## Exécute une commande PHP (ex: make php CMD="php -v")
	$(PHP) $(CMD)

composer: ## Exécute composer (ex: make composer CMD="require foo/bar")
	$(PHP) composer $(CMD)

##
## Tests
##

test-db: ## (Re)crée le schéma de la base de test
	$(PHP) sh -c "DATABASE_URL='$(TEST_DB)' $(CONSOLE) doctrine:database:drop --force --if-exists --env=test"
	$(PHP) sh -c "DATABASE_URL='$(TEST_DB)' $(CONSOLE) doctrine:database:create --env=test"
	$(PHP) sh -c "DATABASE_URL='$(TEST_DB)' $(CONSOLE) doctrine:schema:create --env=test"

phpunit: ## Lance la suite PHPUnit
	$(PHP) vendor/bin/phpunit --configuration /srv/phpunit.xml.dist

test: test-db phpunit ## Prépare la base de test puis lance PHPUnit

phpstan: ## Analyse statique
	$(PHP) sh -c "php -d memory_limit=2G vendor/bin/phpstan analyse -c phpstan.neon --memory-limit=2G"

test-js: ## Lance la suite Vitest (contrôleurs Stimulus) sur l'hôte
	npm run test:js

##
## Matrice de versions (Dagger)
##

dagger-functions: ## Liste les fonctions exposées par le module Dagger
	$(DAGGER) functions

dagger-test: ## Une cellule de matrice (ex: make dagger-test PHP_VERSION=8.3 SYMFONY_VERSION='6.4.*' DOCTRINE_ORM='^2.17')
	$(DAGGER) call test \
		--php-version '$(or $(PHP_VERSION),8.4)' \
		--symfony-version '$(or $(SYMFONY_VERSION),7.3.*)' \
		--doctrine-orm '$(or $(DOCTRINE_ORM),^3.0)' \
		--doctrine-bundle '$(or $(DOCTRINE_BUNDLE),^2.11)' \
		phpunit

dagger-matrix: ## Toute la matrice (.dagger/src/matrix-versions.json) — long
	$(DAGGER) call tests-matrix all

dagger-shell: ## Shell interactif dans une cellule de matrice, base de données incluse
	$(DAGGER) call test \
		--php-version '$(or $(PHP_VERSION),8.4)' \
		--symfony-version '$(or $(SYMFONY_VERSION),7.3.*)' \
		terminal
