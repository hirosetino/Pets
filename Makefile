SAIL := ./vendor/bin/sail
PNPM := $(SAIL) npx --yes pnpm@12.31.0

.DEFAULT_GOAL := help
.PHONY: help up stop down ps logs migrate test dev build types install artisan

help:
	@echo "make up       - コンテナ起動"
	@echo "make stop     - コンテナ停止"
	@echo "make down     - コンテナ終了・削除"
	@echo "make ps       - 起動状態確認"
	@echo "make logs     - ログ表示"
	@echo "make migrate  - マイグレーション実行"
	@echo "make test     - Laravel テスト"
	@echo "make install  - pnpm 依存関係を導入"
	@echo "make dev      - フロント開発サーバー"
	@echo "make build    - フロントビルド"
	@echo "make types    - TypeScript 型チェック"
	@echo 'make artisan ARGS="..." - Artisan 実行'

up:
	$(SAIL) up -d

stop:
	$(SAIL) stop

down:
	$(SAIL) down

ps:
	$(SAIL) ps

logs:
	$(SAIL) logs -f

migrate:
	$(SAIL) artisan migrate

test:
	$(SAIL) artisan test

install:
	$(PNPM) install --frozen-lockfile

dev:
	$(PNPM) run dev

build:
	$(PNPM) run build

types:
	$(PNPM) run types:check

artisan:
	$(SAIL) artisan $(ARGS)
