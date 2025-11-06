<?php

    header("Content-Type: application/json; charset-UTF-8");
    header("Access-Control-Allow-Origin:*");

    $metodo = $_SERVER['REQUEST_METHOD'];
    $caminho = "json/pedido.json";
    $sacolaCompra = json_decode(file_get_contents($caminho),true);

    $produto =json_decode(file_get_contents("php://input"),true);
    $valor = $produto['codigo'] ?? null;
    switch ($metodo) {
        /*Pega a lista */
        case 'GET':
            echo json_encode($sacolaCompra);
            break;
        /*Adiciona um produto novo na sacola */
        case 'POST':
            if(!isset($sacolaCompra['sacola'][$valor])){
                validacao($produto);
                $sacolaCompra['sacola'][$valor]=$produto;
                
                file_put_contents($caminho,json_encode($sacolaCompra,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
                echo json_encode(["msg"=>"Produto adicionado com sucesso"]);
            }else{
                echo json_encode(["msg"=>"Produto com este codigo ja existe"]);
            }
            break;
        
        /*Modifica quantidade e o preço */
        case 'PUT':
            if(isset($sacolaCompra['sacola'][$valor])&&$sacolaCompra['sacola'][$valor]['tamanho']===$produto['tamanho']&&$sacolaCompra['sacola'][$valor]['cor']===$produto['cor']&&$sacolaCompra['sacola'][$valor]['nome']===$produto['nome']){
                validacao($produto);
                $sacolaCompra['sacola'][$valor] = array_merge($sacolaCompra['sacola'][$valor],$produto);
                file_put_contents($caminho,json_encode($sacolaCompra,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
                 echo json_encode(["msg"=>"Produto alterado com sucesso"]);
            }else{
                echo json_encode(["msg"=>"Você deseja adicionar um produto novo"]);
            }
            break;
        /*Deleta um produto */
        case 'DELETE':
            $valor=$produto['codigo']??$produto['id'];
            if(isset($sacolaCompra['sacola'][$valor])){
                unset($sacolaCompra['sacola'][$valor]);
                file_put_contents($caminho,json_encode($sacolaCompra,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
                echo json_encode(["msg"=>"Produto retirado com sucesso"]);
            }else{
                echo json_encode(["msg"=>"Produto não existente"]);
            }

            break;
        
        default:
            echo json_encode("Por Favor entre com um metodo apropriado");
            break;
    }

    function validacao($produto){
        if($produto['quantidade'] <= 0 || $produto['valor_unitario'] <= 0 ){
            echo json_encode(["msg"=>"A quantidade ou Preço do produto invalidos"]);
            exit;
        }
        if(empty($produto['cor'])||empty($produto['tamanho'])){
            echo json_encode(["msg"=>"Cor ou tamanho não informado"]);
            exit;
        }
    }
