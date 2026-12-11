# AI evidence — TSIS #01

The following are actual exchanges from the project conversation, transcribed from the available visible messages. User prompts are retained; code fences and interactive cards are rendered as readable text where noted. Some responses are excerpts/transcriptions rather than complete raw exports, and several real prompts are shorter than the course minimum. No owner-authored evaluations have been supplied; the annotations are engineering notes, not statements of personal review. The full adapted prompt originally contained another student’s material, which is not reproduced here. The original prototype ZIP and current test outputs are preserved under evidence/local. This is a partial transcript, not a claim that all six evidence requirements have been met.

## Exchange 1

| | |
| --- | --- |
| Phase (planning / implementation / testing / debugging / refactoring / review) | planning |
| Tool and model | ChatGPT (historical exact model not independently recorded) |
| Date | 2026-12-07 |
| Context given (files, requirements, constraints) | KBTU personal website; existing profile context |

### Prompt

```text
По софтвейру дали сделать сайт про себя типо мне нужно завайбкодить сайт про меня. Ты же знаешь прекрасно много инфы об о мне. Я тебе акину один промпт от друга там погут быть мб его данные. Просто сделай так же только про меня ок?
```

### Response

```text
Да, конечно. Скидывай промпт друга, я адаптирую его полностью под тебя, сохранив структуру и требования задания.

У меня уже достаточно информации о тебе:

- **Имя:** Ismatulla Dulat.
- **Образование:** KBTU, Information Systems, 3-й курс.
- **Направление:** Backend Development.
- **Технологии:** Python, C++, Java, PostgreSQL, Git, React, TypeScript, Unity.
- **Проекты:** Smart Campus, Strike Zone, English Battle, Kaspi Marketplace.
- **Дополнительные интересы:** кибербезопасность, компьютерные сети, разработка игр, компьютерное железо, CS2.
- **GitHub:** [Ismatulla607](https://github.com/Ismatulla607).

Сделаю промпт так, чтобы сайт выглядел как полноценное современное персональное портфолио разработчика, а не просто студенческая визитка.

Данные друга заменю твоими, ничего выдумывать не буду. Личные и конфиденциальные данные на сайт добавлять не стану.

Кидай промпт.
```

### My evaluation

Engineering annotation (not owner evaluation): This established the portfolio direction. Subsequent source uses multilingual PHP pages. Unverified personal details still required a privacy review, so employment was removed.

## Exchange 2

| | |
| --- | --- |
| Phase (planning / implementation / testing / debugging / refactoring / review) | implementation |
| Tool and model | ChatGPT (historical exact model not independently recorded) |
| Date | 2026-12-07 |
| Context given (files, requirements, constraints) | Adapted detailed multilingual PHP/MySQL portfolio specification immediately preceding the request |

### Prompt

```text
Так вот сделай сайт
```

### Response

```text
**Сайт-портфолио про тебя готов.** Создал полноценный проект с frontend, backend и структурой базы данных.

Ismatulla Portfolio — ZIP · PHP, MySQL, HTML, CSS, JavaScript — Полный исходный код.

## Что реализовано

Современный минималистичный дизайн
Адаптация под телефон и компьютер
Английский, русский и казахский языки
Светлая и тёмная темы
Плавные анимации
Образование, навыки и опыт работы
Портфолио проектов
Контактная форма с MySQL
Настоящая авторизация администратора
Защита от SQL Injection, XSS и CSRF
README, SECURITY.md и UML-диаграммы

## Твои проекты на сайте

Smart Campus — Python · React · TypeScript
Strike Zone — Unity · C# · Multiplayer
English Battle — Python · JavaScript
Kaspi Marketplace — Java · Maven

## Результаты проверки

HTTP-тесты: 40/40 — Пройдены
Обычные страницы: 21/21 — HTTP 200
Ключи перевода: 112 — Совпадают во всех языках
Синтаксис PHP: 0 ошибок — Проверен

## Как запустить на твоём MacBook

Распакуй архив, открой папку проекта через VS Code и введи в терминале:

    php -S localhost:8000 -t public router.php

Затем открой в браузере:

**http://localhost:8000**

Если PHP не установлен:

    brew install php

## Что ещё осталось

- Добавить твою настоящую фотографию в `public/assets/img/profile.jpg`.
- Настроить MySQL и пароль администратора.
- Загрузить сайт на InfinityFree и подключить HTTPS.
- Проверить работу базы данных и внешний вид в браузере.

**Ограничения:** использовал собственный CSS вместо Tailwind. Для CSRF-защиты контактной формы применяется сессионный cookie, что отражено в политике конфиденциальности. Файл AGENTS.md не был предоставлен. Проверить MySQL и визуальное отображение в браузере в текущей среде полностью не удалось.

Дальше можем разместить сайт на InfinityFree, чтобы у тебя была публичная ссылка для сдачи преподавателю.
```

