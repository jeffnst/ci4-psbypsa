<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class MakeModule extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'Development';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'make:module';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Creates a new module structure with basic files.';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'make:module <ModuleName>';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [
        'ModuleName' => 'The name of the module to create.',
    ];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        $moduleName = $params[0] ?? null;

        if (!$moduleName) {
            CLI::error("Module name is required.");
            CLI::write("Usage: " . $this->usage);
            return;
        }

        // Konversi ke format PascalCase
        $moduleName = ucfirst($moduleName);
        $basePath = APPPATH . 'Modules/' . $moduleName;

        if (is_dir($basePath)) {
            CLI::error("Module '{$moduleName}' already exists.");
            return;
        }

        CLI::write("Creating module '{$moduleName}'...", 'yellow');

        // Daftar direktori yang akan dibuat
        $directories = [
            'Config',
            'Controllers',
            'Database/Migrations',
            'Database/Seeds',
            'Helpers',
            'Language/en',
            'Models',
            'Views',
        ];

        // Membuat direktori
        foreach ($directories as $dir) {
            $path = $basePath . '/' . $dir;
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
                CLI::write("Created directory: " . str_replace(APPPATH, 'app/', $path), 'green');
            }
        }

        // Membuat file boilerplate
        $this->createBoilerplateFiles($moduleName, $basePath);

        CLI::write("Module '{$moduleName}' created successfully!", 'light_green');
    }

    protected function createBoilerplateFiles(string $moduleName, string $basePath)
    {
        $placeholders = ['{{moduleName}}', '{{moduleNameLower}}'];
        $replacements = [$moduleName, strtolower($moduleName)];

        // 1. Controller
        $controllerTemplate = <<<'EOT'
<?php

namespace App\Modules\{{moduleName}}\Controllers;

use App\Controllers\BaseController;

class {{moduleName}}Controller extends BaseController
{
    public function index()
    {
        return view('App\Modules\{{moduleName}}\Views\index');
    }
}

EOT;
        $controllerContent = str_replace($placeholders, $replacements, $controllerTemplate);
        file_put_contents($basePath . '/Controllers/' . $moduleName . 'Controller.php', $controllerContent);
        CLI::write("Created file: " . str_replace(APPPATH, 'app/', $basePath . '/Controllers/' . $moduleName . 'Controller.php'), 'green');

        // 2. Model
        $modelTemplate = <<<'EOT'
<?php

namespace App\Modules\{{moduleName}}\Models;

use CodeIgniter\Model;

class {{moduleName}}Model extends Model
{
    protected $table = '{{moduleNameLower}}';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
EOT;
        $modelContent = str_replace($placeholders, $replacements, $modelTemplate);
        file_put_contents($basePath . '/Models/' . $moduleName . 'Model.php', $modelContent);
        CLI::write("Created file: " . str_replace(APPPATH, 'app/', $basePath . '/Models/' . $moduleName . 'Model.php'), 'green');

        // 3. Routes
        $routesTemplate = <<<'EOT'
<?php

namespace App\Modules\{{moduleName}}\Config;

$routes->group('{{moduleNameLower}}', ['namespace' => 'App\Modules\{{moduleName}}\Controllers'], function ($routes) {
    $routes->get('/', '{{moduleName}}Controller::index');
});
EOT;
        $routesContent = str_replace($placeholders, $replacements, $routesTemplate);
        file_put_contents($basePath . '/Config/Routes.php', $routesContent);
        CLI::write("Created file: " . str_replace(APPPATH, 'app/', $basePath . '/Config/Routes.php'), 'green');

        // 4. View
        $viewTemplate = <<<'EOT'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to {{moduleName}}</title>
</head>
<body>
    <h1>This is the index view of the {{moduleName}} module.</h1>
</body>
</html>
EOT;
        $viewContent = str_replace($placeholders, $replacements, $viewTemplate);
        file_put_contents($basePath . '/Views/index.php', $viewContent);
        CLI::write("Created file: " . str_replace(APPPATH, 'app/', $basePath . '/Views/index.php'), 'green');
    }
}