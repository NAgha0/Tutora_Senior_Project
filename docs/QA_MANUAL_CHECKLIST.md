# Manual QA walkthrough (browser)

Internal checklist for smoke-testing the web app **by role**. Use alongside automated tests (`php artisan test`).

## Environment

1. Start the app: `php artisan serve` (or your usual host).
2. Open the site root; you should see the **login** page (`/` or `/login`).
3. Recommended DB state: `php artisan migrate:fresh --seed` so faculties, departments, courses, and users exist.

## Login form

- Fields: **`username`**, **`password`** (see below).

## Seeded passwords (all users)

The seeder hashes passwords as:

`{ndu_no}@ndu_`

Example: NDU number `20190000` → password **`20190000@ndu_`**.

### Chair accounts (fixed usernames)

Chairs are created with role **chair** and usernames such as:

| Username   | Password (example)   |
|-----------|----------------------|
| `cssamra` | `20190000@ndu_`      |
| `rshebaby`| `20190001@ndu_`      |
| `dalawoun`| `20190002@ndu_`      |

(Each row matches the chair’s `ndu_no` in `users` — first column in `UsersTableSeeder` `$chairs`.)

### Student accounts

Student **usernames are generated** (handles from names) and **NDU numbers are random** per year. After seeding:

- Query the database, or run:

```bash
php artisan tinker --execute="echo App\Models\User::where('role','1')->orderBy('id')->take(5)->get(['username','ndu_no'])->toJson(JSON_PRETTY_PRINT);"
```

Use that `username` with password **`{ndu_no}@ndu_`** for the same row.

### After login (default landing)

- **Chair** → `/chair/dashboard`
- **Student who tutors at least one course** (see “Create a tutor” below) → `/tutor/dashboard`
- **Other students** → `/student/dashboard`

---

## A. Student (not a tutor)

Use any seeded student who has **no** `course_tutors` row (default seed has none).

| # | Action | Where / notes |
|---|--------|----------------|
| 1 | Log in | `/login` → submit username + password |
| 2 | Land on student home | `/student/dashboard` — stats and activity load |
| 3 | Open profile | Header or `/profile` — view loads |
| 4 | Edit profile | `/profile/edit` → save → back to profile or dashboard |
| 5 | Calendar | `/student/calendar` — week view, prev/next week |
| 6 | Tutor openings | `/student/tutor-openings` — list (may be empty without chair setup) |
| 7 | Courses (browse tutors) | `/student/courses` — courses with at least one **approved** tutor |
| 8 | Course → tutors | Click a course → `/student/courses/{course}/tutors` |
| 9 | My requests | `/student/requests` — list |
|10 | Workspace courses | `/student/workspace/courses` — only courses with an active tutoring **relationship** |
|11 | Tutor evaluations | `/student/tutor-evaluations` — empty until completed sessions exist |
|12 | Log out | `/logout` → back to login |

**Negative checks**

- Visit `/tutor/dashboard` → **403** (non-tutor).
- Visit `/chair/dashboard` → **403** (not chair).

---

## B. Create a tutor (chair + applicant flow)

Needed to test **tutor** routes and “student who tutors” login redirect.

| # | Action | Where / notes |
|---|--------|----------------|
| 1 | Log in as **chair** | e.g. `cssamra` / `20190000@ndu_` |
| 2 | Open a course in your department | `/chair/courses` → pick a course → `/chair/courses/{course}` |
| 3 | Request tutors for that course | Use **Request tutors** (POST) if the UI exposes it — course should show an active tutor request |
| 4 | Log out | `/logout` |
| 5 | Log in as **student** with transcript | Must satisfy application rules (see tests / `ChairTutorApplicationsController`) |
| 6 | Apply to tutor opening | `/student/tutor-openings` → apply on a row |
| 7 | Log in as **chair** again | Approve application → `/chair/tutor-applications` or course applications list |
| 8 | After approval | Applicant becomes a **tutor** for that course; log in as that user → should land on **`/tutor/dashboard`** |

---

## C. Tutor (student with ≥1 approved course)

Complete section **B** first, or use any user that already has `course_tutors.approved_at` set.

| # | Action | Where / notes |
|---|--------|----------------|
| 1 | Log in | Should redirect to `/tutor/dashboard` |
| 2 | Dashboard | Incoming requests, student-side requests, courses |
| 3 | Calendar | `/tutor/calendar` — sessions; **edit** session description/location (in-person) if UI offers it |
| 4 | Tutoring requests | `/tutor/requests` — accept / reject **pending** (pair with a student request) |
| 5 | Availability | `/tutor/availability` — add / edit / delete slots |
| 6 | Workspace | `/tutor/workspace/courses`, `/tutor/workspace/students` |
| 7 | Course content (if used) | Materials / announcements / assignments under `/tutor/workspace/courses/{course}/…` |
| 8 | Feedback | `/tutor/feedback` → pick a course |
| 9 | Profile (tutor extras) | `/profile`, `/profile/awards` if applicable |
|10 | Log out | `/logout` |

**Cross-role**

- Tutors are still **students**: open `/student/dashboard` — should load (student area still allowed).
- Visit `/chair/dashboard` as tutor → **403** unless that user is also a chair (seeded chairs are not students).

---

## D. Chair

| # | Action | Where / notes |
|---|--------|----------------|
| 1 | Log in | → `/chair/dashboard` |
| 2 | Department courses | `/chair/courses` → `/chair/courses/{course}` |
| 3 | Tutor applications | `/chair/tutor-applications` and per-course `/chair/courses/{course}/tutor-applications` |
| 4 | Approve / reject | Actions on a **pending** application |
| 5 | Approved tutors | `/chair/approved-tutors` — remove / bulk remove (careful in staging) |
| 6 | Feedback (aggregates) | `/chair/feedback/courses` → `/chair/feedback/courses/{course}` |
| 7 | Grade analytics | `/chair/grade-analytics` → course drill-down |
| 8 | Uploaded materials (chair view) | From approved tutors flow when linked from UI |
| 9 | Student transcript | From application review when linked (`/chair/students/{student}/transcript`) |
|10 | Log out | `/logout` |

**Negative checks**

- Visit `/student/dashboard` as chair → app **redirects** to `/chair/dashboard` (chair dashboard controller).
- Visit `/student/courses` as chair → **403** (`studentOnly`).

---

## E. Messaging (session cancellation)

Requires an **accepted** tutoring request with a **scheduled** session and chat access.

| # | Action | Where / notes |
|---|--------|----------------|
| 1 | Student or tutor opens workspace chat | Student: `/student/workspace/tutors/{tutor}/chat/{course}`; Tutor: `/tutor/workspace/students/{student}/chat/{course}` |
| 2 | Request cancellation | Flow that posts to **`student.tutoringRequests.cancelAccepted`** or **`tutor.requests.cancelAccepted`** |
| 3 | Other party in thread | Accept or dismiss cancellation via **`messages.cancellation.accept`** / **`messages.cancellation.dismiss`** (from chat UI) |

---

## F. Quick smoke (any logged-in user)

| # | Action |
|---|--------|
| 1 | `/profile` → `/profile/edit` → update → save |
| 2 | `/logout` → login again |

---

## Regression shortcut

Before release, run:

```bash
php artisan test
```

All feature tests should pass; this document covers **human** spot-checks for UI, copy, and flows that tests may not fully exercise.
