<?php

class SubSubmodulo extends TRecord
{
    const TABLENAME  = 'sub_submodulo';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    private $submodulo;

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('submodulo_id');
        parent::addAttribute('nome');
            
    }

    /**
     * Method set_submodulo
     * Sample of usage: $var->submodulo = $object;
     * @param $object Instance of Submodulo
     */
    public function set_submodulo(Submodulo $object)
    {
        $this->submodulo = $object;
        $this->submodulo_id = $object->id;
    }

    /**
     * Method get_submodulo
     * Sample of usage: $var->submodulo->attribute;
     * @returns Submodulo instance
     */
    public function get_submodulo()
    {
    
        // loads the associated object
        if (empty($this->submodulo))
            $this->submodulo = new Submodulo($this->submodulo_id);
    
        // returns the associated object
        return $this->submodulo;
    }

    
}

