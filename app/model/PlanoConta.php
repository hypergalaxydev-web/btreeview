<?php

class PlanoConta extends TRecord
{
    const TABLENAME  = 'plano_conta';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    private $plano_conta_pai;

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('plano_conta_pai_id');
        parent::addAttribute('nome');
        parent::addAttribute('codigo');
            
    }

    /**
     * Method set_plano_conta
     * Sample of usage: $var->plano_conta = $object;
     * @param $object Instance of PlanoConta
     */
    public function set_plano_conta_pai(PlanoConta $object)
    {
        $this->plano_conta_pai = $object;
        $this->plano_conta_pai_id = $object->id;
    }

    /**
     * Method get_plano_conta_pai
     * Sample of usage: $var->plano_conta_pai->attribute;
     * @returns PlanoConta instance
     */
    public function get_plano_conta_pai()
    {
    
        // loads the associated object
        if (empty($this->plano_conta_pai))
            $this->plano_conta_pai = new PlanoConta($this->plano_conta_pai_id);
    
        // returns the associated object
        return $this->plano_conta_pai;
    }

    /**
     * Method getPlanoContas
     */
    public function getPlanoContas()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('plano_conta_pai_id', '=', $this->id));
        return PlanoConta::getObjects( $criteria );
    }

    public function set_plano_conta_plano_conta_pai_to_string($plano_conta_plano_conta_pai_to_string)
    {
        if(is_array($plano_conta_plano_conta_pai_to_string))
        {
            $values = PlanoConta::where('id', 'in', $plano_conta_plano_conta_pai_to_string)->getIndexedArray('nome', 'nome');
            $this->plano_conta_plano_conta_pai_to_string = implode(', ', $values);
        }
        else
        {
            $this->plano_conta_plano_conta_pai_to_string = $plano_conta_plano_conta_pai_to_string;
        }

        $this->vdata['plano_conta_plano_conta_pai_to_string'] = $this->plano_conta_plano_conta_pai_to_string;
    }

    public function get_plano_conta_plano_conta_pai_to_string()
    {
        if(!empty($this->plano_conta_plano_conta_pai_to_string))
        {
            return $this->plano_conta_plano_conta_pai_to_string;
        }
    
        $values = PlanoConta::where('plano_conta_pai_id', '=', $this->id)->getIndexedArray('plano_conta_pai_id','{plano_conta_pai->nome}');
        return implode(', ', $values);
    }

    /**
     * Method onBeforeDelete
     */
    public function onBeforeDelete()
    {
            

        if(PlanoConta::where('plano_conta_pai_id', '=', $this->id)->first())
        {
            throw new Exception("Não é possível deletar este registro pois ele está sendo utilizado em outra parte do sistema");
        }
    
    }

    
}

