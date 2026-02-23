.PHONY: init test phpstan psalm cs-check cs-fix sh composer-install composer-update

DOCKER_COMPOSE = docker compose
PHP_SERVICE = php
EXEC_PHP = $(DOCKER_COMPOSE) run --rm $(PHP_SERVICE)

init:
	$(DOCKER_COMPOSE) build
	$(EXEC_PHP) composer install

sh:
	$(EXEC_PHP) sh

composer-install:
	$(EXEC_PHP) composer install

composer-update:
	$(EXEC_PHP) composer update

test:
	$(EXEC_PHP) vendor/bin/phpunit

phpstan:
	$(EXEC_PHP) vendor/bin/phpstan analyse

psalm:
	$(EXEC_PHP) vendor/bin/psalm

cs-check:
	$(EXEC_PHP) vendor/bin/phpcs

cs-fix:
	$(EXEC_PHP) vendor/bin/phpcbf

ci: cs-check phpstan psalm test
