<?php
namespace System;
class File{
    /**
     * Directory Sparetor
     * @const ds
     */
    const DS = DIRECTORY_SEPARATOR;
    /**
     * Root Path
     * @var string
     */
    private $root;
    /**
     * Constructor
     * @param string $root
    */
    public function __construct($root)
    {
        $this->root = $root;
    }    
    /**
     * Check if file path Exists
     * @param string $file
     * @return bool
     */
    public function exists($file)
    {
        return file_exists($file);
    }
    /**
     * Require the given file
     * @param string $file
     * @return void
     */
    public function require($file)
    {
        require $file;
    }
    /**
     * Generate the path of the file in vendor folder
     * @param string $path
     * @return string
     */
    public function toVendor($path)
    {
        return $this->to('vendor/'.$path);
    }
    /**
     * generate the full path of the given path
     * @param string $path
     * @return string
     */
    public function to($path)
    {
        return $this->root.static::DS.str_replace(['/','\\'],static::DS,$path);
    }

}