---
name: github-referrers
description: Источники трафика репозиториев из GitHub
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
# Все данные
php .opencode/skills/github-referrers/referrers.php

# Для конкретного репозитория
php .opencode/skills/github-referrers/referrers.php --repo my-project

# Только рефереры
php .opencode/skills/github-referrers/referrers.php -t referrers

# Только пути, топ-10
php .opencode/skills/github-referrers/referrers.php -t paths -l 10
```

## Результат

`github_reports/YYYY-MM-DD/`:
- `github_referrers_YYYY-MM-DD_HH-MM-SS.csv` / `.md`
- `github_paths_YYYY-MM-DD_HH-MM-SS.csv` / `.md`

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
