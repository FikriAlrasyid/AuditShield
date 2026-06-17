# AuditShield

AuditShield is a centralized Information Security Audit and ISO 27001 Compliance Management System developed using Laravel and Filament.

## Business Case

Organizations often struggle to manage audit findings, compliance controls, corrective actions, and audit evidence across multiple spreadsheets and documents.

AuditShield provides a centralized platform to:

- Track audit findings
- Monitor ISO 27001 compliance
- Manage corrective actions
- Store audit evidence
- Support risk-based decision making

## Features

### Dashboard
- Total Audit Findings
- Open Findings
- Compliance Percentage
- Corrective Action Progress

### Audit Findings
- Finding registration
- Severity classification
- Status tracking

### Compliance Controls
- ISO 27001 control mapping
- Compliance monitoring

### Evidence Management
- Evidence repository
- File reference management

### Corrective Actions
- Action assignment
- Due date monitoring
- Progress tracking

## Technology Stack

- Laravel 13
- PHP 8.3
- Filament 5
- MySQL
- Laragon

## User Roles

### Admin
Manage system configuration and users.

### Auditor
Create and manage audit findings.

### Compliance Officer
Monitor compliance controls and corrective actions.

## Installation

```bash
git clone <repository>
cd AuditShield

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan db:seed

php artisan serve
```
## Relevant Experience

This project reflects practical experience gained through:

- Information Security Audit documentation
- ISO 27001 compliance exposure
- Security risk assessment activities
- IT operations management
- Data governance and reporting

## Author

Fikri Alrasyid

Information Systems Graduate

IT Service Group Leader

SQL Server & Information Security Enthusiast
