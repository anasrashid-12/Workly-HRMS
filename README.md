Workly Employment OS

Enterprise-grade, modular HRIS infrastructure engineered for compliance-heavy Australian environments.

Workly is a multi-tenant SaaS platform designed to function as employment governance infrastructure, not simply a data repository.

⸻

Product Overview

Workly Employment OS is a structured employment management system that unifies:
	•	Core HRIS
	•	Learning management
	•	Workforce governance
	•	Compliance automation
	•	Performance systems
	•	WHS infrastructure
	•	Advisory enablement

The product is engineered to:
	1.	Reduce employment law exposure
	2.	Embed compliance logic into workflows
	3.	Support scalable HR subscription models
	4.	Replace fragmented HR, LMS, and documentation stacks

It is designed for organisations that require auditability, defensibility, and operational clarity.

⸻

System Architecture

1. Application Layer

Workly is built using:
	•	PHP 8.3+
	•	Object-oriented architecture
	•	Modular service-layer design
	•	Strict typing and modern PHP standards
	•	Composer dependency management

The architecture follows separation of concerns:
	•	Controllers handle request lifecycle
	•	Services encapsulate business logic
	•	Repositories manage persistence
	•	Middleware enforces authentication and role controls
	•	Policies govern permission boundaries

The system is structured to avoid fat controllers and tightly coupled models.

⸻

2. Multi-Tenancy Model

Workly is architected as a multi-tenant SaaS platform.

Tenancy is isolated via:
	•	Tenant ID scoping across all primary data tables
	•	Application-level data isolation
	•	Access control checks at middleware and policy layers
	•	Optional subdomain tenancy routing

No cross-tenant data visibility is permitted.

Database queries enforce tenant filtering at repository level.

⸻

3. Database Design

Relational database structure with:
	•	Normalised schema
	•	Foreign key constraints
	•	Indexed lookup tables
	•	Soft deletes for compliance traceability
	•	Audit trail tables for sensitive entity changes

Core tables include:
	•	employees
	•	contracts
	•	roles
	•	classifications
	•	policies
	•	training_records
	•	incidents
	•	performance_reviews
	•	improvement_plans
	•	user_permissions
	•	audit_logs

All critical entities include:
	•	created_at
	•	updated_at
	•	tenant_id
	•	created_by
	•	updated_by

This ensures traceability and defensibility.

⸻

4. Security Architecture

Security is layered.

Application Security
	•	Role-based access control
	•	Granular permission mapping
	•	Policy-based authorisation
	•	CSRF protection
	•	Input validation and sanitisation
	•	Strict session management

Infrastructure Security
	•	DigitalOcean managed droplets
	•	Cloudflare DNS, CDN, and WAF
	•	SSL enforced edge-to-origin
	•	Firewall restrictions
	•	Restricted SSH access
	•	Environment variable isolation

Code Security
	•	Aikido Security for vulnerability scanning
	•	Dependency monitoring
	•	GitHub branch protections
	•	Mandatory pull request reviews

Observability
	•	Better Stack uptime monitoring
	•	Structured logging
	•	Incident alerts
	•	Log aggregation

Security posture is proactive, not reactive.

⸻

Core Product Modules

HRIS Core

Designed as the foundational data layer.

Features:
	•	Employee lifecycle management
	•	Digital contract storage
	•	Classification tracking
	•	Document version control
	•	Policy acknowledgement workflows
	•	Role and organisational hierarchy mapping
	•	Audit logging

This module ensures defensible documentation of employment decisions.

⸻

Learning Management System

Compliance-focused LMS integrated directly into the HRIS.

Features:
	•	Course creation and management
	•	SCORM-compatible structure
	•	Certification issuance
	•	Automated reminders for expiries
	•	Compliance completion tracking
	•	Reporting dashboards

Training records are permanently linked to employee profiles.

⸻

Workplace Health & Safety

WHS is embedded, not external.

Features:
	•	Incident reporting workflows
	•	Hazard registers
	•	Risk assessment tracking
	•	Investigation documentation
	•	Policy acknowledgement logging
	•	Corrective action tracking

Designed to support regulatory scrutiny.

⸻

Performance & Governance

Structured performance infrastructure.

Features:
	•	Custom KPI frameworks
	•	Role-aligned performance templates
	•	Performance review cycles
	•	Improvement plan workflows
	•	Disciplinary documentation tracking
	•	Escalation workflows

Every performance action is time-stamped and auditable.

⸻

Workforce & Leave Integration

Operational workforce layer.

Features:
	•	Leave tracking
	•	Accrual logic
	•	Integration pathways for payroll providers
	•	Timesheet data ingestion
	•	Workforce classification mapping

Designed to align operational workforce data with compliance logic.

⸻

Advisory Enablement Layer

This differentiates Workly from traditional HRIS products.

Features:
	•	Multi-client management dashboards
	•	Compliance gap tracking
	•	Advisory task tracking
	•	Client governance scoring
	•	Structured service templates

This enables subscription-based HR service delivery at scale.

⸻

API & Extensibility

Workly is designed to be extensible.
	•	RESTful endpoint structure
	•	Token-based authentication
	•	Webhook support for integrations
	•	Modular service injection
	•	Clear separation between core logic and external integrations

Future roadmap includes:
	•	Award interpretation logic engine
	•	AI-assisted document drafting
	•	Predictive workforce risk analytics

⸻

Performance Considerations
	•	Query optimisation with indexed fields
	•	Eager loading to prevent N+1 queries
	•	Caching layer for heavy read operations
	•	CDN delivery for static assets
	•	Resource compression via Cloudflare

Scaling strategy:
	•	Vertical scaling via droplet upgrades
	•	Horizontal scaling via load balancers
	•	Database optimisation before replication

⸻

Compliance Engineering Philosophy

Workly does not simply store documents.

It engineers:
	•	Timestamped acknowledgement records
	•	Structured disciplinary documentation
	•	Procedural audit trails
	•	Versioned policy updates
	•	Retention logic aligned with employment law

The product is designed with the assumption that decisions may one day be tested in a tribunal.

⸻

Development Standards

All development must:
	•	Maintain backwards compatibility where possible
	•	Avoid breaking database schema without migration planning
	•	Include tests for business-critical logic
	•	Avoid inline business logic in controllers
	•	Follow PSR standards
	•	Be reviewed before merge

No feature is considered complete without:
	•	Security validation
	•	Permission validation
	•	Audit validation
	•	Documentation updates

⸻

Strategic Positioning

Technically, Workly competes against:
	•	Employment Hero
	•	ELMO
	•	BambooHR
	•	Fragmented HR stacks
	•	Manual spreadsheet-based compliance systems

Architecturally, it aims to become:

The employment infrastructure layer for Australian businesses.

The objective is not feature parity.

The objective is defensible employment governance at scale.
