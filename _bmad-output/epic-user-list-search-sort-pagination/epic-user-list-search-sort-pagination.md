---
type: epic
title: User List Search, Sorting, and Pagination
parent: none
sources:
  - _bmad-output/epic-user-list-search-sort-pagination/prd-epic-user-list-search-sort-pagination/prd-epic-user-list-search-sort-pagination.md
  - app/controllers/home.php
  - app/views/home/index.php
  - app/models/user.php
  - app/core/App.php
  - app/database.php
companions:
  - _bmad-output/epic-user-list-search-sort-pagination/prd-epic-user-list-search-sort-pagination/prd-epic-user-list-search-sort-pagination.md
after: []
refined: true
risk: medium
---

# User List Search, Sorting, and Pagination

## Description

Extend the existing home user list, which currently displays the full user table, with the approved search, sorting, and pagination behavior. The final PRD remains linked for the full journey and detailed acceptance map.

## Outcome

The admin can demonstrate and confirm list search, sorting, and pagination on the existing demo dataset with more than 10 users, with every manual checklist item passing.

## Requirements

- **R1 (FR-1):** Admin can submit one combined query for partial username or email matches regardless of letter case and see only matching users.
- **R2 (FR-2):** Submitting a blank query restores the full user list; a query with no matches shows an empty state and total 0.
- **R3 (FR-3):** Admin can sort results by ID, username, or email in ascending or descending order; the first list load uses ID ascending.
- **R4 (FR-4):** Admin can browse results in pages containing at most 10 users.
- **R5 (FR-5):** Page changes retain the active query and sort; submitting a new query returns to page one.
- **R6 (FR-6):** Admin can see the current result range and the total number of matching rows.
- **R7 (FR-7):** An invalid page value resolves to page one, and an invalid sort value resolves to ID ascending.
- **R8 (Instrumentation; FR-1, FR-2, FR-3, FR-4, FR-5, FR-6, FR-7):** Admin can mark each functional checklist item pass or fail on the demo dataset with more than 10 users; success requires all seven marked pass.

## Constraints

- **C1 (FR-1):** Search uses one submitted input for partial username or email matching and ignores letter case.
- **C2 (FR-2):** An empty search query restores the full user list.
- **C3 (FR-2):** A query with no matching users shows an empty state and total 0.
- **C4 (FR-3, FR-7):** Initial and invalid sort order is ID ascending; an invalid page value opens page one.
- **C5 (FR-4):** A page contains no more than 10 users.
- **C6 (FR-5):** Page navigation retains the selected query and sort; submitting a new query starts on page one.
- **C7 (Instrumentation):** The admin uses a manual pass/fail checklist; application telemetry and automatic test logging are not required.

## Done when

- On the demo dataset with more than 10 users, the admin marks the checklist items for FR-1, FR-2, FR-3, FR-4, FR-5, FR-6, and FR-7 as pass (100%).
- Manual checks show that partial username and email matches ignore case, a blank query restores all users, and no matches show an empty state with total 0.
- Manual checks show sorting by ID, username, and email in both directions, with the initial and invalid sort set to ID ascending.
- Manual checks show that each page has at most 10 users, page navigation retains query and sort, a new query starts at page one, and an invalid page opens page one.
- The current result range and total are visible for the active result set.

## Boundaries

- Touch point: Existing home user list — search, sorting, pagination, and result feedback; owner: epic-user-list-search-sort-pagination.
- Out of scope: Login and security hardening.

## References

- prd — _bmad-output/epic-user-list-search-sort-pagination/prd-epic-user-list-search-sort-pagination/prd-epic-user-list-search-sort-pagination.md, Context, Requirements (FR-1, FR-2, FR-3, FR-4, FR-5, FR-6, FR-7), Rules, edge cases and failure modes, Instrumentation, Chunky story slice map
- code — app/controllers/home.php, current list loading and route actions
- code — app/views/home/index.php, current list rendering and actions
- code — app/models/user.php, user fields
- code — app/core/App.php, route dispatch
- code — app/database.php, database connection configuration
