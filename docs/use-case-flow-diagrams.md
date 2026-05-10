# Tutora — Flow-Based Use Case Diagrams

This document captures the finalized **flow-based** use case structure for Tutora (“University Tutoring Management Platform”). Each diagram assumes: **Login** first, then **Access Dashboard**, then optional sidebar areas as `<<extend>>` branches. Actions under each package follow sensible ordering (list before details; create before update/delete).

**Accuracy note:** Use cases reflect the current Laravel codebase. Items not implemented as routes/UI (for example Chair “Export PNG/Excel/PDF” or a separate Reports module) are intentionally omitted where they do not exist in code.

---

## 1. Corrected flow logic

- Each diagram is **flow-oriented**: `Login → Access Dashboard → optional sidebar packages`.
- **Sidebar sections** extend from the dashboard because the user picks them optionally.
- Inside each package, arrows follow realistic order where applicable (`View/List → View Details → Create/Apply/Request → Track/Update/Cancel/Submit`).
- **`<<include>>`** = step always required as part of another step.
- **`<<extend>>`** = optional or conditional branch.
- **External AI (Ollama)** appears only in the shared AI diagram and connects to **Generate Exam** logic.

---

## 2. Actor → ordered flow (summary)

| Actor | Flow |
|--------|------|
| **Student** | Login → Access Student Dashboard → (optional) Tutor Openings / Browse Tutors / Calendar / Messages / Workspace / Evaluations / Complaints / AI Exams / Profile → page-specific actions in sequence. |
| **Tutor** | Login → Access Tutor Dashboard → (optional) Availability / Requests / Calendar / Messages / Workspace / Gamification / AI Exams / Switch to Student Dashboard → page-specific actions in sequence. |
| **Chair** | Login → Access Chair Dashboard → (optional) Applications / Courses / Analytics / Grade Analytics / Complaints / AI Exams → page-specific actions in sequence. |
| **External (Ollama)** | Receives prompt as part of **Generate Exam**, returns payload; app stores result. |

---

## 3. Diagram 1 — Student flow (`student-flow.puml` concept)

