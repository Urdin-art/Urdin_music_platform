<!--
    Sync Impact Report:
    - Version change: 0.0.0 → 1.0.0
    - List of modified principles: Initial constitution created.
    - Added sections: Core Principles, Technology Stack and Data Management, Backend and Administration, Governance.
    - Removed sections: None.
    - Templates requiring updates:
        - ✅ .specify/templates/plan-template.md
        - ✅ .specify/templates/spec-template.md
        - ✅ .specify/templates/tasks-template.md
    - Follow-up TODOs: None.
-->
# Urdin Music Platform Constitution

## Core Principles

### I. Rich Media Experience
The application must provide a rich media experience centered around MP3 audio playback. This includes mandatory support for JPG album art, with optional animated MP4 album art, PNG thumbnails for playlists, and VTT subtitles with HTML rendering.

### II. Advanced Playlist Management
The system will feature robust playlist capabilities. Users must be able to reorder tracks, create a personal "My List", and manage an exclusion list. Playlists are defined by external files referencing a master song catalog.

### III. Comprehensive Player Controls
A modern audio player is required, featuring a full suite of controls: autoplay, repeat, shuffle, mute, a time-scrubbing seek bar, and volume control.

### IV. Configurability and Theming
The application's behavior and appearance must be highly configurable via external files. This includes navigation links, feature toggles (e.g., download/share buttons), and a powerful theming system for colors, backgrounds, and component styles, including a distinctive CRT effect for the subtitle display.

### V. Responsive & Modern UI
The user interface must be fully responsive, providing an optimal experience on both mobile and desktop devices. The layout is well-defined, including modals for terms, contact, and other interactions.

### VI. Offline First (PWA)
The application must be an installable Progressive Web App (PWA) capable of offline operation. Songs cached for offline playback must be clearly marked in the UI.

### VII. Data-Driven & Persistence
A central, master list of songs will serve as the single source of truth. User-specific data, including player settings, custom playlists, and UI state, must be persisted in `localStorage`. Each configuration file can define its own `localStorage` instance.

### VIII. Statistics and Analytics
The application must track user engagement metrics, including visits, referrers, song plays (full and partial), downloads, shares, and PWA installations. All statistics are to be stored in a database.

### IX. Backend Management
A secure, credential-protected backend is required. It must provide full CRUD (Create, Read, Update, Delete) functionality for all content and configuration files, including songs, playlists, and themes. It will also feature a dashboard for viewing and managing analytics data.

### X. Graceful Degradation
The application must remain functional even if the backend database is unavailable. Features relying on the database (like statistics tracking) must be disabled gracefully without interrupting the user experience or causing application errors. A notification of the state should be visible in the backend.

## Technology Stack and Data Management

The frontend will heavily utilize `localStorage` for persisting user preferences and session data, with instances scoped by the loaded configuration file. A relational or NoSQL database will store application-level statistics. The core data architecture relies on a master song list, with playlists and other configurations referencing it, ensuring data integrity and ease of management.

## Backend and Administration

A backend service, protected by credentials stored in the global configuration, provides administrative control over the platform. This includes content management (songs, playlists, themes, configuration files) and a comprehensive analytics dashboard with filtering and data export capabilities.

## Governance

This constitution is the primary guiding document for the project. All development, including feature implementation and refactoring, must adhere to these principles. Amendments to this constitution require a documented proposal, review, and an update to the version number following semantic versioning rules.

**Version**: 1.0.0 | **Ratified**: 2025-09-24 | **Last Amended**: 2025-09-24
