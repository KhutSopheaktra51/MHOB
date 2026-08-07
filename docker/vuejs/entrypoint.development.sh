#!/bin/sh
set -e

# Install Node dependencies
 npm install

# Start Vite development server
exec npm run dev -- --host=0.0.0.0 --port=5173