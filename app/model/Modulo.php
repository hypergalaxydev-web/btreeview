<?php

class Modulo extends TRecord
{
    const TABLENAME  = 'modulo';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('nome');
            
    }

    /**
     * Method getSubmodulos
     */
    public function getSubmodulos()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('modulo_id', '=', $this->id));
        return Submodulo::getObjects( $criteria );
    }

    public function set_submodulo_modulo_to_string($submodulo_modulo_to_string)
    {
        if(is_array($submodulo_modulo_to_string))
        {
            $values = Modulo::where('id', 'in', $submodulo_modulo_to_string)->getIndexedArray('nome', 'nome');
            $this->submodulo_modulo_to_string = implode(', ', $values);
        }
        else
        {
            $this->submodulo_modulo_to_string = $submodulo_modulo_to_string;
        }

        $this->vdata['submodulo_modulo_to_string'] = $this->submodulo_modulo_to_string;
    }

    public function get_submodulo_modulo_to_string()
    {
        if(!empty($this->submodulo_modulo_to_string))
        {
            return $this->submodulo_modulo_to_string;
        }
    
        $values = Submodulo::where('modulo_id', '=', $this->id)->getIndexedArray('modulo_id','{modulo->nome}');
        return implode(', ', $values);
    }

    /**
     * Method onBeforeDelete
     */
    public function onBeforeDelete()
    {
            

        if(Submodulo::where('modulo_id', '=', $this->id)->first())
        {
            throw new Exception("Não é possível deletar este registro pois ele está sendo utilizado em outra parte do sistema");
        }
    
    }

    
}