### My evaluation

Engineering annotation: the original output is preserved byte-for-byte in evidence/local/first-output.zip. Current rerun confirms 40 HTTP tests, but database integration remains unverified. This response is a visible-text transcription of cards, not a raw UI export.

## Exchange 3

| | |
| --- | --- |
| Phase (planning / implementation / testing / debugging / refactoring / review) | debugging |
| Tool and model | ChatGPT (historical exact model not independently recorded) |
| Date | 2026-12-07 |
| Context given (files, requirements, constraints) | Profile photo added to the local PHP project |

### Prompt

```text
нет я вставил фото оно не 800 на а 800 оно 560 на 570 где то что то типо того но фото не поменялось я вписал провиль джпг
```

### Response

```text
Размер **560 × 570 — совершенно нормальный**. Проблема точно не в разрешении фотографии.

Давай проверим по шагам.

### 1. Проверь название файла

Должно быть именно `profile.jpg`, а не:

- `Profile.jpg`
- `profile.jpeg`
- `profile.jpg.jpg`
- `profile.png`

### 2. Проверь расположение

В терминале VS Code, находясь в папке проекта, введи:

    ls -la public/assets/img/

Там должен отображаться `profile.jpg`.

### 3. Проверь, видит ли сайт фотографию

Открой в браузере:

http://localhost:8000/assets/img/profile.jpg

Если фотография открывается, значит путь правильный.

### 4. Обнови сайт без кеша

На Mac нажми **Cmd + Shift + R**.

Если инициалы ID всё равно остались, возможно, код сайта проверяет наличие `profile.webp` вместо `profile.jpg`.

Скинь мне результат команды из второго шага и скриншот папки `img` в VS Code. Найдём причину и исправим.
```

### My evaluation

Engineering annotation: The later owner message reports the image was inserted. The current local T-05 checks both JPEG and WebP signatures, explicit dimensions and translated alt text.

## Exchange 4

| | |
| --- | --- |
| Phase (planning / implementation / testing / debugging / refactoring / review) | debugging |
| Tool and model | ChatGPT (historical exact model not independently recorded) |
| Date | 2026-12-07 |
| Context given (files, requirements, constraints) | JPEG filename extension |

### Prompt

```text
не могу фото jpg сделать он jpeg
```

### Response

```text
.jpg и .jpeg — это один и тот же формат изображения. Конвертировать ничего не нужно, достаточно изменить расширение.

В терминале VS Code введи:

    mv public/assets/img/profile.jpeg public/assets/img/profile.jpg

Затем проверь название:

    ls public/assets/img/

Должно появиться `profile.jpg`.

После этого обнови сайт через **Cmd + Shift + R**. Фотография должна появиться вместо инициалов ID.
```

### My evaluation

Engineering annotation: This is an actual troubleshooting exchange. The subsequent user confirmed the photo was inserted. A later version includes both JPEG and WebP locally.

## Exchange 5

| | |
| --- | --- |
| Phase (planning / implementation / testing / debugging / refactoring / review) | refactoring |
| Tool and model | ChatGPT (historical exact model not independently recorded) |
| Date | 2026-12-07 |
| Context given (files, requirements, constraints) | Owner supplied a personal photo and asked for a calmer original design and clean files |

