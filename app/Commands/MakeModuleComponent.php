<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\CLI\GeneratorTrait;

class MakeModuleComponent extends BaseCommand
{
    use GeneratorTrait;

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
    protected $name = 'make:module:component';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Creates a new component (controller, model, etc.) inside a specific module.';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'make:module:component <component> <ModuleName> <ComponentName>';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [
        'component'     => 'The type of component to create (e.g., controller, model).',
        'ModuleName'    => 'The name of the existing module.',
        'ComponentName' => 'The name of the component file to create.',
    ];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [
        '--suffix' => 'Append the component type to the class name (e.g., Controller, Model). Default: true',
    ];

    /**
     * Actually execute a command.
     */
    public function run(array $params)
    {
        $component = strtolower($params[0] ?? '');
        $moduleName = $params[1] ?? null;
        $componentName = $params[2] ?? null;

        if (!$component || !$moduleName || !$componentName) {
            CLI::error("Component type, Module name, and Component name are required.");
            CLI::write("Usage: " . $this->usage);
            return;
        }
        
        // Capitalize names for class and directory standards
        $moduleName = ucfirst($moduleName);
        $componentName = ucfirst($componentName);

        // Define component paths and suffixes
        $validComponents = [
            'controller' => ['path' => 'Controllers', 'suffix' => 'Controller'],
            'model'      => ['path' => 'Models', 'suffix' => 'Model'],
            'migration'  => ['path' => 'Database/Migrations', 'suffix' => ''],
            'seeder'     => ['path' => 'Database/Seeds', 'suffix' => 'Seeder'],
            'view'       => ['path' => 'Views', 'suffix' => ''],
        ];

        if (!array_key_exists($component, $validComponents)) {
            CLI::error("Invalid component type '{$component}'. Valid types are: " . implode(', ', array_keys($validComponents)));
            return;
        }

        $modulePath = APPPATH . 'Modules/' . $moduleName;

        if (!is_dir($modulePath)) {
            CLI::error("Module '{$moduleName}' does not exist. Please create it first with 'php spark make:module {$moduleName}'.");
            return;
        }

        $info = $validComponents[$component];
        $componentPath = $modulePath . '/' . $info['path'];
        $suffix = $this->getOption('suffix') ? $info['suffix'] : '';
        $className = $componentName . $suffix;
        $namespace = "App\\Modules\\{$moduleName}\\" . str_replace('/', '\\', $info['path']);

        // For views, we just create an empty file.
        if ($component === 'view') {
            $filePath = $componentPath . '/' . strtolower($componentName) . '.php';
            if (file_exists($filePath)) {
                CLI::error("View '{$componentName}' already exists in module '{$moduleName}'.");
                return;
            }
            if (!is_dir($componentPath)) {
                mkdir($componentPath, 0755, true);
            }
            file_put_contents($filePath, "<!-- View for {$componentName} in module {$moduleName} -->");
            CLI::write("Created view: " . str_replace(APPPATH, 'app/', $filePath), 'green');
            return;
        }

        $filePath = $componentPath . '/' . $className . '.php';
        
        if (file_exists($filePath)) {
            CLI::error(ucfirst($component) . " '{$className}' already exists.");
            return;
        }

        $template = $this->getTemplate($component);
        $content = str_replace(
            ['{namespace}', '{class}'],
            [$namespace, $className],
            $template
        );
        
        // Specific replacements for models
        if ($component === 'model') {
            $content = str_replace('{table}', strtolower($componentName) . 's', $content);
        }

        // Create directory if it doesn't exist and write the file
        if (!is_dir($componentPath)) {
            mkdir($componentPath, 0755, true);
        }

        if (file_put_contents($filePath, $content) !== false) {
            CLI::write("Created {$component}: " . str_replace(APPPATH, 'app/', $filePath), 'green');
        } else {
            CLI::error("Error creating file: {$filePath}");
        }
    }

    /**
     * Gets the template for the component.
     */
    protected function getTemplate(string $component): string
    {
        switch ($component) {
            case 'controller':
                return <<<'EOT'
<?php

namespace {namespace};

use App\Controllers\BaseController;

class {class} extends BaseController
{
    public function index()
    {
        //
    }
}
EOT;
            case 'model':
                return <<<'EOT'
<?php

namespace {namespace};

use CodeIgniter\Model;

class {class} extends Model
{
    protected $table            = '{table}';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
}
EOT;
            // Add other templates (migration, seeder) if needed
            default:
                // Fallback for simplicity. In a real scenario, you'd have templates for each.
                return "<?php\n\nnamespace {namespace};\n\nclass {class}\n{\n    //\n}\n";
        }
    }
}
