<div align="center">

# AUTHCORE

### Full-Stack Authentication & Identity Management System

**A BINZTECH TECHNOLOGIES LTD Learning Project**

[![AuthCore CI](https://github.com/michaelohazulike/fullstack-authentication-system/actions/workflows/ci.yml/badge.svg)](https://github.com/michaelohazulike/fullstack-authentication-system/actions/workflows/ci.yml)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=flat-square&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)
![Status](https://img.shields.io/badge/Status-Educational_Project-blue?style=flat-square)

Authentication. Authorization. Identity Management.

</div>

---

## Project Overview

AuthCore is a full-stack authentication and identity management application developed as a practical software engineering learning project.

The application demonstrates authentication workflows, relational database architecture, role-based authorization, administrative account management, REST-style API development, password recovery, automated integration testing and continuous integration.

AuthCore provides a foundation for understanding the security and architectural requirements of modern web applications.

---

## Core Features

### Authentication

- User registration and login
- Secure password hashing
- Password verification
- Server-side input validation
- Duplicate email protection
- Session-based authentication
- Session identifier regeneration
- Session inactivity expiration
- Basic login rate limiting
- Secure logout workflows

### Identity and Access Management

- Role-based access control
- Administrator and standard user permissions
- Protected application routes
- Account suspension and activation
- Server-side permission enforcement
- Account status validation
- Authentication version tracking

### Administration Console

- Registered user management
- Account search and filtering
- Active account statistics
- Administrator statistics
- Failed login monitoring
- Account suspension and reactivation
- Security audit logging
- JavaScript action confirmations

### Password Recovery

- Cryptographically random recovery tokens
- SHA-256 token hashing
- Token expiration
- Single-use recovery links
- Password replacement
- Authentication version updates
- Previous session invalidation
- Command-line recovery link generation

### API Development

- JSON response middleware
- Session-based API authentication
- Administrator authorization
- HTTP method validation
- Structured error responses
- Application health monitoring

### Testing and Automation

- PHP integration test suite
- Database connection testing
- PHP syntax validation
- Automated GitHub Actions workflows
- Temporary CI database environment
- Database schema and migration testing
- Dynamic continuous integration status badge

---

## Technology Stack

| Layer | Technology |
|-------|------------|
| Backend | PHP 8.2 |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3 |
| Interactivity | JavaScript |
| Database Interface | PHP PDO |
| Authentication | PHP Sessions |
| Password Security | PHP Password Hashing API |
| Recovery Tokens | SHA-256 |
| Version Control | Git |
| Repository | GitHub |
| Continuous Integration | GitHub Actions |
| Development Environment | XAMPP |
| Code Editor | Visual Studio Code |

---

## System Architecture

```text
Client Browser
      |
      v
Public Application Layer
      |
      v
Authentication & Authorization Middleware
      |
      v
Application Logic
      |
      v
PDO Database Connection
      |
      v
MySQL / MariaDB Database
```

The application separates public-facing endpoints, backend logic, database configuration, middleware and testing infrastructure.

---

## Project Structure

```text
fullstack-authentication-system/
|
|-- .github/
|   |-- workflows/
|       |-- ci.yml
|
|-- config/
|   |-- database.php
|   |-- local.example.php
|
|-- database/
|   |-- schema.sql
|   |-- migration-002.sql
|
|-- docs/
|   |-- development-notes.md
|
|-- middleware/
|   |-- auth.php
|   |-- admin.php
|   |-- api.php
|
|-- public/
|   |-- api/
|   |   |-- health.php
|   |   |-- me.php
|   |   |-- stats.php
|   |
|   |-- register.php
|   |-- login.php
|   |-- logout.php
|   |-- dashboard.php
|   |-- admin.php
|   |-- admin-action.php
|   |-- reset-password.php
|   |-- admin.js
|   |-- style.css
|
|-- scripts/
|   |-- generate-reset.php
|
|-- src/
|   |-- bootstrap.php
|   |-- Auth.php
|   |-- Login.php
|   |-- UserManager.php
|   |-- PasswordReset.php
|
|-- tests/
|   |-- database-connection.php
|   |-- integration-test.php
|
|-- .gitignore
|-- LICENSE
|-- README.md
```

---

## Database Architecture

AuthCore uses a relational database with four primary tables.

| Table | Responsibility |
|-------|----------------|
| users | Account information, roles and authentication state |
| login_attempts | Login activity and failed attempt tracking |
| password_resets | Hashed recovery tokens and expiration |
| audit_logs | Administrative actions and security activity |

Database operations use PDO prepared statements, relational constraints and transactions where appropriate.

---

## API Reference

| Method | Endpoint | Access |
|--------|----------|--------|
| GET | /api/health.php | Public |
| GET | /api/me.php | Authenticated |
| GET | /api/stats.php | Administrator |

### Example Response

```json
{
  "success": true,
  "application": "AuthCore",
  "status": "operational",
  "database": "connected"
}
```

### HTTP Status Codes

| Code | Description |
|------|-------------|
| 200 | Successful request |
| 401 | Authentication required |
| 403 | Access forbidden |
| 405 | Method not allowed |
| 500 | Internal server error |
| 503 | Service unavailable |

The API currently uses session-based authentication.

---

## Installation Guide

### Requirements

- PHP 8.2
- MySQL or MariaDB
- PHP PDO MySQL extension
- PHP mbstring extension
- Git

### Clone Repository

```bash
git clone https://github.com/michaelohazulike/fullstack-authentication-system.git
cd fullstack-authentication-system
```

### Configure Database

Import the following files into your local development database, in order:

1. database/schema.sql
2. database/migration-002.sql

For a fresh database installation, apply each file once.

Copy config/local.example.php to config/local.php and configure your local database credentials.

The private configuration file must never be committed to Git.

### Start Development Server

```bash
php -S 127.0.0.1:8000 -t public
```

Open:

http://127.0.0.1:8000/register.php

Use fictional accounts for local testing.

Do not expose the entire project directory as a public web root.

---

## Automated Testing

The integration test suite covers 17 backend checks involving:

- Database connectivity
- Invalid email validation
- Password length validation
- Account registration
- Default user permissions
- Password hashing
- Duplicate email protection
- Password verification
- Recovery token generation
- Recovery token hashing
- Password reset functionality
- Password replacement verification
- Authentication version updates
- Token reuse protection
- Token expiration
- Security audit logging

Run the tests against a local development or disposable test database:

```bash
php tests/database-connection.php
php tests/integration-test.php
```

Actual automated results are available through GitHub Actions.

[View Continuous Integration Results](https://github.com/michaelohazulike/fullstack-authentication-system/actions)

---

## Continuous Integration

The GitHub Actions pipeline automatically performs:

1. Repository checkout
2. PHP environment configuration
3. Temporary MariaDB service initialization
4. Database configuration
5. Database schema import
6. Database migration execution
7. PHP syntax validation
8. Database connectivity testing
9. Automated integration testing

The workflow runs on pushes and pull requests targeting the main branch and supports manual execution.

---

## Security Implementation

AuthCore explores several application security practices:

- Password hashing
- Prepared SQL statements
- CSRF protection
- HTML output escaping
- Session regeneration
- Role-based authorization
- Server-side input validation
- Token expiration
- Single-use recovery tokens
- Private configuration management
- Database transactions
- Security audit trails

### Security Limitations

AuthCore is an educational implementation and is not certified or independently audited for production use.

Production deployment would require further work, including:

- HTTPS enforcement
- Email verification
- Secure email recovery delivery
- Stronger rate limiting
- Comprehensive HTTP and browser testing
- Concurrent request testing
- Security monitoring
- Database privilege restrictions
- Independent security review

---

## Project Roadmap

- [x] Relational database architecture
- [x] User registration implementation
- [x] Authentication and session management
- [x] Role-based access control
- [x] Administrator dashboard
- [x] Account management implementation
- [x] REST-style API endpoints
- [x] Password recovery implementation
- [x] Automated integration test suite
- [x] GitHub Actions continuous integration
- [ ] Email verification
- [ ] Email-based recovery delivery
- [ ] Comprehensive browser testing
- [ ] Production security hardening

---

## Development Documentation

Development milestones, implementation notes, challenges, technical decisions and testing observations are documented in:

[Development Notes](docs/development-notes.md)

---

## Development Methodology

AuthCore is an AI-assisted software engineering learning project.

ChatGPT contributed architectural guidance, code examples, implementation assistance, troubleshooting and documentation support.

My contributions include local environment configuration, file implementation, database setup, application execution, manual testing, troubleshooting and Git version control.

The project is intended to build and demonstrate practical understanding of software development workflows.

---

## Project Maintainer

**Michael Ohazulike**

Founder & Web Developer  
BINZTECH TECHNOLOGIES LTD

Technical interests:

- Full-stack web development
- Backend engineering
- Database architecture
- API integration
- Software testing
- Application security
- Artificial intelligence

GitHub: https://github.com/michaelohazulike

Email: binztech4@gmail.com

---

## License

This project is distributed under the MIT License.

See the LICENSE file for details.

---

<div align="center">

### AUTHCORE

**A practical exploration of authentication, identity management and software engineering.**

BINZTECH TECHNOLOGIES LTD | 2026

</div>
