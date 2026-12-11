# TSIS #01 — Report: Vibe-Coded Personal Website

**Name:** Dulat Ismatulla  
**Group:** MON 16:00–19:00  
**Date:** 2026-12-11

This report records CP1–CP4 from the Git history created on 2026-12-11 and the available local QA evidence. Deployment and CP5 remain pending.

## 1. Setup

| Field | Value |
| --- | --- |
| Vibe-coding platform and plan | ChatGPT; free hosting required; AI plan declaration requires confirmation. |
| Assistant | ChatGPT |
| Exact model | GPT-6.2; earlier exchanges: model not displayed |
| Stack | PHP 8, MySQL, HTML, CSS, JavaScript, Apache |
| Languages | Kazakh (kk), Russian (ru), English (en) |
| Hosting | InfinityFree is the required host. Owner selected Render as an alternative; no public URL confirmed yet. |

## 2. Task 1 — requirements baseline and Agile plan



### 2.1 Baseline

The baseline below reconstructs the original specification and subsequent design requests from the conversation; it was documented after the prototype, not represented as a pre-code checkpoint.

| Field | Value |
| --- | --- |
| Target audience | University lecturers, fellow students, and potential IT collaborators. |
| User goals | Understand the owner’s education, projects, interests and plans; reach the owner without exposing private details. |
| Scope | Seven public pages in three languages, profile photo, contact form, protected admin inbox, localized 404. |
| Constraints | Free InfinityFree hosting, HTTPS, PHP 8/MySQL, responsive and accessible UI, truthful content and no private identifiers. |
| Risks | Unverified personal details, translation drift, shared-host limitations, spam, auth attacks and deadline pressure. |
| Exclusions | No payments, analytics, public registration, grades, private documents, or invented awards. |

### 2.2 Requirements

| ID | Functional requirement |
| --- | --- |
| FR-01 | Display the owner profile and education. |
| FR-02 | Display selected coursework and technologies. |
| FR-03 | Display project descriptions with confirmed available links. |
| FR-04 | Display hobbies and future plans. |
| FR-05 | Serve all seven public pages in kk, ru and en. |
| FR-06 | Switch languages without changing the current page; negotiate root language. |
| FR-07 | Validate contact submissions and persist valid messages to MySQL. |
| FR-08 | Protect admin inbox with real authentication and permit POST-only deletion/logout. |
| FR-09 | Show privacy notice and localized 404 pages. |
| FR-10 | Provide a persistent light/dark preference and accessible navigation. |

| ID | Quality | Non-functional requirement (measurable) |
| --- | --- | --- |
| NFR-01 | Responsiveness | At 375 and 1280 CSS pixels, no horizontal page overflow and navigation usable. |
| NFR-02 | Usability | All six main navigation destinations and privacy accessible from header/footer; current page indicated. |
| NFR-03 | Accessibility | Every image has alt; form labels, skip link, visible focus and reduced motion; manual keyboard check. |
| NFR-04 | Privacy | No student ID, phone, grades, home address, private documents or raw IP in app storage. |
| NFR-05 | Security | POST mutations use CSRF; prepared SQL; unauthenticated inbox redirects; config HTTP denied. |
| NFR-06 | Performance | Site under 25 MB; hero WebP under 300 KB; CSS and JS return 200. |
| NFR-07 | Maintainability | One shared view per page, three dictionaries with identical keys; all PHP files lint clean. |

### 2.3 User stories and acceptance criteria

| ID | As a … I want … so that … |
| --- | --- |
| US-01 | As a lecturer, I want to read the owner’s background and projects so that I can assess learning. |
| US-02 | As a Kazakh/Russian/English visitor, I want to switch languages so that I can read the same page. |
| US-03 | As a phone visitor, I want a responsive page so that I can navigate easily. |
| US-04 | As a visitor, I want contact input validated so that mistakes are clear. |
| US-05 | As the owner, I want only authenticated access to messages so that personal messages stay private. |
| US-06 | As a visitor, I want helpful error handling so that invalid routes and unavailable services do not confuse me. |
| US-07 | As a visitor, I want a deployed HTTPS site so that I can access it safely. |
| US-08 | As a visitor, I want a working contact form so that the owner receives my message. |

