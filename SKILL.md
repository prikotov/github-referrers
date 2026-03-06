---
name: github-referrers
description: Источники трафика репозиториев из GitHub API
---

## Когда использовать

- Анализ источников трафика
- Откуда приходят посетители
- Популярные пути в репозитории

## Запуск

```bash
php .opencode/skills/github-referrers/referrers.php [опции]
```

### Опции

| Опция | Сокращение | Описание | Значения | По умолчанию |
|-------|------------|----------|----------|--------------|
| `--repo` | `-r` | Репозиторий из конфига | имя или owner/repo | default_repo |
| `--type` | `-t` | Тип данных | `referrers`, `paths`, `all` | `all` |
| `--limit` | `-l` | Лимит записей | число | все записи |

### Примеры

```bash
# Все данные для default_repo
php .opencode/skills/github-referrers/referrers.php

# Для конкретного репозитория
php .opencode/skills/github-referrers/referrers.php --repo my-project

# Только рефереры
php .opencode/skills/github-referrers/referrers.php -t referrers

# Только пути, топ-10
php .opencode/skills/github-referrers/referrers.php -t paths -l 10

# Для репозитория по полному пути
php .opencode/skills/github-referrers/referrers.php --repo username/repo
```

## Результат

`github_reports/YYYY-MM-DD/`:
- `github_referrers_YYYY-MM-DD_HH-MM-SS.csv` / `.md` — источники трафика
- `github_paths_YYYY-MM-DD_HH-MM-SS.csv` / `.md` — популярные страницы

### Поля в отчёте referrers

| Поле | Описание |
|------|----------|
| `referrer` | Источник трафика |
| `views` | Просмотров |
| `unique` | Уникальные посетители |

### Поля в отчёте paths

| Поле | Описание |
|------|----------|
| `path` | Путь к файлу/странице |
| `title` | Заголовок (если есть) |
| `views` | Просмотров |
| `unique` | Уникальные посетители |

## Ограничения

⚠️ GitHub API возвращает максимум 10 записей для popular referrers/paths. Данные доступны только за последние 14 дней.
