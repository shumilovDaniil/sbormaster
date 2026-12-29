#!/bin/sh
cd "$(dirname "$0")"
export NODE_USE_ENV_PROXY=1 NODE_USE_SYSTEM_CA=1
exec node_modules/.bin/wp-playground-cli server --port=9411 --mount="$PWD/tema:/wordpress/wp-content/themes/sbormaster" --mount="$PWD/core:/wordpress/wp-content/plugins/sbm" --blueprint=blueprint.json
