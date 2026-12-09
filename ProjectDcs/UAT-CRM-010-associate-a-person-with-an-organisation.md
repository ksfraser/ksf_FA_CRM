# UAT-CRM-010 — Associate a person with an organisation

@BABOK Related: UC-CRM-011-006, BR-CRM-011, FR-CRM-011-007
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-011-006-associate-a-person-with-an-organisation.md`

## Objective

Prove a person can hold roles at multiple organisations, roles can be removed without deleting the person, and duplicates are warned.

## Preconditions

- A person and two organisations exist.

## Test Cases

### TC1 — Associate with a role

- **Given** a person and an organisation exist
- **When** the person is associated with a role
- **Then** the association is saved

### TC2 — Multiple organisations

- **Given** a person exists
- **When** they are associated with two organisations
- **Then** both associations are kept

### TC3 — Removal keeps person

- **Given** a person has an organisation role
- **When** the role is removed
- **Then** the person still exists

### TC4 — Duplicate association warned

- **Given** the same association is added twice
- **When** it is saved
- **Then** the user is warned

## Traceability

- **Use Case(s):** UC-CRM-011-006
- **Business Requirements:** BR-CRM-011
- **Functional Requirements:** FR-CRM-011-007

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-006-associate-a-person-with-an-organisation.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-006-associate-a-person-with-an-organisation.md`
**Children:** _none_
**Requirements tested:** BR-CRM-011, FR-CRM-011-007
