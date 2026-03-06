<?php

require_once __DIR__ . '/../github-core/GitHubClient.php';

GitHubClient::checkGitignore();
$config = GitHubClient::loadConfig();

function parseArgs(array $argv): array
{
    $result = [
        'repo' => null,
        'type' => 'all',
        'limit' => null
    ];
    
    $i = 1;
    while ($i < count($argv)) {
        $arg = $argv[$i];
        
        if (in_array($arg, ['--repo', '-r']) && isset($argv[$i + 1])) {
            $result['repo'] = $argv[++$i];
        } elseif (in_array($arg, ['--type', '-t']) && isset($argv[$i + 1])) {
            $result['type'] = $argv[++$i];
        } elseif (in_array($arg, ['--limit', '-l']) && isset($argv[$i + 1])) {
            $result['limit'] = (int)$argv[++$i];
        }
        $i++;
    }
    
    return $result;
}

$args = parseArgs($argv);
$repoFullName = GitHubClient::getRepoFromConfig($config, $args['repo']);

$client = new GitHubClient(
    $config['token'],
    $repoFullName,
    $args['repo'] ?? $config['default_repo'] ?? null
);

function getReferrersData(GitHubClient $client): array
{
    $data = $client->request("/repos/{$client->getRepo()}/traffic/popular/referrers");
    
    $result = [];
    foreach ($data ?? [] as $item) {
        $result[] = [
            'referrer' => $item['referrer'] ?? 'Direct',
            'views' => $item['count'],
            'unique' => $item['uniques']
        ];
    }
    
    return $result;
}

function getPathsData(GitHubClient $client): array
{
    $data = $client->request("/repos/{$client->getRepo()}/traffic/popular/paths");
    
    $result = [];
    foreach ($data ?? [] as $item) {
        $result[] = [
            'path' => $item['path'],
            'title' => $item['title'] ?? '',
            'views' => $item['count'],
            'unique' => $item['uniques']
        ];
    }
    
    return $result;
}

$reportPath = GitHubClient::createReportDir();
$timestamp = GitHubClient::getFileTimestamp();

echo "\n  Папка отчёта: github_reports/" . basename($reportPath) . "\n";
echo "  Репозиторий: {$client->getRepo()}\n\n";

if ($args['type'] === 'all' || $args['type'] === 'referrers') {
    $referrers = getReferrersData($client);
    
    if ($args['limit'] !== null && $args['limit'] > 0) {
        $referrers = array_slice($referrers, 0, $args['limit']);
    }
    
    $title = "Источники трафика: {$client->getRepo()}";
    
    GitHubClient::saveCsv($referrers, "$reportPath/github_referrers_$timestamp.csv");
    GitHubClient::saveMarkdown($referrers, "$reportPath/github_referrers_$timestamp.md", $title);
    
    echo "  Рефереры:\n";
    if (!empty($referrers)) {
        foreach (array_slice($referrers, 0, 5) as $ref) {
            echo "    - {$ref['referrer']}: {$ref['views']} ({$ref['unique']} уникальных)\n";
        }
        if (count($referrers) > 5) {
            echo "    - ... и ещё " . (count($referrers) - 5) . "\n";
        }
    } else {
        echo "    - Нет данных\n";
    }
    echo "\n";
}

if ($args['type'] === 'all' || $args['type'] === 'paths') {
    $paths = getPathsData($client);
    
    if ($args['limit'] !== null && $args['limit'] > 0) {
        $paths = array_slice($paths, 0, $args['limit']);
    }
    
    $title = "Популярные пути: {$client->getRepo()}";
    
    GitHubClient::saveCsv($paths, "$reportPath/github_paths_$timestamp.csv");
    GitHubClient::saveMarkdown($paths, "$reportPath/github_paths_$timestamp.md", $title);
    
    echo "  Популярные пути:\n";
    if (!empty($paths)) {
        foreach (array_slice($paths, 0, 5) as $path) {
            $displayPath = strlen($path['path']) > 50 ? substr($path['path'], 0, 47) . '...' : $path['path'];
            echo "    - $displayPath: {$path['views']}\n";
        }
        if (count($paths) > 5) {
            echo "    - ... и ещё " . (count($paths) - 5) . "\n";
        }
    } else {
        echo "    - Нет данных\n";
    }
    echo "\n";
}

echo "  Создано файлов в github_reports/" . basename($reportPath) . "/\n";
