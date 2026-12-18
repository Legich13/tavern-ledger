#!/bin/sh
set -eu

check_dir=src/shared/api/.generated-check
mkdir "$check_dir"
trap 'rm -rf -- "$check_dir"' EXIT
ORVAL_CHECK=1 pnpm generate:api
diff -r src/shared/api/generated "$check_dir"