| ID | Story | Given | When | Then |
| --- | --- | --- | --- | --- |
| AC-01 | US-01 | All public language routes exist | I open each page | All 21 return 200 and assets load |
| AC-02 | US-02 | I am on an inner page | I choose another language | The same page opens in that language |
| AC-03 | US-03 | I use a 375 px or 1280 px viewport | I navigate and read the site | No horizontal overflow and navigation operates |
| AC-04 | US-04 | I provide invalid or forged form data | I submit it | Server rejects it and safely preserves entered data |
| AC-05 | US-05 | I have no admin session | I request inbox or private config | Inbox redirects; private paths denied |
| AC-06 | US-06 | A route or database is unavailable | I request it or submit a valid form | Localized 404 or generic 503 without secret leakage |
| AC-07 | US-07 | The website is released | I open the public URL | HTTPS works and all pages are available |
| AC-08 | US-08 | Database and admin are configured | I submit a valid message and sign in | Message persists and authorized admin can read/delete it |

### 2.4 Backlog

| Item | Stories / requirements | Priority | Iteration | Status |
| --- | --- | --- | --- | --- |
| Profile, pages, navigation | FR-01–05, US-01 | must | 1 | Implemented |
| Language dictionaries and layout | FR-05–06, US-02/03 | must | 1 | Implemented; visual check pending |
| Photo and personal style | FR-01/04, NFR-06 | should | 2 | Implemented |
| Contact and admin | FR-07–09, US-04/05/06/08 | must | 2 | Code and negative-path tests; DB pending |
| Quality and deployment | NFR-01–07, US-07 | must | 2 | Local tests complete; live launch pending |
| Additional school or project links | FR-01/03 | could | 2 | Omitted until confirmed |

### 2.5 Checkpoints

CP1–CP4 were reconstructed and pushed on 2026-12-11 after the original development. CP3 preserves the original delivered prototype; CP5 is reserved for the actual launch. The dates below are Git commit dates, not original development dates.

| Checkpoint | Date | Commit | Questions asked | What changed |
| --- | --- | --- | --- | --- |
| CP1 Requirements | 2026-12-11 | `3050d55cd9d36be467d62d3a0b873ee49dc4d251` | No record | Baseline reconstructed from actual prompt and handout |
| CP2 Design | 2026-12-11 | `81eeb2ab69a0900d049f4f759ffb7bda05996460` | No record | Existing UML and retrospective wireframes preserved |
| CP3 Prototype | 2026-12-11 | `aea5078e97b32a78a0dadc4b04e5a98c98e1168e` | No record | Original prototype source extracted and committed; original ZIP retained as evidence |
| CP4 Quality | 2026-12-11 | `9fdb2acfbe073ed68825f6d3100e51976821dfe5` | No record | V2, privacy cleanup and rerun of local QA |
| CP5 Launch | Pending | Not recorded | No record | Public release not yet performed; owner selected Render |

## 3. Task 2 — content, privacy and ethics



### 3.1 Content inventory

| Item | kk | ru | en | Source and owner | Licence or permission |
| --- | --- | --- | --- | --- | --- |
| Home and introduction | yes | yes | yes | Owner’s profile and project request; owner | Owner’s website content; publication review pending |
| Education and coursework | yes | yes | yes | Owner’s university coursework; owner | Owner-authored facts / AI-assisted wording |
| Projects and links | yes | yes | yes | Owner’s project work and repository links | Descriptive references; no third-party screenshots |
| Activities and hobbies | yes | yes | yes | Owner explicitly requested football, games, workout and American rap | Owner’s own interests |
| Plans | yes | yes | yes | Owner’s portfolio brief | Owner’s goals; wording for review |
| Contact and privacy | yes | yes | yes | Application behavior; site owner | Original project text |
| UI labels and metadata | yes | yes | yes | Application dictionaries; owner project | Original project text |
| Profile photograph | n/a | n/a | n/a | Photo supplied by owner in chat | Owner supplied for website; copyright remains with photographer |
| SVG monogram and CSS graphics | n/a | n/a | n/a | Original project artwork | MIT code; no external icon pack |

### 3.2 Personal details

| Detail | Decision | Why |
| --- | --- | --- |
| Name and portrait | public | Owner supplied personal portfolio content |
| University, major and coursework | public | Relevant academic context |
| Projects, skills, hobbies, plans | public | Demonstrates interests and learning |
| GitHub username | public | Safe public contact |
| Visitor messages | private | Accessible via real admin session once configured |
| Student ID, grades, address, phone, documents | omitted | Not appropriate for public site |
| Previous school, employment and unverified achievements | omitted | No confirmed details in supplied materials |
| Login email and database credentials | omitted | Never in public site or repository |

