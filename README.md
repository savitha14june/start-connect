# Start Connect

A web platform connecting startups, users/investors, and administrators—featuring a startup directory, startup detail views, favoriting, investment workflows, user accounts, and administrative status management.

## Planned / Inferred Features

- **User Authentication & Profiles:** Sign-up/login, session handling, and profile updates.
- **Startups Directory & Details:** Browse startups from the database and view individual startup detail pages.
- **Favorites:** Bookmark/favorite companies for quick access.
- **Investments:** Track, update, submit investments.
- **Admin Controls:** Manage company/startup statuses, investments.
- **Onboarding & Info Pages:** Landing page (`Startseite`), welcome/PDF features, contact page, terms (`AGB`), and accessibility forms (`Barrierefreiheit`). Dashboarrds for different users.

## Getting Started

### 1. Extract and Inspect the Repository

```bash
cd start-connect
```

### 2. Install Dependencies

Update this section to match the project's runtime and package manager (for example, Node.js, Python, PHP, or Ruby):

```bash
# Example:
# npm install
```

### 3. Configure Environment & Database

Set up your database connection and session/auth secrets (check for `.env.example` or config files in the repository), then run any migrations or seed scripts.

### 4. Run the Application

```bash
# Example:
# npm run dev
```

## Repository Branches Reference

Notable feature branches present in the Git history include:

- `feature/user-authentication`, `feature/header-session`, `feature/update-profile`
- `feature/startups-datenbank`, `feature/startup-details-page`, `feature/favorite-companies`
- `feature/investment-status-update`,  `feature/admin-company-status`
- `feature/startseite`, `feature/pdf-und-willkommen`, `feature/kontakt-und-agb`, `feature/formulare-barrierefreiheit`

## Contributing

1. Create a feature branch from `main` (`git checkout -b feature/your-feature`).
2. Commit your changes and push your branch.
3. Open a pull request for review.