### Prompt

```text
нужно что то исправить по сайту там типо добавить хобби футбол можно играю компьютерне игры и воркаут. еще измени немного стиль а то он типичный и типо у многих похож стиль(можно какой то раслаюбляющий). самый главный критерий чтобы структура папки и файлов была удоюная. можно жанр музыки добавить то что я люблю там реп американский или хз как называется оно.
```

### Response

```text
**Обновил твой сайт.** Теперь он больше похож на персональное портфолио живого человека, а не на стандартный шаблон программиста.

Скачать Ismatulla Portfolio V2 — ZIP (680 КБ)

## 1. Новый дизайн

Выбрал расслабляющий стиль с элементами минимализма и эстетикой личного блога.

[Visual UI palette and schematic preview are not reproduced in this transcript.]

Схематичный макет нового дизайна. В самом сайте уже установлена твоя фотография.

Изменил шрифты, кнопки, композицию главной страницы, оформление фотографии и карточки проектов. Убрал типичные декоративные элементы IT-портфолио.

## 2. Добавил твои хобби

Football — Футбол
Computer games — Компьютерные игры
Street workout — Воркаут
American hip-hop — Американский рэп

Все четыре хобби добавлены на главную страницу в новый раздел **Life outside code** — «Жизнь вне кода», а также на страницу интересов. Переводы есть на всех трёх языках.

## 3. Улучшил структуру файлов

Это самое важное изменение с технической стороны. Раньше страницы находились в одном большом PHP-файле. Теперь у каждой страницы отдельный шаблон.

[File tree and location table are available in site/README.md; raw response export not available here.]

Теперь намного проще ориентироваться в коде.

## 4. Результаты проверки

HTTP-тесты — 40/40 — Пройдены
Ключи перевода — 122 — Совпадают во всех языках
PHP-файлы проверены — 55 — Без синтаксических ошибок
Твоё фото WebP — 266 КБ — Оптимизировано

## 5. Как запустить

Останови старый сервер через `Ctrl + C`, распакуй новый архив в отдельную папку, открой её в VS Code и запусти:

    php -S localhost:8000 -t public router.php

Открой localhost:8000.

Фото дополнительно вставлять не нужно — я уже добавил его в архив.

**Важно:** серверная логика, авторизация, безопасность и поддержка InfinityFree сохранены. Проверка изображения и всех страниц прошла успешно, но полноценная визуальная проверка в браузере была заблокирована средой, а MySQL ещё требует настройки. Поэтому не удаляй старую версию, пока не посмотришь новую у себя.
```

### My evaluation

Engineering annotation: Current archive confirms separate page templates and all four hobby keys in the three language files. The previous response is excerpted, not an exact complete export.

## Exchange 6

| | |
| --- | --- |
| Phase (planning / implementation / testing / debugging / refactoring / review) | testing |
| Tool and model | ChatGPT (historical exact model not independently recorded) |
| Date | 2026-12-07 |
| Context given (files, requirements, constraints) | Owner reports successful insertion of the profile photo |

### Prompt

```text
все все фото вставил
```

### Response

```text
Отлично! Теперь осталось подготовить сайт к сдаче:

- Проверить внешний вид на телефоне.
- Проверить переключение трёх языков.
- Настроить базу данных MySQL.
- Настроить вход в админ-панель и контактную форму.
- Разместить сайт на бесплатном хостинге InfinityFree.
- Подключить HTTPS.

Предлагаю сразу переходить к **InfinityFree**, чтобы у тебя появилась публичная ссылка на сайт, которую можно отправить преподавателю.
```

### My evaluation

Engineering annotation: This was a testing plan rather than executed test evidence. The later real local testing output is stored in evidence/local; the browser and database checks remain pending.

## Exchange 7

| | |
| --- | --- |
| Phase (planning / implementation / testing / debugging / refactoring / review) | review |
| Tool and model | ChatGPT (historical exact model not independently recorded) |
| Date | 2026-12-11 |
| Context given (files, requirements, constraints) | Course requires InfinityFree; user asked about Render |

