<?php

namespace App\Entity;

use App\Db\Database;

class Vacancy{

    /**
     * Identificador único da vaga
     * @var integer
     */
    public $ID;

    /**
     * Titulo da vaga 
     * @var string
     */
    public $TITLE;

    /**
     * Departamento para onde vai ser feito a entrevista da vaga 
     * @var string
     */
    public $DEPARTMENT;

    /**
     * Descrição da vaga
     * @var string
     */
    public $DESCRIPTION;

    /**
     * Define se a vaga está ativa ou não (True or False)
     * @var boolean
     */
    public $STATUS;

    /**
     * Data de publicação da vaga
     * @var string
     */
    public $DATE;

    /**
     * Método responsável por fazer o cadastro de uma nova vaga com base nos parametros acima
     * @return boolean
     */
    public function register(){
        //DEFINIR A DATA
        $this->DATE = date('Y-m-d H:i:s');

        //INSERIR A VAGA NO BANCO
        $obDatabase = new Database('Vacancies');
        echo "<pre>"; print_r($obDatabase); echo "</pre>"; exit;


        //ATRIBUIR O ID DA VAGA NA INSTANCIA


        //RETORNAR SUCESSO
    }

}