<?php

require_once('class.php');
class post{
    private $title;
    private $Category;

    private $Tag;


    public function __construct($titolo, Category $categoria, $tag ){


        $this-> title = $titolo;
        $this-> Category = $categoria;

        $this-> Tag = $tag;


    }



    public function Gettitle(){
        return $this->title;
    }
    
     public function GetCategory(){
        return $this->Category-> GetMycategory();
    }

     public function GetTag(){
        return $this->Tag ;
    }


}


$post= new post("titolo", new attualita(),"tag 1");
$post1= new post("titolo 2", new Gossip(),"tag 2");

echo $post->GetCategory();
echo $post1->Gettitle();




















?>