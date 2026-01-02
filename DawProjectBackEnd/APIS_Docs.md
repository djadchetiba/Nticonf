\# 🎪 Conference Management API



\*\*Base URL:\*\* `http://<domain>/api`  

\*\*Local:\*\* `http://localhost:8000/api`



\## 🔐 Authentication



All protected endpoints require `Authorization: Bearer YOUR\_TOKEN` header.



\### Register User

`POST /register`

```json

{

&nbsp; "name": "string",

&nbsp; "email": "string",

&nbsp; "password": "string",

&nbsp; "password\_confirmation": "string",

&nbsp; "institution": "string (optional)",

&nbsp; "country": "string (optional)"

}

Login

POST /login



json

{

&nbsp; "email": "string",

&nbsp; "password": "string"

}

Response: Includes token for protected routes.



Get Current User

GET /me

Headers: Authorization: Bearer YOUR\_TOKEN



🎪 Events

List Events

GET /events

Query params: ?status=upcoming\&search=tech



Create Event

POST /events

Headers: Authorization: Bearer YOUR\_TOKEN



json

{

&nbsp; "title": "Tech Conference 2024",

&nbsp; "description": "Annual tech conference",

&nbsp; "location": "San Francisco",

&nbsp; "start\_date": "2024-12-01",

&nbsp; "end\_date": "2024-12-03",

&nbsp; "theme": "AI \& Future Tech",

&nbsp; "contact": "contact@conference.com"

}

Get Event Details

GET /events/{id}



Update Event

PUT /events/{id}

Headers: Authorization: Bearer YOUR\_TOKEN



Delete Event

DELETE /events/{id}

Headers: Authorization: Bearer YOUR\_TOKEN



My Created Events

GET /my-events

Headers: Authorization: Bearer YOUR\_TOKEN



📝 Submissions

Submit Paper to Event

POST /events/{eventId}/submissions

Headers: Authorization: Bearer YOUR\_TOKEN

Multipart/form-data:



title: string



abstract: string



keywords: string



type: "oral" | "poster" | "workshop"



file: PDF file



co\_authors\[]: array of user IDs (optional)



Get Event Submissions

GET /events/{eventId}/submissions



Get My Submissions

GET /submissions/my

Headers: Authorization: Bearer YOUR\_TOKEN



Get Submission Details

GET /submissions/{id}



Update Submission

PUT /submissions/{id}

Headers: Authorization: Bearer YOUR\_TOKEN



Delete Submission

DELETE /submissions/{id}

Headers: Authorization: Bearer YOUR\_TOKEN



🎫 Registrations

Register for Event

POST /events/{eventId}/register

Headers: Authorization: Bearer YOUR\_TOKEN



json

{

&nbsp; "profile\_type": "participant" | "communicant" | "committee" | "organizer"

}

Get Event Registrations

GET /events/{eventId}/registrations

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



Get My Registrations

GET /registrations/my

Headers: Authorization: Bearer YOUR\_TOKEN



Update Registration

PUT /registrations/{id}

Headers: Authorization: Bearer YOUR\_TOKEN



Cancel Registration

DELETE /registrations/{id}

Headers: Authorization: Bearer YOUR\_TOKEN



Update Payment Status

PUT /registrations/{id}/payment

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



json

{

&nbsp; "payment\_status": "pending" | "paid"

}

🏆 Certificates

Generate Certificate

POST /certificates/generate

Headers: Authorization: Bearer YOUR\_TOKEN



json

{

&nbsp; "event\_id": 1,

&nbsp; "type": "participant" | "communicant" | "committee" | "organizer"

}

Get My Certificates

GET /certificates/my

Headers: Authorization: Bearer YOUR\_TOKEN



Download Certificate

GET /certificates/{id}/download

Headers: Authorization: Bearer YOUR\_TOKEN

Returns: PDF file



Generate Certificates for All Participants

POST /events/{eventId}/generate-certificates

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



💬 Messages

Send Message

POST /messages

Headers: Authorization: Bearer YOUR\_TOKEN



json

{

&nbsp; "receiver\_id": 2,

&nbsp; "subject": "Hello",

&nbsp; "body": "Message content",

&nbsp; "event\_id": 1 (optional)

}

Get Inbox

GET /messages/inbox

Headers: Authorization: Bearer YOUR\_TOKEN



Get Sent Messages

GET /messages/sent

Headers: Authorization: Bearer YOUR\_TOKEN



Get Message Details

GET /messages/{id}

Headers: Authorization: Bearer YOUR\_TOKEN



Mark as Read

PUT /messages/{id}/read

Headers: Authorization: Bearer YOUR\_TOKEN



Mark All as Read

POST /messages/mark-all-read

Headers: Authorization: Bearer YOUR\_TOKEN



Get Unread Count

GET /messages/unread/count

Headers: Authorization: Bearer YOUR\_TOKEN



🗳️ Polls \& Questions

Create Poll

POST /events/{eventId}/polls

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



json

{

&nbsp; "question\_text": "What topic interests you most?"

}

Get Polls

GET /events/{eventId}/polls



Respond to Poll

POST /polls/{id}/respond

Headers: Authorization: Bearer YOUR\_TOKEN



json

{

&nbsp; "response": "Your answer"

}

Get Poll Results

GET /polls/{id}/results



Submit Question

POST /questions

Headers: Authorization: Bearer YOUR\_TOKEN



json

{

&nbsp; "session\_id": 1,

&nbsp; "question": "Your question here"

}

Vote for Question

POST /questions/{id}/vote

Headers: Authorization: Bearer YOUR\_TOKEN



Get Session Questions

GET /sessions/{sessionId}/questions



👥 Committee

Add Committee Member

POST /events/{eventId}/committee

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



json

{

&nbsp; "user\_id": 3,

&nbsp; "role\_in\_committee": "Chair"

}

Get Event Committee

GET /events/{eventId}/committee



Get My Committee Memberships

GET /committee/my

Headers: Authorization: Bearer YOUR\_TOKEN



📊 Statistics \& Dashboard

Get Event Statistics

GET /events/{eventId}/statistics



Generate Statistics

POST /events/{eventId}/statistics/generate

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



User Dashboard

GET /dashboard

Headers: Authorization: Bearer YOUR\_TOKEN



Organizer Dashboard

GET /dashboard/organizer

Headers: Authorization: Bearer YOUR\_TOKEN



Reviewer Dashboard

GET /dashboard/reviewer

Headers: Authorization: Bearer YOUR\_TOKEN



🔍 Search

Global Search

GET /search?q=searchterm



Search Events

GET /search/events?q=tech\&status=upcoming



Search Users

GET /search/users?q=john



📋 Sessions

Create Session

POST /events/{eventId}/sessions

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



json

{

&nbsp; "title": "AI Workshop",

&nbsp; "room": "Room 101",

&nbsp; "start\_time": "2024-12-01 10:00:00",

&nbsp; "end\_time": "2024-12-01 12:00:00",

&nbsp; "session\_chair\_id": 5 (optional)

}

Get Event Sessions

GET /events/{eventId}/sessions



Assign Submissions to Session

POST /sessions/{id}/assign

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



json

{

&nbsp; "submissions": \[

&nbsp;   {"submission\_id": 1, "presentation\_order": 1},

&nbsp;   {"submission\_id": 2, "presentation\_order": 2}

&nbsp; ]

}

⚖️ Evaluation \& Reviews

Evaluate Submission

POST /submissions/{submission}/evaluate

Headers: Authorization: Bearer YOUR\_TOKEN (Committee only)



json

{

&nbsp; "score": 8.5,

&nbsp; "relevance\_score": 4,

&nbsp; "quality\_score": 5,

&nbsp; "originality\_score": 3,

&nbsp; "comments": "Good paper",

&nbsp; "recommendation": "accept" | "reject" | "revision"

}

Get My Evaluations

GET /evaluations/my

Headers: Authorization: Bearer YOUR\_TOKEN (Committee only)



Get Submission Evaluations

GET /submissions/{submission}/evaluations

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



Generate Evaluation Report

GET /submissions/{submission}/report

Headers: Authorization: Bearer YOUR\_TOKEN (Organizer only)



👑 Admin Routes (Super Admin only)

Get All Roles

GET /roles



Create Role

POST /roles



json

{

&nbsp; "name": "moderator"

}

Admin Dashboard Statistics

GET /statistics/dashboard



All Events Summary

GET /statistics/summary



🚨 Error Responses

json

{

&nbsp; "message": "Error description"

}







#### 📁 Complete Endpoint List





For the full route definitions, see: routes/api.php



Main categories:



Auth (/register, /login, /logout, /me)



Events (/events, /events/{id}, /my-events)



Submissions (/events/{id}/submissions, /submissions/my)



Registrations (/events/{id}/register, /registrations/my)



Certificates (/certificates/generate, /certificates/my)



Messages (/messages, /messages/inbox)



Committee (/events/{id}/committee, /committee/my)



Sessions (/events/{id}/sessions)



Polls \& Questions (/events/{id}/polls, /questions)



Search (/search, /search/events, /search/users)



Evaluation (/evaluations/my, /submissions/{id}/evaluate)



Dashboard (/dashboard, /dashboard/organizer)



Statistics (/events/{id}/statistics)



Admin (/roles, /statistics/dashboard)





