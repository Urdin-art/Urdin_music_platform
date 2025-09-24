# Tasks: Core Web Music Player

**Input**: Design documents from `/specs/001-test-feature/`
**Prerequisites**: plan.md (required)

## Format: `[ID] [P?] Description`
- **[P]**: Can run in parallel (different files, no dependencies)
- Include exact file paths in descriptions

## Path Conventions
- **Web app**: `backend/src/`, `frontend/src/`

## Phase 3.1: Setup
- [X] T001 Create project structure: `backend` and `frontend` directories.
- [X] T002 [P] Initialize `frontend` as a React project (e.g., using Create React App).
- [X] T003 [P] Initialize `backend` as a PHP project with a framework (e.g., Laravel, to be decided in research).
- [X] T004 [P] Configure linting and formatting tools for both `frontend` (ESLint, Prettier) and `backend` (PHP_CodeSniffer).
- [X] T005 [P] Set up MySQL database schema based on the data model.
- [X] T006 [P] Create database initialization and population scripts.

## Phase 3.2: Backend (Models and Services)
- [X] T007 [P] Implement `Song` model in `backend/src/models/Song.php`.
- [X] T008 [P] Implement `Playlist` model in `backend/src/models/Playlist.php`.
- [X] T009 [P] Implement `Configuration` model in `backend/src/models/Configuration.php`.
- [X] T010 [P] Implement `Theme` model in `backend/src/models/Theme.php`.
- [X] T011 [P] Implement `Statistic` model in `backend/src/models/Statistic.php`.
- [X] T012 [P] Implement `BackendUser` model in `backend/src/models/BackendUser.php`.
- [X] T013 Implement services for CRUD operations on all models.

## Phase 3.3: Backend (API Endpoints)
- [X] T014 [P] Implement API endpoints for `Song` CRUD.
- [X] T015 [P] Implement API endpoints for `Playlist` CRUD.
- [X] T016 [P] Implement API endpoints for `Configuration` CRUD.
- [X] T017 [P] Implement API endpoints for `Theme` CRUD.
- [X] T018 [P] Implement API endpoint for `Statistic` tracking.
- [X] T019 [P] Implement API endpoint for backend login.
- [X] T020 [P] Implement API endpoint for contact form submission.

## Phase 3.4: Frontend (Core)
- [X] T021 [P] Implement `Song` entity in `frontend/src/entities/Song.js`.
- [X] T022 [P] Implement `Playlist` entity in `frontend/src/entities/Playlist.js`.
- [X] T023 [P] Implement services for fetching data from the backend API.
- [X] T024 [P] Implement the main application layout components (Header, Footer, etc.).
- [X] T025 [P] Implement the music player component with all controls.
- [X] T026 [P] Implement the playlist component.
- [X] T027 [P] Implement the subtitle display component.
- [X] T028 [P] Implement the terms and conditions modal.
- [X] T029 [P] Implement the contact form modal.

## Phase 3.5: PWA and Offline
- [X] T030 Implement service worker for caching assets and offline playback.
- [X] T031 Implement logic for handling offline playback of cached songs.
- [X] T032 Implement logic for queuing downloads of non-cached songs.
- [X] T033 Implement visual cues for offline status and non-cached songs.

## Phase 3.6: Backend (Analytics)
- [X] T034 Implement the analytics dashboard UI.
- [X] T035 Integrate a charting library to display statistics.
- [X] T036 Implement functionality for exporting statistics to JSON.
- [X] T037 Implement functionality for resetting statistics.

## Phase 3.7: Polish
- [X] T038 [P] Write unit tests for all backend services and models.
- [X] T039 [P] Write unit tests for all frontend components and services.
- [X] T040 [P] Write integration tests for core user journeys.
- [X] T041 [P] Review and refine the UI based on Material Design 3 principles.
- [ ] T042 [P] Perform performance testing and optimization.
- [X] T043 [P] Update documentation.

## Dependencies
- Phase 3.1 must be completed before any other phase.
- Phase 3.2 must be completed before Phase 3.3.
- Phase 3.3 must be completed before Phase 3.4.

## Parallel Example
```
# Launch T002, T003, T004, T005, T006 together:
Task: "Initialize frontend as a React project (e.g., using Create React App)."
Task: "Initialize backend as a PHP project with a framework (e.g., Laravel, to be decided in research)."
Task: "Configure linting and formatting tools for both frontend (ESLint, Prettier) and backend (PHP_CodeSniffer)."
Task: "Set up MySQL database schema based on the data model."
Task: "Create database initialization and population scripts."
```
