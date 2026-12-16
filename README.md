# Opus Framework

Opus is a lightweight PHP framework I build in my own time to learn how a framework works from the inside: application structure, configuration, database setup and authentication.

> [!NOTE]
> This is a learning project. It is not security-audited and is not intended for production use.

## Features

- Layered configuration: global, local and per-application JSON files
- Application database setup and reset from the command line
- LDAP authentication (tested with a Samba domain controller)
- Documented project structure and setup

## Quick Start

See [docs/CONFIGURATION_OPUS.md](docs/CONFIGURATION_OPUS.md) for installation and setup instructions.

## Documentation

- [docs/STRUCTURE.md](docs/STRUCTURE.md) — project directory structure
- [docs/CONFIGURATION_OPUS.md](docs/CONFIGURATION_OPUS.md) — installation, setup and management
- [docs/CONFIGURATION_INDEX.md](docs/CONFIGURATION_INDEX.md) — entry point configuration (index.php, quick start)
- [docs/CONFIGURATION_GLOBAL_CONFIG.md](docs/CONFIGURATION_GLOBAL_CONFIG.md) — global.json and local.json reference
- [docs/CONFIGURATION_APP_CONFIG.md](docs/CONFIGURATION_APP_CONFIG.md) — app.config.json reference
- [docs/CONFIGURATION_APP_DB.md](docs/CONFIGURATION_APP_DB.md) — application database setup (sql create / sql reset)
- [docs/CONFIGURATION_LDAP.md](docs/CONFIGURATION_LDAP.md) — LDAP authentication (Samba DC preparation)
- [docs/CHANGELOG.md](docs/CHANGELOG.md) — completed features and planned work

## Status

Actively developed as a learning project. Planned work is tracked in the [changelog](docs/CHANGELOG.md).

## License

See [LICENSE](LICENSE).
