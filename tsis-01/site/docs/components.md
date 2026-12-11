# Component structure

```mermaid
flowchart TD
    Browser[Visitor browser] --> Apache[Apache / PHP 8]
    Apache --> Routes[Language entry points]
    Apache --> Admin[Admin login / inbox / logout]
    Routes --> Bootstrap[Bootstrap / security helpers]
    Admin --> Bootstrap
    Routes --> Page[Shared page controller]
    Page --> Views[Page templates and shared partials]
    Page --> Contact[Contact form controller]
    Contact --> Bootstrap
    Page --> Projects[Project data]
    Page --> Lang[EN / RU / KK dictionaries]
    Page --> Assets[CSS / JavaScript / local images]
    Page --> Bootstrap
    Bootstrap --> Config[Private config.php]
    Bootstrap --> PDO[PDO / transactions]
    PDO --> DB[(MySQL: messages and rate limits)]
```
