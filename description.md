# Syllabus Management and Digitalization System (SMD)

- English name: Syllabus Management and Digitalization System of the University
- Vietnamese name: He thong quan ly va so hoa Giao trinh
- Project code: SP26SE001

## 1. Context

Universities often manage syllabuses in separate PDF/Word files across many sources. This leads to:

- Decentralized storage and weak connectivity
- Inconsistent formatting
- Difficult version tracking
- Non-transparent review and approval workflows
- Limited ability for lecturers and students to compare and analyze syllabuses across years

The SMD project addresses these issues by providing a centralized web platform with built-in workflow, versioning, and AI-assisted analysis.

## 2. Proposed Solution

SMD is a centralized platform for faculties, lecturers, and students to manage, search, review, and analyze syllabus data.

### 2.1 Core capabilities

1. Centralized digitization and management
- Create, edit, and standardize syllabus content in one web application.
- Store metadata such as CLO, PLO, assessment weights, prerequisites, teaching content, and learning materials.
- Link syllabus versions with relationships such as replace, update, and new version.

2. Flexible workflow
- Workflow states: Draft -> Pending Review -> Pending Approval -> Approved -> Published.
- Full edit history for audit and accreditation.

3. Advanced search and analysis
- Search by subject code, subject name, lecturer, keyword, or section content.
- Compare versions by academic year.
- View CLO-to-PLO mapping and module relationships (prerequisite/corequisite/complementary).

4. AI automation
- Detect changes between versions.
- Suggest similar CLOs.
- Validate consistency with PLO standards.
- Generate student-friendly summaries.

5. Real-time notifications
- Users can follow courses/programs and receive status or content update notifications.

6. Security and authorization
- Role-based access control (RBAC): System Admin, Faculty Admin, Lecturer, Reviewer, Approver, Student.
- Detailed logs for auditing and traceability.

## 3. Functional Requirements

### 3.1 User roles

- System Admin (Web App)
- Lecturer (Web App)
- Head of Department - HoD (Web App)
- Academic Affairs - AA (Web App)
- Principal / Rector (Web App)
- Student / Public User (Web App and Mobile App)

### 3.2 Features by role

#### System Admin

| No. | Function | Description |
|---|---|---|
| 1 | User Management | Manage account lifecycle (create/import/update/lock/unlock), assign roles and permissions. |
| 2 | System Configuration | Configure semester data, grading scales, CLO/PLO templates, static content, and business rules. |
| 3 | Publishing Management | Control approval and publication of completed syllabus; approve/reject, schedule publish date, unpublish/archive. |

#### Lecturer

| No. | Function | Description |
|---|---|---|
| 1 | Create Syllabus | Create syllabus with metadata and module relationships; submit to HoD. |
| 2 | Update Syllabus | Edit existing syllabus version and resubmit for review. |
| 3 | Syllabus Management | Search/filter/compare versions; view CLO-PLO map and relationship tree; follow updates. |
| 4 | Collaborative Review | Add/edit/delete comments during collaboration period; report issues quickly. |
| 5 | Notification | Receive alerts on submissions, deadlines, feedback, and rejection reasons. |

#### Student / Public User

| No. | Function | Description |
|---|---|---|
| 1 | Search | Search by subject name/code and filters (major/semester). |
| 2 | View Detail | View full syllabus, AI summary, subject relationship tree, and output standard map. |
| 3 | Subscribe | Follow a syllabus and receive email/app notifications on updates. |
| 4 | Feedback | Submit quick error reports on syllabus content. |

#### Head of Department (HoD)

| No. | Function | Description |
|---|---|---|
| 1 | Level 1 Review/Approval | Verify academic quality, CLO alignment, and compliance; approve to AA or reject with reason. |
| 2 | Collaborative Review Management | Manage lecturer feedback period, consolidate comments, finalize draft for HoD pipeline. |
| 3 | Lookup and Analysis | Search/filter/compare syllabus versions across years/courses in department scope. |
| 4 | Notification | Receive critical events (submission, collaboration deadline, rejection from higher authority). |

#### Academic Affairs (AA)

