Project Management System (Laravel)
A complete and scalable Project Management System built with Laravel, following a clean architecture using Repository Pattern and Service Layer.
The system supports Teams, Roles & Permissions, Projects, Tasks, Comments, Attachments, and Notifications.

🚀 Features
🔹 Teams Module
- Create teams
- Add/remove team members
- Role-based access (owner, admin, member)
- Multi-tenant architecture (each user belongs to a team)
🔹 Roles & Permissions
- Owner: full access
- Admin: manage projects, tasks, members
- Member: limited access
- Policies for authorization
🔹 Projects Module
- Create, update, delete projects
- Each project belongs to a team
- Eager loading for performance
🔹 Tasks Module
- Create tasks
- Assign users
- Change status
- Filter tasks
- Task relationships (comments, attachments)
🔹 Comments Module
- Add comments to tasks
- Delete comments
- Load comments with user info
🔹 Attachments Module
- Upload files to tasks
- Delete files
- Auto-generate file URLs
- Organized storage structure
🔹 Notifications Module
- Database notifications
- Triggered on:
- Task creation
- Status change
- Comment added
- File uploaded
- API for unread/read notifications

🧱 Architecture
The project uses a clean and scalable architecture:
- Repository Pattern
- Service Layer
- Thin Controllers
- Policies for Authorization
- Eloquent Relationships
- RESTful API Structure

🛠️ Technologies Used
- Laravel 12
- MySQL
- Sanctum Authentication
- Eloquent ORM
- Laravel Notifications
- Laravel Policies
- Storage (local/public)

📦 Installation
git clone https://github.com/your-username/your-repo.git
cd your-repo
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve



🔐 Authentication
The system uses Laravel Sanctum for API authentication.

📡 API Endpoints (Examples)
Teams
POST   /api/teams
GET    /api/teams/{id}/members
POST   /api/teams/{id}/members
DELETE /api/teams/{id}/members/{userId}


Projects
GET    /api/projects
POST   /api/projects
PUT    /api/projects/{id}
DELETE /api/projects/{id}


Tasks
GET    /api/projects/{id}/tasks
POST   /api/tasks
PUT    /api/tasks/{id}/status


Comments
GET    /api/tasks/{id}/comments
POST   /api/comments
DELETE /api/comments/{id}


Attachments
GET    /api/tasks/{id}/attachments
POST   /api/attachments
DELETE /api/attachments/{id}


Notifications
GET    /api/notifications
GET    /api/notifications/unread
POST   /api/notifications/{id}/read



📄 License
This project is open-source and available under the MIT License.
