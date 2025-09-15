<?php
//Meu controllador chama o Model das Fotos, pois esse verifica se existe fotos no meu projeto
//Esse meu Model tem os metodos de getPhotos e addPhotos
require_once '../app/Models/Photo.php'; 

class UploadController{
    public function upload(){
        //A requisição deve ser um POST e meu arquivo de fotos deve 
        //ser diferente de nulo (no caso esse arquivo vem da requisição post)
        //Tipo de um formulario com <input type=file name=photo>
        if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['photo'])){ 
            
            $targetDir = '../public/assets/images/';
            //TargetFile ficaria tipo ../../public/assets/images/foto_ferias.png 
            $targetFile = $targetDir. basename($_FILES['photo']);

            //Chama o move_uploaded_file (método próprio do PHP)
            if(move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)){
                //O move uploaded file ele pega o arquivo de um lugar temporario
                //Todos arquivos enviados ficam em uma pasta temporária por segurança no servidor
                //Caso o arquivo seja movido com sucesso pra pasta que eu desejo (assets/images/arquivo.png)
                $photoModel = new Photo();
                //Instanciamos a classe Model, e chamamos o método addPhoto, passando uma string
                //sendo essa string o nome da photo diretamente, exemplo "MinhasFerias.png"
                $photoModel -> addPhoto($_FILES['photo']['name']);

                //Cria uma cabecalho falando ao navegador para ir para o index.php
                //Indica que no index.php será mostrado uma msg de sucesso
                header("Location: index.php?success=true");
                exit;
            }else{
                header("Location: index.php?error=true");
                exit;
            }

        }
    }
}