```plantuml
@startuml
left to right direction
title Student Flow Use Case Diagram

actor Student

rectangle "Tutora — University Tutoring Management Platform" {
  usecase "Login" as S_Login
  usecase "Access Student Dashboard" as S_Dashboard

  package "Tutor Openings" {
    usecase "View Tutor Openings" as S_Openings
    usecase "View Opening Details" as S_OpeningDetails
    usecase "Apply to Become Tutor" as S_ApplyTutor
    usecase "Track Application Status" as S_TrackApplication
  }

  package "Browse Tutors / Book Session" {
    usecase "Browse Tutors by Course" as S_BrowseTutors
    usecase "View Tutor Mini Profile" as S_TutorProfile
    usecase "View Tutor Availability" as S_TutorAvailability
    usecase "Request Tutoring Session" as S_RequestSession
    usecase "Track Request Status" as S_TrackRequest
  }

  package "Calendar / Schedule" {
    usecase "View Weekly Calendar" as S_Calendar
    usecase "Open Session Details" as S_SessionDetails
    usecase "Join Online Session" as S_JoinOnline
    usecase "Mark No Show" as S_NoShow
    usecase "View No-Show Warning" as S_NoShowWarn
  }

  package "Messages" {
    usecase "View Conversations" as S_Conversations
    usecase "Open Conversation" as S_OpenConversation
    usecase "Send Message" as S_SendMessage
  }

  package "Course Workspace" {
    usecase "View Workspace Courses" as S_WorkspaceCourses
    usecase "View Course Materials" as S_Materials
    usecase "View Assignments" as S_Assignments
    usecase "View Announcements" as S_Announcements
    usecase "Submit Assignment" as S_SubmitAssignment
  }

  package "Evaluations" {
    usecase "View Completed Sessions" as S_CompletedSessions
    usecase "Submit Tutor Evaluation" as S_SubmitEvaluation
  }

  package "Complaints" {
    usecase "Create Complaint" as S_CreateComplaint
    usecase "Choose Anonymous/Visible" as S_ComplaintIdentity
    usecase "Submit Complaint" as S_SubmitComplaint
  }

  package "AI Exam Generator" {
    usecase "Enter Exam Topic" as S_ExamTopic
    usecase "Choose Type/Difficulty/Count" as S_ExamConfig
    usecase "Generate Exam" as S_GenerateExam
    usecase "View Generated Exam" as S_ViewExam
  }

  package "Profile" {
    usecase "View Profile" as S_ViewProfile
    usecase "Update Profile" as S_UpdateProfile
  }
}

Student --> S_Login
S_Login --> S_Dashboard : <<include>>

S_Openings ..> S_Dashboard : <<extend>>
S_BrowseTutors ..> S_Dashboard : <<extend>>
S_Calendar ..> S_Dashboard : <<extend>>
S_Conversations ..> S_Dashboard : <<extend>>
S_WorkspaceCourses ..> S_Dashboard : <<extend>>
S_CompletedSessions ..> S_Dashboard : <<extend>>
S_CreateComplaint ..> S_Dashboard : <<extend>>
S_ExamTopic ..> S_Dashboard : <<extend>>
S_ViewProfile ..> S_Dashboard : <<extend>>

S_Openings --> S_OpeningDetails : <<include>>
S_OpeningDetails --> S_ApplyTutor : <<extend>>
S_ApplyTutor --> S_TrackApplication : <<extend>>

S_BrowseTutors --> S_TutorProfile : <<include>>
S_TutorProfile --> S_TutorAvailability : <<include>>
S_TutorAvailability --> S_RequestSession : <<extend>>
S_RequestSession --> S_TrackRequest : <<extend>>

S_Calendar --> S_SessionDetails : <<include>>
S_SessionDetails --> S_JoinOnline : <<extend>>
S_SessionDetails --> S_NoShow : <<extend>>
S_NoShow --> S_NoShowWarn : <<extend>>

S_Conversations --> S_OpenConversation : <<include>>
S_OpenConversation --> S_SendMessage : <<extend>>

S_WorkspaceCourses --> S_Materials : <<extend>>
S_WorkspaceCourses --> S_Assignments : <<extend>>
S_WorkspaceCourses --> S_Announcements : <<extend>>
S_Assignments --> S_SubmitAssignment : <<extend>>

S_CompletedSessions --> S_SubmitEvaluation : <<extend>>

S_CreateComplaint --> S_ComplaintIdentity : <<include>>
S_ComplaintIdentity --> S_SubmitComplaint : <<include>>

S_ExamTopic --> S_ExamConfig : <<include>>
S_ExamConfig --> S_GenerateExam : <<include>>
S_GenerateExam --> S_ViewExam : <<extend>>

S_ViewProfile --> S_UpdateProfile : <<extend>>
@enduml
```

---

## 4. Diagram 2 — Tutor flow

