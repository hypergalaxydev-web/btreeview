<?php

class TesteTreeViewForm extends TPage
{
    protected $form;
    private $formFields = [];
    private static $database = '';
    private static $activeRecord = '';
    private static $primaryKey = '';
    private static $formName = 'form_TesteTreeViewForm';

    /**
     * Form constructor
     * @param $param Request
     */
    public function __construct( $param = null)
    {
        parent::__construct();

        if(!empty($param['target_container']))
        {
            $this->adianti_target_container = $param['target_container'];
        }

        // creates the form
        $this->form = new BootstrapFormBuilder(self::$formName);
        // define the form title
        $this->form->setFormTitle("Testes TreeView");

        $criteria_recursiva = new TCriteria();
        $criteria_modulos = new TCriteria();

        $button_plano_conta_pai = new TButton('button_plano_conta_pai');
        $recursiva = new BDBRecursiveTreeView('recursiva', 'treeview', 'PlanoConta', 'id', '{nome}', 'plano_conta_pai_id' ,'nome asc' , $criteria_recursiva );
        $button_modulo = new TButton('button_modulo');
        $button_submodulo = new TButton('button_submodulo');
        $button_sub_submodulo = new TButton('button_sub_submodulo');
        $modulos = new BDBTreeView('modulos', 'treeview', 'SubSubmodulo', 'id', '{nome}', [] ,'nome asc' , $criteria_modulos );


        $recursiva->addGroupAction(new TAction(['PlanoContaForm', 'onShow'],['plano_conta_pai_id' => '{id}']), "Adicionar plano de Conta", 'fas:plus #4CAF50');
        $modulos->setGroups(['{submodulo->modulo_id}' => '{submodulo->modulo->nome}','{submodulo_id}' => '{submodulo->nome}']);
        $modulos->enableCheck();
        $recursiva->addItemAction(new TAction(['PlanoContaForm', 'onEdit']), "Editar Plano de Conta", 'fas:edit #9C27B0');
        $recursiva->addItemAction(new TAction(['PlanoContaForm', 'onShow'],['plano_conta_pai_id' => '{id}']), "Adicionar Grupo de Plano de Conta", 'fas:folder-plus #000000');
        $recursiva->addItemAction(new TAction(['PlanoContaForm', 'onShow'],['plano_conta_pai_id' => '{plano_conta_pai_id}']), "Adicionar Item Plano de Conta", 'fas:plus #4CAF50');

        $button_modulo->setAction(new TAction(['ModuloForm', 'onShow']), "Módulo");
        $button_submodulo->setAction(new TAction(['SubmoduloForm', 'onShow']), "Submódulo");
        $button_sub_submodulo->setAction(new TAction(['SubSubmoduloForm', 'onShow']), "Sub submódulo");
        $button_plano_conta_pai->setAction(new TAction(['PlanoContaForm', 'onShow']), "Plano Conta Pai");

        $button_modulo->addStyleClass('btn-default');
        $button_submodulo->addStyleClass('btn-default');
        $button_sub_submodulo->addStyleClass('btn-default');
        $button_plano_conta_pai->addStyleClass('btn-default');

        $button_modulo->setImage('fas:plus #000000');
        $button_submodulo->setImage('fas:plus #673AB7');
        $button_sub_submodulo->setImage('fas:plus #00BCD4');
        $button_plano_conta_pai->setImage('fas:plus #000000');


        $row1 = $this->form->addFields([new TFormSeparator("TreeView Recursiva (BDBRecursiveTreeView)", '#333', '18', '#eee')]);
        $row1->layout = [' col-sm-12'];

        $row2 = $this->form->addFields([$button_plano_conta_pai]);
        $row2->layout = [' col-sm-12'];

        $row3 = $this->form->addFields([$recursiva]);
        $row3->layout = [' col-sm-12'];

        $row4 = $this->form->addFields([new TFormSeparator("TreeView (BDBTreeView)", '#333', '18', '#eee')]);
        $row4->layout = [' col-sm-12'];

        $row5 = $this->form->addFields([$button_modulo,$button_submodulo,$button_sub_submodulo,new TLabel("Obs.: Só irá começar a aparecer registros na TreeView quando for cadastrado o <b>sub submódulo</b>", null, '12px', null, '100%')]);
        $row5->layout = [' col-sm-12'];

        $row6 = $this->form->addFields([$modulos]);
        $row6->layout = [' col-sm-12'];

        // create the form actions

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->class = 'form-container';
        if(empty($param['target_container']))
        {
            $container->add(TBreadCrumb::create(["Básico","Testes TreeView"]));
        }
        $container->add($this->form);

        parent::add($container);

    }

    public function onShow($param = null)
    {               

    } 

}

