<!--
Sync Impact Report
- Version change: unratified template → 1.0.0
- List of modified principles: none (initial ratification)
- Added sections:
  - Core Principles I–V
  - Technology and Product Constraints
  - Versioned Feature Workflow
  - Governance
- Removed sections: none
- Follow-up TODOs: none
- Notes: This report is temporary review material and MUST be removed before
  the constitution file is committed.
-->

# Livewire Poll App Constitution

## Core Principles

### I. Livewire-Only Interactivity (NON-NEGOTIABLE)

All dynamic form behavior MUST be implemented with Livewire components, Blade
views, and server-side PHP. Application authors MUST NOT add custom JavaScript,
TypeScript, inline `<script>` blocks, or hand-written Alpine directives to
implement poll, option, vote, or other product behavior.

Livewire's own runtime, including the JavaScript it ships, is permitted as
framework infrastructure. Vite and Tailwind build tooling MAY remain as the
asset pipeline. Feature logic MUST stay in PHP, Livewire, and Blade.

Rationale: The project mission is a dynamic form experience delivered through
Livewire without application JavaScript. Keeping interactivity on the server
makes the constraint testable and prevents a second client-side architecture.

### II. Poll, Option, and Vote Integrity

The product MUST support a dynamic number of Polls. Each Poll MUST own many
Options. A user MUST be able to cast a Vote on any Option that belongs to a
specific Poll.

A Vote MUST reference both the Poll and an Option that belongs to that same
Poll. The application MUST reject a Vote whose Option does not belong to the
target Poll. Adding or removing Polls and Options MUST NOT require a fixed
schema change or a hardcoded option count.

Rationale: The domain is a dynamic poll form. Integrity rules keep votes
attached to the correct poll and keep the option list open-ended.

### III. Approved Technology Stack

Implementation MUST use Laravel, Livewire, and Tailwind CSS. Laravel owns
routing, persistence, validation, and authorization. Livewire owns interactive
UI state and actions. Tailwind CSS owns presentation.

New product features MUST NOT introduce a separate SPA framework, a custom
JavaScript UI layer, or a competing CSS system. Additional PHP packages MAY be
added only when they support this stack and do not violate Principle I.

Rationale: A single approved stack keeps the no-custom-JavaScript rule
enforceable and keeps later feature versions consistent.

### IV. Versioned Feature Delivery

Each feature process MUST be delivered as its own versioned increment. A
version MUST have a defined scope, acceptance criteria, and a completed Spec
Kit cycle (`specify` → `plan` → `tasks` → `implement`) before the next
unrelated feature version begins.

A version MUST remain independently demonstrable. Later versions MAY extend
earlier ones, but MUST NOT silently rewrite the constitution or skip
acceptance checks for already released behavior.

Rationale: The roadmap requires a version for each feature process so poll,
option, vote, and later capabilities land as reviewable increments.

### V. Simplicity and Automated Tests

Features MUST start with the smallest design that satisfies the current
version's acceptance criteria. Speculative abstractions, unused UI states, and
client-side complexity MUST be omitted until a later version requires them.

Every version MUST include automated tests for its acceptance scenarios.
Poll creation, dynamic option management, and voting MUST be covered by
feature tests that exercise Livewire behavior without custom JavaScript.

Rationale: A small Laravel app stays maintainable when each version is
narrow, tested, and free of unused machinery.

## Technology and Product Constraints

- Runtime: PHP 8.2+ and Laravel 12, as already present in this repository.
- Interactivity: Livewire components for dynamic forms, poll lists, option
  editors, and voting actions.
- Presentation: Tailwind CSS utility classes in Blade and Livewire views.
- Persistence: relational storage through Laravel migrations and Eloquent
  models for Poll, Option, and Vote.
- Asset pipeline: Vite MAY compile CSS. Application feature code MUST NOT
  live in JavaScript entry files.
- Out of scope unless a later constitution amendment says otherwise: native
  mobile apps, a public JSON API as the primary UI, and real-time channels
  that require custom client JavaScript.

## Versioned Feature Workflow

1. Amend this constitution only when mission, stack, or governance changes.
2. Specify one feature version with `/speckit-specify`, including user
   journeys and acceptance scenarios.
3. Plan that version with `/speckit-plan` and confirm constitution gates.
4. Break the plan into tasks with `/speckit-tasks`.
5. Implement only the current version with `/speckit-implement`.
6. Verify tests, Livewire behavior, and the no-custom-JavaScript rule before
   starting the next feature version.

Suggested initial version sequence, subject to later specs:

- v0.1: project foundation (Livewire installed, base layout, Tailwind).
- v0.2: create and list a dynamic number of Polls.
- v0.3: manage many Options on a Poll.
- v0.4: cast a Vote on an Option for a specific Poll.

Each item above is a separate feature process and MUST receive its own
specification, plan, tasks, and implementation cycle.

## Governance

This constitution supersedes other project practices. Specs, plans, tasks,
and implementation MUST comply with these principles.

Amendments MUST update `.specify/memory/constitution.md`, record the reason
for the change, and bump the version:

- MAJOR: backward-incompatible removal or redefinition of a principle.
- MINOR: a new principle or section, or materially expanded guidance.
- PATCH: clarifications, wording, or other non-semantic refinements.

`RATIFICATION_DATE` is the original adoption date. `LAST_AMENDED_DATE` is the
date of the latest amendment. Dates MUST use ISO format `YYYY-MM-DD`.

Compliance review MUST occur at plan time and again before a feature version
is treated as complete. Any complexity that violates a principle MUST be
justified in the plan or rejected. Runtime development guidance lives in the
feature specs under `specs/` and MUST NOT contradict this constitution.

**Version**: 1.0.0 | **Ratified**: 2026-12-27 | **Last Amended**: 2026-12-27
