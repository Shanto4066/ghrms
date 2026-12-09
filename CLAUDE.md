# Project Instructions — Claude Code

These rules apply whenever Claude Code works on this project.

## 1. Credentials, API keys, and secrets
Do not read, extract, transcribe, log, or memorize any credentials, API keys, secrets, passwords, tokens, or private keys in this project. This includes `.env`, `.env.example`, config files, environment variables, CLI arguments, settings files, and any similar file containing sensitive values.

- Never open or paste the contents of `.env` or any secrets file.
- Before reading `.env` (or any secrets file), ask me for permission first and wait for my go-ahead.
- Never include API keys, passwords, or secrets in chat messages, code snippets, commands, or tool arguments.
- Never commit secrets to git.
- Never store or carry credentials into memory or files across conversations.

If you need to work with a file that may contain secrets, handle it as an opaque file only — do not read its contents, and never display them to the user.

## 2. Destructive operations — ask before deleting
Before deleting anything — files, folders, database rows or tables, git-tracked content, migrations, configuration, or overwriting files destructively — stop and ask the user for explicit confirmation, then wait for their answer before proceeding.

This includes `rm`, `git rm`, dropping tables/rows, running migrations that delete data, and any destructive overwrite. Describe exactly what you plan to delete and wait for the user's go-ahead.
