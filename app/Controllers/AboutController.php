<?php

class AboutController{

    //Meu controller é responsável por chamar o método index, e esse chama a view about.php
    public function index(){
        include '../Views/About.php';
    }
}