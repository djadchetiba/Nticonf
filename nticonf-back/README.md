\# 🎪 CONFERENCE MANAGEMENT API - BACKEND READY



\## 🚀 QUICK START

1\. Extract ZIP

2\. Run: `composer install`

3\. Copy `.env.example` to `.env`

4\. Run: `php artisan key:generate`

5\. Run: `php artisan migrate`

6\. Run: `php artisan serve`



\## 🔐 AUTHENTICATION

\- \*\*Register:\*\* `POST /api/register`

\- \*\*Login:\*\* `POST /api/login`

\- \*\*All protected routes need:\*\* `Authorization: Bearer YOUR\_TOKEN`



\## 📍 BASE URL



http://localhost:8000/api





\## 📋 MAIN ENDPOINTS



\### 🔐 AUTH

\- `POST /register` - Register user

\- `POST /login` - Login (returns token)

\- `POST /logout` - Logout

\- `GET /me` - Get current user



\### 🎪 EVENTS

\- `GET /events` - List all events (public)

\- `POST /events` - Create event (protected)

\- `GET /events/{id}` - Get event details

\- `PUT /events/{id}` - Update event

\- `DELETE /events/{id}` - Delete event



\### 📝 SUBMISSIONS

\- `GET /events/{eventId}/submissions` - Event submissions

\- `POST /events/{eventId}/submissions` - Submit paper

\- `GET /submissions/my` - My submissions

\- `PUT /submissions/{id}` - Update submission



\### 🎫 REGISTRATIONS

\- `POST /events/{eventId}/register` - Register for event

\- `GET /registrations/my` - My registrations

\- `DELETE /registrations/{id}` - Cancel registration



\### 🏆 CERTIFICATES

\- `POST /certificates/generate` - Generate certificate

\- `GET /certificates/my` - My certificates

\- `GET /certificates/{id}/download` - Download PDF



\### 💬 MESSAGES

\- `GET /messages/inbox` - Inbox messages

\- `POST /messages` - Send message

\- `GET /messages/unread/count` - Unread count



\## 📊 SAMPLE REQUESTS



\### Register:

```json

POST /api/register

{

&nbsp; "name": "John Doe",

&nbsp; "email": "john@example.com",

&nbsp; "password": "password123",

&nbsp; "password\_confirmation": "password123"

}







