<doctype html>
    <html lang ="ru">
        <head>
            <title>Массивы</title>
</head>
<body>
<?php
	// двумерный ассоциативный массив альбомов группы Pink Floyd
	$pink_floyd_multidimensional = [
		[
			"id" => 1,
		"name" => "Atom Heart Mother",
		"date" => "10 октября 1970",
		"label" => ["EMI, Harvest, Capitol"],
		"format" => ["LP", "CD"],
		"status" => ["Золотой" => "(USA)"]
		],
	["id" => 2,
		"name" => "Meddle",
		"date" => "30 октября 1971",
		"label" => ["EMI", "Harvest", "Capitol"],
		"format" => ["Vinyl", "Кассета", "CD"],
		"status" => ["Платиновый" => "(USA)"]
	],
	["id" => 3,
		"name" => "The dark Side of the Moon",
		"date" => "17 марта 1973",
		"label" => ["EMI", "Harvest", "Capitol"],
		"format" => ["LP", "Кассета", "CD","SACD"],
		"status" => ["Платиновый" => "(USA)", "(GBR)" => "Платиновый", "(CAN)" => "Бриллиантовый"]
	]
];
echo "<h3>Многомерный массив (атомарные значения)</h3>";
echo "<pre>";
print_r($pink_floyd_multidimensional);
echo "</pre>"
?>
</body>
</html>