### 3.3 Privacy and ethical risks

| Risk | What could go wrong on my site | What I did about it |
| --- | --- | --- |
| Oversharing | Personal identifiers could become searchable | Omit student ID and private details from site; public GitHub only. |
| Copyright | Photo or borrowed icons could be used without permission | Owner supplied photo; no external fonts or images; confirm photo rights. |
| False claims | AI could invent achievements or employment | Removed unconfirmed employment block; no awards or school invented; confirm project descriptions. |
| Bias in generated text | Translation or inflated career claims could misrepresent owner | Use neutral student descriptions and consistent language dictionaries; owner review pending. |
| Account security | Spam, SQL injection, session abuse or leaked credentials | CSRF, throttling, prepared SQL, session hardening, ignored configuration and access deny rules. |

### 3.4 Contact method

Visitors can use the public GitHub profile or the contact form after MySQL configuration. No personal phone or private email is published. Form messages are intended only for the authenticated administrator; the privacy page describes storage and deletion.

## 4. Task 3 — software design and UML



### 4.1 Sitemap and wireframes

```text
/ → negotiated language
/{en,ru,kk}/ → Home
  about/ · projects/ · activities/ · plans/
  contact/ · privacy/ · 404/
/admin/login.php → inbox.php → logout.php
```

Wireframes were created retrospectively from the existing design, not before the first prototype.

| Wireframe | File in `design/` |
| --- | --- |
| Desktop | design/wireframe-desktop.svg |
| Mobile | design/wireframe-mobile.svg |

### 4.2 Diagrams

| Diagram | Kind | File in `design/` |
| --- | --- | --- |
| Behaviour | sequence | design/sequence.md |
| Structure | component | design/component.md |

### 4.3 Architecture

| Field | Value |
| --- | --- |
| Page or component structure | Thin public PHP routes select language/page; app/page.php loads shared header, footer and per-page template. |
| Navigation | Shared header links and footer privacy link; JS mobile menu with Escape and focus handling. |
| Language switching | page_url receives the current page and requested language; hreflang anchors and Accept-Language redirect. |
| Storage | MySQL messages and rate-limit tables; PHP session for CSRF/admin; localStorage theme only. |

### 4.4 Design decisions

| # | Decision | Alternative considered | Trade-off |
| --- | --- | --- | --- |
| 1 | Server-rendered PHP with dictionaries | Separate HTML copies per language | Avoid duplication; needs PHP hosting. |
| 2 | Custom CSS and vanilla JS | Large framework or SPA | Small deployment; responsive rules require manual maintenance. |
| 3 | Database inbox rather than PHP mail | Email form or GitHub only | Works with shared-host mail restrictions; requires database setup and protected admin. |
| 4 | Warm cream/olive design | Generic blue developer template | More individual style; contrast and layout still require browser verification. |

### 4.5 Reused components

| Component | Where it is used | Licence |
| --- | --- | --- |
| none | Original PHP templates, CSS, JS and SVG; system fonts only | MIT original code; owner-provided photo excluded |

## 5. Task 4 — vibe-coded implementation



### 5.1 The first version

**First usable output, committed unchanged:** `aea5078e97b32a78a0dadc4b04e5a98c98e1168e` (CP3 in se-practice; original archive extracted and committed before restoring V2). The original delivered archive is preserved byte-for-byte at `evidence/local/first-output.zip` with SHA-256 in `first-output.sha256`. Its ZIP comment contains a source identifier `8189f0ddb7a6516af796836f0df7236d49e0d405`; this is archive metadata, not evidence of a pushed CP3 commit.

The first user request starting the workflow (not the full adapted implementation specification):

```text
По софтвейру дали сделать сайт про себя типо мне нужно завайбкодить сайт про меня. Ты же знаешь прекрасно много инфы об о мне. Я тебе акину один промпт от друга там погут быть мб его данные. Просто сделай так же только про меня ок?
```

The next message supplied a friend’s full specification, which contained another person’s contact information. The assistant adapted it; the actual implementation request was `Так вот сделай сайт`. The exact adapted specification and complete original conversation should be exported from the chat with permission/redaction where necessary; this record does not claim a complete verbatim initial implementation prompt.

### 5.2 Clean-up of the generated code

