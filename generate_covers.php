<?php
// Script untuk generate sample book covers sebagai SVG
$storagePath = __DIR__ . '/storage/app/public/book-covers';

// Create directory if not exists
if (!is_dir($storagePath)) {
    mkdir($storagePath, 0755, true);
}

// Book data dengan warna gradient
$books = [
    ['title' => 'Laskar Pelangi', 'color1' => '#FF6B6B', 'color2' => '#FFE66D'],
    ['title' => 'Bumi', 'color1' => '#4ECDC4', 'color2' => '#44A08D'],
    ['title' => 'Ayat-Ayat Cinta', 'color1' => '#F38181', 'color2' => '#AA96DA'],
    ['title' => 'Pergi', 'color1' => '#FCBAD3', 'color2' => '#A6C0FE'],
    ['title' => 'Filosofi Teras', 'color1' => '#FA709A', 'color2' => '#FEE140'],
    ['title' => 'Matahari', 'color1' => '#FFD89B', 'color2' => '#19547B'],
    ['title' => 'Negeri Para Bedebah', 'color1' => '#13547A', 'color2' => '#80D0C7'],
    ['title' => 'Sang Pemimpi', 'color1' => '#667eea', 'color2' => '#764ba2'],
];

foreach ($books as $index => $book) {
    $filename = ($index + 1) . '.svg';
    $filepath = $storagePath . '/' . $filename;
    
    // Create SVG with gradient
    $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="220" height="300" viewBox="0 0 220 300">
    <defs>
        <linearGradient id="grad' . $index . '" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" style="stop-color:' . $book['color1'] . ';stop-opacity:1" />
            <stop offset="100%" style="stop-color:' . $book['color2'] . ';stop-opacity:1" />
        </linearGradient>
    </defs>
    <rect width="220" height="300" fill="url(#grad' . $index . ')"/>
    <text x="110" y="120" font-size="48" font-weight="bold" text-anchor="middle" fill="white" font-family="Arial, sans-serif" dominant-baseline="central">📚</text>
    <text x="110" y="200" font-size="13" font-weight="bold" text-anchor="middle" fill="white" font-family="Arial, sans-serif" dominant-baseline="central">
        <tspan x="110">' . htmlspecialchars(substr($book['title'], 0, 18)) . '</tspan>
    </text>
</svg>';
    
    file_put_contents($filepath, $svg);
    echo "Generated: " . $filename . "\n";
}

echo "\n✅ Book covers generation completed!\n";
?>
