<?php

class Submodulo extends TRecord
{
    const TABLENAME  = 'submodulo';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    private $modulo;

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('modulo_id');
        parent::addAttribute('nome');
            
    }

    /**
     * Method set_modulo
     * Sample of usage: $var->modulo = $object;
     * @param $object Instance of Modulo
     */
    public function set_modulo(Modulo $object)
    {
        $this->modulo = $object;
        $this->modulo_id = $object->id;
    }

    /**
     * Method get_modulo
     * Sample of usage: $var->modulo->attribute;
     * @returns Modulo instance
     */
    public function get_modulo()
    {
    
        // loads the associated object
        if (empty($this->modulo))
            $this->modulo = new Modulo($this->modulo_id);
    
        // returns the associated object
        return $this->modulo;
    }

    /**
     * Method getSubSubmodulos
     */
    public function getSubSubmodulos()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('submodulo_id', '=', $this->id));
        return SubSubmodulo::getObjects( $criteria );
    }

    public function set_sub_submodulo_submodulo_to_string($sub_submodulo_submodulo_to_string)
    {
        if(is_array($sub_submodulo_submodulo_to_string))
        {
            $values = Submodulo::where('id', 'in', $sub_submodulo_submodulo_to_string)->getIndexedArray('nome', 'nome');
            $this->sub_submodulo_submodulo_to_string = implode(', ', $values);
        }
        else
        {
            $this->sub_submodulo_submodulo_to_string = $sub_submodulo_submodulo_to_string;
        }

        $this->vdata['sub_submodulo_submodulo_to_string'] = $this->sub_submodulo_submodulo_to_string;
    }

    public function get_sub_submodulo_submodulo_to_string()
    {
        if(!empty($this->sub_submodulo_submodulo_to_string))
        {
            return $this->sub_submodulo_submodulo_to_string;
        }
    
        $values = SubSubmodulo::where('submodulo_id', '=', $this->id)->getIndexedArray('submodulo_id','{submodulo->nome}');
        return implode(', ', $values);
    }

    /**
     * Method onBeforeDelete
     */
    public function onBeforeDelete()
    {
            

        if(SubSubmodulo::where('submodulo_id', '=', $this->id)->first())
        {
            throw new Exception("Não é possível deletar este registro pois ele está sendo utilizado em outra parte do sistema");
        }
    
    }

    
}