| Looked for | What I found and removed |
| --- | --- |
| Unused code | Reviewed page templates and language dictionaries; removed five unused job-related translation keys with employment block. |
| Placeholder text | Real photo present; missing school/project URLs are omitted instead of public TODO text. |
| Fabricated claims | Unconfirmed employment details removed from all three languages; no new awards invented. |
| Exposed secrets | No app/config.php or .env in archive; ignored config template contains empty secrets; protected routes tested locally. |
| Unnecessary packages | Custom CSS, no dependencies or node_modules; CSS build succeeded. |

## 6. Task 5 — the three-language experience



### 6.1 Essential elements in every language

| Element | Kind | Kazakh | Russian | English |
| --- | --- | --- | --- | --- |
| home | navigation | Басты бет | Главная | Home |
| about | navigation | Мен туралы | Обо мне | About |
| projects | navigation | Жобалар | Проекты | Projects |
| contact | navigation | Байланыс | Контакты | Contact |
| view_projects | button | Жобаларды көру | Посмотреть проекты | Explore projects |
| send | button | Жіберу | Отправить | Send message |
| err_email | validation | Жарамды email енгізіңіз (254 таңбаға дейін). | Введите корректный email (до 254 символов). | Enter a valid email (up to 254 characters). |
| home_desc | metadata | ҚБТУ ақпараттық жүйелер мамандығының студенті Исматулла Дулаттың портфолиосы. | Портфолио Исматуллы Дулата, студента информационных систем КБТУ. | Personal portfolio of Ismatulla Dulat, an Information Systems student at KBTU. |
| interest4 | content | Футбол | Футбол | Football |
| interest5 | content | Воркаут | Воркаут | Street workout |
| interest6 | content | Америкалық хип-хоп | Американский хип-хоп | American hip-hop |

### 6.2 Review and encoding

| Field | Value |
| --- | --- |
| How I reviewed the translations (and which tools assisted) | ChatGPT assisted translation and dictionary review; PHP checker verifies identical 117 keys. Owner linguistic review not recorded. |
| How the switch keeps the visitor on the same page | page_url($l,$page) constructs corresponding URL; T-02 verified all 21 pages. |
| `lang` attribute per language | html lang="kk", "ru", "en"; T-02 tested all 21 routes. |
| UTF-8 and Kazakh letters checked on the deployed site | UTF-8 metadata and Kazakh dictionary verified locally; deployed verification pending. |

## 7. Task 6 — testing, security and quality



### 7.1 Traceability

| Criterion | Requirement(s) | Test(s) | Result |
| --- | --- | --- | --- |
| AC-01 | FR-01–05 | T-01, T-13 | PASS |
| AC-02 | FR-05–06 | T-02, T-03 | PASS |
| AC-03 | NFR-01–03 | T-07, T-14 | FAIL |
| AC-04 | FR-07, NFR-05 | T-09 | PASS |
| AC-05 | FR-08, NFR-05 | T-11 | PASS |
| AC-06 | FR-09 | T-10, T-12 | PASS |
| AC-07 | NFR-05 | T-14 (local browser attempt only; live test pending) | FAIL |
| AC-08 | FR-07–08 | T-10 (DB unavailable; positive flow pending) | FAIL |

### 7.2 Executed tests

T-01–T-13 are executed automated local tests; T-14 records a blocked browser attempt, not a browser defect. A public deployed-site test, positive database path and genuine mobile visual check remain unexecuted.

