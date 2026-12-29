#!/bin/sh
cd "$(dirname "$0")"
export NODE_USE_ENV_PROXY=1 NODE_USE_SYSTEM_CA=1
exec npm start
