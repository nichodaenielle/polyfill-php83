# RECAP - Product Overview

## Purpose
RECAP is a SaaS web application for educational institutions and organizations to manage records, track attendance via QR/barcode scanning, and plan calendar-based events with reporting. Supports multi-tenant (multi-school/multi-unit) environments.

## Key Features
- **Record Management**: Full CRUD for person/entity records with dynamic custom fields, QR/barcode assignment, and advanced search/filtering.
- **Attendance Tracking**: QR and barcode scanning for time-in/time-out; manual attendance marking; duplicate prevention per event/day.
- **Event Management**: Create and manage events with attendee assignment; status tracking (active/inactive).
- **Reporting**: PDF and Excel export for attendance reports; per-tenant report history.
- **Audit Logging**: Every create/update/delete action is logged with old/new values, user, IP, and timestamp.
- **Scanner Interface**: Dedicated scanner page supporting QR, barcode, and auto-detect modes with configurable auto-submit.
- **Dynamic Fields**: Admin-configurable custom fields per record category/type, with ordering support.
- **Multi-Tenant**: All data is scoped by `tenant_id`; each tenant has isolated records, events, attendance, and users.
- **Role-Based Access Control (RBAC)**: Roles: `admin`, `teacher`, `staff`, `student`. Route-level enforcement via `role` middleware.

## Target Users
- **Admins**: Full access — manage records, events, attendance, reports, audit logs, configuration, dynamic fields, scanner settings.
- **Teachers**: Manage records; create attendance.
- **Staff**: Create attendance.
- **Students**: View events, attendance, and reports.

## Use Cases
- School attendance tracking via ID card QR/barcode scan at events.
- Organization member record management with custom profile fields.
- Event-based attendance reporting with export capabilities.
- Multi-school SaaS deployment with tenant isolation.
