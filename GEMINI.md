# Urdin Music Platform

## Project Overview

This project is a web-based music player designed as a portfolio for a single artist. It is a Progressive Web App (PWA) with offline capabilities, allowing users to listen to music even without an internet connection. The application features a modern, responsive user interface built with Material Design 3 principles.

## Technology Stack

*   **Frontend**: React, Material-UI
*   **Backend**: PHP with Laravel
*   **Database**: MySQL

## Project Structure

The project is divided into two main parts:

*   `frontend/`: Contains the React application.
*   `backend/`: Contains the Laravel API.

## Development Setup

### Prerequisites

*   Node.js and npm
*   PHP and Composer
*   MySQL
*   An Apache server (or similar) configured to serve the backend.

### Backend Setup

1.  Navigate to the `backend` directory.
2.  Run `composer install` to install the PHP dependencies.
3.  Copy the `.env.example` file to `.env`.
4.  Configure your database connection in the `.env` file (DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).
5.  Run `php artisan migrate` to create the database tables.
6.  (Optional) Run `php artisan db:seed` to populate the database with sample data.
7.  Run `php artisan serve` to start the backend server (usually on `http://localhost:8000`).

### Frontend Setup

1.  Navigate to the `frontend` directory.
2.  Run `npm install` to install the Node.js dependencies.
3.  Create a `.env` file in the `frontend` directory.
4.  Add `REACT_APP_API_URL=http://localhost:8000/api` to your `.env` file, replacing the URL if your backend is served elsewhere.
5.  Run `npm start` to start the frontend development server (usually on `http://localhost:3000`).

## Building and Running

After completing the setup, the application will be running in development mode.

*   The frontend will be accessible at `http://localhost:3000`.
*   The backend API will be accessible at `http://localhost:8000`.

For production, you would build the frontend (`npm run build`) and deploy the static files, and deploy the PHP backend to a suitable server.