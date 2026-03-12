<?php 

$id = $_REQUEST['id'];
$db = new DB;
$livro = $db->getLivro($id);

view('livro', compact('livro'));