```plantuml
@startuml
left to right direction
title Tutor Flow Use Case Diagram

actor Tutor

rectangle "Tutora — University Tutoring Management Platform" {
  usecase "Login" as T_Login
  usecase "Access Tutor Dashboard" as T_Dashboard

  package "Availability" {
    usecase "View Availability Slots" as T_ViewSlots
    usecase "Create Availability Slot" as T_CreateSlot
    usecase "Update Availability Slot" as T_UpdateSlot
    usecase "Delete Availability Slot" as T_DeleteSlot
    usecase "Update Teaching Mode" as T_TeachingMode
  }

  package "Tutoring Requests" {
    usecase "View Requests" as T_ViewRequests
    usecase "View Request Details" as T_RequestDetails
    usecase "Accept Request" as T_Accept
    usecase "Reject Request" as T_Reject
    usecase "Schedule Session" as T_Schedule
  }

  package "Calendar / Schedule" {
    usecase "View Weekly Calendar" as T_Calendar
    usecase "Open Session Details" as T_SessionDetails
    usecase "Save Session Description" as T_SaveDescription
    usecase "Save Session Location" as T_SaveLocation
    usecase "Join Online Session" as T_JoinOnline
    usecase "Mark No Show" as T_NoShow
  }

  package "Messages" {
    usecase "View Conversations" as T_Conversations
    usecase "Open Conversation" as T_OpenConversation
    usecase "Send Message" as T_SendMessage
  }

  package "Course Workspace" {
    usecase "View Workspace" as T_Workspace
    usecase "Upload Material" as T_UploadMaterial
    usecase "Create Assignment" as T_CreateAssignment
    usecase "Create Announcement" as T_CreateAnnouncement
    usecase "Review Submission" as T_ReviewSubmission
  }

  package "Gamification / Profile" {
    usecase "View XP" as T_ViewXP
    usecase "View Badges" as T_ViewBadges
    usecase "Choose Displayed Badges" as T_ChooseBadges
    usecase "Open Chest Reward" as T_OpenChest
    usecase "Acknowledge Reward Reveal" as T_AckReward
  }

  package "AI Exam Generator" {
    usecase "Enter Exam Topic" as T_ExamTopic
    usecase "Choose Type/Difficulty/Count" as T_ExamConfig
    usecase "Generate Exam" as T_GenerateExam
    usecase "View Generated Exam" as T_ViewExam
  }

  package "Switch Mode" {
    usecase "Switch to Student Mode" as T_SwitchStudent
    usecase "Access Student Dashboard" as T_StudentDashboard
  }
}

Tutor --> T_Login
T_Login --> T_Dashboard : <<include>>

T_ViewSlots ..> T_Dashboard : <<extend>>
T_ViewRequests ..> T_Dashboard : <<extend>>
T_Calendar ..> T_Dashboard : <<extend>>
T_Conversations ..> T_Dashboard : <<extend>>
T_Workspace ..> T_Dashboard : <<extend>>
T_ViewXP ..> T_Dashboard : <<extend>>
T_ExamTopic ..> T_Dashboard : <<extend>>
T_SwitchStudent ..> T_Dashboard : <<extend>>

T_ViewSlots --> T_CreateSlot : <<extend>>
T_ViewSlots --> T_UpdateSlot : <<extend>>
T_ViewSlots --> T_DeleteSlot : <<extend>>
T_ViewSlots --> T_TeachingMode : <<extend>>

T_ViewRequests --> T_RequestDetails : <<include>>
T_RequestDetails --> T_Accept : <<extend>>
T_RequestDetails --> T_Reject : <<extend>>
T_Accept --> T_Schedule : <<include>>

T_Calendar --> T_SessionDetails : <<include>>
T_SessionDetails --> T_SaveDescription : <<extend>>
T_SessionDetails --> T_SaveLocation : <<extend>>
T_SessionDetails --> T_JoinOnline : <<extend>>
T_SessionDetails --> T_NoShow : <<extend>>

T_Conversations --> T_OpenConversation : <<include>>
T_OpenConversation --> T_SendMessage : <<extend>>

T_Workspace --> T_UploadMaterial : <<extend>>
T_Workspace --> T_CreateAssignment : <<extend>>
T_Workspace --> T_CreateAnnouncement : <<extend>>
T_Workspace --> T_ReviewSubmission : <<extend>>

T_ViewXP --> T_ViewBadges : <<extend>>
T_ViewBadges --> T_ChooseBadges : <<extend>>
T_ViewXP --> T_OpenChest : <<extend>>
T_OpenChest --> T_AckReward : <<include>>

T_ExamTopic --> T_ExamConfig : <<include>>
T_ExamConfig --> T_GenerateExam : <<include>>
T_GenerateExam --> T_ViewExam : <<extend>>

T_SwitchStudent --> T_StudentDashboard : <<include>>
@enduml
```

---

## 5. Diagram 3 — Chair flow

