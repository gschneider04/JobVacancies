<?php

namespace App\Db;

use \PDO;
use PDOException;

class Database{
    /**
     * Host de conexão com o banco de dados
     * @var string
     */
    const HOST = 'db';

    /**
     * Nome do banco de dados
     * @var string
     */
    const NAME = 'Vacancies';

     /**
     * Usuario do banco de dados
     * @var string
     */
    const USER = 'user';

     /**
     * Senha de acesso do banco de dados
     * @var string
     */
    const PASSWORD = 'toor';


    /**
     * Nome da tabela a ser acessada e manipulada
     * @var string
     */
    private $table;   
    
    /**
     * Instancia de conexão com o banco de dados
     * @var PDO
     */
    private $connection;

    /**
     * Define a tabela e instancia da conexão
     * @param string $table
     */
    public function __construct($table = null){
        $this->table = $table;
        $this->setConnection();
    }


    /**
     * Metodo responsável por criar uma conexão com o banco de dados
     */
    private function setConnection(){
        try{
            $this->connection = new PDO('mysql:host='.self::HOST.';dbname='.self::NAME,self::USER,self::PASSWORD);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $error){
            die('ERROR: '.$error->getMessage());
        }
    }
}