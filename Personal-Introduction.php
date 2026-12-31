<?php
// =================================
// Personal Introduction
// Created by Farshid Hosseini
// =================================

$name = "Farshid Hosseini";
$username = "MfarshidH";
$field = "Computer Engineering Student";

$interests = [
    "Programming",
    "Web Development",
    "Artificial Intelligence"
];

$socialMedia = [
    "GitHub" => "https://github.com/MfarshidH",
    "Instagram" => "https://www.instagram.com/m_farshid_h",
    "Telegram" => "https://t.me/M_farshid_H",
    "X" => "https://x.com/M_farshid_H"
];

echo "================================\n";
echo "       PERSONAL INTRODUCTION\n";
echo "================================\n\n";

echo "Name: $name\n";
echo "Username: $username\n";
echo "Field: $field\n";

echo "\nMy Interests:\n";

foreach ($interests as $index => $interest) {
    echo ($index + 1) . ". $interest\n";
}

echo "\nSocial Media:\n";

foreach ($socialMedia as $platform => $link) {
    echo "$platform: $link\n";
}

echo "\n================================\n";
echo "     Thanks for Visiting!\n";
echo "================================\n";
?>
