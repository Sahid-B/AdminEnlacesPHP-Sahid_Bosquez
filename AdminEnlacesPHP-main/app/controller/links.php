<?php
$title = "Proyectos";

// Definimos un arreglo bidimensional asociativo donde cada clave es una
// categoría y su valor es un arreglo indexado de enlaces. Cada enlace es
// un arreglo asociativo con 'url' y 'descripcion'.
$enlacesCategorizados = [
	"Herramientas de Desarrollo" => [
		[
			"url" => "https://git-scm.com/",
			"descripcion" => "Sistema de control de versiones distribuido."
		],
		[
			"url" => "https://code.visualstudio.com/",
			"descripcion" => "Editor de código fuente ligero pero potente."
		]
	],
	"Recursos Educativos" => [
		[
			"url" => "https://www.php.net/manual/es/",
			"descripcion" => "Manual oficial de PHP en español."
		],
		[
			"url" => "https://developer.mozilla.org/es/docs/Web",
			"descripcion" => "Recursos para desarrolladores web, por desarrolladores."
		]
	],
	"Frameworks PHP" => [
		[
			"url" => "https://laravel.com/",
			"descripcion" => "Un framework de aplicaciones web con una sintaxis expresiva y elegante."
		],
		[
			"url" => "https://symfony.com/",
			"descripcion" => "Un conjunto de componentes PHP reutilizables."
		]
	]
];

// Pasamos el arreglo categorizado a la vista para su renderizado.
require __DIR__ . '/../../resources/links.template.php';