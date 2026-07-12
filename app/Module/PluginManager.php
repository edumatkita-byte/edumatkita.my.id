<?php
namespace App\Module;

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

class PluginManager
{
    private $app;

    /**
     * @var PluginManager
     */
    private static $instance = null;

    /**
     * @var string
     */
    protected $pluginDirectory;

    /**
     * @var array
     */
    protected $plugins = [];

    /**
     * @var array
     */
    protected $classMap = [];

    /**
     * PluginManager constructor.
     *
     * @param $app
     */
    public function __construct($app)
    {
        $this->app             = $app;
        $this->pluginDirectory = $app->path() . DIRECTORY_SEPARATOR . 'Plugins';
        $this->bootPlugins();

        $this->registerClassLoader();
    }

    /**
     * Registers plugin autoloader.
     */
    private function registerClassLoader()
    {
        spl_autoload_register([new ClassLoader($this), 'loadClass'], true, true);
    }

    /**
     * @param $app
     * @return PluginManager
     */
    public static function getInstance($app)
    {
        if (is_null(self::$instance)) {
            self::$instance = new self($app);
        }

        return self::$instance;
    }

    protected function bootPlugins()
    {
        $lms_version = config('app.version');

        $pluginRoots = [
            $this->app->path() . DIRECTORY_SEPARATOR . 'Plugins',
            base_path('Plugins'),
            base_path('public' . DIRECTORY_SEPARATOR . 'Plugins'),
            base_path('public_html' . DIRECTORY_SEPARATOR . 'Plugins'),
        ];

        // Ensure we also check the framework's public path (covers hosts using
        // public_html or custom public folders).
        try {
            if (method_exists($this->app, 'publicPath')) {
                $publicPlugins = $this->app->publicPath() . DIRECTORY_SEPARATOR . 'Plugins';
                if (!in_array($publicPlugins, $pluginRoots)) {
                    $pluginRoots[] = $publicPlugins;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        foreach ($pluginRoots as $pluginDirectory) {
            if (!is_dir($pluginDirectory)) {
                continue;
            }

            foreach (Finder::create()->in($pluginDirectory)->directories()->depth(0) as $dir) {
                /** @var SplFileInfo $dir */
                $directoryName = $dir->getBasename();

                $pluginClass = $this->getPluginClassNameFromDirectory($directoryName);

                // Try to explicitly require a plugin bootstrap file if present so
                // the class becomes available even if Composer's autoload
                // still points to another path (common on some shared hosts).
                $dirPath = $dir->getRealPath();
                $candidates = [
                    $dirPath . DIRECTORY_SEPARATOR . $directoryName . 'Plugin.php',
                    $dirPath . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . $directoryName . 'Plugin.php',
                ];

                try {
                    foreach (Finder::create()->files()->in($dirPath)->name('*Plugin.php')->depth(0) as $f) {
                        $candidates[] = $f->getRealPath();
                    }
                } catch (\InvalidArgumentException $e) {
                    // ignore finder errors for weird folder structures
                }

                foreach ($candidates as $file) {
                    if (file_exists($file)) {
                        try {
                            require_once $file;
                        } catch (\Throwable $e) {
                            // ignore failures to require; we'll handle by class_exists
                        }
                        break;
                    }
                }

                if (!class_exists($pluginClass)) {
                    // Skip directories that don't contain a plugin class.
                    continue;
                }

                try {
                    $plugin = $this->app->makeWith($pluginClass, [$this->app]);
                } catch (\ReflectionException $e) {
                    dd('Plugin ' . $directoryName . ' could not be booted: "' . $e->getMessage() . '"');
                    exit;
                }

                if (!($plugin instanceof PluginBase)) {
                    dd('Plugin ' . $directoryName . ' must extends the Plugin Base Class');
                }

                if ($plugin->activated){
                    if (version_compare($plugin->lms_version, $lms_version,'>')){
                        add_action('admin_notices', function ()use($plugin, $lms_version){
                            echo "<div class='alert alert-warning d-flex'> <p class='mb-0 mr-2' style='font-size: 35px; line-height: 1'><i class='la la-info-circle'></i></p> <p class='mb-0'> Edumatkita LMS is running version {$lms_version} but {$plugin->name} requires at least {$plugin->lms_version}, in order to use <strong>{$plugin->name} Plugin</strong>, please update your Teachiy LMS version.  </p> </div>";
                        });
                    }else {
                        $plugin->boot();
                    }
                }

                $this->plugins[$plugin->slug] = $plugin;
            }
        }
    }

    /**
     * @param $directory
     * @return string
     */
    protected function getPluginClassNameFromDirectory($directory)
    {
        return "App\\Plugins\\${directory}\\${directory}Plugin";
    }

    /**
     * @return array
     */
    public function getClassMap()
    {
        return $this->classMap;
    }

    /**
     * @param array $classMap
     * @return $this
     */
    public function setClassMap($classMap)
    {
        $this->classMap = $classMap;

        return $this;
    }

    /**
     * @param $classNamespace
     * @param $storagePath
     */
    public function addClassMapping($classNamespace, $storagePath)
    {
        $this->classMap[$classNamespace] = $storagePath;
    }

    /**
     * @return array
     */
    public function getPlugins()
    {
        return $this->plugins;
    }

    /**
     * @return string
     */
    public function getPluginDirectory()
    {
        return $this->pluginDirectory;
    }

}