```plantuml
@startuml
left to right direction
title Chair Flow Use Case Diagram

actor Chair

rectangle "Tutora — University Tutoring Management Platform" {
  usecase "Login" as C_Login
  usecase "Access Chair Dashboard" as C_Dashboard

  package "Tutor Applications" {
    usecase "View Applications" as C_ViewApps
    usecase "View Application Details" as C_AppDetails
    usecase "Approve Tutor Application" as C_Approve
    usecase "Reject Tutor Application" as C_Reject
    usecase "View Student Transcript" as C_Transcript
  }

  package "Courses" {
    usecase "View Department Courses" as C_DeptCourses
    usecase "View Course Tutors" as C_CourseTutors
    usecase "View Uploaded Materials" as C_UploadedMaterials
    usecase "Request Tutors for Course" as C_RequestTutors
    usecase "Stop Tutor Request" as C_StopRequest
    usecase "Manage Approved Tutors" as C_ApprovedTutors
  }

  package "Analytics" {
    usecase "Open Analytics Hub" as C_AnalyticsHub
    usecase "Choose Analytics View" as C_ChooseView
    usecase "View Tutor Demand" as C_TutorDemand
    usecase "View Session Analytics" as C_SessionAnalytics
    usecase "View Tutor Performance" as C_TutorPerformance
  }

  package "Grade Analytics" {
    usecase "View Grade Analytics Index" as C_GradeIndex
    usecase "View Grade Progression by Course" as C_GradeCourse
  }

  package "Complaints" {
    usecase "View Complaints" as C_ViewComplaints
    usecase "View Complaint Details" as C_ComplaintDetails
    usecase "Review Complaint" as C_ReviewComplaint
    usecase "Close/Update Complaint Status" as C_CloseComplaint
  }

  package "AI Exam Generator" {
    usecase "Enter Exam Topic" as C_ExamTopic
    usecase "Choose Type/Difficulty/Count" as C_ExamConfig
    usecase "Generate Exam" as C_GenerateExam
    usecase "View Generated Exam" as C_ViewExam
  }
}

Chair --> C_Login
C_Login --> C_Dashboard : <<include>>

C_ViewApps ..> C_Dashboard : <<extend>>
C_DeptCourses ..> C_Dashboard : <<extend>>
C_AnalyticsHub ..> C_Dashboard : <<extend>>
C_GradeIndex ..> C_Dashboard : <<extend>>
C_ViewComplaints ..> C_Dashboard : <<extend>>
C_ExamTopic ..> C_Dashboard : <<extend>>

C_ViewApps --> C_AppDetails : <<include>>
C_AppDetails --> C_Transcript : <<extend>>
C_AppDetails --> C_Approve : <<extend>>
C_AppDetails --> C_Reject : <<extend>>

C_DeptCourses --> C_CourseTutors : <<include>>
C_CourseTutors --> C_UploadedMaterials : <<extend>>
C_CourseTutors --> C_RequestTutors : <<extend>>
C_CourseTutors --> C_StopRequest : <<extend>>
C_CourseTutors --> C_ApprovedTutors : <<extend>>

C_AnalyticsHub --> C_ChooseView : <<include>>
C_ChooseView --> C_TutorDemand : <<extend>>
C_ChooseView --> C_SessionAnalytics : <<extend>>
C_ChooseView --> C_TutorPerformance : <<extend>>

C_GradeIndex --> C_GradeCourse : <<include>>

C_ViewComplaints --> C_ComplaintDetails : <<include>>
C_ComplaintDetails --> C_ReviewComplaint : <<extend>>
C_ReviewComplaint --> C_CloseComplaint : <<extend>>

C_ExamTopic --> C_ExamConfig : <<include>>
C_ExamConfig --> C_GenerateExam : <<include>>
C_GenerateExam --> C_ViewExam : <<extend>>
@enduml
```

---

## 6. Diagram 4 — Shared AI Exam Generator (Ollama)

```plantuml
@startuml
left to right direction
title Shared AI Exam Generator Flow

actor "Authenticated User\n(Student/Tutor/Chair)" as User
actor "Ollama Service" as Ollama

rectangle "Tutora — University Tutoring Management Platform" {
  usecase "Enter Exam Topic" as A_Topic
  usecase "Choose Type/Difficulty/Count" as A_Config
  usecase "Generate Exam" as A_Generate
  usecase "Send Prompt to Ollama" as A_Send
  usecase "Receive Generated Exam" as A_Receive
  usecase "Store Generated Exam" as A_Store
  usecase "View Generated Exam" as A_View
}

User --> A_Topic
A_Topic --> A_Config : <<include>>
A_Config --> A_Generate : <<include>>
A_Generate --> A_Send : <<include>>
Ollama --> A_Send
A_Send --> A_Receive : <<include>>
A_Receive --> A_Store : <<include>>
A_Store --> A_View : <<extend>>
@enduml
```

---

## Rendering

Copy the contents of each `plantuml`-fenced block (from `@startuml` through `@enduml`) into a `.puml` file or any PlantUML renderer. Editors with Markdown + PlantUML preview will render fenced `plantuml` blocks directly.

