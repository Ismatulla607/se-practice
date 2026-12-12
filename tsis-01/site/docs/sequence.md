# Visitor sends a message → administrator reads it

```mermaid
sequenceDiagram
    actor Visitor
    participant Web as PHP website
    participant DB as MySQL
    actor Admin
    Visitor->>Web: GET /en/contact/
    Web-->>Visitor: Form + session CSRF token
    Visitor->>Web: POST name, email, message, token
    Web->>Web: Validate CSRF, lengths, email, honeypot
    Web->>DB: Transaction: lock IP, check rate, insert attempt and message
    DB-->>Web: Commit
    Web-->>Visitor: Redirect + success message
    Admin->>Web: POST login with CSRF token
    Web->>DB: Rate-limit attempt
    Web->>Web: Verify password hash; regenerate session
    Admin->>Web: GET /admin/inbox.php
    Web->>Web: Verify authenticated session
    Web->>DB: Select messages newest first
    DB-->>Web: Messages
    Web-->>Admin: Escaped inbox
```