| ID | Category | Steps | Expected | Observed | Result | Environment |
| --- | --- | --- | --- | --- | --- | --- |
| T-01 | navigation | GET every public route | 21 HTTP 200 | 21 routes returned HTTP 200 | PASS | Local PHP / Python (HTTP or source) |
| T-02 | language switching | Inspect links and language attribute on every page | Same page retained in three languages | 21 pages have correct lang and same-page links to all 3 languages | PASS | Local PHP / Python (HTTP or source) |
| T-03 | language switching | Send three Accept-Language headers | Correct 302 redirect | Root redirected to en, ru and kk for corresponding headers | PASS | Local PHP / Python (HTTP or source) |
| T-04 | links | Traverse internal anchors and inspect external link rel | No broken internal links; safe external tab attributes | Internal links returned 200; external new-tab links include noopener and noreferrer; external uptime not checked | PASS | Local PHP / Python (HTTP or source) |
| T-05 | accessibility | Inspect profile picture and image bytes | Translated alt and both formats | Three translated alt attributes; JPEG and WebP returned valid signatures | PASS | Local PHP / Python (HTTP or source) |
| T-06 | accessibility | Inspect metadata in all languages | UTF-8 and translated metadata present | 21 pages: UTF-8, title, nonempty description | PASS | Local PHP / Python (HTTP or source) |
| T-07 | responsive layout | Inspect viewport and stylesheet breakpoints | Responsive rules present (static only) | Viewport and 800/520px rules present; visual layout not tested | PASS | Local PHP / Python (HTTP or source) |
| T-08 | accessibility | Inspect semantic controls and stylesheet | Labels, skip link, focus and reduced motion rules | Contact pages: h1, main, skip link and labels; focus/reduced-motion CSS present (structural check) | PASS | Local PHP / Python (HTTP or source) |
| T-09 | forms | POST invalid data, bad token and honeypot in all languages | 422, 403, 400; escaped input | All three languages: invalid form 422 with escaped preserved value, CSRF 403, honeypot 400 | PASS | Local PHP / Python (HTTP or source) |
| T-10 | error handling | POST valid synthetic message without DB | Graceful 503 without private error | Valid synthetic message with no DB configuration returned 503 and generic error; no persistence tested | PASS | Local PHP / Python (HTTP or source) |
| T-11 | error handling | Try unauthenticated inbox and private paths | Redirect and 403 | Unauthenticated inbox/logout redirected; four private paths denied locally | PASS | Local PHP / Python (HTTP or source) |
| T-12 | error handling | Request unknown paths | Localized 404 | Unknown route returned localized 404 in all three languages | PASS | Local PHP / Python (HTTP or source) |
| T-13 | links | GET stylesheet, scripts and mark | All assets accessible | CSS, two JavaScript files and SVG returned 200 | PASS | Local PHP / Python (HTTP or source) |
| T-14 | browser compatibility | Attempt Chromium page navigation and desktop screenshot | Home opens in Chromium | ERR_BLOCKED_BY_ADMINISTRATOR; visual check could not run | FAIL | Container Chromium (blocked) |

| T-15 | deployed-site | Public HTTPS HTTP checks | Routes, assets, negative forms and private paths | Every language: PASS; Every navigation path: PASS; Every asset (images, fonts, styles): PASS; Form validation and CSRF: PASS; Private paths: PASS | PASS | Python HTTPS client |

### 7.3 Automated checks

| Tool | What it checked | Result |
| --- | --- | --- |
| PHP lint | All 55 PHP files including router | 55 clean |
| PHP dictionary check | Language key equality | 117 identical keys |
| Python smoke-test.py | Original HTTP suite | 40/40 PASS |
| Python quality-test.py | Additional integration and markup checks | 13/13 PASS |
| Node CSS build / JS syntax | Static CSS generation and JS parse | Completed successfully |
| Chromium | Attempted visual browser check | Blocked by administrator; no Lighthouse/axe result |

```text
PASS: 117 identical translation keys in en/ru/kk
PASS: 40 HTTP checks
PASS T-01: 21 routes returned HTTP 200
PASS T-02: 21 pages have correct lang and same-page links to all 3 languages
PASS T-03: Root redirected to en, ru and kk for corresponding headers
PASS T-04: Internal links returned 200; external new-tab links include noopener and noreferrer; external uptime not checked
PASS T-05: Three translated alt attributes; JPEG and WebP returned valid signatures
PASS T-06: 21 pages: UTF-8, title, nonempty description
PASS T-07: Viewport and 800/520px rules present; visual layout not tested
PASS T-08: Contact pages: h1, main, skip link and labels; focus/reduced-motion CSS present (structural check)
PASS T-09: All three languages: invalid form 422 with escaped preserved value, CSRF 403, honeypot 400
PASS T-10: Valid synthetic message with no DB configuration returned 503 and generic error; no persistence tested
PASS T-11: Unauthenticated inbox/logout redirected; four private paths denied locally
PASS T-12: Unknown route returned localized 404 in all three languages
PASS T-13: CSS, two JavaScript files and SVG returned 200
13/13 local checks passed
```

### 7.4 Manual user test

No independent user test has been supplied or performed in this session. A real second tester must open the public website, find a project, switch languages and use the mobile menu; record their actual observations and any correction. Do not report a fictional tester.

### 7.5 Security and dependability