### Prompt

```text
давай на он редер сайт у нас статистичный или динамичный
```

### Response

```text
Наш сайт **динамический (Dynamic Website)**, хотя большая часть его контента не меняется.

В нём используются:
- **PHP** — генерация страниц и переключение языков на сервере.
- **MySQL** — хранение сообщений контактной формы.
- **PHP Sessions** — авторизация администратора.
- **HTML, CSS, JavaScript** — интерфейс, анимации и переключение темы.

Поэтому на Render нельзя просто выбрать **Static Site** и загрузить текущий проект. Нужно выбрать **Web Service** с Docker.

На Render PHP запускается через Docker, а бесплатная база данных у них — PostgreSQL, не MySQL. Для сохранения контактной формы и авторизации понадобится отдельная MySQL-база либо адаптация кода под PostgreSQL.

## Давай задеплоим на Render

Открой Render Dashboard и нажми **New → Web Service**.

Настройки будут следующими:

| Настройка | Значение |
|---|---|
| Name | dulat-portfolio |
| Language | Docker |
| Instance Type | Free |
| Branch | tsis-01 |
| Root Directory | `tsis-01/site` |
| Dockerfile Path | `./Dockerfile` |

Нам ещё нужно добавить `Dockerfile`, адаптировать перенаправление HTTPS и настроить базу данных.

**Важно:** Render технически подходит, но не соответствует обязательному требованию преподавателя об InfinityFree. За деплой могут снять балл.

Пока ничего не оплачивай и не нажимай Deploy. Сначала подключим репозиторий и подготовим код под Render.
```

### My evaluation

Engineering annotation: The Render alternative conflicts with the hosting criterion, so the current release retains PHP/MySQL and targets InfinityFree. No external deployment was confirmed.

## Exchange 8

| | |
| --- | --- |
| Phase (planning / implementation / testing / debugging / refactoring / review) | review |
| Tool and model | ChatGPT (historical exact model not independently recorded) |
| Date | 2026-12-11 |
| Context given (files, requirements, constraints) | Question about GitHub submission format |

### Prompt

```text
я же еще на засабмитил его в гитхаб и преподу что надо скидывать ссылку на сайт или пул реквест
```

### Response

```text
Преподавателю нужно отправить **ссылку на Pull Request (PR), а не напрямую на сайт.**

В инструкции это чётко указано.

## Что делаем по порядку

1. Открываем твой существующий репозиторий `se-practice`.
2. Создаём ветку `tsis-01`.
3. Добавляем папку `tsis-01` со следующей структурой:

    se-practice/
    └── tsis-01/
        ├── site/
        ├── design/
        ├── evidence/
        ├── tests/
        ├── report.md
        ├── ai-evidence.md
        ├── AI_USAGE.md
        └── submission.yml

4. Делаем коммиты по пяти Checkpoints.
5. Создаём Pull Request из `tsis-01` в `main`.
6. Деплоим сайт и добавляем публичную ссылку в первую строку описания PR.
7. Запускаем checker и validator.
8. Создаём тег `tsis-01-release`.
9. Отправляем ссылку на PR преподавателю через Teams.

## Как должен выглядеть Pull Request

**Название:** TSIS 01 - Personal Website

**Описание:** в первой строке публичная HTTPS-ссылка на сайт, далее описание выполненной работы.

**Важно:** PR нельзя мержить или закрывать до выставления оценки. Хостинг по заданию — InfinityFree, хотя технически Render тоже можно использовать с доработкой проекта.

## Начинаем прямо сейчас

Открой свой `se-practice` в VS Code и введи:

    git status
    git branch

Скинь результат. Будем делать через терминал, как предыдущие SIS и WEEK-практики. Отдельный репозиторий для сайта создавать не нужно.
```

### My evaluation

Engineering annotation: This matches the handout. CP1–CP4 were subsequently created and pushed to origin/tsis-01 on 2026-12-11. The checkpoint hashes are in report.md. The PR and release are not yet confirmed.
