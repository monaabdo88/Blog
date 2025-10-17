<?php 
namespace System;
class Application{
    /**
     * Container
     * @var array $container
     */
    private $container = [];
    /**
     * Constructor
     * @var /System/File $file
     */
    public function __construct(File $file)
    {
        $this->share('file' , $file);
        $this->registerClasses();
        $this->loadHelpers();
        pre($file);
    }
    /**
     * Register Classes in spl autoload register
     * @return void
     */
    private function registerClasses()
    {
        spl_autoload_register([$this , 'load']);
    }
    /**
     * Load class through autoloading
     * @param string $class
     * @return void
     */
    public function load($class)
    {
        if(strpos($class,'App') === 0)
        {
            $file = $this->file->to($class.'.php');
        }
        else{
            //get file from vendor
            $file = $this->file->toVendor($class. '.php');
        }
        if($this->file->exists($file))
        {
            $this->file->require($file);
        }
    }
    /**
     * Get shared Value
     * @param string $key
     * @return mixed
     */
    public function get($key)
    {
        return ($this->container[$key]) ? $this->container[$key] : null ; 
    }
    /**
     * Get shared value dynamiclly
     * @param string $key
     * @return mixed
     */
    public function __get($key)
    {
        return $this->get($key);
    }
    /**
     * share the given value via application
     * @param string $key
     * @param mixed $value
     * @return mixed
     */
    public function share($key , $value)
    {
        $this->container[$key] = $value;
    }
    /**
     * Load Helpers From Folder
     * @return void
     */
    private function loadHelpers()
    {
        $this->file->require($this->file->toVendor('helper.php'));
    }
}