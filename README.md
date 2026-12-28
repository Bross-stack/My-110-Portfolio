# My Personal Portfolio Website

## Project Overview

The My Personal Portfolio Website is a web-based application developed as part of the IT 110 Final Project. It presents personal information, skills, educational background, contact information, and project experiences in an organized and accessible format.

The system also includes an Admin Dashboard that allows the portfolio owner to manage project information, including adding, editing, and deleting projects. Changes made through the dashboard are saved in the database and reflected on the public portfolio.

## Technologies Used

- **Backend:** Laravel
- **Frontend:** Vue.js
- **Framework Integration:** Inertia.js
- **Programming Languages:** PHP and JavaScript
- **Database:** PostgreSQL
- **Styling:** HTML and CSS
- **Development Tools:** Visual Studio Code, Git, and GitHub

## System Features

### 1. Public Portfolio

- About Me section
- Skills section
- Educational Background section
- Contact section
- Projects section
- Navigation menu for easy access to portfolio sections
- Display of saved projects

### 2. Admin Dashboard

- User registration and authentication
- Admin Dashboard access
- Manage Projects page
- Add new projects
- Edit existing project information
- Delete projects
- Store project information in the database
- Display updated project information on the public portfolio

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Bross-stack/My-110-Portfolio.git
```

### 2. Navigate to the Backend Directory

```bash
cd My-110-Portfolio/backend
```

### 3. Install Dependencies

Install the PHP dependencies:

```bash
composer install
```

Install the frontend dependencies:

```bash
npm install
```

### 4. Configure the Environment

Create a copy of the environment configuration file:

```powershell
Copy-Item .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

### 5. Configure the PostgreSQL Database

Make sure PostgreSQL is installed and running. Create a database for the application.

Update the following database settings in the `.env` file:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Replace the example values with the appropriate PostgreSQL database credentials.

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Start the Application

Open two terminal windows inside the `backend` directory.

**Terminal 1 – Laravel Server**

```bash
php artisan serve
```

**Terminal 2 – Vite Development Server**

```bash
npm run dev
```

Open the local application URL displayed by Laravel in your web browser.

## Demo Owner Account Creation

To create an account for accessing the Admin Dashboard:

1. Open the application in your web browser.
2. Navigate to the Register page.
3. Enter the required name, email address, and password.
4. Click the Register button.
5. After registration, access the Admin Dashboard.
6. Navigate to the Manage Projects page to manage portfolio projects.

## Project Structure

```text
My-110-Portfolio/
│
├── README.md
│
└── backend/
    ├── app/
    ├── bootstrap/
    ├── config/
    ├── database/
    ├── public/
    ├── resources/
    │   └── js/
    │       └── pages/
    ├── routes/
    ├── storage/
    ├── tests/
    ├── .env.example
    ├── artisan
    ├── composer.json
    └── package.json
```

## Testing and Browser Verification

The following application features were tested:

| Test Case | Expected Result |
|---|---|
| Open the public portfolio | Portfolio sections are displayed correctly. |
| Navigate through portfolio sections | Navigation links direct users to the corresponding sections. |
| Access the Admin Dashboard | The registered user can access the dashboard. |
| Open Manage Projects | Existing projects are displayed. |
| Add a project | New project information is saved. |
| Edit a project | Updated project information is saved. |
| Delete a project | The selected project is removed. |
| Refresh the portfolio page | Updated project information is displayed. |

## Project Screenshots

The following screenshots demonstrate the system interface and its main features:

1. Public Portfolio Homepage
2. Admin Dashboard
3. Manage Projects Page
4. Add/Edit Project Form
5. Updated Projects Displayed on the Public Portfolio

## Video Demonstration

The video demonstration presents the implementation and functionality of the portfolio website, including the public interface, Admin Dashboard, and project management features.

**Video Demonstration Link:** [https://drive.google.com/file/d/1dr89Y7DGNz2oEXc449emXmOMqp0IDJgY/view?usp=sharing]

## GitHub Repository

**Repository:** https://github.com/Bross-stack/My-110-Portfolio

## Conclusion

The My Personal Portfolio Website provides an organized platform for presenting personal information, educational background, skills, and project experiences. Through the Admin Dashboard, the portfolio owner can conveniently manage project information. The application demonstrates the integration of Laravel, Vue.js, Inertia.js, and PostgreSQL in developing a functional web-based portfolio system.

---

**IT 110 Final Project**