| Area | Status | Evidence |
| --- | --- | --- |
| HTTPS | Pending deployment | Apache redirect rule present; public certificate and redirect not tested. |
| Input validation | PASS locally, DB path pending | T-09: 422, 403, 400; escaped input; SQL prepared statements inspected. |
| Secret handling | PASS locally | T-11: protected paths 403; .gitignore and blank config example. |
| Authentication (`none`, or the threat model) | Implemented; negative path PASS; positive path pending | T-11; site/SECURITY.md; no configured DB or pdo_mysql. |
| Graceful failure | PASS locally | T-10 and T-12: generic 503 and localized 404. |
| Backup of source files | Local backup preserved | Original delivery archive and checksum in evidence/local; current source included in submission ZIP. |

## 8. Task 7 — AI workflow and agentic review



### 8.1 Context engineering

| Field | Value |
| --- | --- |
| Requirements | User supplied assignment text, previous detailed site prompt, handout and official README. |
| Repository map | Uploaded tsis-01.zip; AGENTS.md; shared views and public routes. |
| Constraints | No checker edits or fabricated results; free InfinityFree HTTPS target; three languages; privacy and actual tests. |
| Relevant files | site/app/bootstrap.php, contact.php, views/pages/about.php, dictionaries, README, tests and submission templates. |

### 8.2 The agentic review

ChatGPT reviewed the uploaded archive against the assignment requirements and AGENTS.md, focusing on security, accessibility, maintainability, privacy and test evidence. No separate verbatim reviewing-agent prompt is available. The observations and implementation decisions below are recorded from this actual review; they are not a claim of independent owner verification.

### 8.3 Suggestions and decisions

| # | Suggestion | Decision | Reason | Evidence |
| --- | --- | --- | --- | --- |
| 1 | Keep shared PHP templates and dictionary architecture | accepted | Avoid duplicated page implementations | T-02 and 117 key check |
| 2 | Keep CSRF, server-side validation and output escaping | accepted | Protect contact submissions and prevent reflected markup | T-09 all three languages |
| 3 | Retain real admin protection and avoid committing credentials | accepted | Private messages require access control | T-11 and site/SECURITY.md |
| 4 | Remove unconfirmed employment claims from public content | corrected | Earlier draft included details not confirmed in supplied materials; delete block and update metadata in all languages | site/app/views/pages/about.php and site/app/lang; 117 keys and T-01/T-06 |
| 5 | Deploy on Render instead of InfinityFree | rejected | Initially rejected because it conflicts with the hosting criterion; owner subsequently selected Render | Course README §2; Render is a deliberate deviation, not equivalent compliance |

## 9. Task 8 — deployment and launch



### 9.1 Launch record

| Field | Value |
| --- | --- |
| Public URL (https://…) | https://dulat-portfolio.onrender.com/ |
| Final commit | 2674d8292d9efb19645d8d23fe85d861e9b7f63f |
| Release tag | Planned: tsis-01-release; not created. |
| Launch date | 2026-12-12 |
| Hosting limitations | Course requires InfinityFree; owner selected Render instead. PHP requires a compatible runtime and MySQL connection. HTTPS and public/private paths must be checked. |
| Known limitations | Database-backed operations untested; browser blocked; school omitted; owner translation review and independent user test pending. |

### 9.2 Checks on the deployed site

| Check | Result | Note |
| --- | --- | --- |
| Every language | PASS | 21 routes returned HTTP 200 with expected language, title and language switch links |
| Every navigation path | PASS | 21 distinct internal navigation paths returned 200 |
| Every asset (images, fonts, styles) | PASS | 6 local assets accessible; JPEG and WebP signatures verified |
| Every form | FAIL | PASS: Invalid form and CSRF tested in 3 languages. Successful storage and admin flow require separate manual testing. Full success flow not yet verified by this script. |
| Mobile layout | FAIL | Not verified: no public URL yet (not a reported live defect). |

### 9.3 Checks I am keeping as FAIL or ERROR

| Check | Why it stays |
| --- | --- |
| E1 | No public desktop/mobile screenshots: Public release pending. |
| E2 | No deployed screenshots in kk/ru/en; not substituted with local images. |
| A1 | Actual partial exchanges retained; full raw transcripts and owner evaluations not complete. |
| L4 | CP1–CP4 are recorded from Git; CP5 date and hash await the actual release. |
| L11 | Real automated logs included; independent second-person user test missing. |
| L13 | Actual review findings and decisions recorded; no separate exact review prompt or owner verification. |
| L15 | Student-authored 400–600-word reflection required; guide provided separately. |

## 10. Reflection

The course requires a 400–600-word reflection written by the student without the assistant. No student-authored reflection was provided. See `REFLECTION_GUIDE.md` for factual prompts and the observed results to use; add your own reflection here before submission.

