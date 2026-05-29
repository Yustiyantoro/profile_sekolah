<?php
$log_path = 'C:\Users\rocky\.gemini\antigravity\brain\41280b9a-1405-4fdb-9283-ecfe2cd4e625\.system_generated\logs\transcript.jsonl';
if (!file_exists($log_path)) {
    die("File not found");
}

$file = fopen($log_path, 'r');
$line = fgets($file);
fclose($file);

$data = json_decode($line, true);
$content = $data['content'] ?? '';

echo "=== EXTRACTED SCORES ===\n";
// Let's find patterns like: <div class="score-label">Category</div> ... <div class="score-val">Value</div>
// Or match anything inside score-row
preg_match_all('/<div class="score-row">.*?<div class="score-label">(.*?)<\/div>.*?<div class="score-val.*?">(.*?)<\/div>/s', $content, $matches, PREG_SET_ORDER);
foreach ($matches as $match) {
    echo "Category: " . trim(strip_tags($match[1])) . " | Score: " . trim(strip_tags($match[2])) . "\n";
}

echo "\n=== EXTRACTED CRITICAL ISSUES ===\n";
// Let's search for tags like tag-critical or tag-warning
preg_match_all('/<div class="issue-card">.*?<span class="issue-tag (tag-critical|tag-warning|tag-info)">(.*?)<\/span>.*?<div class="issue-title">(.*?)<\/div>.*?<div class="issue-body">(.*?)<\/div>/s', $content, $issues, PREG_SET_ORDER);
foreach ($issues as $issue) {
    echo "Tag: " . trim($issue[2]) . "\n";
    echo "Title: " . trim($issue[3]) . "\n";
    echo "Body: " . trim(strip_tags($issue[4])) . "\n\n";
}
?>