| No. | Function | Description |
|---|---|---|
| 1 | Level 2 Academic Approval | Validate PLO mapping and institutional standards; approve to final approver or reject. |
| 2 | Course/Program Management | Manage program-level standards, structure, and module prerequisite/corequisite rules. |
| 3 | Lookup and Analysis | Search/filter/compare syllabus versions at faculty/program level. |
| 4 | Notification | Receive key workflow and rejection notifications for timely action. |

#### Principal / Rector (Final Approver)

| No. | Function | Description |
|---|---|---|
| 1 | Final Strategic Approval | Final approval for strategic/important academic documents. |
| 2 | System Oversight | View operational reports, system status, and strategic indicators. |

## 4. Non-Functional Requirements

### 4.1 Performance

- Basic actions (login, navigation, list view) should respond smoothly under stable network conditions.
- Search should return results within acceptable time for current data size.
- Heavy AI tasks (comparison, CLO-PLO checks, summarization) run asynchronously in background.
- Users are notified when AI jobs complete.
- Concurrency target: approximately 50-100 concurrent users.

### 4.2 Reliability and Availability

- Periodic database backup to minimize data-loss risk.
- Data integrity during workflow state transitions.
- Friendly error messages for end users.
- Detailed system error logging for maintenance.

### 4.3 Security

- Authentication required for management functions.
- RBAC enforcement for all roles.
- Passwords stored using one-way hashing.
- Protection against common web threats (for example SQL Injection and XSS).

### 4.4 Usability

- Interface should be intuitive and consistent for non-technical users.
- Browser support: Chrome, Edge, Firefox.
- Student interface supports responsive web or mobile app experience.

### 4.5 Maintainability and Scalability

- Service-oriented or microservices architecture separating Web App and AI Service.
- AI model replacement/upgrade should not significantly impact core management modules.
- Source code follows clear conventions for long-term maintenance.

## 5. Technical Approach and Stack

### 5.1 Engineering and documentation

- Apply software development process and UML 2.0 modeling.
- Required documents include: User Requirements, SRS, Architecture Design, Detailed Design, Implementation, Testing, Installation Guide, source code, deployable package.

### 5.2 Technology stack

- Server side
	- Java Spring Boot
	- MySQL and Redis
- Client side
	- Web: ReactJS or Next.js
	- Mobile: React Native
- AI and crawler module
	- Python microservice (FastAPI and Celery), event-driven via Redis or RabbitMQ
	- Orchestration: LangChain
	- Models and NLP: PhoBERT/ViBERT, SentenceTransformers, KeyBERT, VnCoreNLP
	- Generative AI: Llama 3 (Ollama) or OpenAI/Gemini API
	- Data extraction: Selenium, BeautifulSoup, OCR via VietOCR/Tesseract
	- Storage and search: PostgreSQL + pgvector, Elasticsearch, Redis

## 6. Product Deliverables

- Web App for System Admin: user management, workflow configuration, system parameters, final publishing.
- Web App for Lecturer: create/edit/update syllabus, submit for review, track feedback.
- Web App for Reviewer and Approver (HoD and AA): collaborative review, AI change detection, CLO-PLO mapping.
- Web App for Strategic Approver (Rector): final strategic approvals and KPI/audit views.
- Web/Mobile App for Student and Public User: lookup, AI summary, relationship tree, update notifications.
- AI and crawler microservice: CLO-PLO checks, semantic diff, summarization, relationship extraction.
- Web API core service: integration layer between web/mobile clients and AI module.

## 7. Proposed Work Packages

1. Build System Admin Web App.
2. Build Lecturer Web App.
3. Build Reviewer/Approver Web App (HoD, AA, Rector flows).
4. Build internal lookup and analysis tools.
5. Build Student Web and Mobile App.
6. Build AI and crawler microservice.
7. Build core Web API for integration.
8. Build deployment pipeline and run integration/performance/security testing.
9. Complete project documentation package.

## 8. Additional Notes

- The scope can be extended for LMS integration in future phases.
- Workflow diagrams for each role can be added as appendices in later revisions.