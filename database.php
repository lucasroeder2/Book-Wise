<?php


class DB{

    private $db;

    public function __construct() {
        $this->db = new PDO('sqlite:database.sqlite');
    }
    /**
     * Retorna todos os livros do banco de dados
     * 
     * @return array[livro]
     */
    public function livros() {
        
        $query = $this->db->query("SELECT * FROM livros");
        $itens = $query->fetchAll();
        
        return array_map(fn($item) => Livro::make($item), $itens);
    }

    public function getLivro($id) {
        
        $sql = "SELECT * FROM livros";
        $sql .= " WHERE id = $id";
        $query = $this->db->query($sql);
        $itens = $query->fetchAll();

        return array_map(fn($item) => Livro::make($item), $itens)[0];
    }
}