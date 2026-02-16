<?php

$jsonData = file_get_contents('dataset.json');
$data = json_decode($jsonData, true);

$bigFamilies = [];

foreach ($data as $person) {
    
    
    $childrenCount = count($person['children']);
    
  
    if ($childrenCount >= 3) {
        $bigFamilies[] = $person;
    }
}

echo "\nBIG FAMILIES (3 OR MORE CHILDREN)\n";
echo "Found " . count($bigFamilies) . " people with 3 or more children:\n\n";

foreach ($bigFamilies as $person) {
    
    echo "Name: " . $person['first_name'] . " " . $person['middle_name'] . " " . $person['last_name'] . "\n";
    echo "Number of Children: " . count($person['children']) . "\n";
    echo "\n";
    
}

?>
