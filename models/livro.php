<?php

// representação de um registro do banco em forma de classe
class Livro {
    public $id;
    public $titulo;
    public $autor;
    public $descricao;
    public $avaliacao;
    public $num_avaliacoes;

    public static function make($item) {
        $livro = new Livro();
        $livro->id = $item['id'];
        $livro->titulo = $item['titulo'];
        $livro->autor = $item['autor'];
        $livro->descricao = $item['descricao'];
        $livro->avaliacao = $item['avaliacao'];
        $livro->num_avaliacoes = $item['num_avaliacoes'];

        return $livro;
    }
}