# AuthCore — Development Documentation

## Project Overview

AuthCore is a full-stack authentication and identity
management learning project using PHP, MySQL, HTML,
CSS and JavaScript as the intended technology stack.

The project explores authentication, authorization,
database architecture and secure application development.

## Development Environment

- Operating System: Windows
- Code Editor: Visual Studio Code
- Backend: PHP
- Database: MySQL / MariaDB
- Local Environment: XAMPP
- Version Control: Git
- Repository Hosting: GitHub
- License: MIT

---

## Milestone 1 — Database Architecture

### Implemented Components

- Relational database schema
- User accounts table
- Login attempts table
- Password recovery tokens table
- Security audit logs table
- PDO database connection
- Private database configuration
- Database connection test

### Result

The database connection test returned a successful
connection message.

---

## Milestone 2 — User Registration

### Implemented Components

- User registration interface
- Server-side input validation
- Password hashing
- Prepared SQL statements
- Duplicate email handling
- CSRF token protection
- HTML output escaping

### Result

A test account was registered successfully through
the application interface.

---

## Milestone 3 — Authentication and Sessions

### Implemented Components

- User login interface
- Password verification
- Login attempt tracking
- Basic login rate limiting
- Session identifier regeneration
- Protected user dashboard
- Session inactivity timeout
- POST-based logout functionality

### Result

A test user successfully authenticated and accessed
the protected dashboard.

Account information was retrieved from the database
and displayed in the interface.

---

## Milestone 4 — Administrator Access

### Implemented Components

- Role-based access control
- Administrator middleware
- Administrator dashboard
- Registered user listing
- Account status statistics
- Failed login statistics
- Administrator navigation controls

### Verification Status

Administrator functionality and unauthorized access
tests are pending final verification.

---

## Development Challenges

### Git Author Configuration

The initial Git commit failed because the local
Git author identity had not been configured.

This was resolved by configuring the Git username
and email address.

### Local Development Server

The application became unavailable after restarting
the computer because the PHP development server
was no longer running.

Restarting MySQL and the PHP development server
restored local access.

---

## Security Considerations

- Passwords are stored as hashes.
- Database operations use prepared statements.
- Private configuration is excluded from Git.
- Session identifiers are regenerated after login.
- Protected pages validate account status.
- Administrator pages enforce server-side authorization.
- Form submissions use CSRF protection.

These measures are educational implementations
and require further testing before production use.

---

## Development Methodology

This project is being developed as an AI-assisted
software engineering learning project.

ChatGPT has provided architectural guidance,
code examples, documentation assistance and
troubleshooting support.

My contributions include local environment setup,
file implementation, application execution,
manual testing and Git repository management.

The objective is to develop practical understanding
of software engineering and authentication systems.

---

## Upcoming Milestones

- Account suspension and activation
- User search and filtering
- Security audit logging
- REST API endpoints
- Password recovery
- Email verification
- JavaScript functionality
- Automated testing
- Production security review
- Installation documentation
- Application demonstration

---

## Project Information

Project: AuthCore

Organization: BINZTECH TECHNOLOGIES LTD

Repository:
https://github.com/michaelohazulike/fullstack-authentication-system

Status: Active Development
## Milestone 6 — REST API Development

### Implemented Components

- JSON response middleware
- Application health monitoring endpoint
- Authenticated user information endpoint
- Administrator statistics endpoint
- Session-based API authentication
- Role-based API authorization
- HTTP method validation
- Structured error responses

### Security Considerations

- Sensitive password information is excluded.
- API permissions are enforced on the server.
- Private configuration remains outside the public directory.
- Unauthorized requests receive appropriate HTTP status codes.

### Testing

Record actual API test results here after verification.

### Development Status

Educational implementation using session-based authentication.
Token-based authentication for external mobile applications
has not yet been implemented.

Developed with AI-assisted guidance, local implementation,
manual testing and version control.
## Milestone 8 — Automated Integration Testing

### Testing Infrastructure

Implemented a PHP command-line integration test suite
covering 17 database and authentication checks.

### Test Coverage

- Database connectivity
- Input validation
- Account registration
- Password hashing
- Default account permissions
- Duplicate email protection
- Password verification
- Password recovery token generation
- Token hashing
- Password reset functionality
- Authentication version updates
- Token reuse prevention
- Token expiration
- Security audit logging

### Test Isolation

The test suite generates a unique fictional account
and attempts to remove its associated records
after execution.

### Execution

php tests/integration-test.php

### Results

Record the actual number of passed and failed tests
after running the test suite.

### Limitations

The tests cover selected backend functionality.
Full HTTP authentication, browser interaction,
concurrent requests and production security testing
require additional verification.

### Development Methodology

AI-assisted implementation with local execution,
manual verification, documentation and version control.
