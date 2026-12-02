# Tasks

One task = one commit. Work in order.

## Phase 1: Foundation
- [x] 1. feat: add User entity and migration
- [x] 2. feat: add fixtures for first manager and demo data
- [x] 3. feat: add JWT login endpoint
- [x] 4. feat: add exception listener and shared error shape
- [x] 5. feat: add Employee entity with position and contract enums
- [x] 6. feat: add employee CRUD API (manager only)
- [x] 7. feat: add login page and auth context in React

## Phase 2: Roster and shifts
- [x] 8. feat: add Roster and Shift entities
- [x] 9. feat: add roster API (create week, list, get)
- [x] 10. feat: add shift API (create, update, delete)
- [x] 11. feat: add employee list and form in React
- [x] 12. feat: add roster week view in React
- [x] 13. feat: add shift create dialog in React

## Phase 3: Assignment and rule engine
- [x] 14. feat: add Assignment entity and assign endpoint
- [x] 15. feat: add ShiftRule interface and ShiftValidator service
- [x] 16. feat: add overlap rule with tests
- [x] 17. feat: add position match rule with tests
- [x] 18. feat: add rest period rule with tests
- [x] 19. feat: add weekly cap rule with tests
- [x] 20. feat: add Availability entity, API and rule with tests
- [x] 21. feat: add availability editor in React
- [x] 22. feat: show violations in the assign dialog
- [x] 22a. feat: add additional positions to employees with tests
- [x] 22b. feat: add additional positions to the employee form in React

## Phase 4: Publish and notify
- [x] 23. feat: add roster publish workflow (draft to published)
- [x] 24. feat: send publish notification via Messenger
- [x] 24a. feat: notify employees about changes after publishing

## Phase 5: Swaps
- [x] 25. feat: add SwapRequest entity and request/accept/approve API
- [x] 25a. feat: send mails for each swap step
- [x] 26. feat: add swap screens in React
- [x] 26a. feat: list only eligible colleagues in the swap dialog
- [x] 27. feat: add my shifts screen in React

## Phase 6: Finish
- [x] 28. feat: add hours overview and CSV export
- [x] 29. chore: add Docker setup for PHP, Postgres and Node
- [x] 30. chore: add GitHub Actions pipeline and README with screenshots

## Phase 7: Visual Design
- [x] 31. chore: add design tokens and base styles (tokens.css, buttons, badges, inputs ErrorMessage)
- [x] 32. feat: restyle app layout and header (name instead of email, Hours link, phone tab bar)
- [x] 33. feat: restyle login page
- [x] 34. feat: restyle roster week view and shift cards
- [x] 35. feat: restyle employee list and employee form dialog
- [x] 36. feat: restyle swap screens for manager and employee
- [x] 37. feat: restyle my shifts screen with weekly hours bar
- [x] 38. feat: restyle availability list and add-availability sheet
- [x] 39. feat: restyle hours overview
- [x] 40. feat: restyle roster PDF for the publish email
- [x] 41. feat: keep the login across a page refresh

## Phase 8: Speed and polish
- [x] 42. chore: enable OPcache for the local API with a project php.ini
- [x] 43. feat: fetch a roster week with one request
- [x] 44. feat: add a loading spinner
- [x] 45. chore: run the Docker stack on the existing database volume
- [x] 46. docs: add a comment before every function
